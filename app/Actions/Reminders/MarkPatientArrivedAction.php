<?php

namespace App\Actions\Reminders;

use App\Models\AuditLog;
use App\Models\Visit;

/**
 * Mark patient as arrived - remove from reminder list.
 */
class MarkPatientArrivedAction
{
    /**
     * Execute the action.
     */
    public function execute(Visit $visit): Visit
    {
        $visit->update([
            'status' => Visit::STATUS_SELESAI,
            'reminded_at' => now(),
        ]);

        AuditLog::catat(
            'update',
            $visit,
            ['status' => Visit::STATUS_MENUNGGU, 'reminded_at' => null],
            ['status' => Visit::STATUS_SELESAI, 'reminded_at' => now()],
            'Pasien datang untuk kunjungan - dihapus dari daftar pengingat'
        );

        return $visit->fresh();
    }
}
