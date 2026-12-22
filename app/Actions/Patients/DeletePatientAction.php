<?php

namespace App\Actions\Patients;

use App\Models\AuditLog;
use App\Models\Patient;
use Illuminate\Validation\ValidationException;

/**
 * Delete a patient record.
 */
class DeletePatientAction
{
    /**
     * Execute the action.
     */
    public function execute(Patient $patient): bool
    {
        // Batasi hapus jika pasien sudah memiliki kunjungan
        if ($patient->visits()->exists()) {
            ValidationException::withMessages([
                'patient' => 'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.',
            ]);
        }

        $patientId = $patient->id;
        $patientName = $patient->full_name;

        $result = $patient->delete();

        AuditLog::catat(
            'delete',
            $patient,
            [
                'full_name' => $patientName,
            ],
            [],
            'Menghapus data pasien'
        );

        return $result;
    }
}
