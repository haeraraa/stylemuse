<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Console\Command;

class SyncShipmentTracking extends Command
{
    protected $signature = 'shipments:sync';

    protected $description = 'Sinkronkan tracking semua pesanan berstatus Shipped dari RajaOngkir (otomatis menandai Delivered)';

    public function handle(ShippingService $shippingService): int
    {
        $orders = Order::with('shipment')
            ->where('order_status', 'shipped')
            ->whereHas('shipment', fn ($q) => $q->whereNotNull('tracking_number'))
            ->get();

        $synced = 0;

        foreach ($orders as $order) {
            // Dummy resi can't be tracked by couriers; they are handled by shipments:simulate instead.
            if ($shippingService->isDummyTracking($order->shipment->tracking_number)) {
                continue;
            }

            $result = $shippingService->syncTrackingFromCourier($order);
            $this->line(($result['success'] ? '[ok]   ' : '[skip] ') . "{$order->order_number}: {$result['message']}");
            $synced += $result['success'] ? 1 : 0;
        }

        $this->info("Selesai. {$synced}/{$orders->count()} pesanan tersinkron.");

        return self::SUCCESS;
    }
}
