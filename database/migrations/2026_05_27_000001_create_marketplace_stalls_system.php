<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stalls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_id')->constrained('users')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('logo')->nullable();
            $table->string('banner')->nullable();
            $table->text('description')->nullable();
            $table->string('category')->nullable();
            $table->boolean('verified')->default(false);
            $table->string('status')->default('pending'); // pending, approved, rejected, suspended
            $table->string('aadhaar_front')->nullable();
            $table->string('aadhaar_back')->nullable();
            $table->string('shop_photo')->nullable();
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->text('address')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'verified']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('customer')->after('email'); // super_admin, seller, customer
            $table->foreignId('stall_id')->nullable()->after('role')->constrained('stalls')->nullOnDelete();
        });

        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('stall_id')->nullable()->after('brand_id')->constrained('stalls')->nullOnDelete();
            $table->decimal('gst_percentage', 5, 2)->default(12)->after('sale_price');
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->foreignId('stall_id')->nullable()->after('product_id')->constrained('stalls')->nullOnDelete();
            $table->decimal('gst_percentage', 5, 2)->default(0)->after('total');
            $table->decimal('gst_amount', 10, 2)->default(0)->after('gst_percentage');
        });

        // Migrate legacy admins
        if (Schema::hasColumn('users', 'is_admin')) {
            DB::table('users')->where('is_admin', true)->update(['role' => 'super_admin']);
        }
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stall_id');
            $table->dropColumn(['gst_percentage', 'gst_amount']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stall_id');
            $table->dropColumn('gst_percentage');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stall_id');
            $table->dropColumn('role');
        });

        Schema::dropIfExists('stalls');
    }
};
