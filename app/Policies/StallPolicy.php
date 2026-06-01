<?php

namespace App\Policies;

use App\Models\Stall;
use App\Models\User;

class StallPolicy
{
    public function approve(User $user, Stall $stall): bool
    {
        return $user->isSuperAdmin();
    }

    public function view(User $user, Stall $stall): bool
    {
        return $user->isSuperAdmin() || $stall->owner_id === $user->id;
    }
}
