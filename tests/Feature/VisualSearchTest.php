<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class VisualSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_visual_search_rejects_invalid_file(): void
    {
        $response = $this->postJson(route('visual.search'), [
            'image' => UploadedFile::fake()->create('doc.pdf', 100),
        ]);

        $response->assertStatus(422);
    }

    public function test_visual_search_returns_category_filtered_results(): void
    {
        $seller = User::factory()->create(['role' => User::ROLE_SELLER]);
        $stall = Stall::factory()->approved()->create(['owner_id' => $seller->id]);
        $seller->update(['stall_id' => $stall->id]);
        $parent = Category::create(['name' => 'Women', 'slug' => 'women', 'is_active' => true]);
        $tops = Category::create(['name' => 'Tops', 'slug' => 'women-tops', 'parent_id' => $parent->id, 'is_active' => true]);
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);

        Product::create([
            'name' => 'Pink Crop Top',
            'slug' => 'pink-crop-top-test',
            'description' => 'Women casual crop top',
            'category_id' => $tops->id,
            'price' => 599,
            'sku' => 'TOP-001',
            'thumbnail' => 'https://example.com/top.jpg',
            'gender' => 'women',
            'product_type' => 'crop-top',
            'subcategory' => 'crop-tops',
            'style' => 'casual',
            'dominant_color' => 'pink',
            'tags' => ['crop-top', 'women', 'pink', 'casual'],
            'stock_quantity' => 10,
            'is_active' => true,
            'seller_id' => $seller->id,
            'stall_id' => $stall->id,
        ]);

        Product::create([
            'name' => 'Smartphone X Pro',
            'slug' => 'phone-test',
            'description' => 'Latest phone',
            'category_id' => $electronics->id,
            'price' => 29999,
            'sku' => 'PHN-001',
            'thumbnail' => 'https://example.com/phone.jpg',
            'gender' => 'unisex',
            'product_type' => 'electronics',
            'tags' => ['phone', 'electronics'],
            'stock_quantity' => 5,
            'is_active' => true,
            'seller_id' => $seller->id,
            'stall_id' => $stall->id,
        ]);

        $file = UploadedFile::fake()->image('crop-top-pink.jpg', 400, 600);

        $response = $this->post(route('visual.search'), [
            'image' => $file,
            'hint'  => 'top',
        ]);

        $response->assertOk();
        $response->assertJsonPath('success', true);
        $data = $response->json();

        $this->assertGreaterThan(0, $data['count']);
        foreach ($data['products'] as $product) {
            $this->assertStringNotContainsString('phone', strtolower($product['name']));
        }
    }
}
