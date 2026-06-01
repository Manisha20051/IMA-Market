<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Ensures only the designated SUPER_ADMIN_EMAIL may hold role super_admin.
 */
return new class extends Migration
{
    public function up(): void
    {
        $email = strtolower(trim((string) env('SUPER_ADMIN_EMAIL', 'founder@imamarket.com')));

        DB::table('users')
            ->where('role', 'super_admin')
            ->whereRaw('LOWER(TRIM(email)) <> ?', [$email])
            ->update([
                'role'     => 'customer',
                'is_admin' => false,
            ]);

        DB::table('users')
            ->whereRaw('LOWER(TRIM(email)) = ?', [$email])
            ->update([
                'role'     => 'super_admin',
                'is_admin' => false,
            ]);

        DB::table('users')
            ->where('role', '<>', 'super_admin')
            ->where('is_admin', true)
            ->update(['is_admin' => false]);
    }

    public function down(): void
    {
        // irreversible normalization
    }
};
