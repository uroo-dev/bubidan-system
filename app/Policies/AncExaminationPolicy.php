<?php

namespace App\Policies;

use App\Enums\PermissionName;
use App\Models\AncExamination;
use App\Models\User;

class AncExaminationPolicy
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
        return $user->can(PermissionName::ClinicalView->value);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, ?AncExamination $exam = null): bool
    {
        return $user->can(PermissionName::ClinicalView->value);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->can(PermissionName::ClinicalRecord->value);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, ?AncExamination $exam = null): bool
    {
        return $user->can(PermissionName::ClinicalRecord->value);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, ?AncExamination $exam = null): bool
    {
        return false;
    }
}
