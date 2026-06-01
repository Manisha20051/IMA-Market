<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Nike', 'slug' => 'nike', 'is_featured' => true, 'description' => 'Just Do It', 'logo' => 'https://images.pexels.com/photos/2529148/pexels-photo-2529148.jpeg?auto=compress&w=100'],
            ['name' => 'Adidas', 'slug' => 'adidas', 'is_featured' => true, 'description' => 'Impossible is Nothing'],
            ['name' => 'Puma', 'slug' => 'puma', 'is_featured' => true, 'description' => 'Forever Faster'],
            ['name' => 'Levi\'s', 'slug' => 'levis', 'is_featured' => true, 'description' => 'Original Jeans'],
            ['name' => 'H&M', 'slug' => 'h-and-m', 'is_featured' => true],
            ['name' => 'Zara', 'slug' => 'zara', 'is_featured' => true],
            ['name' => 'Mango', 'slug' => 'mango'],
            ['name' => 'Tommy Hilfiger', 'slug' => 'tommy-hilfiger', 'is_featured' => true],
            ['name' => 'Calvin Klein', 'slug' => 'calvin-klein'],
            ['name' => 'Gucci', 'slug' => 'gucci'],
            ['name' => 'Versace', 'slug' => 'versace'],
            ['name' => 'Louis Vuitton', 'slug' => 'louis-vuitton'],
            ['name' => 'Bata', 'slug' => 'bata'],
            ['name' => 'Campus', 'slug' => 'campus'],
            ['name' => 'Woodland', 'slug' => 'woodland'],
            ['name' => 'Red Tape', 'slug' => 'red-tape'],
            ['name' => 'US Polo', 'slug' => 'us-polo'],
            ['name' => 'Arrow', 'slug' => 'arrow'],
            ['name' => 'Van Heusen', 'slug' => 'van-heusen'],
            ['name' => 'Peter England', 'slug' => 'peter-england'],
            ['name' => 'W', 'slug' => 'w-brand'],
            ['name' => 'Biba', 'slug' => 'biba'],
            ['name' => 'Aurelia', 'slug' => 'aurelia'],
            ['name' => 'Fabindia', 'slug' => 'fabindia'],
            ['name' => 'Global Desi', 'slug' => 'global-desi'],
            ['name' => 'Samsung', 'slug' => 'samsung', 'is_featured' => true],
            ['name' => 'Apple', 'slug' => 'apple', 'is_featured' => true],
            ['name' => 'OnePlus', 'slug' => 'oneplus'],
            ['name' => 'Realme', 'slug' => 'realme'],
            ['name' => 'Boat', 'slug' => 'boat', 'is_featured' => true],
            ['name' => 'Sony', 'slug' => 'sony'],
            ['name' => 'JBL', 'slug' => 'jbl'],
            ['name' => 'Fossil', 'slug' => 'fossil', 'is_featured' => true],
            ['name' => 'Titan', 'slug' => 'titan'],
            ['name' => 'Casio', 'slug' => 'casio'],
            ['name' => 'Seiko', 'slug' => 'seiko'],
            ['name' => 'Lakme', 'slug' => 'lakme'],
            ['name' => 'Maybelline', 'slug' => 'maybelline'],
            ['name' => 'L\'Oreal', 'slug' => 'loreal'],
            ['name' => 'Nykaa', 'slug' => 'nykaa'],
            ['name' => 'MAC', 'slug' => 'mac-cosmetics'],
            ['name' => 'Forest Essentials', 'slug' => 'forest-essentials'],
            ['name' => 'Biotique', 'slug' => 'biotique'],
            ['name' => 'Himalaya', 'slug' => 'himalaya'],
            ['name' => 'Fastrack', 'slug' => 'fastrack'],
            ['name' => 'Noise', 'slug' => 'noise'],
            ['name' => 'Fire-Boltt', 'slug' => 'fire-boltt'],
            ['name' => 'Wildcraft', 'slug' => 'wildcraft'],
            ['name' => 'Decathlon', 'slug' => 'decathlon'],
            ['name' => 'Wrogn', 'slug' => 'wrogn'],
        ];

        foreach ($brands as $brand) {
            Brand::create(array_merge([
                'is_active' => true,
                'is_featured' => false,
                'description' => null,
                'logo' => null,
            ], $brand));
        }
    }
}
