<?php

namespace App\Support;

final class SuperAdminGate
{
    /**
     * The platform allows exactly one super admin account — this email (case-insensitive).
     */
    public static function designatedEmail(): string
    {
        return strtolower(trim((string) config('marketplace.super_admin_email', 'founder@imamarket.com')));
    }

    public static function isReservedEmail(?string $email): bool
    {
        if ($email === null || $email === '') {
            return false;
        }

        return strtolower(trim($email)) === self::designatedEmail();
    }

    /**
     * Only this identity may hold role super_admin in the database.
     */
    public static function mayHoldSuperAdminRole(?string $email): bool
    {
        return self::isReservedEmail($email);
    }
}
