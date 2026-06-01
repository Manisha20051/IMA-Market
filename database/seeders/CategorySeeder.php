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
            // Men
            ['name' => 'Men', 'slug' => 'men', 'sort_order' => 1, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/1183266/pexels-photo-1183266.jpeg?auto=compress&w=300',
             'banner_image' => 'https://images.pexels.com/photos/1183266/pexels-photo-1183266.jpeg?auto=compress&w=1200'],
            ['name' => 'Women', 'slug' => 'women', 'sort_order' => 2, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/1536619/pexels-photo-1536619.jpeg?auto=compress&w=300',
             'banner_image' => 'https://images.pexels.com/photos/1536619/pexels-photo-1536619.jpeg?auto=compress&w=1200'],
            ['name' => 'Electronics', 'slug' => 'electronics', 'sort_order' => 3, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/356056/pexels-photo-356056.jpeg?auto=compress&w=300'],
            ['name' => 'Beauty', 'slug' => 'beauty', 'sort_order' => 4, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/2113855/pexels-photo-2113855.jpeg?auto=compress&w=300'],
            ['name' => 'Shoes', 'slug' => 'shoes', 'sort_order' => 5, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/19090/pexels-photo.jpg?auto=compress&w=300'],
            ['name' => 'Watches', 'slug' => 'watches', 'sort_order' => 6, 'is_featured' => true,
             'image' => 'https://images.pexels.com/photos/190819/pexels-photo-190819.jpeg?auto=compress&w=300'],
            ['name' => 'Accessories', 'slug' => 'accessories', 'sort_order' => 7,
             'image' => 'https://images.pexels.com/photos/1152077/pexels-photo-1152077.jpeg?auto=compress&w=300'],
            ['name' => 'Sports', 'slug' => 'sports', 'sort_order' => 8,
             'image' => 'https://images.pexels.com/photos/2294354/pexels-photo-2294354.jpeg?auto=compress&w=300'],
        ];

        foreach ($categories as $cat) {
            $parent = Category::create(array_merge($cat, ['is_active' => true, 'description' => 'Explore our premium ' . $cat['name'] . ' collection']));

            // Create subcategories
            $subcats = $this->getSubcategories($cat['slug']);
            foreach ($subcats as $sub) {
                Category::create([
                    'name' => $sub['name'],
                    'slug' => $sub['slug'],
                    'parent_id' => $parent->id,
                    'is_active' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }

    private function getSubcategories(string $parentSlug): array
    {
        return match($parentSlug) {
            'men' => [
                ['name' => 'Men\'s T-Shirts', 'slug' => 'men-tshirts'],
                ['name' => 'Men\'s Shirts', 'slug' => 'men-shirts'],
                ['name' => 'Men\'s Jeans', 'slug' => 'men-jeans'],
                ['name' => 'Men\'s Hoodies', 'slug' => 'men-hoodies'],
                ['name' => 'Men\'s Jackets', 'slug' => 'men-jackets'],
                ['name' => 'Men\'s Trousers', 'slug' => 'men-trousers'],
                ['name' => 'Men\'s Ethnic', 'slug' => 'men-ethnic'],
            ],
            'women' => [
                ['name' => 'Women\'s Kurtas', 'slug' => 'women-kurtas'],
                ['name' => 'Women\'s Sarees', 'slug' => 'women-sarees'],
                ['name' => 'Women\'s Dresses', 'slug' => 'women-dresses'],
                ['name' => 'Women\'s Tops', 'slug' => 'women-tops'],
                ['name' => 'Women\'s Jeans', 'slug' => 'women-jeans'],
                ['name' => 'Handbags', 'slug' => 'women-handbags'],
                ['name' => 'Women\'s Ethnic', 'slug' => 'women-ethnic'],
            ],
            'electronics' => [
                ['name' => 'Smartphones', 'slug' => 'smartphones'],
                ['name' => 'Laptops', 'slug' => 'laptops'],
                ['name' => 'Headphones', 'slug' => 'headphones'],
                ['name' => 'Chargers & Cables', 'slug' => 'chargers'],
                ['name' => 'Speakers', 'slug' => 'speakers'],
                ['name' => 'Tablets', 'slug' => 'tablets'],
            ],
            'shoes' => [
                ['name' => 'Sneakers', 'slug' => 'sneakers'],
                ['name' => 'Formal Shoes', 'slug' => 'formal-shoes'],
                ['name' => 'Sandals', 'slug' => 'sandals'],
                ['name' => 'Boots', 'slug' => 'boots'],
                ['name' => 'Sports Shoes', 'slug' => 'sports-shoes'],
            ],
            default => [],
        };
    }
}
