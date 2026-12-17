<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Services\ShippingService;
use Illuminate\Console\Command;

class AutoCompleteOrders extends Command
{
    protected $signature = 'orders:auto-complete';

    protected $description = 'Tandai pesanan Shipped sebagai Delivered otomatis jika pembeli tidak mengonfirmasi dalam batas hari';

    public function handle(ShippingService $shippingService): int
    {
        $days = max(1, (int) config('shipping.auto_complete_days', 3));

        $orders = Order::with('shipment')
            ->where('order_status', 'shipped')
            ->whereHas('shipment', fn ($q) => $q->where('shipped_at', '<=', now()->subDays($days)))
            ->get();

        foreach ($orders as $order) {
            $shippingService->markDelivered(
                $order,
                "Pesanan otomatis dianggap diterima oleh sistem ({$days} hari sejak dikirim tanpa laporan kendala)."
            );
            $this->line("{$order->order_number}: delivered (auto-complete)");
        }

        $this->info("{$orders->count()} pesanan diselesaikan otomatis.");

        return self::SUCCESS;
    }
}
