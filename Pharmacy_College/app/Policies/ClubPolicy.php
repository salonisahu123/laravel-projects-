<?php

namespace App\Policies;

use App\Models\Club;
use App\Models\User;

class ClubPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role?->slug === 'super-admin';
    }

    public function view(User $user, Club $club): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $this->viewAny($user);
    }

    public function update(User $user, Club $club): bool
    {
        return $this->viewAny($user);
    }

    public function delete(User $user, Club $club): bool
    {
        return $this->viewAny($user);
    }
}
