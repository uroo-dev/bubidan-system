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

        $visit->update([
            'status' => $data['status'],
        ]);

        AuditLog::catat(
            'update',
            $visit,
            ['status' => $oldStatus],
            ['status' => $data['status']],
            'Perubahan status kunjungan'
        );

        return $visit->fresh();
    }
}
