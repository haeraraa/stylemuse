<?php

return [

    /*
    | Pesanan berstatus "shipped" otomatis dianggap diterima setelah N hari sejak dikirim
    | (pembeli tidak perlu menekan tombol "Pesanan Diterima").
    */
    'auto_complete_days' => (int) env('ORDER_AUTO_COMPLETE_DAYS', 3),

    /*
    | Simulasi pergerakan paket untuk demo/sandbox: tracking dummy maju satu tahap setiap N menit.
    | Selalu nonaktif jika MIDTRANS_IS_PRODUCTION=true. Resi asli tidak pernah disimulasikan.
    */
    'simulation_enabled' => filter_var(env('SHIPMENT_SIMULATION', true), FILTER_VALIDATE_BOOLEAN),
    'simulation_interval_minutes' => (int) env('SHIPMENT_SIMULATION_MINUTES', 2),

];
