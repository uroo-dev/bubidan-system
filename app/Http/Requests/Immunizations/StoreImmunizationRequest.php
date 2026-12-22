<?php

namespace App\Http\Requests\Immunizations;

use App\Models\Immunization;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pencatatan imunisasi.
 */
class StoreImmunizationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Immunization::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'patient_id' => ['required', 'exists:patients,id'],
            'visit_id' => ['nullable', 'exists:visits,id'],
            'vaccine_name' => ['required', 'string', 'max:100'],
            'dose_number' => ['nullable', 'integer', 'min:1', 'max:10'],
            'given_date' => ['required', 'date', 'before:tomorrow'],
            'batch_number' => ['nullable', 'string', 'max:50'],
            'given_at' => ['nullable', 'string', 'max:100'],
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
            'patient_id' => 'pasien',
            'visit_id' => 'kunjungan',
            'vaccine_name' => 'nama vaksin',
            'dose_number' => 'dosis ke',
            'given_date' => 'tanggal diberikan',
            'batch_number' => 'nomor batch',
            'given_at' => 'tempat diberikan',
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
            'patient_id.required' => 'Pasien wajib dipilih.',
            'vaccine_name.required' => 'Nama vaksin wajib diisi.',
            'given_date.required' => 'Tanggal diberikan wajib diisi.',
            'given_date.before' => 'Tanggal tidak boleh di masa depan.',
        ];
    }
}
