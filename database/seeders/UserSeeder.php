<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\Address;
use App\Models\Cart;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        $admin = User::firstOrCreate(
            ['email' => 'admin@stylemuse.com'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Admin StyleMuse',
                'role' => 'admin',
                'password' => Hash::make(config('stylemuse.admin_seed_password')),
                'email_verified_at' => now(),
            ]
        );

        // 2. Akun Pelanggan Utama (Test User)
        $customer1 = User::firstOrCreate(
            ['email' => 'customer@stylemuse.com'],
            [
                'id' => (string) Str::uuid(),
                'name' => 'Sari Dewi',
                'role' => 'customer',
                'password' => Hash::make(config('stylemuse.demo_seed_password')),
                'email_verified_at' => now(),
            ]
        );

        UserProfile::updateOrCreate(
            ['user_id' => $customer1->id],
            [
                'body_shape' => 'hourglass',
                'skin_tone' => 'medium',
                'undertone' => 'warm',
                'torso' => 'average',
                'height' => 163.50,
                'weight' => 54.00,
                'preferred_styles' => ['casual', 'minimalist', 'feminine'],
                'favorite_colors' => ['pink', 'white', 'cream', 'beige'],
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $customer1->id, 'recipient_name' => 'Sari Dewi'],
            [
                'phone' => '081234567890',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Selatan',
                'district' => 'Kebayoran Baru',
                'postal_code' => '12160',
                'full_address' => 'Jl. Senopati No. 45, RT 02 / RW 03, Kel. Selong',
                'delivery_notes' => 'Pagar hitam, tolong titipkan pos satpam jika tidak ada orang',
                'is_default' => true,
            ]
        );

        Address::firstOrCreate(
            ['user_id' => $customer1->id, 'recipient_name' => 'Sari Dewi (Kantor)'],
            [
                'phone' => '081234567890',
                'province' => 'DKI Jakarta',
                'city' => 'Jakarta Pusat',
                'district' => 'Sudirman',
                'postal_code' => '10220',
                'full_address' => 'Gedung Bursa Efek Indonesia Tower 2 Lt. 15',
                'delivery_notes' => 'Jam kerja 09.00 - 17.00 WIB',
                'is_default' => false,
            ]
        );

        Cart::firstOrCreate(['user_id' => $customer1->id]);

        // 3. Pelanggan Lainnya
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'fashion' => [
                    'body_shape' => 'rectangle',
                    'skin_tone' => 'tan',
                    'undertone' => 'neutral',
                    'torso' => 'long',
                    'height' => 175.00,
                    'weight' => 70.00,
                    'preferred_styles' => ['streetwear', 'casual'],
                    'favorite_colors' => ['black', 'grey', 'navy'],
                ],
                'address' => [
                    'phone' => '085712345678',
                    'province' => 'Jawa Barat',
                    'city' => 'Bandung',
                    'district' => 'Coblong',
                    'postal_code' => '40132',
                    'full_address' => 'Jl. Dago Asri No. 12',
                ]
            ],
            [
                'name' => 'Anisa Rahmawati',
                'email' => 'anisa.rahma@example.com',
                'fashion' => [
                    'body_shape' => 'pear',
                    'skin_tone' => 'light',
                    'undertone' => 'cool',
                    'torso' => 'short',
                    'height' => 158.00,
                    'weight' => 50.00,
                    'preferred_styles' => ['feminine', 'elegant'],
                    'favorite_colors' => ['blue', 'pink', 'purple'],
                ],
                'address' => [
                    'phone' => '082198765432',
                    'province' => 'D.I. Yogyakarta',
                    'city' => 'Sleman',
                    'district' => 'Depok',
                    'postal_code' => '55281',
                    'full_address' => 'Jl. Kaliurang KM 5, Gg. Megatruh No. 8',
                ]
            ],
            [
                'name' => 'Dimas Aditya',
                'email' => 'dimas.aditya@example.com',
                'fashion' => [
                    'body_shape' => 'inverted_triangle',
                    'skin_tone' => 'medium',
                    'undertone' => 'warm',
                    'torso' => 'average',
                    'height' => 180.00,
                    'weight' => 78.00,
                    'preferred_styles' => ['formal', 'sporty'],
                    'favorite_colors' => ['black', 'white', 'green'],
                ],
                'address' => [
                    'phone' => '081377889900',
                    'province' => 'Jawa Timur',
                    'city' => 'Surabaya',
                    'district' => 'Gubeng',
                    'postal_code' => '60281',
                    'full_address' => 'Jl. Kertajaya Indah Timur No. 20',
                ]
            ],
            [
                'name' => 'Citra Lestari',
                'email' => 'citra.lestari@example.com',
                'fashion' => [
                    'body_shape' => 'apple',
                    'skin_tone' => 'fair',
                    'undertone' => 'cool',
                    'torso' => 'average',
                    'height' => 160.00,
                    'weight' => 62.00,
                    'preferred_styles' => ['vintage', 'bohemian'],
                    'favorite_colors' => ['brown', 'cream', 'red'],
                ],
                'address' => [
                    'phone' => '087811223344',
                    'province' => 'Sumatera Utara',
                    'city' => 'Medan',
                    'district' => 'Medan Baru',
                    'postal_code' => '20153',
                    'full_address' => 'Jl. Iskandar Muda No. 105',
                ]
            ],
        ];

        foreach ($customers as $cData) {
            $user = User::firstOrCreate(
                ['email' => $cData['email']],
                [
                    'id' => (string) Str::uuid(),
                    'name' => $cData['name'],
                    'role' => 'customer',
                    'password' => Hash::make(config('stylemuse.demo_seed_password')),
                    'email_verified_at' => now(),
                ]
            );

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $cData['fashion']
            );

            Address::firstOrCreate(
                ['user_id' => $user->id, 'recipient_name' => $user->name],
                array_merge($cData['address'], [
                    'recipient_name' => $user->name,
                    'is_default' => true,
                ])
            );

            Cart::firstOrCreate(['user_id' => $user->id]);
        }
    }
}
