<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SellerOwnershipTest extends TestCase
{
    use RefreshDatabase;

    public function test_seller_created_product_is_owned_by_their_stall_and_account(): void
    {
        [$seller, $stall] = $this->approvedSeller();
        $category = Category::create(['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true]);

        $this->actingAs($seller)->post(route('seller.products.store'), [
            'name' => 'Seller Product',
            'description' => 'Product supplied by this verified seller.',
            'category_id' => $category->id,
            'price' => 499,
            'stock_quantity' => 10,
            'sku' => 'SELLER-001',
            'thumbnail' => 'https://example.com/product.jpg',
            'gender' => 'unisex',
            'is_active' => '1',
        ])->assertRedirect(route('seller.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Seller Product',
            'seller_id' => $seller->id,
            'stall_id' => $stall->id,
        ]);
    }

    public function test_other_seller_and_super_admin_cannot_edit_a_seller_product(): void
    {
        [$seller, $stall] = $this->approvedSeller();
        [$otherSeller] = $this->approvedSeller();
        $category = Category::create(['name' => 'Fashion', 'slug' => 'fashion', 'is_active' => true]);
        $product = Product::create([
            'name' => 'Owned Product',
            'slug' => 'owned-product',
            'description' => 'Owned listing.',
            'category_id' => $category->id,
            'price' => 499,
            'stock_quantity' => 10,
            'sku' => 'OWN-001',
            'thumbnail' => 'https://example.com/product.jpg',
            'gender' => 'unisex',
            'is_active' => true,
            'seller_id' => $seller->id,
            'stall_id' => $stall->id,
        ]);

        $this->actingAs($otherSeller)->get(route('seller.products.edit', $product))->assertForbidden();

        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email'),
            'role' => User::ROLE_SUPER_ADMIN,
        ]);
        $this->actingAs($admin)->get(route('seller.products.edit', $product))
            ->assertRedirect(route('super-admin.dashboard'));
    }

    private function approvedSeller(): array
    {
        $seller = User::factory()->create(['role' => User::ROLE_SELLER]);
        $stall = Stall::factory()->approved()->create(['owner_id' => $seller->id]);
        $seller->update(['stall_id' => $stall->id]);

        return [$seller, $stall];
    }
}
