<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\ProductVariant;
use App\Services\ShippingService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(ShippingService $shippingService)
    {
        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items.variant.product');
        $usesRajaOngkir = $shippingService->usesRajaOngkir();
        // With RajaOngkir enabled the list is filled by /shipping/options once an address is known.
        $shippingOptions = $usesRajaOngkir ? [] : $shippingService->getOptions();

        return view('cart.index', compact('cart', 'shippingOptions', 'usesRajaOngkir'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $variant = ProductVariant::findOrFail($request->variant_id);

        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cart = auth()->user()->getOrCreateCart();

        $item = $cart->items()->where('variant_id', $request->variant_id)->first();

        if ($item) {
            $newQty = $item->quantity + $request->quantity;
            if ($variant->stock < $newQty) {
                return back()->with('error', 'Stok tidak mencukupi untuk jumlah yang diminta.');
            }
            $item->update(['quantity' => $newQty]);
        } else {
            $cart->items()->create([
                'variant_id' => $request->variant_id,
                'quantity' => $request->quantity,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        if ($cartItem->variant->stock < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi.');
        }

        $cartItem->update(['quantity' => $request->quantity]);

        return back()->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== auth()->id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
