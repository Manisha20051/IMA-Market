<?php

namespace Tests\Feature;

use App\Models\Stall;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SellerApplicationWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake('local');
    }

    public function test_seller_application_appears_in_super_admin_list(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $stall = Stall::factory()->create(['owner_id' => $owner->id]);

        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);

        $this->actingAs($admin)
            ->get('/super-admin/sellers')
            ->assertOk()
            ->assertSee($stall->name)
            ->assertSee($owner->name);
    }

    public function test_only_super_admin_can_preview_private_aadhaar_document(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        Storage::disk('local')->put('verification/aadhaar/private-front.jpg', 'protected-kyc-file');
        $stall = Stall::factory()->create([
            'owner_id' => $owner->id,
            'aadhaar_front' => 'verification/aadhaar/private-front.jpg',
        ]);

        $this->actingAs($owner)
            ->get(route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_front']))
            ->assertForbidden();

        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);

        $response = $this->actingAs($admin)
            ->get(route('super-admin.seller-applications.documents.show', [$stall, 'aadhaar_front']))
            ->assertOk();

        $this->assertSame('protected-kyc-file', $response->streamedContent());
    }

    public function test_new_seller_can_submit_application_and_see_pending_page(): void
    {
        $response = $this->post('/seller/apply', [
            'name'           => 'Raj Seller',
            'email'          => 'raj@stall.test',
            'phone'          => '9876543210',
            'password'       => 'password123',
            'password_confirmation' => 'password123',
            'stall_name'     => 'Royal Textiles',
            'stall_category' => 'Fashion',
            'address'        => '12 MG Road, Mumbai',
            'aadhaar_front'  => UploadedFile::fake()->image('front.jpg'),
            'aadhaar_back'   => UploadedFile::fake()->image('back.jpg'),
            'shop_photo'     => UploadedFile::fake()->image('shop.jpg'),
        ]);

        $response->assertRedirect(route('seller.pending', ['submitted' => 1]));

        $this->assertDatabaseHas('stalls', [
            'name'   => 'Royal Textiles',
            'status' => Stall::STATUS_PENDING,
        ]);

        $user = User::where('email', 'raj@stall.test')->first();
        $this->assertEquals(User::ROLE_CUSTOMER, $user->role);
        $this->assertNull($user->stall_id);

        $this->actingAs($user)
            ->get(route('seller.pending'))
            ->assertOk()
            ->assertSee('Application Submitted Successfully');
    }

    public function test_super_admin_can_approve_seller_and_unlock_dashboard(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $stall = Stall::factory()->create(['owner_id' => $owner->id]);

        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('super-admin.sellers.approve', $stall))
            ->assertRedirect();

        $owner->refresh();
        $stall->refresh();

        $this->assertEquals(User::ROLE_SELLER, $owner->role);
        $this->assertEquals($stall->id, $owner->stall_id);
        $this->assertTrue($stall->isApproved());

        $this->actingAs($owner)
            ->get('/seller/dashboard')
            ->assertOk();
    }

    public function test_super_admin_reject_clears_seller_access_and_shows_reason(): void
    {
        $owner = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'stall_id' => null,
        ]);
        $stall = Stall::factory()->create(['owner_id' => $owner->id]);

        $admin = User::factory()->create([
            'email' => config('marketplace.super_admin_email', 'founder@imamarket.com'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_admin' => false,
        ]);

        $this->actingAs($admin)
            ->post(route('super-admin.sellers.reject', $stall), [
                'rejection_reason' => 'Aadhaar image is blurry. Please resubmit.',
            ])
            ->assertRedirect();

        $stall->refresh();
        $owner->refresh();

        $this->assertEquals(Stall::STATUS_REJECTED, $stall->status);
        $this->assertEquals(User::ROLE_CUSTOMER, $owner->role);
        $this->assertNull($owner->stall_id);

        $this->actingAs($owner)
            ->get(route('seller.pending'))
            ->assertOk()
            ->assertSee('Aadhaar image is blurry');

        $this->actingAs($owner)
            ->get('/seller/dashboard')
            ->assertRedirect(route('seller.pending'));
    }

    public function test_rejected_seller_can_reapply(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $stall = Stall::factory()->rejected('Invalid documents')->create(['owner_id' => $owner->id]);

        $this->actingAs($owner)
            ->post('/seller/apply', [
                'name'           => $owner->name,
                'phone'          => '9998887776',
                'stall_name'     => 'Updated Stall Name',
                'stall_category' => 'Electronics',
                'address'        => 'New address line',
            ])
            ->assertRedirect(route('seller.pending', ['submitted' => 1]));

        $stall->refresh();
        $this->assertEquals(Stall::STATUS_PENDING, $stall->status);
        $this->assertNull($stall->rejection_reason);
        $this->assertEquals('Updated Stall Name', $stall->name);
    }
}
