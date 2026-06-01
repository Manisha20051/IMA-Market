<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('seller_id')->nullable()->after('stall_id')->constrained('users')->nullOnDelete();
            $table->index(['seller_id', 'stall_id', 'is_active']);
        });

        DB::table('products')
            ->whereNotNull('stall_id')
            ->whereNull('seller_id')
            ->update(['seller_id' => DB::raw('(SELECT owner_id FROM stalls WHERE stalls.id = products.stall_id)')]);

        Schema::table('coupons', function (Blueprint $table) {
            $table->foreignId('stall_id')->nullable()->after('id')->constrained('stalls')->cascadeOnDelete();
            $table->index(['stall_id', 'is_active']);
        });

        Schema::create('security_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 80);
            $table->string('subject_type')->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->json('context')->nullable();
            $table->timestamps();
            $table->index(['event', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('security_logs');

        Schema::table('coupons', function (Blueprint $table) {
            $table->dropConstrainedForeignId('stall_id');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['seller_id', 'stall_id', 'is_active']);
            $table->dropConstrainedForeignId('seller_id');
        });
    }
};
