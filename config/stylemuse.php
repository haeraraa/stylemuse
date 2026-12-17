<?php

return [

    /*
    | Saat true, entrypoint container menjalankan `stylemuse:bootstrap` setiap start:
    | mengisi data demo SEKALI (hanya jika belum ada admin) dan memasang gambar produk yang masih kosong.
    */
    'auto_seed' => filter_var(env('AUTO_SEED', false), FILTER_VALIDATE_BOOLEAN),

    // Password akun seeder. Untuk URL publik, set ADMIN_SEED_PASSWORD yang kuat di environment.
    'admin_seed_password' => env('ADMIN_SEED_PASSWORD', 'password'),
    'demo_seed_password' => env('DEMO_SEED_PASSWORD', 'password'),

];
