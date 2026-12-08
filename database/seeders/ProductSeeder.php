<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\StockLog;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $paketGeprek = Category::where('slug', 'paket-geprek')->first();
        $alaCarte = Category::where('slug', 'ala-carte')->first();
        $minuman = Category::where('slug', 'minuman')->first();
        $sampingan = Category::where('slug', 'menu-sampingan')->first();
        $admin = User::where('role', 'admin')->first();

        $productsData = [
            [
                'category_id' => $paketGeprek?->id,
                'name' => 'Paket Ayam Geprek Sambal Korek',
                'description' => 'Ayam goreng krispi digeprek dengan sambal korek pedas gurih, nasi hangat, dan lalapan.',
                'price' => 18000,
                'stock' => 50,
                'image' => 'products/geprek-sambal-korek.jpg',
                'is_active' => true,
                'variants' => [
                    ['name' => 'Level 1 (Pedas Santai)', 'additional_price' => 0, 'stock' => 20],
                    ['name' => 'Level 3 (Pedas Nampol)', 'additional_price' => 0, 'stock' => 20],
                    ['name' => 'Level 5 (Pedas Juara)', 'additional_price' => 2000, 'stock' => 10],
                ],
            ],
            [
                'category_id' => $paketGeprek?->id,
                'name' => 'Paket Ayam Geprek Keju Lumer',
                'description' => 'Ayam geprek dengan lelehan saus keju creamy dan nasi putih hangat.',
                'price' => 22000,
                'stock' => 30,
                'image' => 'products/geprek-keju.jpg',
                'is_active' => true,
                'variants' => [
                    ['name' => 'Level 1 (Pedas Santai)', 'additional_price' => 0, 'stock' => 15],
                    ['name' => 'Level 3 (Pedas Nampol)', 'additional_price' => 0, 'stock' => 15],
                ],
            ],
            [
                'category_id' => $alaCarte?->id,
                'name' => 'Ayam Geprek Ala Carte',
                'description' => 'Potongan ayam geprek saja tanpa nasi.',
                'price' => 14000,
                'stock' => 35,
                'image' => 'products/geprek-alacarte.jpg',
                'is_active' => true,
                'variants' => [
                    ['name' => 'Level 2 (Pedas Sedang)', 'additional_price' => 0, 'stock' => 20],
                    ['name' => 'Level 4 (Pedas Ekstra)', 'additional_price' => 1000, 'stock' => 15],
                ],
            ],
            [
                'category_id' => $sampingan?->id,
                'name' => 'Tahu & Tempe Geprek',
                'description' => 'Tahu dan tempe goreng yang digeprek sambal bawang.',
                'price' => 8000,
                'stock' => 40,
                'image' => 'products/tahu-tempe-geprek.jpg',
                'is_active' => true,
                'variants' => [],
            ],
            [
                'category_id' => $minuman?->id,
                'name' => 'Es Teh Manis Jumbo',
                'description' => 'Teh manis dingin menyegarkan pendamping menu pedas.',
                'price' => 5000,
                'stock' => 60,
                'image' => 'products/es-teh-jumbo.jpg',
                'is_active' => true,
                'variants' => [],
            ],
        ];

        foreach ($productsData as $item) {
            if (! $item['category_id']) {
                continue;
            }

            $slug = Str::slug($item['name']);

            $product = Product::updateOrCreate(
                ['slug' => $slug],
                [
                    'category_id' => $item['category_id'],
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'price' => $item['price'],
                    'stock' => $item['stock'],
                    'image' => $item['image'],
                    'is_active' => $item['is_active'],
                ]
            );

            foreach ($item['variants'] as $variant) {
                ProductVariant::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'name' => $variant['name'],
                    ],
                    [
                        'additional_price' => $variant['additional_price'],
                        'stock' => $variant['stock'],
                    ]
                );
            }

            StockLog::firstOrCreate(
                [
                    'product_id' => $product->id,
                    'reason' => 'Stok awal dari ProductSeeder',
                ],
                [
                    'product_variant_id' => null,
                    'user_id' => $admin?->id,
                    'quantity_change' => $item['stock'],
                ]
            );
        }
    }
}