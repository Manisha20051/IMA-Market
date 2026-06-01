<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Services\Catalog\CatalogImagePool;
use App\Services\Catalog\CatalogProductFactory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        $this->purgeCatalog();

        $categories = Category::all()->keyBy('slug');
        $brands = \App\Models\Brand::all()->keyBy('slug');
        $factory = new CatalogProductFactory(new CatalogImagePool, $categories, $brands);

        $definitions = require database_path('data/catalog_definitions.php');
        $index = 0;

        foreach ($definitions as $def) {
            $brandsList = $def['brands'] ?? ['biba'];
            foreach ($def['items'] as $i => $item) {
                $factory->create([
                    'category_slug'  => $def['category_slug'],
                    'image_pool'     => $def['image_pool'],
                    'image_index'    => $index++,
                    'product_type'   => $item['product_type'] ?? $def['product_type'],
                    'gender'         => $item['gender'] ?? $def['gender'],
                    'sizes'          => $def['sizes'] ?? ['S', 'M', 'L', 'XL'],
                    'price_min'      => $def['price_min'] ?? 499,
                    'price_max'      => $def['price_max'] ?? 2999,
                    'brand'          => $brandsList[$i % count($brandsList)],
                    'featured'       => $i < 5,
                    'trending'       => $i < 8,
                    'new'            => $i < 4,
                    ...$item,
                ]);
            }
        }

        $this->seedExtendedCategories($factory, $index);

        $this->command?->info('Catalog seeded: ' . Product::count() . ' products.');
    }

    private function seedExtendedCategories(CatalogProductFactory $factory, int &$index): void
    {
        $extras = [
            [
                'category_slug' => 'men-tshirts', 'image_pool' => 'men_tshirt', 'product_type' => 'tshirt',
                'gender' => 'men', 'brands' => ['nike', 'adidas', 'puma', 'h-and-m'],
                'prefix' => ['Classic', 'Premium', 'Essential', 'Athletic', 'Urban'],
                'suffix' => ['Round Neck Cotton Tee', 'Polo Collar T-Shirt', 'Graphic Print Tee', 'Oversized Street Tee', 'Sports Dry Fit Tee'],
                'tags' => ['men', 'tshirt', 'tee', 'casual', 'cotton'],
            ],
            [
                'category_slug' => 'women-dresses', 'image_pool' => 'women_dress', 'product_type' => 'dress',
                'gender' => 'women', 'brands' => ['zara', 'mango', 'h-and-m'],
                'prefix' => ['Floral', 'Satin', 'Cotton', 'Party', 'Boho'],
                'suffix' => ['Maxi Dress', 'Midi Dress', 'Bodycon Dress', 'Wrap Dress', 'A-Line Dress'],
                'tags' => ['women', 'dress', 'western', 'party', 'casual'],
            ],
            [
                'category_slug' => 'men-jeans', 'image_pool' => 'men_jeans', 'product_type' => 'jeans',
                'gender' => 'men', 'brands' => ['levis', 'tommy-hilfiger', 'us-polo'],
                'prefix' => ['Slim Fit', 'Straight Fit', 'Relaxed', 'Skinny', 'Tapered'],
                'suffix' => ['Blue Denim Jeans', 'Black Denim Jeans', 'Light Wash Jeans', 'Stretch Jeans', 'Ripped Knee Jeans'],
                'tags' => ['men', 'jeans', 'denim', 'casual'],
            ],
            [
                'category_slug' => 'men-hoodies', 'image_pool' => 'men_hoodie', 'product_type' => 'hoodie',
                'gender' => 'men', 'brands' => ['nike', 'adidas', 'puma'],
                'prefix' => ['Classic', 'Premium', 'Zip-Up', 'Oversized', 'Fleece'],
                'suffix' => ['Pullover Hoodie', 'Zip Hoodie', 'Sweatshirt', 'Bomber Jacket', 'Track Jacket'],
                'tags' => ['men', 'hoodie', 'jacket', 'casual', 'winter'],
            ],
            [
                'category_slug' => 'women-sarees', 'image_pool' => 'women_saree', 'product_type' => 'saree',
                'gender' => 'women', 'brands' => ['biba', 'fabindia', 'aurelia'],
                'prefix' => ['Banarasi', 'Silk', 'Georgette', 'Cotton', 'Designer'],
                'suffix' => ['Wedding Saree', 'Festive Saree', 'Printed Saree', 'Embroidered Saree', 'Party Saree'],
                'tags' => ['women', 'saree', 'ethnic', 'festive', 'silk'],
            ],
            [
                'category_slug' => 'smartphones', 'image_pool' => 'electronics_phone', 'product_type' => 'phone',
                'gender' => 'unisex', 'brands' => ['samsung', 'apple', 'oneplus', 'realme'],
                'prefix' => ['Pro', 'Ultra', 'Plus', 'Max', 'Lite'],
                'suffix' => ['5G Smartphone', 'Android Phone', 'Flagship Phone', 'Camera Phone', 'Gaming Phone'],
                'tags' => ['electronics', 'phone', 'smartphone', '5g'],
                'price_min' => 8999, 'price_max' => 89999,
            ],
        ];

        foreach ($extras as $group) {
            $n = 0;
            foreach ($group['prefix'] as $pre) {
                foreach ($group['suffix'] as $suf) {
                    if ($n >= 32) {
                        break 2;
                    }
                    $factory->create([
                        'category_slug' => $group['category_slug'],
                        'image_pool'    => $group['image_pool'],
                        'image_index'   => $index++,
                        'product_type'  => $group['product_type'],
                        'gender'        => $group['gender'],
                        'brand'         => $group['brands'][$n % count($group['brands'])],
                        'name'          => "{$pre} {$suf}",
                        'tags'          => $group['tags'],
                        'style'         => 'casual',
                        'price_min'     => $group['price_min'] ?? 499,
                        'price_max'     => $group['price_max'] ?? 4999,
                        'featured'      => $n < 4,
                        'trending'      => $n < 6,
                    ]);
                    $n++;
                }
            }
        }
    }

    private function purgeCatalog(): void
    {
        Schema::disableForeignKeyConstraints();
        DB::table('product_tag')->truncate();
        DB::table('product_images')->truncate();
        DB::table('product_variants')->truncate();
        DB::table('product_reviews')->truncate();
        DB::table('carts')->truncate();
        DB::table('wishlists')->truncate();
        DB::table('order_items')->truncate();
        DB::table('products')->truncate();
        DB::table('tags')->truncate();
        Schema::enableForeignKeyConstraints();
    }
}
