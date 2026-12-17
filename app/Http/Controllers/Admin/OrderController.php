<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('user', 'items', 'shipment');

        if ($request->filled('status')) {
            $query->where('order_status', $request->status);
        }

        if ($request->filled('payment')) {
            $query->where('payment_status', $request->payment);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', '%' . $request->search . '%')
                  ->orWhere('recipient_name', 'like', '%' . $request->search . '%');
            });
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order, ShippingService $shippingService)
    {
        $order->load(['user', 'items', 'payments', 'shipment']);
        $routeMilestones = $shippingService->getRouteMilestones($order);
        $trackingDetails = $shippingService->getTrackingDetails($order);

        return view('admin.orders.show', compact('order', 'routeMilestones', 'trackingDetails'));
    }

    public function updateStatus(Request $request, Order $order, ShippingService $shippingService)
    {
        $validated = $request->validate([
            'order_status' => 'required|in:pending_payment,processing,shipped,delivered,cancelled',
            'payment_status' => 'nullable|in:pending,paid,failed,expired,refunded',
            'tracking_number' => 'nullable|string|max:255',
            'current_location' => 'nullable|string|max:255',
        ]);

        $order->update([
            'order_status' => $validated['order_status'],
        ]);

        if (!empty($validated['payment_status'])) {
            $order->update(['payment_status' => $validated['payment_status']]);
            if ($validated['payment_status'] === 'paid' && !$order->paid_at) {
                $order->update(['paid_at' => now()]);
            }
        }

        if ($validated['order_status'] === 'shipped') {
            $shippingService->initializeShipmentForOrder(
                $order,
                $validated['tracking_number'] ?? null,
                $validated['current_location'] ?? null
            );
        }

        if ($validated['order_status'] === 'delivered') {
            $shipment = $order->shipment ?? $shippingService->initializeShipmentForOrder($order, $validated['tracking_number'] ?? null);
            $milestones = $shippingService->getRouteMilestones($order);
            $finalMilestone = end($milestones);
            $history = $shipment->tracking_history ?? [];
            $history[] = [
                'location' => $validated['current_location'] ?: $finalMilestone['location'],
                'description' => $finalMilestone['description'],
                'timestamp' => now()->toIso8601String(),
            ];
            $shipment->update([
                'status' => 'delivered',
                'current_location' => $validated['current_location'] ?: $finalMilestone['location'],
                'tracking_history' => $history,
                'delivered_at' => now(),
            ]);
        }

        if ($validated['order_status'] === 'cancelled') {
            $order->update(['cancelled_at' => now()]);
        }

        return back()->with('success', 'Status pesanan & lokasi pengiriman berhasil diperbarui!');
    }

    public function advanceShipment(Request $request, Order $order, ShippingService $shippingService)
    {
        $request->validate([
            'custom_location' => 'nullable|string|max:255',
        ]);

        if (!in_array($order->order_status, ['processing', 'shipped'])) {
            return back()->with('error', 'Lokasi hanya bisa diperbarui untuk pesanan berstatus Processing atau Shipped.');
        }

        if ($order->order_status === 'processing') {
            $order->update(['order_status' => 'shipped']);
            $shipment = $shippingService->initializeShipmentForOrder($order, null, $request->input('custom_location'));
        } else {
            $shipment = $shippingService->advanceDummyLocation($order, $request->input('custom_location'));
        }

        return back()->with('success', "Lokasi pengiriman diperbarui ke: {$shipment->current_location}");
    }

    public function syncTracking(Order $order, ShippingService $shippingService)
    {
        $order->load('shipment');

        $result = $shippingService->syncTrackingFromCourier($order);

        return back()->with($result['success'] ? 'success' : 'error', $result['message']);
    }
}
