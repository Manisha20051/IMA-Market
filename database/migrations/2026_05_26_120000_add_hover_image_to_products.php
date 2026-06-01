<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('products', 'hover_image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->string('hover_image')->nullable()->after('thumbnail');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('products', 'hover_image')) {
            Schema::table('products', function (Blueprint $table) {
                $table->dropColumn('hover_image');
            });
        }
    }
};
