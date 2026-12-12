<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ProductTag;
use App\Models\InventoryMovement;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::all()->keyBy('slug');

        $productsData = [
            // Atasan Wanita
            [
                'cat' => 'atasan-wanita',
                'name' => 'Blouse Satin Silk Silkora',
                'description' => 'Blouse lengan panjang berbahan premium silk yang lembut, jatuh, dan memberikan kesan elegan untuk outfit kantor maupun pesta.',
                'price' => 189000,
                'cost_price' => 110000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'S', 'color' => 'Champagne', 'stock' => 15, 'min_stock' => 3, 'sku' => 'ATS-BLS-S-CHP'],
                    ['size' => 'M', 'color' => 'Champagne', 'stock' => 20, 'min_stock' => 5, 'sku' => 'ATS-BLS-M-CHP'],
                    ['size' => 'L', 'color' => 'Champagne', 'stock' => 12, 'min_stock' => 3, 'sku' => 'ATS-BLS-L-CHP'],
                    ['size' => 'S', 'color' => 'Navy', 'stock' => 10, 'min_stock' => 2, 'sku' => 'ATS-BLS-S-NVY'],
                    ['size' => 'M', 'color' => 'Navy', 'stock' => 18, 'min_stock' => 4, 'sku' => 'ATS-BLS-M-NVY'],
                ],
                'tags' => [
                    'body_shape' => ['hourglass', 'pear', 'rectangle'],
                    'skin_tone' => ['fair', 'light', 'medium'],
                    'undertone' => ['warm', 'neutral'],
                    'preferred_styles' => ['formal', 'feminine', 'minimalist'],
                    'favorite_colors' => ['cream', 'navy', 'beige'],
                ]
            ],
            [
                'cat' => 'atasan-wanita',
                'name' => 'Kemeja Linen Oversized Casual',
                'description' => 'Kemeja berpotongan santai dengan bahan katun linen alami yang adem, nyaman dipakai seharian untuk gaya kasual chic.',
                'price' => 145000,
                'cost_price' => 85000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'One Size', 'color' => 'Putih Bersih', 'stock' => 30, 'min_stock' => 5, 'sku' => 'ATS-LIN-OS-WHT'],
                    ['size' => 'One Size', 'color' => 'Sage Green', 'stock' => 25, 'min_stock' => 5, 'sku' => 'ATS-LIN-OS-SGE'],
                    ['size' => 'One Size', 'color' => 'Terracotta', 'stock' => 14, 'min_stock' => 3, 'sku' => 'ATS-LIN-OS-TRC'],
                ],
                'tags' => [
                    'body_shape' => ['apple', 'inverted_triangle', 'rectangle'],
                    'skin_tone' => ['medium', 'tan', 'light'],
                    'undertone' => ['warm', 'cool', 'neutral'],
                    'preferred_styles' => ['casual', 'minimalist', 'streetwear'],
                    'favorite_colors' => ['white', 'green', 'orange'],
                ]
            ],
            // Bawahan & Rok
            [
                'cat' => 'bawahan-rok',
                'name' => 'Celana Kulot Highwaist Flowy',
                'description' => 'Celana kulot dengan potongan pinggang tinggi (highwaist) yang memberikan siluet kaki lebih jenjang dan ramping.',
                'price' => 175000,
                'cost_price' => 95000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'S', 'color' => 'Hitam', 'stock' => 25, 'min_stock' => 5, 'sku' => 'BWH-KLT-S-BLK'],
                    ['size' => 'M', 'color' => 'Hitam', 'stock' => 35, 'min_stock' => 5, 'sku' => 'BWH-KLT-M-BLK'],
                    ['size' => 'L', 'color' => 'Hitam', 'stock' => 20, 'min_stock' => 5, 'sku' => 'BWH-KLT-L-BLK'],
                    ['size' => 'M', 'color' => 'Mocca', 'stock' => 18, 'min_stock' => 4, 'sku' => 'BWH-KLT-M-MCA'],
                ],
                'tags' => [
                    'body_shape' => ['pear', 'hourglass', 'rectangle'],
                    'torso' => ['short', 'average'],
                    'preferred_styles' => ['formal', 'casual', 'minimalist'],
                    'favorite_colors' => ['black', 'brown', 'cream'],
                ]
            ],
            [
                'cat' => 'bawahan-rok',
                'name' => 'Rok Plisket Pleated A-Line Midi',
                'description' => 'Rok lipit bertekstur anggun dengan karet elastis di pinggang, cocok dipadukan dengan kemeja atau sweater.',
                'price' => 139000,
                'cost_price' => 75000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Dusty Pink', 'stock' => 20, 'min_stock' => 4, 'sku' => 'BWH-PLK-AS-PNK'],
                    ['size' => 'All Size', 'color' => 'Charcoal Grey', 'stock' => 15, 'min_stock' => 3, 'sku' => 'BWH-PLK-AS-GRY'],
                ],
                'tags' => [
                    'body_shape' => ['apple', 'inverted_triangle', 'hourglass'],
                    'preferred_styles' => ['feminine', 'vintage'],
                    'favorite_colors' => ['pink', 'grey'],
                ]
            ],
            // Dress & Gaun
            [
                'cat' => 'dress-gaun',
                'name' => 'Floral Wrap Midi Dress Bellina',
                'description' => 'Dress model wrap dengan motif floral feminin dan aksen pita samping yang menonjolkan garis pinggang secara proporsional.',
                'price' => 249000,
                'cost_price' => 140000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'S', 'color' => 'Floral Navy', 'stock' => 10, 'min_stock' => 2, 'sku' => 'DRS-WRP-S-NVY'],
                    ['size' => 'M', 'color' => 'Floral Navy', 'stock' => 15, 'min_stock' => 3, 'sku' => 'DRS-WRP-M-NVY'],
                    ['size' => 'L', 'color' => 'Floral Navy', 'stock' => 8, 'min_stock' => 2, 'sku' => 'DRS-WRP-L-NVY'],
                    ['size' => 'M', 'color' => 'Floral Cream', 'stock' => 12, 'min_stock' => 3, 'sku' => 'DRS-WRP-M-CRM'],
                ],
                'tags' => [
                    'body_shape' => ['hourglass', 'pear', 'apple', 'rectangle'],
                    'skin_tone' => ['fair', 'light', 'medium', 'tan'],
                    'undertone' => ['warm', 'cool', 'neutral'],
                    'preferred_styles' => ['feminine', 'vintage', 'bohemian'],
                    'favorite_colors' => ['navy', 'cream', 'pink'],
                ]
            ],
            [
                'cat' => 'dress-gaun',
                'name' => 'Dress Katun Tiered Ruffle Soraya',
                'description' => 'Gaun terusan santai dengan detail susun bergelombang, bahan katun adem dan tidak menerawang.',
                'price' => 199000,
                'cost_price' => 115000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'M', 'color' => 'Olive Green', 'stock' => 14, 'min_stock' => 3, 'sku' => 'DRS-TRD-M-OLV'],
                    ['size' => 'L', 'color' => 'Olive Green', 'stock' => 10, 'min_stock' => 2, 'sku' => 'DRS-TRD-L-OLV'],
                    ['size' => 'M', 'color' => 'Terracotta', 'stock' => 16, 'min_stock' => 3, 'sku' => 'DRS-TRD-M-TRC'],
                ],
                'tags' => [
                    'body_shape' => ['rectangle', 'apple'],
                    'skin_tone' => ['medium', 'tan', 'brown'],
                    'undertone' => ['warm'],
                    'preferred_styles' => ['bohemian', 'casual'],
                    'favorite_colors' => ['green', 'orange', 'brown'],
                ]
            ],
            // Outerwear & Jaket
            [
                'cat' => 'outerwear-jaket',
                'name' => 'Blazer Formal Slimfit Modern',
                'description' => 'Blazer dengan potongan terstruktur yang memberikan siluet profesional untuk rapat kerja maupun acara formal resmi.',
                'price' => 289000,
                'cost_price' => 165000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'S', 'color' => 'Hitam Pekat', 'stock' => 12, 'min_stock' => 3, 'sku' => 'OTR-BLZ-S-BLK'],
                    ['size' => 'M', 'color' => 'Hitam Pekat', 'stock' => 20, 'min_stock' => 4, 'sku' => 'OTR-BLZ-M-BLK'],
                    ['size' => 'L', 'color' => 'Hitam Pekat', 'stock' => 15, 'min_stock' => 3, 'sku' => 'OTR-BLZ-L-BLK'],
                    ['size' => 'M', 'color' => 'Beige Khaki', 'stock' => 14, 'min_stock' => 3, 'sku' => 'OTR-BLZ-M-KHK'],
                ],
                'tags' => [
                    'body_shape' => ['hourglass', 'pear', 'rectangle'],
                    'preferred_styles' => ['formal', 'minimalist', 'preppy'],
                    'favorite_colors' => ['black', 'beige', 'grey'],
                ]
            ],
            [
                'cat' => 'outerwear-jaket',
                'name' => 'Cardigan Rajut Cable Knit Chunky',
                'description' => 'Cardigan rajut tebal dengan motif ulir klasik yang hangat dan stylish untuk cuaca sejuk atau ruangan ber-AC.',
                'price' => 169000,
                'cost_price' => 95000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'All Size', 'color' => 'Oatmeal', 'stock' => 22, 'min_stock' => 4, 'sku' => 'OTR-CRD-AS-OAT'],
                    ['size' => 'All Size', 'color' => 'Forest Green', 'stock' => 18, 'min_stock' => 4, 'sku' => 'OTR-CRD-AS-FGR'],
                ],
                'tags' => [
                    'body_shape' => ['inverted_triangle', 'rectangle'],
                    'skin_tone' => ['fair', 'light', 'medium'],
                    'preferred_styles' => ['vintage', 'casual', 'preppy'],
                    'favorite_colors' => ['cream', 'green', 'brown'],
                ]
            ],
            // Pakaian Pria
            [
                'cat' => 'pakaian-pria',
                'name' => 'Kemeja Pria Oxford Button-Down',
                'description' => 'Kemeja oxford klasik berbahan katun berpori yang breathable, cocok dipakai untuk kuliah, kantor, maupun santai.',
                'price' => 159000,
                'cost_price' => 89000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'M', 'color' => 'Light Blue', 'stock' => 25, 'min_stock' => 5, 'sku' => 'PRI-OXF-M-LBL'],
                    ['size' => 'L', 'color' => 'Light Blue', 'stock' => 30, 'min_stock' => 5, 'sku' => 'PRI-OXF-L-LBL'],
                    ['size' => 'XL', 'color' => 'Light Blue', 'stock' => 15, 'min_stock' => 3, 'sku' => 'PRI-OXF-XL-LBL'],
                    ['size' => 'L', 'color' => 'Putih', 'stock' => 20, 'min_stock' => 4, 'sku' => 'PRI-OXF-L-WHT'],
                ],
                'tags' => [
                    'body_shape' => ['rectangle', 'inverted_triangle'],
                    'preferred_styles' => ['formal', 'preppy', 'casual'],
                    'favorite_colors' => ['blue', 'white'],
                ]
            ],
            [
                'cat' => 'pakaian-pria',
                'name' => 'Celana Chino Slim Fit Pria',
                'description' => 'Celana chino stretch elastis yang nyaman mengikuti pergerakan tubuh sepanjang hari.',
                'price' => 185000,
                'cost_price' => 105000,
                'status' => 'active',
                'variants' => [
                    ['size' => '30', 'color' => 'Khaki', 'stock' => 15, 'min_stock' => 3, 'sku' => 'PRI-CHN-30-KHK'],
                    ['size' => '32', 'color' => 'Khaki', 'stock' => 22, 'min_stock' => 4, 'sku' => 'PRI-CHN-32-KHK'],
                    ['size' => '34', 'color' => 'Khaki', 'stock' => 18, 'min_stock' => 3, 'sku' => 'PRI-CHN-34-KHK'],
                    ['size' => '32', 'color' => 'Dark Grey', 'stock' => 20, 'min_stock' => 4, 'sku' => 'PRI-CHN-32-GRY'],
                ],
                'tags' => [
                    'preferred_styles' => ['casual', 'formal'],
                    'favorite_colors' => ['beige', 'grey', 'brown'],
                ]
            ],
            // Hijab & Modest Wear
            [
                'cat' => 'hijab-modest-wear',
                'name' => 'Pashmina Silk Cradenza Premium',
                'description' => 'Pashmina dengan efek kilau mewah dan tekstur plisket mikro halus yang mudah dibentuk dan tidak licin.',
                'price' => 65000,
                'cost_price' => 32000,
                'status' => 'active',
                'variants' => [
                    ['size' => '180x75 cm', 'color' => 'Rose Quartz', 'stock' => 40, 'min_stock' => 5, 'sku' => 'HJB-CRD-RQZ'],
                    ['size' => '180x75 cm', 'color' => 'Silver Grey', 'stock' => 35, 'min_stock' => 5, 'sku' => 'HJB-CRD-SLV'],
                    ['size' => '180x75 cm', 'color' => 'Sage Mocca', 'stock' => 30, 'min_stock' => 5, 'sku' => 'HJB-CRD-SGM'],
                ],
                'tags' => [
                    'skin_tone' => ['fair', 'light', 'medium', 'tan'],
                    'undertone' => ['warm', 'cool', 'neutral'],
                    'preferred_styles' => ['feminine', 'elegant'],
                    'favorite_colors' => ['pink', 'grey', 'cream'],
                ]
            ],
            [
                'cat' => 'hijab-modest-wear',
                'name' => 'Gamis Abaya Dubai Ceruty Babydoll',
                'description' => 'Abaya modern dengan potongan longgar anggun dan aksen bordir minimalis di ujung lengan.',
                'price' => 275000,
                'cost_price' => 155000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'M', 'color' => 'Hitam Jetblack', 'stock' => 18, 'min_stock' => 3, 'sku' => 'HJB-ABY-M-BLK'],
                    ['size' => 'L', 'color' => 'Hitam Jetblack', 'stock' => 24, 'min_stock' => 4, 'sku' => 'HJB-ABY-L-BLK'],
                    ['size' => 'XL', 'color' => 'Hitam Jetblack', 'stock' => 12, 'min_stock' => 2, 'sku' => 'HJB-ABY-XL-BLK'],
                ],
                'tags' => [
                    'body_shape' => ['pear', 'apple', 'hourglass', 'rectangle'],
                    'preferred_styles' => ['formal', 'elegant', 'minimalist'],
                    'favorite_colors' => ['black'],
                ]
            ],
            // Tas & Dompet
            [
                'cat' => 'tas-dompet',
                'name' => 'Tote Bag Kanvas Kulit Estetika',
                'description' => 'Tas bahu serbaguna muat laptop hingga 14 inch dengan kombinasi material kanvas tebal dan tali kulit sintetis kokoh.',
                'price' => 125000,
                'cost_price' => 68000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'Medium', 'color' => 'Broken White', 'stock' => 25, 'min_stock' => 5, 'sku' => 'TAS-TOT-BWT'],
                    ['size' => 'Medium', 'color' => 'Coffee Brown', 'stock' => 20, 'min_stock' => 4, 'sku' => 'TAS-TOT-BRN'],
                ],
                'tags' => [
                    'preferred_styles' => ['casual', 'minimalist', 'vintage'],
                    'favorite_colors' => ['white', 'brown', 'cream'],
                ]
            ],
            [
                'cat' => 'tas-dompet',
                'name' => 'Sling Bag Kulit Elegan Bella',
                'description' => 'Tas selempang wanita dengan aksen hardware gold berkilau, cocok untuk pesta dan hang-out santai.',
                'price' => 165000,
                'cost_price' => 90000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'Standard', 'color' => 'Hitam', 'stock' => 18, 'min_stock' => 3, 'sku' => 'TAS-SLG-BLK'],
                    ['size' => 'Standard', 'color' => 'Burgundy Red', 'stock' => 12, 'min_stock' => 2, 'sku' => 'TAS-SLG-RED'],
                ],
                'tags' => [
                    'preferred_styles' => ['formal', 'feminine'],
                    'favorite_colors' => ['black', 'red'],
                ]
            ],
            // Sepatu & Sandal
            [
                'cat' => 'sepatu-sandal',
                'name' => 'Sepatu Loafers Kulit Classic Penny',
                'description' => 'Sepatu loafers unisex bergaya preppy dengan bantalan sol empuk anti-lelah.',
                'price' => 265000,
                'cost_price' => 150000,
                'status' => 'active',
                'variants' => [
                    ['size' => '38', 'color' => 'Glossy Black', 'stock' => 10, 'min_stock' => 2, 'sku' => 'SPT-LFR-38-BLK'],
                    ['size' => '39', 'color' => 'Glossy Black', 'stock' => 15, 'min_stock' => 3, 'sku' => 'SPT-LFR-39-BLK'],
                    ['size' => '40', 'color' => 'Glossy Black', 'stock' => 12, 'min_stock' => 2, 'sku' => 'SPT-LFR-40-BLK'],
                    ['size' => '39', 'color' => 'Deep Brown', 'stock' => 14, 'min_stock' => 3, 'sku' => 'SPT-LFR-39-BRN'],
                ],
                'tags' => [
                    'preferred_styles' => ['preppy', 'formal', 'vintage'],
                    'favorite_colors' => ['black', 'brown'],
                ]
            ],
            [
                'cat' => 'sepatu-sandal',
                'name' => 'Sandal Mules Block Heels 5cm',
                'description' => 'Sandal hak tahu setinggi 5cm yang stabil dan nyaman dipakai sepanjang hari tanpa membuat kaki pegal.',
                'price' => 189000,
                'cost_price' => 105000,
                'status' => 'active',
                'variants' => [
                    ['size' => '37', 'color' => 'Cream Nude', 'stock' => 12, 'min_stock' => 2, 'sku' => 'SPT-MUL-37-CRM'],
                    ['size' => '38', 'color' => 'Cream Nude', 'stock' => 18, 'min_stock' => 3, 'sku' => 'SPT-MUL-38-CRM'],
                    ['size' => '39', 'color' => 'Cream Nude', 'stock' => 14, 'min_stock' => 2, 'sku' => 'SPT-MUL-39-CRM'],
                ],
                'tags' => [
                    'preferred_styles' => ['feminine', 'formal', 'minimalist'],
                    'favorite_colors' => ['cream', 'beige'],
                ]
            ],
            // Aksesoris & Perhiasan
            [
                'cat' => 'aksesoris-perhiasan',
                'name' => 'Kalung Layering Rantai Gold Plated',
                'description' => 'Kalung susun bergaya minimalis berlapis emas 18k anti-karat dan hypoallergenic untuk kulit sensitif.',
                'price' => 89000,
                'cost_price' => 40000,
                'status' => 'active',
                'variants' => [
                    ['size' => 'Adjustable', 'color' => 'Gold', 'stock' => 35, 'min_stock' => 5, 'sku' => 'AKS-KLG-GLD'],
                    ['size' => 'Adjustable', 'color' => 'Silver', 'stock' => 25, 'min_stock' => 5, 'sku' => 'AKS-KLG-SLV'],
                ],
                'tags' => [
                    'undertone' => ['warm', 'cool'],
                    'preferred_styles' => ['minimalist', 'feminine', 'elegant'],
                    'favorite_colors' => ['yellow', 'white'],
                ]
            ],
            [
                'cat' => 'aksesoris-perhiasan',
                'name' => 'Ikat Pinggang Kulit Minimalis Buckle Bulat',
                'description' => 'Ikat pinggang wanita dengan buckle lingkaran antik yang estetik untuk mempertegas garis pinggang pakaian.',
                'price' => 59000,
                'cost_price' => 28000,
                'status' => 'active',
                'variants' => [
                    ['size' => '105 cm', 'color' => 'Hitam', 'stock' => 30, 'min_stock' => 5, 'sku' => 'AKS-BLT-BLK'],
                    ['size' => '105 cm', 'color' => 'Tan Brown', 'stock' => 25, 'min_stock' => 5, 'sku' => 'AKS-BLT-TAN'],
                ],
                'tags' => [
                    'body_shape' => ['hourglass', 'pear', 'rectangle'],
                    'preferred_styles' => ['vintage', 'casual', 'bohemian'],
                    'favorite_colors' => ['black', 'brown'],
                ]
            ],
        ];

        DB::transaction(function () use ($categories, $productsData) {
            foreach ($productsData as $p) {
                $category = $categories[$p['cat']] ?? Category::first();

                $product = Product::firstOrCreate(
                    ['name' => $p['name']],
                    [
                        'category_id' => $category->id,
                        'name' => $p['name'],
                        'description' => $p['description'],
                        'price' => $p['price'],
                        'cost_price' => $p['cost_price'],
                        'status' => $p['status'],
                    ]
                );

                // Tambahkan Varian
                foreach ($p['variants'] as $v) {
                    $variant = ProductVariant::firstOrCreate(
                        ['sku' => $v['sku']],
                        [
                            'product_id' => $product->id,
                            'size' => $v['size'],
                            'color' => $v['color'],
                            'sku' => $v['sku'],
                            'stock' => $v['stock'],
                            'min_stock' => $v['min_stock'],
                        ]
                    );

                    // Tambahkan Movement Inventaris Awal
                    InventoryMovement::firstOrCreate(
                        ['variant_id' => $variant->id, 'movement_type' => 'initial_stock'],
                        [
                            'variant_id' => $variant->id,
                            'quantity_change' => $v['stock'],
                            'movement_type' => 'initial_stock',
                            'note' => 'Stok awal pembukaan toko StyleMuse',
                        ]
                    );
                }

                // Tambahkan Tags
                if (!empty($p['tags'])) {
                    foreach ($p['tags'] as $type => $values) {
                        foreach ($values as $val) {
                            ProductTag::firstOrCreate([
                                'product_id' => $product->id,
                                'attribute_type' => $type,
                                'attribute_value' => $val,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
