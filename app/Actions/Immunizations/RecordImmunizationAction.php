<?php

namespace App\Actions\Immunizations;

use App\Models\AuditLog;
use App\Models\Immunization;

/**
 * Record an immunization.
 */
class RecordImmunizationAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Immunization
    {
        $immunization = Immunization::create([
            'patient_id' => $data['patient_id'],
            'visit_id' => $data['visit_id'] ?? null,
            'vaccine_name' => $data['vaccine_name'],
            'dose_number' => $data['dose_number'] ?? 1,
            'given_date' => $data['given_date'],
            'batch_number' => $data['batch_number'] ?? null,
            'given_at' => $data['given_at'] ?? null,
        ]);

        AuditLog::catat(
            'create',
            $immunization,
            [],
            [
                'patient_id' => $immunization->patient_id,
                'visit_id' => $immunization->visit_id,
                'vaccine_name' => $immunization->vaccine_name,
                'dose_number' => $immunization->dose_number,
                'given_date' => $immunization->given_date?->toDateString(),
                'batch_number' => $immunization->batch_number,
                'given_at' => $immunization->given_at,
            ],
            'Pencatatan imunisasi'
        );

        return $immunization->fresh();
    }
}
