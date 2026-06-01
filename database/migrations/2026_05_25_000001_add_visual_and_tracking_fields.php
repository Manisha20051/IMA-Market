<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('product_type')->nullable()->after('gender');
            $table->string('subcategory')->nullable()->after('product_type');
            $table->string('style')->nullable()->after('subcategory');
            $table->string('dominant_color')->nullable()->after('style');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('courier_partner')->nullable()->after('tracking_id');
            $table->json('tracking_updates')->nullable()->after('courier_partner');
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type');
            $table->string('title');
            $table->text('message');
            $table->json('data')->nullable();
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'read_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['courier_partner', 'tracking_updates']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['product_type', 'subcategory', 'style', 'dominant_color']);
        });
    }
};
