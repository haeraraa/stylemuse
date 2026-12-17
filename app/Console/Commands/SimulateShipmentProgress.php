<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Console\Command;

class SimulateShipmentProgress extends Command
{
    protected $signature = 'shipments:simulate';

    protected $description = 'Demo/sandbox: majukan tracking dummy otomatis (resi asli tidak disentuh)';

    public function handle(ShippingService $shippingService): int
    {
        if (!config('shipping.simulation_enabled') || config('services.midtrans.is_production')) {
            $this->line('Simulasi pengiriman nonaktif.');
            return self::SUCCESS;
        }

        $interval = max(1, (int) config('shipping.simulation_interval_minutes', 2));
        $moved = 0;

        Order::with('shipment')
            ->where('order_status', 'shipped')
            ->get()
            ->each(function (Order $order) use ($shippingService, $interval, &$moved) {
                if ($shippingService->progressDummyIfDue($order, $interval)) {
                    $moved++;
                    $this->line("{$order->order_number}: " . ($order->shipment->fresh()->current_location ?? '-'));
                }
            });

        $this->info("{$moved} pesanan dimajukan.");

        return self::SUCCESS;
    }
}
