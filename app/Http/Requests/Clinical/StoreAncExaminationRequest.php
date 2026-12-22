<?php

namespace App\Http\Requests\Clinical;

use App\Models\AncExamination;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pemeriksaan ANC.
 */
class StoreAncExaminationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', AncExamination::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'visit_id' => ['required', 'exists:visits,id'],
            'pregnancy_id' => ['required', 'exists:pregnancies,id'],
            'lila_cm' => ['nullable', 'numeric', 'between:15,50'],
            'fundal_height' => ['nullable', 'numeric', 'between:15,50'],
            'fetal_heart_rate' => ['nullable', 'integer', 'between:50,200'],
            'presentation' => ['nullable', 'string', 'max:50'],
            'hb' => ['nullable', 'numeric', 'between:3,20'],
            'urine_protein' => ['nullable', 'in:negatif,positif,1+,2+,3+,4+'],
            'hiv_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'syphilis_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'hbsag_result' => ['nullable', 'in:non-reaktif,reaktif'],
            'iron_tablets' => ['nullable', 'integer', 'between:0,100'],
            'td_dose' => ['nullable', 'string', 'max:20'],
            'assessment' => ['nullable', 'string', 'max:500'],
            'plan' => ['nullable', 'string', 'max:500'],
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
            'visit_id' => 'kunjungan',
            'pregnancy_id' => 'kehamilan',
            'lila_cm' => 'LiLA',
            'fundal_height' => 'tinggi fundus',
            'fetal_heart_rate' => 'denyut jantung janin',
            'presentation' => 'presentasi janin',
            'hb' => 'Hb',
            'urine_protein' => 'protein urine',
            'hiv_result' => 'tes HIV',
            'syphilis_result' => 'tes sifilis',
            'hbsag_result' => 'tes hepatitis B',
            'iron_tablets' => 'tablet tambah darah',
            'td_dose' => 'dosis Td',
            'assessment' => 'penilaian',
            'plan' => 'rencana',
        ];
    }
}
