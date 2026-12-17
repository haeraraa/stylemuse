<?php

namespace App\Console\Commands;

use App\Services\RajaOngkirService;
use Illuminate\Console\Command;

class RajaOngkirSearch extends Command
{
    protected $signature = 'rajaongkir:search {keyword : Kecamatan / kota / kode pos, mis. "kebayoran baru"}';

    protected $description = 'Cari destination ID RajaOngkir (untuk RAJAONGKIR_ORIGIN_ID di .env)';

    public function handle(RajaOngkirService $rajaOngkir): int
    {
        if (!$rajaOngkir->hasApiKey()) {
            $this->error('RAJAONGKIR_API_KEY belum diisi di .env');
            return self::FAILURE;
        }

        $rows = $rajaOngkir->searchDestination((string) $this->argument('keyword'), 15);

        if (empty($rows)) {
            $this->warn('Tidak ada hasil. Coba kata kunci lain.');
            return self::FAILURE;
        }

        $this->table(
            ['ID', 'Kelurahan', 'Kecamatan', 'Kota/Kab', 'Provinsi', 'Kode Pos'],
            collect($rows)->map(fn ($r) => [
                $r['id'] ?? '-',
                $r['subdistrict_name'] ?? '-',
                $r['district_name'] ?? '-',
                $r['city_name'] ?? '-',
                $r['province_name'] ?? '-',
                $r['zip_code'] ?? '-',
            ])->all()
        );

        $this->info('Salin ID yang sesuai ke RAJAONGKIR_ORIGIN_ID di .env');

        return self::SUCCESS;
    }
}
