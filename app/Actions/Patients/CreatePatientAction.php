<?php

namespace App\Actions\Patients;

use App\Models\AuditLog;
use App\Models\Patient;

/**
 * Create a new patient record.
 *
 * Generates automatic medical record number (RM-YYYY-00001),
 * encrypts NIK, computes NIK hash, and records audit log.
 */
class CreatePatientAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(array $data): Patient
    {
        $nik = (string) ($data['nik'] ?? '');
        $nikHash = hash('sha256', $nik);

        $patient = Patient::create([
            'user_id' => $data['user_id'] ?? null,
            'patient_number' => Patient::generateNumber(),
            'nik_encrypted' => $nik !== '' ? encrypt($nik) : null,
            'nik_hash' => $nik !== '' ? $nikHash : null,
            'full_name' => $data['full_name'],
            'gender' => $data['gender'],
            'birth_date' => $data['birth_date'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'blood_type' => $data['blood_type'] ?? null,
            'allergies' => $data['allergies'] ?? null,
            'medical_history' => $data['medical_history'] ?? null,
            'mother_id' => $data['mother_id'] ?? null,
            'guardian_name' => $data['guardian_name'] ?? null,
            'birth_weight' => $data['birth_weight'] ?? null,
            'birth_length' => $data['birth_length'] ?? null,
            'gestational_age_at_birth' => $data['gestational_age_at_birth'] ?? null,
        ]);

        AuditLog::catat(
            'create',
            $patient,
            [],
            $this->auditNewValues($patient),
            'Pendaftaran pasien baru'
        );

        return $patient;
    }

    /**
     * Get audit new values without sensitive NIK fields.
     *
     * @return array<string, mixed>
     */
    private function auditNewValues(Patient $patient): array
    {
        return [
            'patient_number' => $patient->patient_number,
            'full_name' => $patient->full_name,
            'gender' => $patient->gender,
            'birth_date' => $patient->birth_date?->toDateString(),
            'phone' => $patient->phone,
            'address' => $patient->address,
            'blood_type' => $patient->blood_type,
            'allergies' => $patient->allergies,
            'medical_history' => $patient->medical_history,
            'mother_id' => $patient->mother_id,
            'guardian_name' => $patient->guardian_name,
            'birth_weight' => $patient->birth_weight,
            'birth_length' => $patient->birth_length,
            'gestational_age_at_birth' => $patient->gestational_age_at_birth,
        ];
    }
}
