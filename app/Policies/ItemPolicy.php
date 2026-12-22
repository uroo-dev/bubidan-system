<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\Item;
use App\Models\User;

class ItemPolicy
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
        return $user->can(PermissionName::StockView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Item $item): bool
    {
        return $user->can(PermissionName::StockView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionName::StockManage->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ?Item $item = null): bool
    {
        return $user->can(PermissionName::StockManage->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ?Item $item = null): bool
    {
        return $user->can(PermissionName::StockManage->value);
    }
}
