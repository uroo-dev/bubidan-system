<?php

namespace App\Http\Requests\Referrals;

use App\Models\Referral;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Validasi form pembuatan rujukan.
 */
class StoreReferralRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Referral::class);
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
            'destination' => ['required', 'string', 'max:255'],
            'reason' => ['required', 'string', 'max:500'],
            'findings' => ['nullable', 'string', 'max:1000'],
            'action_taken' => ['nullable', 'string', 'max:500'],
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
            'destination' => 'tujuan rujukan',
            'reason' => 'alasan rujukan',
            'findings' => 'temuan',
            'action_taken' => 'tindakan yang diberikan',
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
            'visit_id.required' => 'Kunjungan wajib dipilih.',
            'destination.required' => 'Tujuan rujukan wajib diisi.',
            'reason.required' => 'Alasan rujukan wajib diisi.',
        ];
    }
}
