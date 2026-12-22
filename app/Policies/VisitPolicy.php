<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\User;
use App\Models\Visit;

class VisitPolicy
{
    /**
     * Determine whether the user can perform any action.
     */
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
        return $user->can(PermissionName::PatientsView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Visit $visit): bool
    {
        return $user->can(PermissionName::PatientsView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionName::QueueManage->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ?Visit $visit = null): bool
    {
        return $user->can(PermissionName::QueueManage->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ?Visit $visit = null): bool
    {
        return $user->can(PermissionName::QueueManage->value)
            && $user->can(PermissionName::BillingManage->value);
    }
}
