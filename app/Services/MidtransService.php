<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentEvent;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MidtransService
{
    protected string $merchantId;
    protected string $clientKey;
    protected string $serverKey;
    protected bool $isProduction;
    protected string $snapBaseUrl;
    protected string $apiBaseUrl;

    public function __construct()
    {
        $this->merchantId = (string) config('services.midtrans.merchant_id', '');
        $this->clientKey = (string) config('services.midtrans.client_key', '');
        $this->serverKey = (string) config('services.midtrans.server_key', '');
        $this->isProduction = (bool) config('services.midtrans.is_production', false);

        $this->snapBaseUrl = $this->isProduction
            ? 'https://app.midtrans.com/snap/v1'
            : 'https://app.sandbox.midtrans.com/snap/v1';

        $this->apiBaseUrl = $this->isProduction
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    public function hasLiveKeys(): bool
    {
        return !empty($this->serverKey)
            && !empty($this->clientKey)
            && !str_contains($this->serverKey, 'placeholder')
            && !str_contains($this->clientKey, 'placeholder');
    }

    public function getSnapJsUrl(): string
    {
        return $this->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public function getClientKey(): string
    {
        return $this->clientKey;
    }

    public function isProduction(): bool
    {
        return $this->isProduction;
    }

    /**
     * Map Midtrans payment_type / channel into valid DB enum ('qris', 'ewallet', 'virtual_account').
     */
    public function normalizePaymentMethod(?string $paymentType, ?string $channel = null): string
    {
        $combined = strtolower(($paymentType ?? '') . ' ' . ($channel ?? ''));

        if (str_contains($combined, 'qris') || str_contains($combined, 'qr')) {
            return 'qris';
        }

        if (str_contains($combined, 'gopay') || str_contains($combined, 'shopeepay')
            || str_contains($combined, 'ewallet') || str_contains($combined, 'ovo')
            || str_contains($combined, 'dana') || str_contains($combined, 'linkaja')) {
            return 'ewallet';
        }

        return 'virtual_account';
    }

    /**
     * Derive human-readable channel label from Midtrans notification/status payload.
     */
    public function extractPaymentChannel(array $payload): string
    {
        if (!empty($payload['va_numbers'][0]['bank'])) {
            return strtoupper($payload['va_numbers'][0]['bank']) . ' Virtual Account';
        }
        if (!empty($payload['permata_va_number'])) {
            return 'Permata Virtual Account';
        }
        if (($payload['payment_type'] ?? '') === 'echannel') {
            return 'Mandiri Bill Payment';
        }
        if (($payload['payment_type'] ?? '') === 'gopay') {
            return 'GoPay';
        }
        if (($payload['payment_type'] ?? '') === 'shopeepay') {
            return 'ShopeePay';
        }
        if (($payload['payment_type'] ?? '') === 'qris') {
            return 'QRIS';
        }
        if (($payload['payment_type'] ?? '') === 'credit_card') {
            return 'Credit Card (' . strtoupper($payload['card_type'] ?? 'VISA/MC') . ')';
        }
        if (($payload['payment_type'] ?? '') === 'cstore') {
            return strtoupper($payload['store'] ?? 'Convenience Store');
        }

        return strtoupper(str_replace('_', ' ', $payload['payment_type'] ?? 'Midtrans Snap'));
    }

    /**
     * Create a Midtrans Snap transaction for the given order.
     * Falls back to interactive Sandbox Simulator if placeholder keys are configured.
     */
    public function createSnapTransaction(Order $order): array
    {
        // Reuse active pending Snap token if still valid
        $existingPayment = $order->payments()
            ->where('provider', 'midtrans')
            ->where('status', 'pending')
            ->whereNotNull('payment_url')
            ->latest()
            ->first();

        if ($existingPayment && $existingPayment->expires_at && $existingPayment->expires_at->isFuture()) {
            return [
                'success' => true,
                'snap_token' => $existingPayment->provider_transaction_id,
                'redirect_url' => $existingPayment->payment_url,
                'payment' => $existingPayment,
                'is_mock' => !$this->hasLiveKeys() || str_starts_with((string) $existingPayment->provider_transaction_id, 'SNAP_SANDBOX_'),
                'is_existing' => true,
            ];
        }

        $order->loadMissing(['items', 'user']);

        // Build item_details whose sum equals gross_amount exactly
        $itemDetails = [];
        $itemsSum = 0;

        foreach ($order->items as $item) {
            $unitPrice = (int) round($item->unit_price);
            $qty = (int) $item->quantity;
            $itemsSum += $unitPrice * $qty;

            $itemDetails[] = [
                'id' => 'ITEM-' . ($item->variant_id ?? $item->id),
                'price' => $unitPrice,
                'quantity' => $qty,
                'name' => mb_substr($item->product_name . ($item->size ? " ({$item->size})" : ''), 0, 50),
                'category' => 'Fashion',
            ];
        }

        $shippingFee = (int) round($order->shipping_fee);
        if ($shippingFee > 0) {
            $itemsSum += $shippingFee;
            $itemDetails[] = [
                'id' => 'SHIPPING',
                'price' => $shippingFee,
                'quantity' => 1,
                'name' => mb_substr("Ongkir {$order->shipping_provider} {$order->shipping_service}", 0, 50),
            ];
        }

        $grossAmount = (int) round($order->total_amount);

        // Midtrans rejects requests where sum(item_details) != gross_amount
        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $order->recipient_name,
                'email' => $order->user->email ?? 'customer@stylemuse.com',
                'phone' => $order->phone ?? '081234567890',
                'shipping_address' => [
                    'first_name' => $order->recipient_name,
                    'phone' => $order->phone ?? '081234567890',
                    'address' => mb_substr($order->full_address, 0, 200),
                    'city' => $order->city,
                    'postal_code' => $order->postal_code,
                    'country_code' => 'IDN',
                ],
            ],
            'callbacks' => [
                'finish' => route('payment.finish', $order),
            ],
            'expiry' => [
                'unit' => 'hours',
                'duration' => 24,
            ],
        ];

        if ($itemsSum === $grossAmount && !empty($itemDetails)) {
            $payload['item_details'] = $itemDetails;
        }

        if ($this->hasLiveKeys()) {
            try {
                $response = Http::withBasicAuth($this->serverKey, '')
                    ->acceptJson()
                    ->asJson()
                    ->timeout(15)
                    ->post("{$this->snapBaseUrl}/transactions", $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $snapToken = $data['token'] ?? null;
                    $redirectUrl = $data['redirect_url'] ?? null;

                    $payment = Payment::updateOrCreate(
                        [
                            'order_id' => $order->id,
                            'provider' => 'midtrans',
                        ],
                        [
                            'payment_method' => 'virtual_account',
                            'payment_channel' => 'MIDTRANS_SNAP',
                            'payment_reference' => $order->order_number,
                            'provider_transaction_id' => $snapToken,
                            'payment_url' => $redirectUrl,
                            'amount' => $order->total_amount,
                            'status' => 'pending',
                            'expires_at' => now()->addDay(),
                            'provider_response' => $data,
                        ]
                    );

                    return [
                        'success' => true,
                        'snap_token' => $snapToken,
                        'redirect_url' => $redirectUrl,
                        'payment' => $payment,
                        'is_mock' => false,
                    ];
                }

                Log::warning('Midtrans Snap API error: ' . $response->body());
            } catch (\Throwable $e) {
                Log::error('Midtrans Snap API connection error: ' . $e->getMessage());
            }
        }

        // Fallback: Local Midtrans Sandbox Simulator Checkout (when keys are placeholders or offline)
        $sandboxUrl = route('payment.sandbox-checkout', $order);
        $mockToken = 'SNAP_SANDBOX_' . strtoupper(str_replace(['-', ' '], '_', $order->order_number)) . '_' . time();

        $payment = Payment::updateOrCreate(
            [
                'order_id' => $order->id,
                'provider' => 'midtrans',
            ],
            [
                'payment_method' => 'virtual_account',
                'payment_channel' => 'MIDTRANS_SANDBOX_SIMULATOR',
                'payment_reference' => $order->order_number,
                'provider_transaction_id' => $mockToken,
                'payment_url' => $sandboxUrl,
                'amount' => $order->total_amount,
                'status' => 'pending',
                'expires_at' => now()->addDay(),
                'provider_response' => [
                    'token' => $mockToken,
                    'redirect_url' => $sandboxUrl,
                    'order_id' => $order->order_number,
                    'gross_amount' => $grossAmount,
                    'is_sandbox_simulator' => true,
                ],
            ]
        );

        return [
            'success' => true,
            'snap_token' => $mockToken,
            'redirect_url' => $sandboxUrl,
            'payment' => $payment,
            'is_mock' => true,
        ];
    }

    /**
     * Check transaction status directly from Midtrans Status API (ideal for localhost testing).
     */
    public function checkTransactionStatus(Order $order): array
    {
        if (!$this->hasLiveKeys()) {
            return [
                'success' => false,
                'message' => 'Midtrans Sandbox Server Key belum dikonfigurasi. Gunakan halaman Sandbox Simulator atau isi MIDTRANS_SERVER_KEY di .env.',
            ];
        }

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->timeout(15)
                ->get("{$this->apiBaseUrl}/{$order->order_number}/status");

            if (!$response->successful()) {
                return [
                    'success' => false,
                    'message' => 'Transaksi belum dibuat atau tidak ditemukan di Midtrans Sandbox (' . $response->status() . ').',
                ];
            }

            $data = $response->json();

            // Process using the same state machine (skip signature check for direct API poll)
            return $this->applyMidtransPayload($order, $data, 'api.status_check');
        } catch (\Throwable $e) {
            Log::error('Midtrans status check failed: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => 'Gagal terhubung ke API Midtrans Sandbox: ' . $e->getMessage(),
            ];
        }
    }

    /**
     * Lightweight status sync used by the order page's auto-polling.
     *
     * Unlike checkTransactionStatus(), this stays quiet while the customer has not
     * paid yet: it does not write a PaymentEvent on every poll, and it treats
     * Midtrans' "transaction doesn't exist yet" reply (HTTP 200 with status_code 404
     * in the body) as plain "pending" instead of an error.
     */
    public function syncStatus(Order $order): array
    {
        $current = [
            'success' => true,
            'payment_status' => $order->payment_status,
            'order_status' => $order->order_status,
        ];

        if (!$this->hasLiveKeys()) {
            return $current;
        }

        try {
            $response = Http::withBasicAuth($this->serverKey, '')
                ->acceptJson()
                ->timeout(10)
                ->get("{$this->apiBaseUrl}/{$order->order_number}/status");

            if (!$response->successful()) {
                return $current;
            }

            $data = $response->json() ?? [];

            // Customer opened Snap but has not picked a payment channel yet.
            if ((string) ($data['status_code'] ?? '200') === '404' || empty($data['transaction_status'])) {
                return $current;
            }

            $transactionStatus = strtolower($data['transaction_status']);
            $fraudStatus = strtolower($data['fraud_status'] ?? 'accept');

            $mapped = match (true) {
                $transactionStatus === 'settlement',
                $transactionStatus === 'capture' && $fraudStatus === 'accept' => 'paid',
                $transactionStatus === 'expire' => 'expired',
                in_array($transactionStatus, ['deny', 'cancel', 'failure']) => 'failed',
                in_array($transactionStatus, ['refund', 'partial_refund']) => 'refunded',
                default => 'pending',
            };

            $payment = Payment::where('order_id', $order->id)
                ->where('provider', 'midtrans')
                ->latest()
                ->first();

            $vaNumber = $data['va_numbers'][0]['va_number']
                ?? $data['permata_va_number']
                ?? $data['bill_key']
                ?? null;

            $nothingNew = $mapped === 'pending'
                && $payment
                && $payment->status === 'pending'
                && ($payment->va_number || !$vaNumber);

            if ($nothingNew) {
                return $current;
            }

            $result = $this->applyMidtransPayload($order, $data, 'api.auto_poll');
            $fresh = $result['order'] ?? $order->fresh();

            return [
                'success' => true,
                'payment_status' => $fresh->payment_status,
                'order_status' => $fresh->order_status,
            ];
        } catch (\Throwable $e) {
            Log::warning('Midtrans auto status sync failed: ' . $e->getMessage());
            return $current;
        }
    }

    /**
     * Handle incoming Midtrans HTTP Notification Webhook.
     */
    public function handleNotification(array $payload): array
    {
        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return [
                'success' => false,
                'message' => 'Incomplete Midtrans notification payload',
                'code' => 400,
            ];
        }

        // Verify SHA-512 Signature if server key is present
        if (!empty($this->serverKey)) {
            $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $this->serverKey);
            if (!hash_equals($expectedSignature, $signatureKey)) {
                Log::warning("Midtrans invalid signature for order {$orderId}");
                return [
                    'success' => false,
                    'message' => 'Invalid Midtrans signature key',
                    'code' => 403,
                ];
            }
        }

        $order = Order::where('order_number', $orderId)->first();
        if (!$order) {
            return [
                'success' => false,
                'message' => "Order #{$orderId} not found",
                'code' => 404,
            ];
        }

        return $this->applyMidtransPayload($order, $payload, 'webhook');
    }

    /**
     * Apply Midtrans transaction status payload to Order, Payment, and PaymentEvent.
     */
    protected function applyMidtransPayload(Order $order, array $payload, string $source): array
    {
        $transactionStatus = strtolower($payload['transaction_status'] ?? '');
        $fraudStatus = strtolower($payload['fraud_status'] ?? 'accept');
        $paymentType = $payload['payment_type'] ?? 'bank_transfer';
        $channel = $this->extractPaymentChannel($payload);
        $method = $this->normalizePaymentMethod($paymentType, $channel);

        $vaNumber = $payload['va_numbers'][0]['va_number']
            ?? $payload['permata_va_number']
            ?? $payload['bill_key']
            ?? null;

        $payment = Payment::where('order_id', $order->id)
            ->where('provider', 'midtrans')
            ->latest()
            ->first();

        $isPaid = ($transactionStatus === 'settlement')
            || ($transactionStatus === 'capture' && $fraudStatus === 'accept');

        $isExpired = ($transactionStatus === 'expire');
        $isFailed = in_array($transactionStatus, ['deny', 'cancel', 'failure']);
        $isRefunded = in_array($transactionStatus, ['refund', 'partial_refund']);

        $mappedPaymentStatus = match (true) {
            $isPaid => 'paid',
            $isExpired => 'expired',
            $isFailed => 'failed',
            $isRefunded => 'refunded',
            default => 'pending',
        };

        if ($payment) {
            $payment->update([
                'payment_method' => $method,
                'payment_channel' => $channel,
                'va_number' => $vaNumber ?? $payment->va_number,
                'status' => $mappedPaymentStatus,
                'paid_at' => $isPaid ? ($payment->paid_at ?? now()) : $payment->paid_at,
                'provider_response' => $payload,
            ]);
        } else {
            $payment = Payment::create([
                'order_id' => $order->id,
                'provider' => 'midtrans',
                'payment_method' => $method,
                'payment_channel' => $channel,
                'payment_reference' => $order->order_number,
                'provider_transaction_id' => $payload['transaction_id'] ?? ('MT-' . time()),
                'va_number' => $vaNumber,
                'amount' => $order->total_amount,
                'status' => $mappedPaymentStatus,
                'paid_at' => $isPaid ? now() : null,
                'provider_response' => $payload,
            ]);
        }

        if ($isPaid) {
            $order->update([
                'payment_status' => 'paid',
                'order_status' => in_array($order->order_status, ['pending_payment', 'pending']) ? 'processing' : $order->order_status,
                'paid_at' => $order->paid_at ?? now(),
            ]);
        } elseif ($isExpired) {
            $order->update(['payment_status' => 'expired']);
        } elseif ($isFailed) {
            $order->update(['payment_status' => 'failed']);
        } elseif ($isRefunded) {
            $order->update(['payment_status' => 'refunded']);
        }

        // firstOrCreate: a webhook and the auto-poll can report the same status within the same second.
        PaymentEvent::firstOrCreate(
            [
                'provider' => 'midtrans',
                'provider_event_id' => ($payload['transaction_id'] ?? $order->order_number) . '_' . $transactionStatus . '_' . time(),
            ],
            [
                'payment_id' => $payment->id,
                'event_type' => "midtrans.{$source}.{$transactionStatus}",
                'payload' => $payload,
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]
        );

        return [
            'success' => true,
            'message' => "Status Midtrans: {$transactionStatus} (Pembayaran: {$mappedPaymentStatus})",
            'transaction_status' => $transactionStatus,
            'payment_status' => $mappedPaymentStatus,
            'order' => $order->fresh(),
        ];
    }

    /**
     * Simulate successful Midtrans Sandbox payment locally (for demo/testing).
     */
    public function simulateSandboxPayment(Order $order, string $channel = 'BCA Virtual Account'): bool
    {
        $method = $this->normalizePaymentMethod(null, $channel);
        $vaNumber = $method === 'virtual_account' ? '8808' . rand(10000000, 99999999) : null;

        $order->update([
            'payment_status' => 'paid',
            'order_status' => in_array($order->order_status, ['pending_payment', 'pending']) ? 'processing' : $order->order_status,
            'paid_at' => now(),
        ]);

        $payment = Payment::updateOrCreate(
            [
                'order_id' => $order->id,
                'provider' => 'midtrans',
            ],
            [
                'payment_method' => $method,
                'payment_channel' => $channel,
                'payment_reference' => $order->order_number,
                'provider_transaction_id' => 'MT_SANDBOX_' . time(),
                'va_number' => $vaNumber,
                'amount' => $order->total_amount,
                'status' => 'paid',
                'paid_at' => now(),
                'provider_response' => [
                    'simulated' => true,
                    'transaction_status' => 'settlement',
                    'payment_channel' => $channel,
                    'va_number' => $vaNumber,
                    'settlement_time' => now()->toIso8601String(),
                ],
            ]
        );

        PaymentEvent::firstOrCreate(
            [
                'provider' => 'midtrans',
                'provider_event_id' => 'MT_SIM_' . time(),
            ],
            [
                'payment_id' => $payment->id,
                'event_type' => 'midtrans.sandbox.settlement',
                'payload' => [
                    'order_id' => $order->order_number,
                    'gross_amount' => $order->total_amount,
                    'transaction_status' => 'settlement',
                    'channel' => $channel,
                ],
                'processing_status' => 'processed',
                'processed_at' => now(),
            ]
        );

        return true;
    }
}
