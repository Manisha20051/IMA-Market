<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Stall;
use App\Models\User;
use Database\Seeders\SuperAdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarketplaceRoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_stalls_page_is_public_customer_route(): void
    {
        $this->get('/stalls')->assertOk();
        $this->get('/stalls')->assertViewIs('stalls.index');
    }

    public function test_seller_register_is_public_not_super_admin(): void
    {
        $this->get('/seller/apply')->assertOk();
        $this->get('/seller/apply')->assertViewIs('seller.apply');
    }

    public function test_super_admin_cannot_access_seller_dashboard(): void
    {
        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);

        $this->actingAs($admin)
            ->get('/seller/dashboard')
            ->assertRedirect(route('super-admin.dashboard'));
    }

    public function test_customer_stalls_route_name_points_to_marketplace(): void
    {
        $this->assertEquals(url('/stalls'), route('stalls.index'));
    }

    public function test_portal_login_routes_are_available(): void
    {
        $this->get('/seller/login')->assertOk();
        $this->get('/super-admin/login')->assertOk();
    }

    public function test_designated_super_admin_can_login_only_to_platform_console(): void
    {
        $this->seed(SuperAdminSeeder::class);

        $this->post('/super-admin/login', [
            'email' => config('marketplace.super_admin_email'),
            'password' => env('SUPER_ADMIN_PASSWORD', 'Admin@IMA2026!'),
        ])->assertRedirect(route('super-admin.dashboard'));

        $this->get('/super-admin/dashboard')
            ->assertOk()
            ->assertSee('Seller Applications')
            ->assertSee('Orders Monitor')
            ->assertSee('Coupons')
            ->assertSee('Analytics')
            ->assertDontSee('Categories')
            ->assertDontSee('Security Logs');

        $this->get('/super-admin/orders-monitor')->assertOk();
        $this->get('/super-admin/coupons')->assertOk();
        $this->get('/super-admin/categories')->assertNotFound();
        $this->get('/super-admin/security-logs')->assertNotFound();
        $this->get('/super-admin/orders')->assertNotFound();
        $this->get('/super-admin/products')->assertNotFound();
        $this->patch('/super-admin/orders-monitor/1/status', ['status' => 'shipped'])->assertNotFound();
    }

    public function test_super_admin_coupons_do_not_expose_seller_owned_coupons(): void
    {
        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);
        $seller = User::factory()->create(['role' => User::ROLE_SELLER]);
        $stall = Stall::factory()->approved()->create(['owner_id' => $seller->id]);
        $platformCoupon = Coupon::create(['code' => 'PLATFORM10', 'type' => 'percent', 'value' => 10]);
        $sellerCoupon = Coupon::create(['code' => 'SELLER10', 'type' => 'percent', 'value' => 10, 'stall_id' => $stall->id]);

        $this->actingAs($admin)
            ->get('/super-admin/coupons')
            ->assertOk()
            ->assertSee($platformCoupon->code)
            ->assertDontSee($sellerCoupon->code);

        $this->get(route('super-admin.coupons.edit', $sellerCoupon))->assertNotFound();
    }
}
