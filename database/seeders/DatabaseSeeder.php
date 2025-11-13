<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::query()->create([
            'name' => 'Administradora',
            'email' => 'admin@tienda.com',
            'password' => Hash::make('secret123'),
        ]);

        $categories = [
            [
                'name' => 'Botas',
                'slug' => 'botas',
                'headline' => 'Botas para todas las estaciones',
                'image' => 'images/categories/boots.jpg',
                'description' => 'Botas cómodas y resistentes para el día a día o para la montaña.',
                'products' => [
                    [
                        'name' => 'Bota Trekking Norte',
                        'slug' => 'bota-trekking-norte',
                        'sku' => 'BOT-001',
                        'price' => 129.90,
                        'stock' => 15,
                        'description' => 'Bota de trekking con suela Vibram y membrana impermeable.',
                        'images' => ['images/products/trekking-boot-1.jpg', 'images/products/trekking-boot-2.jpg'],
                    ],
                    [
                        'name' => 'Bota Urbana Ámbar',
                        'slug' => 'bota-urbana-ambar',
                        'sku' => 'BOT-002',
                        'price' => 89.00,
                        'stock' => 25,
                        'description' => 'Estilo urbano con plantilla acolchada y cuero ecológico.',
                        'images' => ['images/products/urban-boot-1.jpg'],
                    ],
                ],
            ],
            [
                'name' => 'Zapatos',
                'slug' => 'zapatos',
                'headline' => 'Elegancia y confort para tu día a día',
                'image' => 'images/categories/shoes.jpg',
                'description' => 'Zapatos formales e informales que combinan estilo y comodidad.',
                'products' => [
                    [
                        'name' => 'Zapato Oxford Clásico',
                        'slug' => 'zapato-oxford-clasico',
                        'sku' => 'ZAP-010',
                        'price' => 110.50,
                        'stock' => 20,
                        'description' => 'Oxford de piel con suela de cuero y acabado artesanal.',
                        'images' => ['images/products/oxford-1.jpg'],
                    ],
                    [
                        'name' => 'Zapato Casual Foam',
                        'slug' => 'zapato-casual-foam',
                        'sku' => 'ZAP-011',
                        'price' => 72.00,
                        'stock' => 30,
                        'description' => 'Plantilla memory foam, ideal para jornadas largas.',
                        'images' => ['images/products/casual-1.jpg'],
                    ],
                ],
            ],
            [
                'name' => 'Sandalias',
                'slug' => 'sandalias',
                'headline' => 'Ligereza y frescura para el verano',
                'image' => 'images/categories/sandals.jpg',
                'description' => 'Sandalias versátiles, perfectas para la playa o la ciudad.',
                'products' => [
                    [
                        'name' => 'Sandalia Bio Basic',
                        'slug' => 'sandalia-bio-basic',
                        'sku' => 'SAN-020',
                        'price' => 39.95,
                        'stock' => 40,
                        'description' => 'Sandalia con plantilla anatómica y correas ajustables.',
                        'images' => ['images/products/bio-1.jpg'],
                    ],
                    [
                        'name' => 'Sandalia Minimal Wave',
                        'slug' => 'sandalia-minimal-wave',
                        'sku' => 'SAN-021',
                        'price' => 54.20,
                        'stock' => 35,
                        'description' => 'Diseño minimalista, suela antideslizante.',
                        'images' => ['images/products/minimal-wave-1.jpg'],
                    ],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $products = $categoryData['products'];
            unset($categoryData['products']);
            $category = Category::create([
                'name' => $categoryData['name'],
                'slug' => $categoryData['slug'],
                'headline' => $categoryData['headline'],
                'image_path' => $categoryData['image'],
                'description' => $categoryData['description'],
            ]);

            foreach ($products as $productData) {
                $images = $productData['images'];
                unset($productData['images']);
                $product = $category->products()->create($productData);
                foreach ($images as $index => $image) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $image,
                        'is_primary' => $index === 0,
                    ]);
                }
            }
        }
    }
}
