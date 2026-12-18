<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\User;

class UserPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if (! $user->isActive()) {
            return false;
        }

        return null;
    }

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, User $model): bool
    {
        return $user->is($model) || $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, User $model): bool
    {
        return $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can assign or modify roles on the target account.
     */
    public function assignRoles(User $user, User $model): bool
    {
        return $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can deactivate the target account.
     */
    public function deactivate(User $user, User $model): bool
    {
        return $user->can(PermissionName::UsersManage->value) && $user->isNot($model);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, User $model): bool
    {
        return false;
    }
}
