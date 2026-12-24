<?php

namespace App\Policies;

use App\Models\PageBlock;
use App\Models\User;

class PageBlockPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PageBlock $pageBlock): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, PageBlock $pageBlock): bool
    {
        return true;
    }

    public function delete(User $user, PageBlock $pageBlock): bool
    {
        return false;
    }

    public function restore(User $user, PageBlock $pageBlock): bool
    {
        return false;
    }

    public function forceDelete(User $user, PageBlock $pageBlock): bool
    {
        return false;
    }
}
