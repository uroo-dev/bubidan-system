<?php

namespace App\Actions\Portal;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

/**
 * Activate a patient account using a one-time activation token.
 */
class ActivatePatientAccountAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): User
    {
        $user = User::where('activation_token', $data['token'])
            ->where('activation_expires_at', '>', now())
            ->where('is_active', false)
            ->first();

        if (! $user) {
            throw new \RuntimeException('Token aktivasi tidak valid atau telah kadaluarsa.');
        }

        $user->update([
            'password' => Hash::make($data['password']),
            'is_active' => true,
            'activation_token' => null,
            'activation_expires_at' => null,
        ]);

        AuditLog::catat(
            'update',
            $user,
            [],
            [
                'is_active' => true,
                'activation_token' => null,
            ],
            'Aktivasi akun portal pasien'
        );

        return $user->fresh();
    }
}
