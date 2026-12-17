<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class BootstrapDemo extends Command
{
    protected $signature = 'stylemuse:bootstrap';

    protected $description = 'Isi data demo sekali saja (jika belum ada admin) dan lengkapi gambar produk. Aman dijalankan berulang.';

    public function handle(): int
    {
        if (!config('stylemuse.auto_seed')) {
            $this->line('AUTO_SEED nonaktif, dilewati.');
            return self::SUCCESS;
        }

        if (!User::where('role', 'admin')->exists()) {
            $this->info('Database masih kosong, menjalankan seeder...');
            $this->call('db:seed', ['--force' => true]);
        }

        $this->call('products:attach-images');

        return self::SUCCESS;
    }
}
