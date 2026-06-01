<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Stall;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DemoMarketplaceSeeder extends Seeder
{
    public function run()
    {
        $this->command->info('Creating Demo Stalls and Products...');

        // Create Sellers
        $sellersData = [
            ['name' => 'Digi-tronics', 'email' => 'digi@example.com', 'category' => 'Electronics'],
            ['name' => 'Urban Wear', 'email' => 'urban@example.com', 'category' => 'Fashion'],
            ['name' => 'Glow Beauty', 'email' => 'glow@example.com', 'category' => 'Beauty'],
            ['name' => 'Sneaker Hub', 'email' => 'sneaker@example.com', 'category' => 'Footwear'],
        ];

        $stalls = [];
        foreach ($sellersData as $data) {
            $user = User::firstOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'] . ' Owner',
                    'password' => Hash::make('seller123'),
                    'role' => User::ROLE_SELLER,
                    'phone' => '9876543210',
                ]
            );

            $stall = Stall::firstOrCreate(
                ['slug' => Str::slug($data['name'])],
                [
                    'owner_id' => $user->id,
                    'name' => $data['name'],
                    'category' => $data['category'],
                    'description' => 'Welcome to ' . $data['name'] . ' - Your premium destination for top-quality products.',
                    'phone' => '9876543210',
                    'email' => $data['email'],
                    'address' => '123 Demo Street, Tech City, 123456',
                    'status' => Stall::STATUS_APPROVED,
                    'verified' => true,
                    'approved_at' => now(),
                    'banner' => $data['name'] === 'Digi-tronics' ? '/images/stalls/digitronics_banner.png' : null,
                ]
            );

            $user->update(['stall_id' => $stall->id]);
            $stalls[$data['name']] = $stall;
        }

        // Get Categories (assuming seeded, or fallback)
        $catElectronics = Category::where('slug', 'electronics')->first() ?? Category::firstOrCreate(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);
        $catFashion = Category::where('slug', 'fashion')->first() ?? Category::firstOrCreate(['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true]);
        $catBeauty = Category::where('slug', 'beauty')->first() ?? Category::firstOrCreate(['name' => 'Beauty', 'slug' => 'beauty', 'is_active' => true]);
        $catFootwear = Category::where('slug', 'footwear')->first() ?? Category::firstOrCreate(['name' => 'Footwear', 'slug' => 'footwear', 'is_active' => true]);
        
        $catWomenTops = Category::where('slug', 'women-tops')->first() ?? Category::firstOrCreate(['name' => 'Tops', 'slug' => 'women-tops', 'parent_id' => $catFashion->id, 'is_active' => true]);
        $catMenHoodies = Category::where('slug', 'men-hoodies')->first() ?? Category::firstOrCreate(['name' => 'Hoodies', 'slug' => 'men-hoodies', 'parent_id' => $catFashion->id, 'is_active' => true]);
        $catWomenDresses = Category::where('slug', 'women-dresses')->first() ?? Category::firstOrCreate(['name' => 'Dresses', 'slug' => 'women-dresses', 'parent_id' => $catFashion->id, 'is_active' => true]);

        // Create Products
        $productsData = [
            [
                'name' => 'Apple Watch Series 9',
                'stall' => 'Digi-tronics',
                'category_id' => $catElectronics->id,
                'price' => 41900,
                'sale_price' => 38900,
                'colors' => ['Midnight', 'Starlight', 'Silver'],
                'sizes' => ['41mm', '45mm'],
                'rating' => 4.8,
                'reviews' => 124,
                'type' => 'watch',
                'tags' => ['watch', 'smartwatch', 'apple'],
            ],
            [
                'name' => 'Apple AirPods Pro (2nd Gen)',
                'stall' => 'Digi-tronics',
                'category_id' => $catElectronics->id,
                'price' => 24900,
                'sale_price' => 22900,
                'colors' => ['White'],
                'sizes' => [],
                'rating' => 4.9,
                'reviews' => 312,
                'type' => 'headphones',
                'tags' => ['audio', 'earbuds', 'apple'],
            ],
            [
                'name' => 'Premium Gaming Mouse',
                'stall' => 'Digi-tronics',
                'category_id' => $catElectronics->id,
                'price' => 5999,
                'sale_price' => 3499,
                'colors' => ['Black', 'White'],
                'sizes' => [],
                'rating' => 4.5,
                'reviews' => 89,
                'type' => 'electronics',
                'tags' => ['gaming', 'mouse', 'pc'],
            ],
            [
                'name' => 'Ribbed Knit Crop Top',
                'stall' => 'Urban Wear',
                'category_id' => $catWomenTops->id,
                'price' => 999,
                'sale_price' => 599,
                'colors' => ['Black', 'White', 'Pink', 'Olive'],
                'sizes' => ['XS', 'S', 'M', 'L'],
                'rating' => 4.6,
                'reviews' => 45,
                'type' => 'crop-top',
                'tags' => ['summer', 'casual', 'ribbed'],
            ],
            [
                'name' => 'Oversized Fleece Hoodie',
                'stall' => 'Urban Wear',
                'category_id' => $catMenHoodies->id,
                'price' => 2499,
                'sale_price' => 1299,
                'colors' => ['Grey', 'Black', 'Navy'],
                'sizes' => ['M', 'L', 'XL'],
                'rating' => 4.7,
                'reviews' => 210,
                'type' => 'hoodie',
                'tags' => ['winter', 'fleece', 'comfortable'],
            ],
            [
                'name' => 'Elegant Party Dress',
                'stall' => 'Urban Wear',
                'category_id' => $catWomenDresses->id,
                'price' => 3999,
                'sale_price' => 2499,
                'colors' => ['Red', 'Black', 'Emerald'],
                'sizes' => ['S', 'M', 'L'],
                'rating' => 4.4,
                'reviews' => 67,
                'type' => 'dress',
                'tags' => ['party', 'evening', 'elegant'],
            ],
            [
                'name' => 'Matte Liquid Lipstick Kit',
                'stall' => 'Glow Beauty',
                'category_id' => $catBeauty->id,
                'price' => 1499,
                'sale_price' => 899,
                'colors' => ['Ruby Red', 'Nude Pink', 'Plum'],
                'sizes' => [],
                'rating' => 4.8,
                'reviews' => 432,
                'type' => 'beauty',
                'tags' => ['makeup', 'lips', 'matte'],
            ],
            [
                'name' => 'Retro High-Top Sneakers',
                'stall' => 'Sneaker Hub',
                'category_id' => $catFootwear->id,
                'price' => 4999,
                'sale_price' => 3299,
                'colors' => ['White/Red', 'Black/White'],
                'sizes' => ['7', '8', '9', '10', '11'],
                'rating' => 4.9,
                'reviews' => 156,
                'type' => 'sneakers',
                'tags' => ['sneaker', 'retro', 'casual'],
            ],
        ];

        foreach ($productsData as $item) {
            $product = Product::firstOrCreate(
                ['slug' => Str::slug($item['name'])],
                [
                    'stall_id' => $stalls[$item['stall']]->id,
                    'category_id' => $item['category_id'],
                    'name' => $item['name'],
                    'sku' => 'SKU-' . strtoupper(Str::random(6)),
                    'thumbnail' => $item['stall'] === 'Digi-tronics' ? 'https://images.unsplash.com/photo-1550009158-9ebf6d4d12bd?auto=format&fit=crop&w=800&q=80' : 'https://via.placeholder.com/400x400.png?text=' . urlencode($item['name']),
                    'description' => 'High quality ' . $item['name'] . ' from ' . $item['stall'] . '.',
                    'short_description' => 'Premium ' . $item['name'] . ' for everyday use.',
                    'price' => $item['price'],
                    'sale_price' => $item['sale_price'],
                    'stock_quantity' => rand(15, 100),
                    'colors' => $item['colors'],
                    'sizes' => $item['sizes'],
                    'tags' => $item['tags'],
                    'product_type' => $item['type'],
                    'is_active' => true,
                    'rating' => $item['rating'],
                    'review_count' => $item['reviews'],
                    'sold_count' => rand(50, 500),
                ]
            );
        }

        $this->command->info('Demo Data Seeded Successfully!');
    }
}
