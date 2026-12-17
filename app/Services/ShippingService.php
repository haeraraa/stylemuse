<?php

namespace App\Services;

use App\Models\Address;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Shipment;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class ShippingService
{
    public function __construct(protected RajaOngkirService $rajaOngkir)
    {
    }

    /**
     * Total parcel weight (grams) for a cart. Products have no weight column yet,
     * so each item uses the configured default weight.
     */
    public function cartWeightGrams(Cart $cart): int
    {
        $perItem = max(1, (int) config('services.rajaongkir.default_item_weight', 500));
        $quantity = (int) $cart->items->sum('quantity');

        return max($perItem, $quantity * $perItem);
    }

    public function usesRajaOngkir(): bool
    {
        return $this->rajaOngkir->isConfigured();
    }

    /**
     * Live RajaOngkir tariffs for an address, falling back to the static table
     * when the API is not configured, down, or does not recognise the address.
     *
     * @return array{source: string, options: array, message: ?string}
     */
    public function quoteForAddress(Address $address, int $weightGrams): array
    {
        $message = null;

        if ($this->rajaOngkir->isConfigured()) {
            $destinationId = $this->rajaOngkir->resolveDestinationId($address);

            if ($destinationId) {
                $options = $this->rajaOngkir->calculateCost($this->rajaOngkir->originId(), $destinationId, $weightGrams);

                if (!empty($options)) {
                    return ['source' => 'rajaongkir', 'options' => $options, 'message' => null];
                }

                $message = 'Tarif RajaOngkir sedang tidak tersedia, memakai tarif standar.';
            } else {
                $message = 'Alamat belum dikenali RajaOngkir (periksa kecamatan, kota & kode pos), memakai tarif standar.';
            }
        }

        return ['source' => 'static', 'options' => $this->getOptions(), 'message' => $message];
    }

    /**
     * Server-side lookup of the option a customer picked, so the fee can never be tampered with client-side.
     */
    public function resolveOption(Address $address, ?string $code, int $weightGrams): ?array
    {
        $quote = $this->quoteForAddress($address, $weightGrams);

        foreach ($quote['options'] as $option) {
            if ($option['code'] === $code) {
                return $option;
            }
        }

        // Static table keeps its legacy "fall back to the first option" behaviour.
        return $quote['source'] === 'static' ? $this->findOption($code) : null;
    }

    /**
     * True for tracking numbers produced by generateTrackingNumber() (not real courier waybills).
     */
    public function isDummyTracking(?string $trackingNumber): bool
    {
        return (bool) preg_match('/^(JNE|JT|SC|ANT)\d{6}[A-Z0-9]{6}$/', (string) $trackingNumber);
    }

    /**
     * Mark an order as delivered and append a final entry to the tracking log.
     * Shared by customer confirmation and the auto-complete job.
     */
    public function markDelivered(Order $order, string $description): Shipment
    {
        $shipment = $order->shipment ?? $this->initializeShipmentForOrder($order);
        $milestones = $this->getRouteMilestones($order);
        $location = end($milestones)['location'];

        $history = $shipment->tracking_history ?? [];
        $history[] = [
            'location' => $location,
            'description' => $description,
            'timestamp' => now()->toIso8601String(),
        ];

        $shipment->update([
            'status' => 'delivered',
            'current_location' => $location,
            'tracking_history' => $history,
            'delivered_at' => $shipment->delivered_at ?? now(),
        ]);

        if ($order->order_status !== 'delivered') {
            $order->update(['order_status' => 'delivered']);
        }

        return $shipment->fresh();
    }

    /**
     * Demo automation: move a dummy shipment to its next milestone once $intervalMinutes have
     * passed since the last update. Real waybills are never touched. Returns true if it moved.
     */
    public function progressDummyIfDue(Order $order, int $intervalMinutes): bool
    {
        $shipment = $order->shipment;

        if (!$shipment || !$this->isDummyTracking($shipment->tracking_number)) {
            return false;
        }

        $history = $shipment->tracking_history ?? [];
        $lastStamp = !empty($history) ? (end($history)['timestamp'] ?? null) : null;
        $lastAt = $lastStamp ? Carbon::parse($lastStamp) : ($shipment->shipped_at ?? $shipment->created_at);

        if ($lastAt->copy()->addMinutes($intervalMinutes)->isFuture()) {
            return false;
        }

        $this->advanceDummyLocation($order);

        return true;
    }

    /**
     * Pull the real tracking history for a shipment's waybill from RajaOngkir and store it.
     *
     * @return array{success: bool, message: string}
     */
    public function syncTrackingFromCourier(Order $order): array
    {
        $shipment = $order->shipment;

        if (!$shipment || !$shipment->tracking_number) {
            return ['success' => false, 'message' => 'Belum ada nomor resi untuk disinkronkan.'];
        }

        if (!$this->rajaOngkir->hasApiKey()) {
            return ['success' => false, 'message' => 'RAJAONGKIR_API_KEY belum diisi di .env.'];
        }

        $courierCode = RajaOngkirService::courierCodeFromName($shipment->courier);
        $data = $this->rajaOngkir->trackWaybill($shipment->tracking_number, $courierCode, $order->phone);

        if (!$data) {
            return ['success' => false, 'message' => 'Resi belum ditemukan di sistem kurir (resi dummy/otomatis tidak bisa dilacak, gunakan nomor resi asli).'];
        }

        $history = collect($data['manifest'] ?? [])->map(function ($m) {
            $stamp = trim(($m['manifest_date'] ?? '') . ' ' . ($m['manifest_time'] ?? ''));

            try {
                $time = Carbon::parse($stamp, 'Asia/Jakarta')->toIso8601String();
            } catch (\Throwable) {
                $time = now()->toIso8601String();
            }

            return [
                'location' => ($m['city_name'] ?? '') ?: 'Kurir',
                'description' => ($m['manifest_description'] ?? '') ?: '-',
                'timestamp' => $time,
            ];
        })->sortBy('timestamp')->values()->all();

        if (empty($history)) {
            return ['success' => false, 'message' => 'Kurir belum memiliki riwayat pelacakan untuk resi ini.'];
        }

        $delivered = (bool) ($data['delivered'] ?? false);
        $last = end($history);

        $shipment->update([
            'tracking_history' => $history,
            'current_location' => $last['location'],
            'status' => $delivered ? 'delivered' : 'in_transit',
            'delivered_at' => $delivered ? ($shipment->delivered_at ?? now()) : $shipment->delivered_at,
        ]);

        if ($delivered && $order->order_status !== 'delivered') {
            $order->update(['order_status' => 'delivered']);
        }

        return [
            'success' => true,
            'message' => $delivered
                ? 'Paket sudah diterima. Status pesanan diperbarui menjadi Delivered.'
                : "Tracking disinkronkan dari kurir. Lokasi terkini: {$last['location']}.",
        ];
    }

    /**
     * Available expedition options for checkout.
     */
    public function getOptions(): array
    {
        return [
            [
                'code' => 'jne_reg',
                'courier' => 'JNE',
                'service' => 'REG (Reguler)',
                'service_code' => 'reg',
                'eta' => '2–3 hari kerja',
                'eta_days' => 3,
                'fee' => 15000,
                'badge' => 'Populer',
            ],
            [
                'code' => 'jne_yes',
                'courier' => 'JNE',
                'service' => 'YES (Yakin Esok Sampai)',
                'service_code' => 'yes',
                'eta' => '1 hari kerja',
                'eta_days' => 1,
                'fee' => 28000,
                'badge' => 'Express',
            ],
            [
                'code' => 'jnt_ez',
                'courier' => 'J&T Express',
                'service' => 'EZ (Reguler)',
                'service_code' => 'ez',
                'eta' => '2–3 hari kerja',
                'eta_days' => 3,
                'fee' => 14000,
                'badge' => 'Hemat',
            ],
            [
                'code' => 'jnt_super',
                'courier' => 'J&T Express',
                'service' => 'J&T Super',
                'service_code' => 'super',
                'eta' => '1–2 hari kerja',
                'eta_days' => 2,
                'fee' => 24000,
                'badge' => 'Cepat',
            ],
            [
                'code' => 'sicepat_siuntung',
                'courier' => 'SiCepat',
                'service' => 'SIUNTUNG',
                'service_code' => 'siuntung',
                'eta' => '2–3 hari kerja',
                'eta_days' => 3,
                'fee' => 12000,
                'badge' => 'Termurah',
            ],
            [
                'code' => 'sicepat_best',
                'courier' => 'SiCepat',
                'service' => 'BEST (Besok Sampai Tujuan)',
                'service_code' => 'best',
                'eta' => '1 hari kerja',
                'eta_days' => 1,
                'fee' => 22000,
                'badge' => 'Express',
            ],
            [
                'code' => 'anteraja_reg',
                'courier' => 'AnterAja',
                'service' => 'Reguler',
                'service_code' => 'reg',
                'eta' => '2–4 hari kerja',
                'eta_days' => 4,
                'fee' => 10000,
                'badge' => 'Ekonomis',
            ],
        ];
    }

    /**
     * Find an expedition option by code, falling back to JNE REG.
     */
    public function findOption(?string $code): array
    {
        foreach ($this->getOptions() as $option) {
            if ($option['code'] === $code) {
                return $option;
            }
        }

        return $this->getOptions()[0];
    }

    /**
     * Generate realistic courier-prefixed tracking number.
     */
    public function generateTrackingNumber(string $courier): string
    {
        $prefix = match (true) {
            str_contains(strtoupper($courier), 'J&T') => 'JT',
            str_contains(strtoupper($courier), 'SICEPAT') => 'SC',
            str_contains(strtoupper($courier), 'ANTERAJA') => 'ANT',
            default => 'JNE',
        };

        return $prefix . now()->format('ymd') . strtoupper(Str::random(6));
    }

    /**
     * Build ordered dummy route checkpoints tailored to the order's destination.
     */
    public function getRouteMilestones(Order $order): array
    {
        $courier = $order->shipping_provider ?: ($order->shipment?->courier ?? 'JNE');
        $destCity = $order->city ?: 'Jakarta';
        $destDistrict = $order->district ?: 'Pusat';

        $isJabodetabek = str_contains(strtolower($order->province ?? ''), 'jakarta')
            || str_contains(strtolower($destCity), 'jakarta')
            || str_contains(strtolower($destCity), 'bogor')
            || str_contains(strtolower($destCity), 'depok')
            || str_contains(strtolower($destCity), 'tangerang')
            || str_contains(strtolower($destCity), 'bekasi');

        $transitHub = $isJabodetabek
            ? "Gateway Sortir {$courier} Jakarta Pusat"
            : "Transit Hub {$courier} {$destCity}";

        return [
            [
                'stage' => 'picked_up',
                'location' => 'StyleMuse Atelier — Jakarta Selatan',
                'description' => "Paket telah diserahkan kepada kurir {$courier} dari gudang StyleMuse Jakarta Selatan.",
            ],
            [
                'stage' => 'sorting_jakarta',
                'location' => "Sorting Center {$courier} Jakarta (DC Cakung)",
                'description' => "Paket telah tiba di pusat sortir Jakarta dan sedang diproses menuju rute pengiriman.",
            ],
            [
                'stage' => 'transit_destination',
                'location' => $transitHub,
                'description' => "Paket telah tiba di {$transitHub} untuk penyortiran cabang.",
            ],
            [
                'stage' => 'out_for_delivery',
                'location' => "Cabang {$destDistrict}, {$destCity}",
                'description' => "Kurir {$courier} sedang dalam perjalanan mengantar paket ke alamat penerima di {$destDistrict}, {$destCity}.",
            ],
            [
                'stage' => 'delivered',
                'location' => "{$destDistrict}, {$destCity}",
                'description' => "Paket telah diterima oleh {$order->recipient_name} di alamat tujuan.",
            ],
        ];
    }

    /**
     * Initialize shipment record with dummy location when order is shipped.
     */
    public function initializeShipmentForOrder(Order $order, ?string $trackingNumber = null, ?string $customLocation = null): Shipment
    {
        $courier = $order->shipping_provider ?: 'JNE';
        $service = $order->shipping_service ?: 'REG (Reguler)';
        $serviceCode = $order->shipping_service_code ?: 'reg';
        $tracking = $trackingNumber ?: ($order->shipment?->tracking_number ?: $this->generateTrackingNumber($courier));

        $milestones = $this->getRouteMilestones($order);
        $shippedAt = $order->shipment?->shipped_at ?? now();

        $initialLocation = $customLocation ?: $milestones[1]['location'];
        $history = $order->shipment?->tracking_history ?? [];

        if (empty($history)) {
            $history = [
                [
                    'location' => $milestones[0]['location'],
                    'description' => $milestones[0]['description'],
                    'timestamp' => $shippedAt->copy()->subHours(2)->toIso8601String(),
                ],
                [
                    'location' => $initialLocation,
                    'description' => $customLocation
                        ? "Paket terpantau berada di {$customLocation}."
                        : $milestones[1]['description'],
                    'timestamp' => $shippedAt->toIso8601String(),
                ],
            ];
        } elseif ($customLocation && $customLocation !== ($order->shipment?->current_location)) {
            $history[] = [
                'location' => $customLocation,
                'description' => "Update lokasi pengiriman: {$customLocation}.",
                'timestamp' => now()->toIso8601String(),
            ];
        }

        return $order->shipment()->updateOrCreate(
            ['order_id' => $order->id],
            [
                'courier' => $courier,
                'service' => $service,
                'service_code' => $serviceCode,
                'shipping_provider_reference' => $order->shipment?->shipping_provider_reference ?? ('SHIP-' . strtoupper(Str::random(10))),
                'tracking_number' => $tracking,
                'shipping_cost' => $order->shipping_fee,
                'status' => 'in_transit',
                'current_location' => $initialLocation,
                'tracking_history' => $history,
                'shipped_at' => $shippedAt,
                'estimated_delivery_at' => $order->shipment?->estimated_delivery_at ?? $shippedAt->copy()->addDays(2),
            ]
        );
    }

    /**
     * Advance dummy shipment location to the next route milestone (or set custom location).
     */
    public function advanceDummyLocation(Order $order, ?string $customLocation = null): Shipment
    {
        $shipment = $order->shipment ?? $this->initializeShipmentForOrder($order);
        $milestones = $this->getRouteMilestones($order);
        $history = $shipment->tracking_history ?? [];

        if ($customLocation) {
            $history[] = [
                'location' => $customLocation,
                'description' => "Paket terpantau tiba di {$customLocation}.",
                'timestamp' => now()->toIso8601String(),
            ];

            $shipment->update([
                'current_location' => $customLocation,
                'tracking_history' => $history,
            ]);

            return $shipment->fresh();
        }

        // Find current index among milestone locations
        $currentIndex = 0;
        foreach ($milestones as $idx => $m) {
            if ($shipment->current_location === $m['location']) {
                $currentIndex = $idx;
            }
        }

        $nextIndex = min($currentIndex + 1, count($milestones) - 1);
        $nextMilestone = $milestones[$nextIndex];

        $history[] = [
            'location' => $nextMilestone['location'],
            'description' => $nextMilestone['description'],
            'timestamp' => now()->toIso8601String(),
        ];

        $isDelivered = ($nextIndex === count($milestones) - 1);

        $shipment->update([
            'current_location' => $nextMilestone['location'],
            'tracking_history' => $history,
            'status' => $isDelivered ? 'delivered' : 'in_transit',
            'delivered_at' => $isDelivered ? now() : $shipment->delivered_at,
        ]);

        if ($isDelivered && $order->order_status !== 'delivered') {
            $order->update(['order_status' => 'delivered']);
        }

        return $shipment->fresh();
    }

    /**
     * Return full chronological tracking log and active location for display.
     */
    public function getTrackingDetails(Order $order): array
    {
        $shipment = $order->shipment;
        $milestones = $this->getRouteMilestones($order);

        if (!$shipment && !in_array($order->order_status, ['shipped', 'delivered'])) {
            return [
                'current_location' => null,
                'logs' => [],
                'milestones' => $milestones,
            ];
        }

        $logs = $shipment?->tracking_history ?? [];

        // If shipped/delivered from earlier seeder without tracking_history, generate realistic dummy checkpoints
        if (empty($logs)) {
            $baseTime = $shipment?->shipped_at ?? $order->paid_at ?? $order->created_at;
            $logs = [
                [
                    'location' => $milestones[0]['location'],
                    'description' => $milestones[0]['description'],
                    'timestamp' => $baseTime->copy()->toIso8601String(),
                ],
                [
                    'location' => $milestones[1]['location'],
                    'description' => $milestones[1]['description'],
                    'timestamp' => $baseTime->copy()->addHours(4)->toIso8601String(),
                ],
            ];

            if ($order->order_status === 'delivered') {
                $logs[] = [
                    'location' => $milestones[2]['location'],
                    'description' => $milestones[2]['description'],
                    'timestamp' => $baseTime->copy()->addHours(14)->toIso8601String(),
                ];
                $logs[] = [
                    'location' => $milestones[3]['location'],
                    'description' => $milestones[3]['description'],
                    'timestamp' => $baseTime->copy()->addDay()->toIso8601String(),
                ];
                $logs[] = [
                    'location' => $milestones[4]['location'],
                    'description' => $milestones[4]['description'],
                    'timestamp' => ($shipment?->delivered_at ?? $baseTime->copy()->addDays(2))->toIso8601String(),
                ];
            }
        }

        $currentLocation = $shipment?->current_location
            ?? (!empty($logs) ? end($logs)['location'] : $milestones[1]['location']);

        // Sort logs newest first for display
        $sortedLogs = array_reverse($logs);

        return [
            'current_location' => $currentLocation,
            'logs' => $sortedLogs,
            'milestones' => $milestones,
        ];
    }
}
