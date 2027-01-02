<?php

namespace App\Policies;

use App\Models\Module;
use App\Models\User;
use App\UserRole;

class ModulePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Module $module): bool
    {
        return $user->role === UserRole::Admin
            || $module->editors()->whereKey($user->id)->exists();
    }

    public function create(User $user): bool
    {
        return $user->role === UserRole::Admin;
    }

    public function update(User $user, Module $module): bool
    {
        return $user->role === UserRole::Admin;
    }
}
