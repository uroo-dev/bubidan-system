<?php

namespace App\Actions\Visits;

use App\Models\AuditLog;
use App\Models\Visit;

/**
 * Update visit status (menunggu → dilayani → selesai).
 */
class UpdateVisitStatusAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(Visit $visit, array $data): Visit
    {
        $oldStatus = $visit->status;
        $oldRemindedAt = $visit->reminded_at;

        $visit->update([
            'status' => $data['status'],
            'reminded_at' => $data['reminded_at'] ?? $visit->reminded_at,
        ]);

        AuditLog::catat(
            'update',
            $visit,
            ['status' => $oldStatus, 'reminded_at' => $oldRemindedAt],
            ['status' => $data['status'], 'reminded_at' => $data['reminded_at'] ?? $visit->reminded_at],
            'Perubahan status kunjungan'
        );

        return $visit->fresh();
    }
}
