<?php

namespace App\Actions\Portal;

use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Create a patient account by admin/bidan after identity verification.
 */
class CreatePatientAccountAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): User
    {
        $patient = Patient::find($data['patient_id']);

        if (! $patient) {
            throw new ModelNotFoundException('Patient not found.');
        }

        // Check if patient already has a user account
        if ($patient->user_id) {
            throw new ValidationException([
                'patient_id' => 'Pasien sudah memiliki akun portal.',
            ]);
        }

        $user = User::create([
            'name' => $patient->full_name,
            'email' => $patient->phone.'@bubidan.portal',
            'phone' => $patient->phone,
            'password' => Hash::make(Str::random(16)),
            'is_active' => false, // Will be activated via token
            'activation_token' => Str::random(60),
            'activation_expires_at' => now()->addHours(24),
        ]);

        $patient->update(['user_id' => $user->id]);
        $user->assignRole('pasien');

        AuditLog::catat(
            'create',
            $user,
            [],
            [
                'name' => $user->name,
                'phone' => $user->phone,
                'role' => 'pasien',
            ],
            'Pembuatan akun portal pasien'
        );

        return $user->fresh();
    }
}
