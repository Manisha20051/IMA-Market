<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use App\Models\User;
use App\Services\SearchService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogSearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seedCatalogFixture();
    }

    public function test_kurta_search_only_returns_kurtas(): void
    {
        $service = app(SearchService::class);
        $results = $service->query('kurta')->get();

        $this->assertGreaterThan(0, $results->count());
        foreach ($results as $product) {
            $name = strtolower($product->name);
            $this->assertTrue(
                str_contains($name, 'kurta') || str_contains($name, 'kurti')
                    || in_array($product->product_type, ['kurta', 'kurti'], true),
                "Unexpected product for kurta search: {$product->name}"
            );
            $this->assertNotEquals('shirt', $product->product_type);
        }
    }

    public function test_shirt_search_only_returns_shirts(): void
    {
        $results = app(SearchService::class)->query('shirt')->get();

        $this->assertGreaterThan(0, $results->count());
        foreach ($results as $product) {
            $this->assertEquals('shirt', $product->product_type);
        }
    }

    public function test_sneakers_search_only_returns_footwear(): void
    {
        $results = app(SearchService::class)->query('sneakers')->get();

        $this->assertGreaterThan(0, $results->count());
        foreach ($results as $product) {
            $this->assertContains($product->product_type, ['sneakers', 'shoes', 'footwear']);
        }
    }

    public function test_crop_top_search_stays_in_women_tops(): void
    {
        $results = app(SearchService::class)->query('crop top')->get();

        $this->assertGreaterThan(0, $results->count());
        foreach ($results as $product) {
            $this->assertContains($product->product_type, ['crop-top', 'top']);
            $this->assertEquals('women', $product->gender);
        }
    }

    private function seedCatalogFixture(): void
    {
        $seller = User::factory()->create(['role' => User::ROLE_SELLER]);
        $stall = Stall::factory()->approved()->create(['owner_id' => $seller->id]);
        $seller->update(['stall_id' => $stall->id]);
        $women = Category::create(['name' => 'Women', 'slug' => 'women', 'is_active' => true]);
        $kurtas = Category::create(['name' => 'Kurtas', 'slug' => 'women-kurtas', 'parent_id' => $women->id, 'is_active' => true]);
        $tops = Category::create(['name' => 'Tops', 'slug' => 'women-tops', 'parent_id' => $women->id, 'is_active' => true]);
        $men = Category::create(['name' => 'Men', 'slug' => 'men', 'is_active' => true]);
        $shirts = Category::create(['name' => 'Shirts', 'slug' => 'men-shirts', 'parent_id' => $men->id, 'is_active' => true]);
        $shoes = Category::create(['name' => 'Shoes', 'slug' => 'shoes', 'is_active' => true]);
        $sneakers = Category::create(['name' => 'Sneakers', 'slug' => 'sneakers', 'parent_id' => $shoes->id, 'is_active' => true]);
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);

        Product::create([
            'name' => 'Floral Cotton Kurta', 'slug' => 'floral-kurta', 'description' => 'Kurta',
            'category_id' => $kurtas->id, 'price' => 999, 'sku' => 'K1', 'thumbnail' => 'https://example.com/k.jpg',
            'gender' => 'women', 'product_type' => 'kurti', 'tags' => ['kurta', 'women', 'ethnic'], 'is_active' => true,
        ]);
        Product::create([
            'name' => 'Blue Formal Shirt', 'slug' => 'blue-shirt', 'description' => 'Shirt',
            'category_id' => $shirts->id, 'price' => 1299, 'sku' => 'S1', 'thumbnail' => 'https://example.com/s.jpg',
            'gender' => 'men', 'product_type' => 'shirt', 'tags' => ['shirt', 'men'], 'is_active' => true,
        ]);
        Product::create([
            'name' => 'Running Sneakers White', 'slug' => 'run-sneaker', 'description' => 'Shoes',
            'category_id' => $sneakers->id, 'price' => 2999, 'sku' => 'SN1', 'thumbnail' => 'https://example.com/sn.jpg',
            'gender' => 'unisex', 'product_type' => 'sneakers', 'tags' => ['sneakers', 'running'], 'is_active' => true,
        ]);
        Product::create([
            'name' => 'Pink Crop Top', 'slug' => 'pink-crop', 'description' => 'Top',
            'category_id' => $tops->id, 'price' => 499, 'sku' => 'T1', 'thumbnail' => 'https://example.com/t.jpg',
            'gender' => 'women', 'product_type' => 'crop-top', 'tags' => ['crop-top', 'women'], 'is_active' => true,
        ]);
        Product::create([
            'name' => 'Smartphone Pro Max', 'slug' => 'phone-1', 'description' => 'Phone',
            'category_id' => $electronics->id, 'price' => 49999, 'sku' => 'P1', 'thumbnail' => 'https://example.com/p.jpg',
            'gender' => 'unisex', 'product_type' => 'phone', 'tags' => ['phone'], 'is_active' => true,
        ]);

        Product::query()->update(['seller_id' => $seller->id, 'stall_id' => $stall->id]);
    }
}
