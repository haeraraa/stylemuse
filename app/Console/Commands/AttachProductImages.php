<?php

namespace App\Console\Commands;

use App\Models\Product;
use App\Support\ProductImageMatcher;
use Illuminate\Console\Command;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AttachProductImages extends Command
{
    protected $signature = 'products:attach-images
                            {--source=images : Folder (relatif ke root proyek) berisi foto produk}
                            {--force : Timpa gambar produk yang sudah terisi}';

    protected $description = 'Pasang foto dari folder images/ ke produk (dicocokkan lewat nama) dan unggah ke disk gambar produk';

    public function handle(): int
    {
        $dir = base_path($this->option('source'));

        if (!is_dir($dir)) {
            $this->warn("Folder {$dir} tidak ditemukan, dilewati.");
            return self::SUCCESS;
        }

        $files = array_values(array_filter(scandir($dir), fn ($f) => preg_match('/\.(jpe?g|png|webp)$/i', $f)));
        $disk = Storage::disk(config('filesystems.product_disk', 'public'));
        $attached = 0;

        foreach (Product::orderBy('name')->get() as $product) {
            if ($product->image && !$this->option('force')) {
                continue;
            }

            $match = ProductImageMatcher::bestMatch($product->name, $files);

            if (!$match) {
                $this->warn("Tidak ada foto yang cocok: {$product->name}");
                continue;
            }

            $ext = strtolower(pathinfo($match, PATHINFO_EXTENSION));
            $path = $disk->putFileAs('products', new File($dir . DIRECTORY_SEPARATOR . $match), Str::slug($product->name) . '.' . $ext);

            $product->update(['image' => $path]);
            $attached++;
            $this->line("{$product->name} <= {$match}");
        }

        $this->info("{$attached} gambar produk dipasang.");

        return self::SUCCESS;
    }
}
