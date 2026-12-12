<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Shipment;
use App\Models\ProductVariant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = User::where('role', 'customer')->with('addresses')->get();
        if ($customers->isEmpty()) {
            return;
        }

        $variants = ProductVariant::with('product')->get();
        if ($variants->isEmpty()) {
            return;
        }

        $orderTemplates = [
            // 1. Pending Payment
            [
                'order_status' => 'pending_payment',
                'payment_status' => 'pending',
                'payment_method' => 'virtual_account',
                'payment_channel' => 'BCA Virtual Account',
                'courier' => 'JNE',
                'service' => 'REG',
                'shipping_fee' => 15000,
                'items_count' => 1,
            ],
            // 2. Pending Payment
            [
                'order_status' => 'pending_payment',
                'payment_status' => 'pending',
                'payment_method' => 'qris',
                'payment_channel' => 'QRIS GoPay / OVO',
                'courier' => 'SiCepat',
                'service' => 'SIUNTUNG',
                'shipping_fee' => 12000,
                'items_count' => 2,
            ],
            // 3. Processing (Sudah dibayar)
            [
                'order_status' => 'processing',
                'payment_status' => 'paid',
                'payment_method' => 'ewallet',
                'payment_channel' => 'GoPay',
                'courier' => 'J&T Express',
                'service' => 'EZ',
                'shipping_fee' => 14000,
                'items_count' => 2,
            ],
            // 4. Processing
            [
                'order_status' => 'processing',
                'payment_status' => 'paid',
                'payment_method' => 'virtual_account',
                'payment_channel' => 'Mandiri Virtual Account',
                'courier' => 'JNE',
                'service' => 'YES',
                'shipping_fee' => 25000,
                'items_count' => 3,
            ],
            // 5. Shipped (Dalam perjalanan)
            [
                'order_status' => 'shipped',
                'payment_status' => 'paid',
                'payment_method' => 'qris',
                'payment_channel' => 'QRIS BCA',
                'courier' => 'SiCepat',
                'service' => 'BEST',
                'shipping_fee' => 18000,
                'tracking_number' => '004123894721',
                'items_count' => 1,
            ],
            // 6. Shipped
            [
                'order_status' => 'shipped',
                'payment_status' => 'paid',
                'payment_method' => 'virtual_account',
                'payment_channel' => 'BNI Virtual Account',
                'courier' => 'JNE',
                'service' => 'REG',
                'shipping_fee' => 15000,
                'tracking_number' => 'JNEID0987654321',
                'items_count' => 2,
            ],
            // 7. Delivered (Terkirim & Selesai)
            [
                'order_status' => 'delivered',
                'payment_status' => 'paid',
                'payment_method' => 'ewallet',
                'payment_channel' => 'ShopeePay',
                'courier' => 'J&T Express',
                'service' => 'EZ',
                'shipping_fee' => 14000,
                'tracking_number' => 'JT8899001122',
                'items_count' => 2,
            ],
            // 8. Delivered
            [
                'order_status' => 'delivered',
                'payment_status' => 'paid',
                'payment_method' => 'virtual_account',
                'payment_channel' => 'BCA Virtual Account',
                'courier' => 'AnterAja',
                'service' => 'Reguler',
                'shipping_fee' => 10000,
                'tracking_number' => '10002891823901',
                'items_count' => 3,
            ],
            // 9. Cancelled
            [
                'order_status' => 'cancelled',
                'payment_status' => 'expired',
                'payment_method' => 'virtual_account',
                'payment_channel' => 'BRI Virtual Account',
                'courier' => 'JNE',
                'service' => 'REG',
                'shipping_fee' => 15000,
                'items_count' => 1,
            ],
        ];

        DB::transaction(function () use ($customers, $variants, $orderTemplates) {
            foreach ($orderTemplates as $idx => $tmpl) {
                $customer = $customers[$idx % $customers->count()];
                $address = $customer->addresses->first() ?? $customer->addresses()->create([
                    'recipient_name' => $customer->name,
                    'phone' => '081234567899',
                    'province' => 'DKI Jakarta',
                    'city' => 'Jakarta Selatan',
                    'district' => 'Kebayoran Baru',
                    'postal_code' => '12160',
                    'full_address' => 'Jl. Senopati No. 88',
                    'is_default' => true,
                ]);

                // Pilih varian acak
                $selectedVariants = $variants->random($tmpl['items_count']);
                $subtotal = 0;
                $itemsData = [];

                foreach ($selectedVariants as $var) {
                    $qty = rand(1, 2);
                    $lineTotal = $var->product->price * $qty;
                    $subtotal += $lineTotal;

                    $itemsData[] = [
                        'variant' => $var,
                        'qty' => $qty,
                        'line_total' => $lineTotal,
                    ];
                }

                $orderNumber = 'ORD-' . now()->subDays(10 - $idx)->format('Ymd') . '-' . strtoupper(Str::random(5));
                $placedAt = now()->subDays(10 - $idx);
                $paidAt = in_array($tmpl['payment_status'], ['paid']) ? $placedAt->copy()->addMinutes(15) : null;
                $cancelledAt = ($tmpl['order_status'] === 'cancelled') ? $placedAt->copy()->addDay() : null;

                $order = Order::create([
                    'user_id' => $customer->id,
                    'order_number' => $orderNumber,
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'province' => $address->province,
                    'city' => $address->city,
                    'district' => $address->district,
                    'postal_code' => $address->postal_code,
                    'full_address' => $address->full_address,
                    'delivery_notes' => $address->delivery_notes,
                    'shipping_provider' => $tmpl['courier'],
                    'shipping_service' => $tmpl['service'],
                    'shipping_service_code' => strtolower($tmpl['service']),
                    'shipping_fee' => $tmpl['shipping_fee'],
                    'subtotal' => $subtotal,
                    'discount_amount' => 0,
                    'total_amount' => $subtotal + $tmpl['shipping_fee'],
                    'payment_status' => $tmpl['payment_status'],
                    'order_status' => $tmpl['order_status'],
                    'placed_at' => $placedAt,
                    'paid_at' => $paidAt,
                    'cancelled_at' => $cancelledAt,
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);

                // Order items
                foreach ($itemsData as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'variant_id' => $item['variant']->id,
                        'product_name' => $item['variant']->product->name,
                        'size' => $item['variant']->size,
                        'color' => $item['variant']->color,
                        'sku_snapshot' => $item['variant']->sku,
                        'unit_price' => $item['variant']->product->price,
                        'quantity' => $item['qty'],
                        'subtotal' => $item['line_total'],
                        'created_at' => $placedAt,
                    ]);
                }

                // Payment record
                $paymentRef = 'PAY-' . strtoupper(Str::random(12));
                Payment::create([
                    'order_id' => $order->id,
                    'provider' => 'midtrans',
                    'payment_method' => $tmpl['payment_method'],
                    'payment_channel' => $tmpl['payment_channel'],
                    'payment_reference' => $paymentRef,
                    'provider_transaction_id' => (string) Str::uuid(),
                    'amount' => $order->total_amount,
                    'status' => $tmpl['payment_status'],
                    'expires_at' => $placedAt->copy()->addDay(),
                    'paid_at' => $paidAt,
                    'va_number' => $tmpl['payment_method'] === 'virtual_account' ? '8808' . rand(10000000, 99999999) : null,
                    'created_at' => $placedAt,
                    'updated_at' => $placedAt,
                ]);

                // Shipment record jika shipped / delivered
                if (in_array($tmpl['order_status'], ['shipped', 'delivered'])) {
                    $shippedAt = $paidAt ? $paidAt->copy()->addHours(6) : $placedAt->copy()->addHours(12);
                    $deliveredAt = ($tmpl['order_status'] === 'delivered') ? $shippedAt->copy()->addDays(2) : null;
                    $courier = $tmpl['courier'];
                    $destCity = $address->city;

                    $history = [
                        [
                            'location' => 'StyleMuse Atelier — Jakarta Selatan',
                            'description' => "Paket telah diserahkan kepada kurir {$courier} dari gudang StyleMuse Jakarta Selatan.",
                            'timestamp' => $shippedAt->toIso8601String(),
                        ],
                        [
                            'location' => "Sorting Center {$courier} Jakarta (DC Cakung)",
                            'description' => "Paket telah tiba di pusat sortir Jakarta dan diproses menuju {$destCity}.",
                            'timestamp' => $shippedAt->copy()->addHours(5)->toIso8601String(),
                        ],
                    ];

                    $currentLocation = "Sorting Center {$courier} Jakarta (DC Cakung)";

                    if ($tmpl['order_status'] === 'delivered') {
                        $history[] = [
                            'location' => "Cabang {$address->district}, {$destCity}",
                            'description' => "Kurir {$courier} sedang mengantar paket ke alamat tujuan.",
                            'timestamp' => $shippedAt->copy()->addDay()->toIso8601String(),
                        ];
                        $history[] = [
                            'location' => "{$address->district}, {$destCity}",
                            'description' => "Paket telah diterima oleh {$address->recipient_name}.",
                            'timestamp' => $deliveredAt->toIso8601String(),
                        ];
                        $currentLocation = "{$address->district}, {$destCity}";
                    }

                    Shipment::create([
                        'order_id' => $order->id,
                        'courier' => $tmpl['courier'],
                        'service' => $tmpl['service'],
                        'service_code' => strtolower($tmpl['service']),
                        'shipping_provider_reference' => 'SHIP-' . strtoupper(Str::random(10)),
                        'tracking_number' => $tmpl['tracking_number'] ?? 'TRK-' . rand(10000000, 99999999),
                        'shipping_cost' => $tmpl['shipping_fee'],
                        'status' => $tmpl['order_status'] === 'delivered' ? 'delivered' : 'in_transit',
                        'current_location' => $currentLocation,
                        'tracking_history' => $history,
                        'shipped_at' => $shippedAt,
                        'estimated_delivery_at' => $shippedAt->copy()->addDays(3),
                        'delivered_at' => $deliveredAt,
                        'created_at' => $shippedAt,
                        'updated_at' => $shippedAt,
                    ]);
                }
            }
        });
    }
}
