<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\User;

class ReminderPolicy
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
     * Determine whether the user can view any reminders.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionName::RemindersSend->value);
    }
}
