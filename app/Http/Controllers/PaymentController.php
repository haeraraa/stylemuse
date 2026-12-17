<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    protected MidtransService $midtrans;

    public function __construct(MidtransService $midtrans)
    {
        $this->midtrans = $midtrans;
    }

    /**
     * Initiate Midtrans Snap payment (returns JSON for Snap.js modal or redirects).
     */
    public function pay(Order $order, Request $request): RedirectResponse|JsonResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'paid', 'message' => 'Pesanan ini sudah lunas.']);
            }
            return redirect()->route('orders.show', $order)->with('success', 'Pesanan ini sudah lunas.');
        }

        if ($order->order_status === 'cancelled') {
            if ($request->expectsJson()) {
                return response()->json(['status' => 'error', 'message' => 'Pesanan yang dibatalkan tidak dapat dibayar.'], 422);
            }
            return redirect()->route('orders.show', $order)->with('error', 'Pesanan yang dibatalkan tidak dapat dibayar.');
        }

        $result = $this->midtrans->createSnapTransaction($order);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => $result['success'] ?? false,
                'snap_token' => $result['snap_token'] ?? null,
                'redirect_url' => $result['redirect_url'] ?? null,
                'is_mock' => $result['is_mock'] ?? true,
            ]);
        }

        if (($result['success'] ?? false) && !empty($result['redirect_url'])) {
            return redirect()->away($result['redirect_url']);
        }

        return back()->with('error', 'Gagal membuat transaksi Midtrans Snap. Silakan coba kembali.');
    }

    /**
     * Sync/check transaction status directly from Midtrans Sandbox API.
     */
    public function checkStatus(Order $order, Request $request): RedirectResponse|JsonResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $result = $this->midtrans->checkTransactionStatus($order);

        if ($request->expectsJson()) {
            return response()->json($result, ($result['success'] ?? false) ? 200 : 422);
        }

        if ($result['success'] ?? false) {
            return redirect()->route('orders.show', $order)->with('success', $result['message']);
        }

        return redirect()->route('orders.show', $order)->with('error', $result['message']);
    }

    /**
     * JSON endpoint polled by the order page so payment status updates without a manual check.
     */
    public function status(Order $order): JsonResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'pending' && $order->order_status !== 'cancelled') {
            $result = $this->midtrans->syncStatus($order);
        } else {
            $result = [
                'payment_status' => $order->payment_status,
                'order_status' => $order->order_status,
            ];
        }

        return response()->json([
            'payment_status' => $result['payment_status'],
            'order_status' => $result['order_status'],
        ]);
    }

    /**
     * Redirect callback after customer finishes Midtrans Snap checkout.
     */
    public function finish(Order $order, Request $request): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($this->midtrans->hasLiveKeys() && $order->payment_status !== 'paid') {
            $result = $this->midtrans->checkTransactionStatus($order);
            if (($result['payment_status'] ?? '') === 'paid') {
                return redirect()->route('orders.show', $order)->with('success', 'Pembayaran Midtrans berhasil dikonfirmasi! Pesanan Anda sedang diproses.');
            }
        }

        return redirect()->route('orders.show', $order)->with('success', 'Proses pembayaran Midtrans telah diterima. Status pesanan akan diperbarui otomatis begitu pembayaran terdeteksi.');
    }

    /**
     * Built-in Midtrans Sandbox Simulator Checkout page (used when live Sandbox keys aren't set yet).
     */
    public function sandboxCheckout(Order $order): View|RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order)->with('success', 'Pesanan ini sudah lunas.');
        }

        $order->load(['items', 'user']);

        return view('payment.midtrans-sandbox', compact('order'));
    }

    /**
     * Simulate successful Midtrans payment settlement in Sandbox mode.
     */
    public function simulateSuccess(Order $order, Request $request): RedirectResponse
    {
        if ($order->user_id !== auth()->id()) {
            abort(403);
        }

        $channel = $request->input('channel', 'BCA Virtual Account');
        $this->midtrans->simulateSandboxPayment($order, $channel);

        return redirect()->route('orders.show', $order)->with('success', "Simulasi Midtrans Sandbox ({$channel}) berhasil! Status pesanan kini Processing.");
    }

    /**
     * Public Webhook HTTP Notification Endpoint for Midtrans.
     */
    public function webhook(Request $request): JsonResponse
    {
        $payload = $request->all();
        $result = $this->midtrans->handleNotification($payload);

        if (!($result['success'] ?? false)) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'] ?? 'Failed to process Midtrans notification',
            ], $result['code'] ?? 400);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'] ?? 'Midtrans notification processed',
        ], 200);
    }
}
