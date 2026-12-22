<?php

namespace App\Http\Requests\Patients;

use App\Models\Patient;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

/**
 * Validasi form pendaftaran pasien baru.
 */
class StorePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Patient::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'string', 'max:16'],
            'gender' => ['required', 'in:L,P'],
            'birth_date' => ['nullable', 'date', 'before:tomorrow'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
            'blood_type' => ['nullable', 'in:A,B,AB,O,-'],
            'allergies' => ['nullable', 'string', 'max:500'],
            'medical_history' => ['nullable', 'string', 'max:1000'],
            'mother_id' => ['nullable', 'exists:patients,id'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'birth_weight' => ['nullable', 'numeric', 'between:0,10'],
            'birth_length' => ['nullable', 'numeric', 'between:0,100'],
            'gestational_age_at_birth' => ['nullable', 'integer', 'between:0,50'],
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'full_name' => 'nama lengkap',
            'nik' => 'NIK',
            'gender' => 'jenis kelamin',
            'birth_date' => 'tanggal lahir',
            'phone' => 'nomor telepon',
            'address' => 'alamat',
            'blood_type' => 'golongan darah',
            'allergies' => 'alergi',
            'medical_history' => 'riwayat penyakit',
            'mother_id' => 'ibu',
            'guardian_name' => 'nama wali',
            'birth_weight' => 'berat badan lahir',
            'birth_length' => 'panjang badan lahir',
            'gestational_age_at_birth' => 'umur kehamilan saat lahir',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.unique' => 'NIK ini telah terdaftar sebelumnya.',
            'mother_id.different' => 'Pasien tidak boleh menjadi ibunya sendiri.',
            'birth_date.before' => 'Tanggal lahir tidak boleh di masa depan.',
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  Validator  $validator
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $nik = $this->input('nik');
            if ($nik && Patient::where('nik_hash', hash('sha256', $nik))->exists()) {
                $validator->errors()->add('nik', 'NIK ini telah terdaftar sebelumnya.');
            }
        });
    }
}
