<?php

namespace App\Models;

use App\Support\SuperAdminGate;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected static function booted(): void
    {
        static::saving(function (User $user): void {
            if ($user->role === self::ROLE_SUPER_ADMIN) {
                $user->is_admin = true;
            }

            if ((bool) $user->is_admin && $user->role !== self::ROLE_SUPER_ADMIN) {
                $user->is_admin = false;
            }
        });

        static::saved(function (User $user): void {
            if ($user->role !== self::ROLE_SUPER_ADMIN) {
                return;
            }

            static::withoutEvents(function () use ($user): void {
                static::query()
                    ->where('role', self::ROLE_SUPER_ADMIN)
                    ->whereKeyNot($user->getKey())
                    ->update(['role' => self::ROLE_CUSTOMER, 'is_admin' => false]);
            });
        });
    }

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_SELLER = 'seller';
    public const ROLE_CUSTOMER = 'customer';

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'avatar', 'is_admin',
        'role', 'stall_id', 'date_of_birth', 'gender',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_admin'          => 'boolean',
            'date_of_birth'     => 'date',
        ];
    }

    public function ownedStall(): HasOne
    {
        return $this->hasOne(Stall::class, 'owner_id');
    }

    public function stall(): BelongsTo
    {
        return $this->belongsTo(Stall::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function wishlists(): HasMany
    {
        return $this->hasMany(Wishlist::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function addresses(): HasMany
    {
        return $this->hasMany(Address::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(ProductReview::class);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isSeller(): bool
    {
        return $this->role === self::ROLE_SELLER;
    }

    public function isCustomer(): bool
    {
        return $this->role === self::ROLE_CUSTOMER || $this->role === null;
    }

    public function getDefaultAddressAttribute()
    {
        return $this->addresses()->where('is_default', true)->first()
            ?? $this->addresses()->latest()->first();
    }
}
