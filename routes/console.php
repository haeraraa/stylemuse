<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-update tracking & mark parcels delivered (needs `php artisan schedule:work` locally or a cron on the server)
Schedule::command('shipments:sync')->everyThirtyMinutes();

// Demo/sandbox: tracking dummy bergerak sendiri; pesanan lama otomatis dianggap diterima
Schedule::command('shipments:simulate')->everyMinute();
Schedule::command('orders:auto-complete')->hourly();
