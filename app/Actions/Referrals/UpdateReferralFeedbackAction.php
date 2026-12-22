<?php

namespace App\Actions\Referrals;

use App\Models\AuditLog;
use App\Models\Referral;

/**
 * Update referral feedback from destination facility.
 */
class UpdateReferralFeedbackAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(Referral $referral, array $data): Referral
    {
        $oldStatus = $referral->status;
        $oldFeedback = $referral->feedback;

        $referral->update([
            'status' => $data['status'],
            'feedback' => $data['feedback'] ?? null,
        ]);

        AuditLog::catat(
            'update',
            $referral,
            ['status' => $oldStatus, 'feedback' => $oldFeedback],
            ['status' => $data['status'], 'feedback' => $data['feedback'] ?? null],
            'Umpan balik rujukan dari fasilitas tujuan'
        );

        return $referral->fresh();
    }
}
