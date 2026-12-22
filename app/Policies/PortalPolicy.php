<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\User;

class PortalPolicy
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
     * Determine whether the user can access the portal.
     */
    public function viewAny(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can access the portal dashboard.
     */
    public function dashboard(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can view pregnancy data.
     */
    public function kehamilan(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can view examination data.
     */
    public function pemeriksaan(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can view health data.
     */
    public function kesehatan(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can view KB and immunization data.
     */
    public function kbImunisasi(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can view invoices.
     */
    public function tagihan(User $user): bool
    {
        return $user->can(PermissionName::PortalView->value);
    }

    /**
     * Determine whether the user can activate an account.
     */
    public function activate(User $user): bool
    {
        return true; // Activation is open for anyone with a valid token
    }
}
