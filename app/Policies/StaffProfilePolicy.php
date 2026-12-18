<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\StaffProfile;
use App\Models\User;

class StaffProfilePolicy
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
    public function view(User $user, StaffProfile $staffProfile): bool
    {
        if ($user->can(PermissionName::UsersManage->value)) {
            return true;
        }

        return $user->isStaff() && $staffProfile->user_id === $user->id;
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
    public function update(User $user, StaffProfile $staffProfile): bool
    {
        return $user->can(PermissionName::UsersManage->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, StaffProfile $staffProfile): bool
    {
        return false;
    }
}
