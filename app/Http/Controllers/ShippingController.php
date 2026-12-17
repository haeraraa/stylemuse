<?php

namespace App\Http\Controllers;

use App\Services\ShippingService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    /**
     * Shipping options + live tariffs for one of the customer's saved addresses.
     */
    public function options(Request $request, ShippingService $shippingService): JsonResponse
    {
        $request->validate(['address_id' => 'required|integer']);

        $address = auth()->user()->addresses()->findOrFail($request->address_id);

        $cart = auth()->user()->getOrCreateCart();
        $cart->load('items');

        $quote = $shippingService->quoteForAddress($address, $shippingService->cartWeightGrams($cart));

        return response()->json($quote);
    }
}
