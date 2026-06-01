<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('stalls', function (Blueprint $table) {
            $table->decimal('rating', 3, 2)->default(0)->after('verified');
            $table->unsignedInteger('review_count')->default(0)->after('rating');
            $table->unsignedInteger('follower_count')->default(0)->after('review_count');
            $table->decimal('commission_rate', 5, 2)->default(10)->after('follower_count');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->string('seller_status')->default('pending')->after('stall_id');
            $table->text('seller_rejection_reason')->nullable()->after('seller_status');
            $table->string('seller_tracking_id')->nullable()->after('seller_rejection_reason');
            $table->string('seller_courier')->nullable()->after('seller_tracking_id');
            $table->decimal('commission_amount', 10, 2)->default(0)->after('gst_amount');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('platform_commission', 10, 2)->default(0)->after('tax_amount');
        });

        Schema::create('stall_followers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['stall_id', 'user_id']);
        });

        Schema::create('stall_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stall_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('rating');
            $table->text('comment')->nullable();
            $table->timestamps();
            $table->unique(['stall_id', 'user_id']);
        });

        Schema::create('disputes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('stall_id')->nullable()->constrained()->nullOnDelete();
            $table->string('subject');
            $table->text('description');
            $table->string('status')->default('open');
            $table->text('admin_note')->nullable();
            $table->timestamps();
        });

        $this->removePlatformStore();
    }

    public function down(): void
    {
        Schema::dropIfExists('disputes');
        Schema::dropIfExists('stall_reviews');
        Schema::dropIfExists('stall_followers');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('platform_commission');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn([
                'seller_status', 'seller_rejection_reason',
                'seller_tracking_id', 'seller_courier', 'commission_amount',
            ]);
        });

        Schema::table('stalls', function (Blueprint $table) {
            $table->dropColumn(['rating', 'review_count', 'follower_count', 'commission_rate']);
        });
    }

    private function removePlatformStore(): void
    {
        $platformStall = DB::table('stalls')
            ->whereIn('slug', ['ima-official-store', 'ima-market-official'])
            ->first();

        if (! $platformStall) {
            return;
        }

        DB::table('products')->where('stall_id', $platformStall->id)->update(['stall_id' => null]);
        DB::table('order_items')->where('stall_id', $platformStall->id)->update(['stall_id' => null]);
        DB::table('users')->where('stall_id', $platformStall->id)->update(['stall_id' => null]);
        DB::table('users')->where('id', $platformStall->owner_id)->where('role', 'seller')->update(['role' => 'super_admin']);
        DB::table('stalls')->where('id', $platformStall->id)->delete();
    }
};
