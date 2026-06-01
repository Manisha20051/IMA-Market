<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    private int $skuCount = 1;

    private function makeSku(): string
    {
        return 'IMA-' . str_pad($this->skuCount++, 6, '0', STR_PAD_LEFT);
    }

    private function makeSlug(string $name): string
    {
        return Str::slug($name) . '-' . strtolower(Str::random(6));
    }

    private function img(string $id, string $size = 'w=400'): string
    {
        return "https://images.pexels.com/photos/{$id}/pexels-photo-{$id}.jpeg?auto=compress&cs=tinysrgb&{$size}";
    }

    public function run(): void
    {
        $cats = Category::all()->keyBy('slug');
        $brands = Brand::all()->keyBy('slug');

        $clothSizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
        $shoeSizes = ['6', '7', '8', '9', '10', '11'];
        $colors = ['Black', 'White', 'Navy Blue', 'Grey', 'Red', 'Olive', 'Maroon'];
        $womenColors = ['Pink', 'Red', 'Yellow', 'Blue', 'Green', 'White', 'Black', 'Maroon', 'Orange'];

        // ========================
        // MEN'S FASHION
        // ========================
        $menCat = $cats->get('men');
        $menTshirtCat = $cats->get('men-tshirts');
        $menShirtCat = $cats->get('men-shirts');
        $menJeansCat = $cats->get('men-jeans');
        $menHoodieCat = $cats->get('men-hoodies');

        // Men's T-Shirts (25 products)
        $tshirtImages = [
            ['1232459', '996329'], ['1183266', '2220316'], ['3622608', '5384423'],
            ['996329', '1232459'], ['2220316', '3622608'], ['5384423', '1183266'],
            ['1232459', '3622608'], ['996329', '5384423'], ['2220316', '1183266'],
        ];
        $tshirtBrands = ['nike', 'adidas', 'puma', 'h-and-m', 'us-polo', 'wrogn', 'tommy-hilfiger'];
        $tshirtNames = [
            'Classic Cotton Round Neck T-Shirt', 'Polo Round Neck Tee', 'Graphic Print T-Shirt',
            'Slim Fit V-Neck T-Shirt', 'Oversized Streetwear Tee', 'Athletic Performance T-Shirt',
            'Essential Crew Neck T-Shirt', 'Premium Pima Cotton Tee', 'Logo Print T-Shirt',
            'Striped Casual T-Shirt', 'Solid Regular Fit Tee', 'Summer Cool Dry T-Shirt',
            'Urban Street Style Tee', 'Henley Collar T-Shirt', 'Drop Shoulder Tee',
            'Training Performance T-Shirt', 'Colorblock Tee', 'Longline T-Shirt',
            'Printed Graphic Tee', 'Basic Essential T-Shirt', 'Polo Ralph Style Tee',
            'Dri-Fit Sports T-Shirt', 'Vintage Wash T-Shirt', 'Half Sleeve Casual Tee', 'Tech Fabric Sports Tee'
        ];
        foreach ($tshirtNames as $i => $name) {
            $imgs = $tshirtImages[$i % count($tshirtImages)];
            $price = rand(499, 2999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(15, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            $brand = $brands->get($tshirtBrands[$i % count($tshirtBrands)]);
            $cat = $i % 3 === 0 ? $menTshirtCat : $menCat;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium quality {$name} for men. Made from high-quality fabric ensuring comfort and style. Perfect for casual and semi-formal occasions. Machine washable and easy to maintain.",
                'short_description' => "Premium {$name} for everyday wear",
                'category_id' => ($cat ?? $menCat)->id,
                'brand_id' => $brand?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 200), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => $clothSizes, 'colors' => $colors,
                'tags' => ['tshirt', 'men', 'casual', 'cotton'],
                'gender' => 'men', 'material' => 'Cotton',
                'rating' => round(rand(35, 50) / 10, 1), 'review_count' => rand(50, 500),
                'sold_count' => rand(100, 2000), 'is_active' => true,
                'is_featured' => $i < 6, 'is_trending' => $i < 8, 'is_new_arrival' => $i < 5,
            ]);
        }

        // Men's Shirts (20 products)
        $shirtImages = [['297933', '2897531'], ['1192609', '6311392'], ['2897531', '297933'], ['6311392', '1192609']];
        $shirtBrands = ['arrow', 'van-heusen', 'peter-england', 'tommy-hilfiger', 'calvin-klein', 'zara'];
        $shirtNames = [
            'Classic White Formal Shirt', 'Blue Oxford Button-Down Shirt', 'Slim Fit Check Shirt',
            'Linen Summer Shirt', 'Printed Casual Shirt', 'Solid Mandarin Collar Shirt',
            'Striped Formal Dress Shirt', 'Floral Print Relaxed Shirt', 'Denim Casual Shirt',
            'Full Sleeve Regular Fit Shirt', 'Half Sleeve Linen Shirt', 'Poplin Regular Shirt',
            'Chambray Casual Shirt', 'Plain Smart Casual Shirt', 'Party Wear Printed Shirt',
            'Corporate Formal Slim Shirt', 'Dobby Texture Shirt', 'Cut Away Collar Shirt',
            'Batik Print Rayon Shirt', 'Graphic Printed Party Shirt'
        ];
        foreach ($shirtNames as $i => $name) {
            $imgs = $shirtImages[$i % count($shirtImages)];
            $price = rand(699, 4999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Elegant {$name} crafted from premium fabric. Features a tailored fit with fine stitching. Ideal for office wear, formal events, and smart casual occasions.",
                'short_description' => "Premium {$name} for men",
                'category_id' => ($menShirtCat ?? $menCat)->id,
                'brand_id' => $brands->get($shirtBrands[$i % count($shirtBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(30, 150), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => $clothSizes, 'colors' => ['White', 'Blue', 'Black', 'Grey', 'Pink'],
                'tags' => ['shirt', 'men', 'formal', 'casual'],
                'gender' => 'men', 'material' => 'Cotton Blend',
                'rating' => round(rand(35, 50) / 10, 1), 'review_count' => rand(30, 300),
                'sold_count' => rand(50, 1500), 'is_active' => true,
                'is_featured' => $i < 4, 'is_trending' => $i < 6, 'is_new_arrival' => $i < 4,
            ]);
        }

        // Men's Jeans (20 products)
        $jeansImages = [['1598507', '1082529'], ['1082529', '1598507']];
        $jeansBrands = ['levis', 'tommy-hilfiger', 'calvin-klein', 'us-polo', 'wrogn', 'h-and-m'];
        $jeansNames = [
            'Slim Fit Dark Blue Jeans', 'Straight Fit Black Jeans', 'Regular Fit Light Wash Jeans',
            'Skinny Fit Jeans', 'Relaxed Fit Distressed Jeans', 'Tapered Fit Jeans',
            'Bootcut Classic Jeans', 'Slim Straight Denim', 'Ripped Knee Slim Jeans',
            'Clean Look Slim Fit Jeans', 'Mid Rise Regular Fit Jeans', 'Dark Wash Slim Taper Jeans',
            'Acid Wash Jeans', 'Stretch Slim Fit Jeans', 'Baggy Fit Cargo Style Jeans',
            'Classic 501 Style Jeans', 'Indigo Blue Slim Jeans', 'Black Slim Fit Denim',
            'Faded Blue Classic Jeans', 'Premium Stretch Denim Jeans'
        ];
        foreach ($jeansNames as $i => $name) {
            $imgs = $jeansImages[$i % 2];
            $price = rand(999, 5999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 45) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium quality {$name}. Made from high-quality denim with just the right amount of stretch for all-day comfort. Features 5-pocket styling with copper rivets.",
                'short_description' => "Premium denim jeans for men",
                'category_id' => ($menJeansCat ?? $menCat)->id,
                'brand_id' => $brands->get($jeansBrands[$i % count($jeansBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(40, 200), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['28', '30', '32', '34', '36', '38'], 'colors' => ['Indigo Blue', 'Black', 'Dark Navy', 'Light Blue'],
                'tags' => ['jeans', 'denim', 'men', 'casual'],
                'gender' => 'men', 'material' => 'Denim',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(80, 600),
                'sold_count' => rand(100, 2000), 'is_active' => true,
                'is_featured' => $i < 4, 'is_trending' => $i < 6, 'is_new_arrival' => $i < 3,
            ]);
        }

        // Men's Hoodies & Jackets (25 products)
        $hoodieImages = [['3622608', '5384423'], ['1192609', '6311392'], ['5384423', '3622608']];
        $hoodieBrands = ['nike', 'adidas', 'puma', 'h-and-m', 'us-polo'];
        $hoodieNames = [
            'Classic Pullover Hoodie', 'Zip-Up Fleece Hoodie', 'Tech Fleece Sweatshirt',
            'Oversized Graphic Hoodie', 'Essential Cotton Hoodie', 'Varsity Jacket Style Hoodie',
            'Slim Fit Sweatshirt', 'Quarter Zip Pullover', 'Bomber Jacket', 'Denim Jacket',
            'Quilted Puffer Jacket', 'Windbreaker Jacket', 'Lightweight Track Jacket',
            'Sherpa Lined Hoodie', 'French Terry Sweatshirt', 'Colorblock Hoodie',
            'Logo Print Hoodie', 'Sports Hooded Sweatshirt', 'Utility Jacket', 'Harrington Jacket',
            'Parka Jacket', 'Leather Look Jacket', 'Cargo Jacket', 'Military Jacket', 'Rain Jacket'
        ];
        foreach ($hoodieNames as $i => $name) {
            $imgs = $hoodieImages[$i % count($hoodieImages)];
            $price = rand(899, 6999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} for men. Crafted from high-quality fleece fabric offering maximum warmth and comfort. Perfect for cooler weather and casual outings.",
                'short_description' => "Premium {$name} for men",
                'category_id' => ($menHoodieCat ?? $menCat)->id,
                'brand_id' => $brands->get($hoodieBrands[$i % count($hoodieBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 120), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => $clothSizes, 'colors' => ['Black', 'Grey', 'Navy Blue', 'White', 'Olive'],
                'tags' => ['hoodie', 'jacket', 'men', 'winter'],
                'gender' => 'men', 'material' => 'Fleece',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(30, 400),
                'sold_count' => rand(80, 1500), 'is_active' => true,
                'is_featured' => $i < 5, 'is_trending' => $i < 7, 'is_new_arrival' => $i < 5,
            ]);
        }

        // Men's Ethnic (10 products)
        $ethnicImages = [['2897531', '297933'], ['6311392', '1192609']];
        $ethnicBrands = ['fabindia', 'biba', 'w-brand'];
        $ethnicNames = [
            'Cotton Kurta Pajama Set', 'Embroidered Nehru Jacket', 'Mandarin Collar Kurta',
            'Printed Rayon Kurta', 'Linen Blend Straight Kurta', 'Angarkha Style Kurta',
            'Pathani Suit Set', 'Jodhpuri Sherwani Jacket', 'Plain Cotton Kurta', 'Lucknowi Chikankari Kurta'
        ];
        foreach ($ethnicNames as $i => $name) {
            $imgs = $ethnicImages[$i % 2];
            $price = rand(799, 3999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 40) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Elegant {$name} featuring premium fabric and intricate craftsmanship. Perfect for festivals, weddings, and traditional occasions. Reflects the rich heritage of Indian fashion.",
                'short_description' => "Elegant ethnic wear for men",
                'category_id' => $menCat->id,
                'brand_id' => $brands->get($ethnicBrands[$i % count($ethnicBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(15, 100), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['S', 'M', 'L', 'XL', 'XXL'], 'colors' => ['White', 'Cream', 'Blue', 'Pink', 'Yellow'],
                'tags' => ['kurta', 'ethnic', 'men', 'festive'],
                'gender' => 'men', 'material' => 'Cotton',
                'rating' => round(rand(40, 50) / 10, 1), 'review_count' => rand(20, 200),
                'sold_count' => rand(30, 500), 'is_active' => true,
                'is_featured' => $i < 3, 'is_trending' => false, 'is_new_arrival' => $i < 3,
            ]);
        }

        // ========================
        // WOMEN'S FASHION
        // ========================
        $womenCat = $cats->get('women');
        $womenKurtaCat = $cats->get('women-kurtas');
        $womenDressCat = $cats->get('women-dresses');
        $womenTopCat = $cats->get('women-tops');

        // Women's Kurtas (25 products)
        $kurtaImages = [['2899348', '5710034'], ['1536619', '2918346'], ['5710034', '2899348'], ['1055691', '2826900']];
        $kurtaBrands = ['biba', 'w-brand', 'aurelia', 'fabindia', 'global-desi'];
        $kurtaNames = [
            'Anarkali Flared Kurta', 'A-Line Printed Cotton Kurta', 'Straight Cut Embroidered Kurta',
            'Chikankari Work Kurta', 'Bandhani Print Kurti', 'Ajrakh Print Kurta',
            'Block Print Kurta Set', 'Floral Embroidery Kurta', 'Mirror Work Kurta',
            'Ethnic Woven Jacquard Kurta', 'Long Kurti with Palazzo', 'Short Kurti Tunic',
            'Rayon Straight Kurta', 'Cotton Linen Blend Kurta', 'Georgette Anarkali Suit',
            'Silk Blend Festive Kurta', 'Casual Daily Wear Kurti', 'Hand Block Print Kurta',
            'Tie-Dye Casual Kurta', 'Contrast Piping Straight Kurta',
            'Aari Embroidery Kurta Set', 'Lucknowi Chikankari Kurta', 'Phulkari Embroidered Kurta',
            'Printed Asymmetric Kurta', 'Digital Print Flowy Kurta'
        ];
        foreach ($kurtaNames as $i => $name) {
            $imgs = $kurtaImages[$i % count($kurtaImages)];
            $price = rand(599, 3999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Beautiful {$name} crafted from premium fabric with intricate detailing. Celebrates the rich tradition of Indian ethnic wear. Perfect for festivals, family gatherings, and special occasions.",
                'short_description' => "Beautiful ethnic {$name}",
                'category_id' => ($womenKurtaCat ?? $womenCat)->id,
                'brand_id' => $brands->get($kurtaBrands[$i % count($kurtaBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(25, 150), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL', 'XXL'], 'colors' => $womenColors,
                'tags' => ['kurta', 'ethnic', 'women', 'festive', 'traditional'],
                'gender' => 'women', 'material' => 'Cotton',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(50, 600),
                'sold_count' => rand(100, 2000), 'is_active' => true,
                'is_featured' => $i < 6, 'is_trending' => $i < 8, 'is_new_arrival' => $i < 5,
            ]);
        }

        // Women's Dresses (25 products)
        $dressImages = [['1536619', '2918346'], ['1055691', '2826900'], ['2918346', '1021693'], ['1021693', '1055691']];
        $dressBrands = ['zara', 'h-and-m', 'mango', 'global-desi', 'w-brand'];
        $dressNames = [
            'Floral Maxi Dress', 'Bodycon Party Dress', 'A-Line Midi Dress', 'Off-Shoulder Wrap Dress',
            'Shirt Dress', 'Skater Dress', 'Sleeveless Shift Dress', 'Cold Shoulder Dress',
            'Halter Neck Dress', 'Blazer Dress', 'Smocked Floral Dress', 'Tiered Ruffle Dress',
            'One-Shoulder Evening Dress', 'V-Neck Slip Dress', 'Puff Sleeve Mini Dress',
            'Tropical Print Summer Dress', 'Co-ord Set Dress', 'Lace Overlay Dress',
            'Cutout Detail Dress', 'Empire Waist Maternity Dress',
            'Boho Floral Long Dress', 'Monochrome Power Dress', 'Sequin Party Dress',
            'Satin Slip Midi Dress', 'Linen Casual Day Dress'
        ];
        foreach ($dressNames as $i => $name) {
            $imgs = $dressImages[$i % count($dressImages)];
            $price = rand(799, 5999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 55) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Stunning {$name} designed for the modern woman. Features premium fabric and elegant silhouette that flatters all body types. Perfect for parties, dates, and special occasions.",
                'short_description' => "Stunning {$name} for women",
                'category_id' => ($womenDressCat ?? $womenCat)->id,
                'brand_id' => $brands->get($dressBrands[$i % count($dressBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 120), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'colors' => $womenColors,
                'tags' => ['dress', 'women', 'party', 'casual'],
                'gender' => 'women', 'material' => 'Polyester Blend',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(30, 400),
                'sold_count' => rand(80, 1500), 'is_active' => true,
                'is_featured' => $i < 5, 'is_trending' => $i < 7, 'is_new_arrival' => $i < 5,
            ]);
        }

        // Women's Tops (20 products)
        $topImages = [['1536619', '1055691'], ['2918346', '2826900']];
        $topBrands = ['zara', 'h-and-m', 'mango', 'w-brand', 'aurelia'];
        $topNames = [
            'Solid Crop Top', 'Floral Printed Top', 'Ruffled Sleeve Blouse', 'Peplum Top',
            'Tie-Front Crop Top', 'Longline Blazer Top', 'Crochet Knit Top', 'Halter Neck Blouse',
            'Broderie Anglaise Top', 'Lace Detail Top', 'Off-Shoulder Bardot Top',
            'Satin Cowl Neck Top', 'Abstract Print Crepe Top', 'Rib Knit Tank Top',
            'Striped Shirt Top', 'Keyhole Back Blouse', 'Statement Sleeve Top',
            'Sheer Chiffon Blouse', 'Sports Bra Top', 'Mesh Insert Top'
        ];
        foreach ($topNames as $i => $name) {
            $imgs = $topImages[$i % 2];
            $price = rand(399, 2999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Trendy {$name} for women. Made from quality fabric with attention to detail. Pairs perfectly with jeans, skirts, or trousers for a complete look.",
                'short_description' => "Trendy {$name} for women",
                'category_id' => ($womenTopCat ?? $womenCat)->id,
                'brand_id' => $brands->get($topBrands[$i % count($topBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(30, 200), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['XS', 'S', 'M', 'L', 'XL'], 'colors' => $womenColors,
                'tags' => ['top', 'women', 'casual', 'trendy'],
                'gender' => 'women', 'material' => 'Cotton',
                'rating' => round(rand(37, 50) / 10, 1), 'review_count' => rand(20, 300),
                'sold_count' => rand(50, 1200), 'is_active' => true,
                'is_featured' => $i < 4, 'is_trending' => $i < 6, 'is_new_arrival' => $i < 4,
            ]);
        }

        // Women's Sarees (10 products)
        $sareeBrands = ['fabindia', 'biba', 'aurelia'];
        $sareeNames = [
            'Banarasi Silk Saree', 'Kanjeevaram Pure Silk Saree', 'Chanderi Cotton Silk Saree',
            'Printed Georgette Saree', 'Pure Cotton Tant Saree', 'Designer Embroidered Saree',
            'Linen Handloom Saree', 'Sambalpuri Ikat Saree', 'Mysore Silk Saree', 'Dhakai Jamdani Saree'
        ];
        foreach ($sareeNames as $i => $name) {
            $imgs = $kurtaImages[$i % count($kurtaImages)];
            $price = rand(1999, 19999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(15, 30) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Exquisite {$name} handcrafted by skilled artisans. Represents the timeless tradition of Indian saree weaving. Perfect for weddings, festivals, and cultural events.",
                'short_description' => "Exquisite handcrafted {$name}",
                'category_id' => $womenCat->id,
                'brand_id' => $brands->get($sareeBrands[$i % count($sareeBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(5, 50), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => ['Red', 'Blue', 'Green', 'Pink', 'Golden', 'Maroon'],
                'tags' => ['saree', 'ethnic', 'women', 'wedding', 'silk'],
                'gender' => 'women', 'material' => 'Silk',
                'rating' => round(rand(42, 50) / 10, 1), 'review_count' => rand(20, 200),
                'sold_count' => rand(20, 300), 'is_active' => true,
                'is_featured' => $i < 3, 'is_trending' => $i < 4, 'is_new_arrival' => $i < 2,
            ]);
        }

        // Women's Handbags (10 products)
        $bagImages = [['1152077', '904350'], ['904350', '1152077']];
        $bagBrands = ['zara', 'mango', 'h-and-m', 'gucci', 'versace'];
        $bagNames = [
            'Structured Tote Bag', 'Crossbody Shoulder Bag', 'Quilted Chain Bag', 'Mini Backpack Purse',
            'Leather Satchel Bag', 'Woven Straw Tote', 'Faux Leather Clutch', 'Bucket Bag',
            'Saddle Bag', 'Work Tote Laptop Bag'
        ];
        foreach ($bagNames as $i => $name) {
            $imgs = $bagImages[$i % 2];
            $price = rand(999, 12999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 40) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} crafted from high-quality faux leather. Features multiple compartments, secure zip closure, and adjustable straps. Perfect for everyday use and travel.",
                'short_description' => "Premium {$name} for women",
                'category_id' => $womenCat->id,
                'brand_id' => $brands->get($bagBrands[$i % count($bagBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(10, 80), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Brown', 'Tan', 'Red', 'Navy'],
                'tags' => ['bag', 'handbag', 'women', 'accessories'],
                'gender' => 'women', 'material' => 'Faux Leather',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(30, 300),
                'sold_count' => rand(40, 800), 'is_active' => true,
                'is_featured' => $i < 3, 'is_trending' => $i < 4, 'is_new_arrival' => $i < 2,
            ]);
        }

        // Women's Jeans (10 products)
        $womenJeansBrands = ['levis', 'h-and-m', 'zara', 'mango'];
        $womenJeansNames = [
            'High Rise Skinny Jeans', 'Bootcut Blue Jeans', 'Mom Fit Relaxed Jeans',
            'Straight Leg Cropped Jeans', 'Wide Leg Denim', 'Ripped High Waist Jeans',
            'Flared Retro Jeans', 'Jeggings Stretch Denim', 'Dark Wash Slim Fit Jeans', 'Light Blue Boyfriend Jeans'
        ];
        foreach ($womenJeansNames as $i => $name) {
            $imgs = $jeansImages[$i % 2];
            $price = rand(899, 4999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 45) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Stylish {$name} for women. Made from premium stretch denim that moves with you. Features flattering cut and comfortable mid-rise waist.",
                'short_description' => "Stylish {$name} for women",
                'category_id' => $womenCat->id,
                'brand_id' => $brands->get($womenJeansBrands[$i % count($womenJeansBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(30, 150), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => ['24', '26', '28', '30', '32', '34'], 'colors' => ['Indigo Blue', 'Black', 'Light Wash', 'Dark Indigo'],
                'tags' => ['jeans', 'denim', 'women', 'casual'],
                'gender' => 'women', 'material' => 'Stretch Denim',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(40, 400),
                'sold_count' => rand(80, 1500), 'is_active' => true,
                'is_featured' => $i < 3, 'is_trending' => $i < 4, 'is_new_arrival' => $i < 3,
            ]);
        }

        // ========================
        // SHOES (50 products)
        // ========================
        $shoesCat = $cats->get('shoes');
        $sneakerCat = $cats->get('sneakers');
        $formalCat = $cats->get('formal-shoes');
        $sportsCat = $cats->get('sports-shoes');

        $shoeImages = [
            ['2529148', '1598508'], ['1598508', '2529148'], ['19090', '1240892'],
            ['1240892', '3261069'], ['3261069', '19090']
        ];
        $shoeBrands = ['nike', 'adidas', 'puma', 'bata', 'woodland', 'red-tape', 'campus'];
        $shoeNames = [
            'Air Max Running Sneakers', 'Classic White Low Top Sneakers', 'Running Sports Shoes',
            'Slip-On Canvas Shoes', 'High Top Basketball Shoes', 'Minimalist Training Shoes',
            'Chunky Sole Fashion Sneakers', 'Retro Runner Sneakers', 'Trail Running Shoes',
            'CrossFit Training Shoes', 'Oxford Leather Formal Shoes', 'Derby Brogue Shoes',
            'Chelsea Boots', 'Monk Strap Formal Shoes', 'Loafer Slip-On Shoes',
            'Suede Desert Boots', 'Derby Wingtip Shoes', 'Cap Toe Oxford Shoes',
            'Moccasin Driving Shoes', 'Penny Loafer Shoes', 'Sandal Sliders',
            'Sports Sandals', 'Flip Flop Beach Slippers', 'EVA Foam Sliders', 'Trekking Sandals',
            'Leather Casual Shoes', 'Mesh Running Shoes', 'Zoom Training Shoes',
            'Indoor Football Shoes', 'Badminton Sports Shoes', 'Hiking Boot',
            'Waterproof Trek Shoes', 'Wedge Heel Sandals', 'Block Heel Pumps',
            'Platform Heels', 'Kitten Heel Mules', 'Ballet Flats', 'Strappy Sandals',
            'Espadrilles Wedges', 'T-Strap Heels', 'Knee High Boots',
            'Ankle Strap Sandals', 'Nude Pointed Flats', 'Silver Party Heels',
            'Embellished Sandals', 'Wedge Espadrilles', 'Slingback Heels',
            'Comfort Walking Shoes', 'Orthopedic Sandals', 'Wide Fit Sneakers'
        ];
        foreach ($shoeNames as $i => $name) {
            $imgs = $shoeImages[$i % count($shoeImages)];
            $price = rand(799, 11999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            $isWomen = $i > 30;
            $cat = $i < 10 ? ($sneakerCat ?? $shoesCat) : ($i < 20 ? ($formalCat ?? $shoesCat) : ($sportsCat ?? $shoesCat));
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} engineered for performance and style. Features advanced cushioning, durable outsole, and breathable mesh upper. Suitable for various activities.",
                'short_description' => "Premium {$name}",
                'category_id' => ($cat ?? $shoesCat)->id,
                'brand_id' => $brands->get($shoeBrands[$i % count($shoeBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 150), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => $shoeSizes, 'colors' => ['Black', 'White', 'Grey', 'Red', 'Navy Blue'],
                'tags' => ['shoes', 'footwear', $isWomen ? 'women' : 'men'],
                'gender' => $isWomen ? 'women' : 'men',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(40, 500),
                'sold_count' => rand(100, 2000), 'is_active' => true,
                'is_featured' => $i < 8, 'is_trending' => $i < 10, 'is_new_arrival' => $i < 6,
            ]);
        }

        // ========================
        // WATCHES (50 products)
        // ========================
        $watchesCat = $cats->get('watches');
        $watchImages = [
            ['190819', '277390'], ['277390', '9978722'], ['9978722', '190819'], ['2113855', '190819']
        ];
        $watchBrands = ['fossil', 'titan', 'casio', 'seiko', 'fastrack', 'noise', 'fire-boltt', 'samsung', 'apple'];
        $watchNames = [
            'Classic Chronograph Watch', 'Minimalist Leather Strap Watch', 'Stainless Steel Sport Watch',
            'Rose Gold Analogue Watch', 'Digital Smartwatch', 'Multi-Function Pilot Watch',
            'Automatic Mechanical Watch', 'Skeleton Dial Watch', 'Solar Powered Watch',
            'Diver\'s Water Resistant Watch', 'Slim Dress Watch', 'Dual Time Zone Watch',
            'Military Tactical Watch', 'Wooden Case Watch', 'Ceramic Band Watch',
            'Smart Fitness Tracker Watch', 'Women\'s Diamond Bezel Watch', 'Couple Watch Set',
            'Vintage Style Retrograde Watch', 'Luminous Night Watch',
            'Steel Mesh Band Watch', 'Rubber Band Sports Watch', 'Titanium Lightweight Watch',
            'GPS Running Watch', 'Heart Rate Monitor Smartwatch', 'Temperature Sensor Watch',
            'Tachymeter Racing Watch', 'Tourbillon Inspired Watch', 'Moon Phase Watch',
            'Perpetual Calendar Watch', 'Crystal Studded Women Watch', 'Floral Print Strap Watch',
            'Gold Tone Bangle Watch', 'Braided Band Watch', 'Embossed Leather Watch',
            'Two-Tone Metal Watch', 'Japanese Movement Watch', 'Swiss Movement Watch',
            'Flyback Chronograph Watch', 'Regatta Sailing Watch', 'Pulsometer Watch',
            'Altimeter Watch', 'Compass Watch', 'Thermometer Watch',
            'World Time Watch', 'Countdown Timer Watch', 'Alarm Watch',
            'Illuminated Dial Watch', 'Curved Crystal Watch', 'Ultra-Thin Watch'
        ];
        foreach ($watchNames as $i => $name) {
            $imgs = $watchImages[$i % count($watchImages)];
            $price = rand(999, 39999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(15, 40) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            $isWomen = $i > 30;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Precision-crafted {$name} featuring high-quality movement and premium materials. A perfect blend of form and function. Makes an excellent gift for special occasions.",
                'short_description' => "Precision-crafted {$name}",
                'category_id' => $watchesCat->id,
                'brand_id' => $brands->get($watchBrands[$i % count($watchBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(10, 100), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Silver', 'Gold', 'Rose Gold', 'Brown'],
                'tags' => ['watch', $isWomen ? 'women' : 'men', 'accessories'],
                'gender' => $isWomen ? 'women' : 'men',
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(30, 400),
                'sold_count' => rand(50, 1000), 'is_active' => true,
                'is_featured' => $i < 8, 'is_trending' => $i < 10, 'is_new_arrival' => $i < 6,
            ]);
        }

        // ========================
        // ELECTRONICS (50 products)
        // ========================
        $elecCat = $cats->get('electronics');
        $phoneCat = $cats->get('smartphones');
        $laptopCat = $cats->get('laptops');
        $headphoneCat = $cats->get('headphones');
        $chargerCat = $cats->get('chargers');

        $elecImages = [
            ['788946', '47261'], ['47261', '699122'], ['18105', '1229861'],
            ['1229861', '2148216'], ['577769', '3394650'], ['3394650', '1649771']
        ];
        $elecBrands = ['samsung', 'apple', 'oneplus', 'realme', 'boat', 'sony', 'jbl'];
        $elecProducts = [
            // Smartphones
            ['Samsung Galaxy S24 Ultra 5G', 'smartphone', 89999, 79999, $phoneCat, ['788946', '47261'], ['phone', 'samsung', '5g', 'android'], 'unisex'],
            ['Apple iPhone 15 Pro Max', 'smartphone', 149900, null, $phoneCat, ['699122', '788946'], ['iphone', 'apple', '5g', 'ios'], 'unisex'],
            ['OnePlus 12 5G', 'smartphone', 64999, 59999, $phoneCat, ['47261', '699122'], ['phone', 'oneplus', '5g'], 'unisex'],
            ['Realme 12 Pro+', 'smartphone', 29999, 26999, $phoneCat, ['788946', '47261'], ['phone', 'realme', '5g'], 'unisex'],
            ['Samsung Galaxy A55 5G', 'smartphone', 38999, 34999, $phoneCat, ['699122', '47261'], ['phone', 'samsung', 'midrange'], 'unisex'],
            ['Realme Narzo 70 Pro', 'smartphone', 19999, 17999, $phoneCat, ['788946', '699122'], ['phone', 'realme'], 'unisex'],
            ['OnePlus Nord CE4', 'smartphone', 24999, 22999, $phoneCat, ['47261', '788946'], ['phone', 'oneplus'], 'unisex'],
            ['Samsung Galaxy M35', 'smartphone', 20999, 18999, $phoneCat, ['699122', '788946'], ['phone', 'samsung'], 'unisex'],
            // Laptops
            ['Apple MacBook Air M3', 'laptop', 114900, null, $laptopCat, ['18105', '1229861'], ['laptop', 'apple', 'macbook'], 'unisex'],
            ['Dell XPS 15 Laptop', 'laptop', 149990, 134990, $laptopCat, ['1229861', '2148216'], ['laptop', 'dell'], 'unisex'],
            ['HP Pavilion 15 Laptop', 'laptop', 54990, 49990, $laptopCat, ['2148216', '18105'], ['laptop', 'hp'], 'unisex'],
            ['Lenovo IdeaPad Slim 5', 'laptop', 49990, 44990, $laptopCat, ['18105', '2148216'], ['laptop', 'lenovo'], 'unisex'],
            ['ASUS VivoBook 15', 'laptop', 44990, 39990, $laptopCat, ['1229861', '18105'], ['laptop', 'asus'], 'unisex'],
            ['Acer Aspire 5 Laptop', 'laptop', 38990, 34990, $laptopCat, ['2148216', '1229861'], ['laptop', 'acer'], 'unisex'],
            // Headphones
            ['Sony WH-1000XM5 Headphones', 'headphone', 29990, 24990, $headphoneCat, ['577769', '3394650'], ['headphones', 'sony', 'wireless', 'anc'], 'unisex'],
            ['boAt Rockerz 550 Headphones', 'headphone', 2990, 1990, $headphoneCat, ['3394650', '1649771'], ['headphones', 'boat', 'wireless'], 'unisex'],
            ['JBL Tune 770NC', 'headphone', 7999, 5999, $headphoneCat, ['1649771', '577769'], ['headphones', 'jbl', 'anc'], 'unisex'],
            ['Apple AirPods Pro 2nd Gen', 'headphone', 24900, null, $headphoneCat, ['577769', '1649771'], ['earbuds', 'apple', 'anc'], 'unisex'],
            ['boAt Airdopes 131 Pro TWS', 'headphone', 1299, 999, $headphoneCat, ['3394650', '577769'], ['earbuds', 'boat', 'tws'], 'unisex'],
            ['Sony WF-1000XM5 Earbuds', 'headphone', 19990, 16990, $headphoneCat, ['1649771', '3394650'], ['earbuds', 'sony', 'anc'], 'unisex'],
            // Chargers
            ['65W Super Fast Charger USB-C', 'charger', 2499, 1999, $chargerCat, ['788946', '699122'], ['charger', 'usb-c', 'fast'], 'unisex'],
            ['20W Apple Compatible Charger', 'charger', 1999, 1599, $chargerCat, ['699122', '47261'], ['charger', 'apple', 'usb-c'], 'unisex'],
            ['100W GaN Multi-Port Charger', 'charger', 3999, 2999, $chargerCat, ['47261', '699122'], ['charger', 'gan', 'fast'], 'unisex'],
            ['Wireless MagSafe Charger', 'charger', 3499, 2799, $chargerCat, ['788946', '47261'], ['charger', 'wireless', 'magsafe'], 'unisex'],
            ['10000mAh Power Bank', 'charger', 1999, 1499, $chargerCat, ['699122', '788946'], ['powerbank', 'portable'], 'unisex'],
            // Speakers
            ['JBL Charge 5 Speaker', 'speaker', 14999, 12999, $elecCat, ['577769', '3394650'], ['speaker', 'jbl', 'bluetooth', 'portable'], 'unisex'],
            ['Sony SRS-XB43 Speaker', 'speaker', 14990, 11990, $elecCat, ['3394650', '577769'], ['speaker', 'sony', 'bass'], 'unisex'],
            ['boAt Stone 1200 Speaker', 'speaker', 3999, 2999, $elecCat, ['1649771', '577769'], ['speaker', 'boat', 'portable'], 'unisex'],
        ];

        $elecDescs = [
            'smartphone' => 'Flagship smartphone with advanced camera system, powerful processor, and all-day battery. Features cutting-edge technology for the ultimate mobile experience.',
            'laptop' => 'High-performance laptop with fast processor, ample RAM, and brilliant display. Perfect for work, creative projects, and entertainment.',
            'headphone' => 'Premium audio experience with crystal-clear sound, deep bass, and comfortable over-ear design. Enjoy your music the way it was meant to be heard.',
            'charger' => 'Fast and efficient charging solution compatible with multiple devices. Features advanced safety protections including overcharge and short circuit protection.',
            'speaker' => 'Immersive 360° sound with powerful bass and crisp highs. Waterproof and dustproof design perfect for indoor and outdoor use.',
        ];

        foreach ($elecProducts as $i => $p) {
            [$name, $type, $price, $salePrice, $cat, $imgIds, $tags, $gender] = $p;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            $brand = $brands->get($elecBrands[$i % count($elecBrands)]);
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => $elecDescs[$type] ?? "Premium {$name} with advanced features and premium build quality.",
                'short_description' => "Premium {$name}",
                'category_id' => ($cat ?? $elecCat)->id,
                'brand_id' => $brand?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(10, 80), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgIds[0]),
                'images' => [$this->img($imgIds[0], 'w=800'), $this->img($imgIds[1], 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Silver', 'White'],
                'tags' => $tags, 'gender' => $gender,
                'rating' => round(rand(38, 50) / 10, 1), 'review_count' => rand(50, 800),
                'sold_count' => rand(50, 1500), 'is_active' => true,
                'is_featured' => $i < 8, 'is_trending' => $i < 10, 'is_new_arrival' => $i < 5,
            ]);
        }

        // More Electronics to reach 50
        $extraElecNames = [
            ['iPhone 14 128GB', 2999999, 2749900, 'smartphone', '788946', '699122', ['iphone', 'apple']],
            ['Samsung 55" 4K Smart TV', 5999900, 5299900, 'tv', '699122', '47261', ['tv', 'samsung', '4k']],
            ['OnePlus 11 12GB 256GB', 5999900, 5499900, 'smartphone', '788946', '699122', ['phone', 'oneplus']],
            ['Realme GT Neo5 5G', 2999900, 2699900, 'smartphone', '47261', '788946', ['phone', 'realme']],
            ['boAt Bassheads 900', 199900, 149900, 'headphone', '577769', '3394650', ['earphone', 'boat']],
            ['Noise ColorFit Pro 4', 499900, 299900, 'smartwatch', '190819', '277390', ['smartwatch', 'noise']],
            ['Fire-Boltt Phoenix Smartwatch', 249900, 199900, 'smartwatch', '277390', '190819', ['smartwatch']],
            ['Canon DSLR Camera EOS', 5999900, 5499900, 'camera', '699122', '788946', ['camera', 'canon']],
            ['GoPro Hero 11 Black', 3999900, 3499900, 'camera', '699122', '47261', ['camera', 'gopro']],
            ['Kindle Paperwhite 16GB', 1599900, 1399900, 'ereader', '18105', '1229861', ['kindle', 'ereader']],
            ['Apple iPad Air M2', 7499900, null, 'tablet', '18105', '2148216', ['ipad', 'apple', 'tablet']],
            ['Samsung Galaxy Tab S9', 8299900, 7299900, 'tablet', '2148216', '18105', ['samsung', 'tablet']],
            ['Logitech MX Master 3S', 999900, 849900, 'mouse', '699122', '788946', ['mouse', 'logitech']],
            ['Mechanical Gaming Keyboard', 399900, 299900, 'keyboard', '699122', '47261', ['keyboard', 'gaming']],
            ['Samsung 27" Monitor IPS', 2299900, 1999900, 'monitor', '699122', '788946', ['monitor', 'samsung']],
            ['TP-Link WiFi Router AC1750', 299900, 249900, 'router', '699122', '788946', ['router', 'wifi']],
            ['WD 2TB External HDD', 449900, 399900, 'storage', '699122', '47261', ['harddisk', 'wd']],
            ['SanDisk 128GB Pen Drive', 149900, 99900, 'storage', '47261', '699122', ['usb', 'pendrive']],
            ['Anker 10000mAh PowerCore', 199900, 149900, 'powerbank', '788946', '699122', ['powerbank', 'anker']],
            ['Noise Buds VS106 TWS', 199900, 149900, 'earbuds', '577769', '3394650', ['earbuds', 'noise']],
            ['Smart Bulb 9W WiFi LED', 79900, 59900, 'smarthome', '699122', '788946', ['bulb', 'smart']],
            ['Smart Door Bell Video', 499900, 399900, 'smarthome', '699122', '47261', ['doorbell', 'smart']],
        ];
        foreach ($extraElecNames as $i => $p) {
            [$name, $price, $salePrice, $type, $img1, $img2, $tags] = $p;
            $price = $price / 100;
            $salePrice = $salePrice ? $salePrice / 100 : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} with advanced features and premium build quality. High performance and reliability for all your needs.",
                'short_description' => "Premium {$name}",
                'category_id' => $elecCat->id,
                'brand_id' => $brands->get($elecBrands[$i % count($elecBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(5, 60), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($img1),
                'images' => [$this->img($img1, 'w=800'), $this->img($img2, 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Silver', 'White'],
                'tags' => $tags, 'gender' => 'unisex',
                'rating' => round(rand(37, 50) / 10, 1), 'review_count' => rand(20, 500),
                'sold_count' => rand(30, 800), 'is_active' => true,
                'is_featured' => $i < 5, 'is_trending' => $i < 7, 'is_new_arrival' => $i < 4,
            ]);
        }

        // ========================
        // BEAUTY PRODUCTS (50 products)
        // ========================
        $beautyCat = $cats->get('beauty');
        $beautyImages = [
            ['2533266', '3373736'], ['3373736', '1115128'], ['1115128', '2533266'],
            ['2113855', '2533266'], ['3373736', '2113855']
        ];
        $beautyBrands = ['lakme', 'maybelline', 'loreal', 'nykaa', 'mac-cosmetics', 'forest-essentials', 'biotique', 'himalaya'];
        $beautyProducts = [
            // Skincare
            'Vitamin C Brightening Serum', 'Hyaluronic Acid Moisturizer', 'SPF 50 Sunscreen Lotion',
            'Retinol Anti-Aging Night Cream', 'Niacinamide Face Serum', 'Clay Face Mask',
            'Rose Water Toner', 'Salicylic Acid Face Wash', 'Under Eye Cream', 'Sheet Face Mask Pack',
            'Aloe Vera Gel 100%', 'Vitamin E Oil', 'Kojic Acid Cream', 'Ceramide Moisturizer',
            'AHA BHA Peeling Solution',
            // Makeup
            'Matte Lipstick Red', 'Cushion BB Cream Foundation', 'Mascara Volume Boost',
            'Kajal Waterproof Eye Liner', 'Eyeshadow Palette 12 Colors', 'Blush On Powder Compact',
            'Highlighter Glow Powder', 'Setting Powder Translucent', 'Foundation Liquid Full Coverage',
            'Concealer Stick', 'Lip Liner Nude', 'Brow Pomade', 'Eyelash Curler Pro',
            'Contour Palette', 'Primer Mattifying',
            // Hair Care
            'Keratin Smooth Shampoo', 'Argan Oil Hair Serum', 'Hair Mask Deep Conditioning',
            'Onion Black Seed Hair Oil', 'Biotin Hair Growth Serum', 'Anti-Dandruff Shampoo',
            'Color Protect Conditioner', 'Dry Shampoo Instant Refresh', 'Hair Growth Oil',
            'Sulfate-Free Natural Shampoo',
            // Body Care
            'Coffee Body Scrub Exfoliator', 'Shea Butter Body Lotion', 'Shower Gel Refreshing',
            'Perfume Floral Eau De Parfum', 'Deodorant Roll-On 48h', 'Lip Balm SPF',
            'Hand Cream Intensive Repair', 'Foot Cream Healing', 'Body Butter Whipped',
            'Bath Salt Lavender Relaxing',
            // Fragrances
            'Luxury Eau De Parfum 100ml', 'Woody Musk Cologne Men', 'Floral Rose Perfume Women',
            'Fresh Citrus Eau De Toilette', 'Oriental Oud Perfume'
        ];
        foreach ($beautyProducts as $i => $name) {
            $imgs = $beautyImages[$i % count($beautyImages)];
            $price = rand(199, 4999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} formulated with high-quality ingredients. Dermatologically tested and suitable for all skin types. Free from harmful chemicals. Cruelty-free and vegan.",
                'short_description' => "Premium {$name} for beautiful skin",
                'category_id' => $beautyCat->id,
                'brand_id' => $brands->get($beautyBrands[$i % count($beautyBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(30, 200), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => null,
                'tags' => ['beauty', 'skincare', 'makeup'],
                'gender' => $i < 30 ? 'women' : 'unisex',
                'rating' => round(rand(37, 50) / 10, 1), 'review_count' => rand(20, 400),
                'sold_count' => rand(50, 1000), 'is_active' => true,
                'is_featured' => $i < 8, 'is_trending' => $i < 10, 'is_new_arrival' => $i < 6,
            ]);
        }

        // ========================
        // ACCESSORIES (30 products)
        // ========================
        $accessCat = $cats->get('accessories');
        $accessImages = [['1152077', '904350'], ['904350', '1152077'], ['2113855', '190819']];
        $accessBrands = ['fossil', 'fastrack', 'h-and-m', 'zara', 'tommy-hilfiger'];
        $accessProducts = [
            'Aviator Sunglasses UV400', 'Wayfarer Style Sunglasses', 'Polarized Sports Sunglasses',
            'Cat Eye Fashion Sunglasses', 'Round Retro Sunglasses', 'Sports Band Wristband',
            'Leather Bifold Wallet', 'RFID Blocking Card Holder', 'Canvas Travel Wallet',
            'Premium Leather Belt', 'Woven Canvas Belt', 'Reversible Leather Belt',
            'Silk Neck Tie', 'Printed Pocket Square', 'Bow Tie Set', 'Silver Bracelet',
            'Gold Chain Necklace', 'Pearl Drop Earrings', 'Stud Diamond Earrings',
            'Ankle Bracelet', 'Signet Ring Gold', 'Stainless Steel Chain', 'Charm Bracelet',
            'Hair Accessories Set', 'Bobby Pins Set', 'Silk Scrunchie Pack', 'Bandana Scarf',
            'Laptop Sleeve 15 inch', 'Gym Drawstring Bag', 'Fanny Pack Waist Bag'
        ];
        foreach ($accessProducts as $i => $name) {
            $imgs = $accessImages[$i % count($accessImages)];
            $price = rand(299, 5999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 50) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Premium {$name} crafted with attention to detail. High-quality materials ensure long-lasting use. A must-have accessory to complete your look.",
                'short_description' => "Premium {$name}",
                'category_id' => $accessCat->id,
                'brand_id' => $brands->get($accessBrands[$i % count($accessBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 150), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Brown', 'Gold', 'Silver'],
                'tags' => ['accessories', 'fashion'],
                'gender' => $i > 15 ? 'women' : 'unisex',
                'rating' => round(rand(37, 49) / 10, 1), 'review_count' => rand(10, 200),
                'sold_count' => rand(20, 500), 'is_active' => true,
                'is_featured' => $i < 6, 'is_trending' => $i < 8, 'is_new_arrival' => $i < 4,
            ]);
        }

        // ========================
        // SPORTS (20 products)
        // ========================
        $sportsCatMain = $cats->get('sports');
        $sportsImages = [['2294354', '2529148'], ['2529148', '2294354']];
        $sportsBrands = ['nike', 'adidas', 'puma', 'decathlon', 'wildcraft'];
        $sportsProducts = [
            'Yoga Mat Non-Slip 6mm', 'Resistance Bands Set 5pc', 'Adjustable Dumbbell 5-25kg',
            'Jump Rope Speed Skipping', 'Foam Roller Massage', 'Gym Gloves Weight Lifting',
            'Sports Water Bottle 1L', 'Protein Shaker Bottle', 'Running Belt Phone Holder',
            'Compression Knee Support', 'Sports Socks 3 Pack', 'Gym Drawstring Bag',
            'Training Cones Set', 'Agility Ladder Sports', 'Medicine Ball 5kg',
            'Pull Up Bar Door Frame', 'Ab Roller Core Wheel', 'Battle Rope 15m',
            'Punching Bag Boxing', 'Indoor Cycling Gloves'
        ];
        foreach ($sportsProducts as $i => $name) {
            $imgs = $sportsImages[$i % 2];
            $price = rand(399, 9999);
            $salePrice = rand(0, 1) ? round($price * (1 - rand(20, 45) / 100)) : null;
            $discount = $salePrice ? round(($price - $salePrice) / $price * 100) : 0;
            Product::create([
                'name' => $name, 'slug' => $this->makeSlug($name),
                'description' => "Professional-grade {$name} for fitness enthusiasts. Designed to help you achieve your fitness goals with maximum efficiency and safety.",
                'short_description' => "Professional {$name} for fitness",
                'category_id' => ($sportsCatMain ?? $elecCat)->id,
                'brand_id' => $brands->get($sportsBrands[$i % count($sportsBrands)])?->id,
                'price' => $price, 'sale_price' => $salePrice, 'discount_percent' => $discount,
                'stock_quantity' => rand(20, 100), 'sku' => $this->makeSku(),
                'thumbnail' => $this->img($imgs[0]),
                'images' => [$this->img($imgs[0], 'w=800'), $this->img($imgs[1], 'w=800')],
                'sizes' => null, 'colors' => ['Black', 'Grey', 'Blue', 'Red'],
                'tags' => ['sports', 'fitness', 'gym'],
                'gender' => 'unisex',
                'rating' => round(rand(38, 49) / 10, 1), 'review_count' => rand(30, 300),
                'sold_count' => rand(40, 600), 'is_active' => true,
                'is_featured' => $i < 5, 'is_trending' => $i < 6, 'is_new_arrival' => $i < 4,
            ]);
        }
    }
}
