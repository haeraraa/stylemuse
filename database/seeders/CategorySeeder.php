<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Atasan Wanita',
            'Bawahan & Rok',
            'Dress & Gaun',
            'Outerwear & Jaket',
            'Pakaian Pria',
            'Aksesoris & Perhiasan',
            'Sepatu & Sandal',
            'Tas & Dompet',
            'Hijab & Modest Wear',
        ];

        foreach ($categories as $catName) {
            Category::firstOrCreate(
                ['slug' => Str::slug($catName)],
                [
                    'name' => $catName,
                    'slug' => Str::slug($catName),
                ]
            );
        }
    }
}
