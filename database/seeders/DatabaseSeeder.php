<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@kaina.local'],
            [
                'name' => 'KAINA Admin',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        $products = [
            'Shirts' => [
                'name' => 'Essential Oat Tee',
                'slug' => 'essential-oat-tee',
                'description' => 'Kaus katun premium dengan potongan relaxed, nyaman seharian.',
                'material_care' => '100% cotton combed 24s. Cucu mesin air dingin, jangan pemutih.',
                'base_price' => 129000,
                'color' => 'Black',
                'color_hex' => '#111111',
            ],
            'Pants' => [
                'name' => 'Everyday Chino',
                'slug' => 'everyday-chino',
                'description' => 'Chino serbaguna dengan bahan twill stretch untuk aktivitas harian.',
                'material_care' => 'Cotton twill dengan 2% elastane. Cucu mesin, hangat keringkan.',
                'base_price' => 249000,
                'color' => 'Khaki',
                'color_hex' => '#B8A078',
            ],
        ];

        foreach ($products as $categoryName => $data) {
            $category = Category::firstOrCreate(
                ['slug' => Str::lower($categoryName)],
                ['name' => $categoryName],
            );

            $product = Product::firstOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $data['name'],
                    'description' => $data['description'],
                    'material_care' => $data['material_care'],
                    'base_price' => $data['base_price'],
                    'is_active' => true,
                ],
            );

            foreach (['S', 'M', 'L', 'XL'] as $size) {
                $product->variants()->firstOrCreate(
                    [
                        'color' => $data['color'],
                        'size' => $size,
                    ],
                    [
                        'sku' => sprintf('%s-%s-%s', strtoupper(Str::limit(Str::slug($product->slug), 8, '')), strtoupper($data['color']), $size),
                        'color_hex' => $data['color_hex'],
                        'stock' => 10,
                    ],
                );
            }
        }
    }
}
