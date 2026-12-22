<?php

namespace App\Actions\Patients;

use App\Models\AuditLog;
use App\Models\Patient;
use Illuminate\Validation\ValidationException;

/**
 * Update an existing patient record.
 */
class UpdatePatientAction
{
    /**
     * Execute the action.
     *
     * @param  array<string, mixed>  $data
     */
    public function execute(Patient $patient, array $data): Patient
    {
        $old = $patient->getDirty();

        $nik = (string) ($data['nik'] ?? '');
        $nikHash = hash('sha256', $nik);

        // Cek duplikasi NIK pada pasien lain
        if ($nik !== '' && Patient::where('nik_hash', $nikHash)->where('id', '!=', $patient->id)->exists()) {
            ValidationException::withMessages([
                'nik' => 'NIK ini telah terdaftar pada pasien lain.',
            ]);
        }

        // Validasi mother_id tidak self-referensi
        if (isset($data['mother_id']) && $data['mother_id'] == $patient->id) {
            ValidationException::withMessages([
                'mother_id' => 'Pasien tidak boleh menjadi ibunya sendiri.',
            ]);
        }

        $patient->update([
            'full_name' => $data['full_name'] ?? $patient->full_name,
            'gender' => $data['gender'] ?? $patient->gender,
            'birth_date' => $data['birth_date'] ?? $patient->birth_date,
            'phone' => $data['phone'] ?? $patient->phone,
            'address' => $data['address'] ?? $patient->address,
            'blood_type' => $data['blood_type'] ?? $patient->blood_type,
            'allergies' => $data['allergies'] ?? $patient->allergies,
            'medical_history' => $data['medical_history'] ?? $patient->medical_history,
            'mother_id' => $data['mother_id'] ?? $patient->mother_id,
            'guardian_name' => $data['guardian_name'] ?? $patient->guardian_name,
            'birth_weight' => $data['birth_weight'] ?? $patient->birth_weight,
            'birth_length' => $data['birth_length'] ?? $patient->birth_length,
            'gestational_age_at_birth' => $data['gestational_age_at_birth'] ?? $patient->gestational_age_at_birth,
        ]);

        if ($nik !== '') {
            $patient->update([
                'nik_encrypted' => encrypt($nik),
                'nik_hash' => $nikHash,
            ]);
        }

        AuditLog::catat(
            'update',
            $patient,
            $old,
            $patient->getChanges(),
            'Pembaruan data pasien'
        );

        return $patient->fresh();
    }
}
