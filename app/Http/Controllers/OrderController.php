<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\InventoryMovement;
use App\Services\MidtransService;
use App\Services\ShippingService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['items', 'shipment'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order, ShippingService $shippingService, MidtransService $midtransService)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $order->load(['items', 'payments', 'shipment']);
        $trackingDetails = $shippingService->getTrackingDetails($order);

        $midtransConfig = [
            'has_live_keys' => $midtransService->hasLiveKeys(),
            'snap_js_url' => $midtransService->getSnapJsUrl(),
            'client_key' => $midtransService->getClientKey(),
            'is_production' => $midtransService->isProduction(),
            'pending_payment' => $order->payments->where('provider', 'midtrans')->where('status', 'pending')->sortByDesc('id')->first(),
        ];

        return view('orders.show', compact('order', 'trackingDetails', 'midtransConfig'));
    }

    public function checkout(Request $request, ShippingService $shippingService)
    {
        $request->validate([
            'address_id' => 'required|exists:addresses,id',
            'shipping_option' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.variant.product');

        if ($cart->items->isEmpty()) {
            return back()->with('error', 'Keranjang belanja kosong.');
        }

        // Check stock availability
        foreach ($cart->items as $item) {
            if ($item->variant->stock < $item->quantity) {
                return back()->with('error', "Stok {$item->variant->product->name} ({$item->variant->size}/{$item->variant->color}) tidak mencukupi.");
            }
        }

        $address = auth()->user()->addresses()->findOrFail($request->address_id);
        $shipping = $shippingService->resolveOption(
            $address,
            $request->input('shipping_option'),
            $shippingService->cartWeightGrams($cart)
        );

        if (!$shipping) {
            return back()->with('error', 'Opsi pengiriman tidak tersedia untuk alamat ini. Silakan pilih ulang ekspedisi.');
        }

        $order = DB::transaction(function () use ($cart, $address, $request, $shipping) {
            $subtotal = $cart->subtotal;
            $shippingFee = (float) $shipping['fee'];

            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => Order::generateOrderNumber(),
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'province' => $address->province,
                'city' => $address->city,
                'district' => $address->district,
                'postal_code' => $address->postal_code,
                'full_address' => $address->full_address,
                'delivery_notes' => $address->delivery_notes,
                'shipping_provider' => $shipping['courier'],
                'shipping_service' => $shipping['service'],
                'shipping_service_code' => $shipping['service_code'],
                'shipping_fee' => $shippingFee,
                'subtotal' => $subtotal,
                'discount_amount' => 0,
                'total_amount' => $subtotal + $shippingFee,
                'notes' => $request->notes,
                'payment_status' => 'pending',
                'order_status' => 'pending_payment',
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'variant_id' => $item->variant_id,
                    'product_name' => $item->variant->product->name,
                    'size' => $item->variant->size,
                    'color' => $item->variant->color,
                    'sku_snapshot' => $item->variant->sku,
                    'unit_price' => $item->variant->product->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->variant->product->price * $item->quantity,
                ]);

                // Decrease stock
                $item->variant->decrement('stock', $item->quantity);

                // Record inventory movement
                InventoryMovement::create([
                    'variant_id' => $item->variant_id,
                    'quantity_change' => -$item->quantity,
                    'movement_type' => 'sale',
                    'note' => "Order #{$order->order_number}",
                ]);
            }

            // Clear cart
            $cart->items()->delete();

            return $order;
        });

        return redirect()->route('orders.show', $order)->with('success', 'Pesanan berhasil dibuat! Silakan lanjutkan pembayaran via Midtrans.');
    }

    public function simulateShipmentProgress(Order $order, ShippingService $shippingService)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if (config('services.midtrans.is_production')) {
            abort(403);
        }

        if ($order->order_status !== 'shipped') {
            return back()->with('error', 'Simulasi lokasi hanya tersedia saat pesanan berada pada tahap pengiriman.');
        }

        $shipment = $shippingService->advanceDummyLocation($order);

        return back()->with('success', "Update pelacakan kurir: Paket kini berada di {$shipment->current_location}.");
    }

    public function confirmReceived(Order $order, ShippingService $shippingService)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->order_status !== 'shipped') {
            return back()->with('error', 'Pesanan hanya bisa dikonfirmasi saat sedang dalam pengiriman.');
        }

        $order->load('shipment');
        $shippingService->markDelivered($order, "Paket dikonfirmasi diterima oleh {$order->recipient_name} melalui StyleMuse.");

        return back()->with('success', 'Terima kasih! Pesanan Anda ditandai sudah diterima.');
    }

    public function cancel(Order $order)
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->order_status !== 'pending_payment') {
            return back()->with('error', 'Pesanan ini tidak dapat dibatalkan.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if ($item->variant_id) {
                    $item->variant->increment('stock', $item->quantity);

                    InventoryMovement::create([
                        'variant_id' => $item->variant_id,
                        'quantity_change' => $item->quantity,
                        'movement_type' => 'return',
                        'note' => "Cancelled order #{$order->order_number}",
                    ]);
                }
            }

            $order->update([
                'order_status' => 'cancelled',
                'cancelled_at' => now(),
            ]);
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }
}
