<?php

namespace App\Http\Requests\Visits;

use App\Models\Visit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validasi form kunjungan baru.
 */
class StoreVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Visit::class);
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
            'service_type' => ['required', Rule::in([
                Visit::SERVICE_ANC,
                Visit::SERVICE_KB,
                Visit::SERVICE_IMUNISASI,
                Visit::SERVICE_ANAK,
                Visit::SERVICE_UMUM,
            ])],
            'visit_date' => ['required', 'date', 'before:tomorrow'],
            'complaint' => ['nullable', 'string', 'max:500'],
            'weight' => ['nullable', 'numeric', 'between:0,300'],
            'height' => ['nullable', 'numeric', 'between:0,300'],
            'systolic' => ['nullable', 'integer', 'between:0,300'],
            'diastolic' => ['nullable', 'integer', 'between:0,200'],
            'temperature' => ['nullable', 'numeric', 'between:30,45'],
            'kb_method' => ['nullable', 'string', 'max:100'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'next_visit_date' => ['nullable', 'date', 'after_or_equal:visit_date'],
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
            'service_type' => 'jenis layanan',
            'visit_date' => 'tanggal kunjungan',
            'complaint' => 'keluhan',
            'weight' => 'berat badan',
            'height' => 'tinggi badan',
            'systolic' => 'tekanan darah sistolik',
            'diastolic' => 'tekanan darah diastolik',
            'temperature' => 'suhu tubuh',
            'kb_method' => 'metode KB',
            'notes' => 'catatan',
            'next_visit_date' => 'tanggal kunjungan berikutnya',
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
            'service_type.required' => 'Jenis layanan wajib dipilih.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.before' => 'Tanggal kunjungan tidak boleh di masa depan.',
            'next_visit_date.after_or_equal' => 'Tanggal kunjungan berikutnya tidak boleh sebelum tanggal kunjungan.',
        ];
    }
}
