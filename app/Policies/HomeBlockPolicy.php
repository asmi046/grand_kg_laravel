<?php

namespace App\Policies;

use App\Models\HomeBlock;
use App\Models\User;

class HomeBlockPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, HomeBlock $homeBlock): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, HomeBlock $homeBlock): bool
    {
        return true;
    }

    public function delete(User $user, HomeBlock $homeBlock): bool
    {
        return false;
    }

    public function restore(User $user, HomeBlock $homeBlock): bool
    {
        return false;
    }

    public function forceDelete(User $user, HomeBlock $homeBlock): bool
    {
        return false;
    }
}
