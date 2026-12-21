<?php

namespace Database\Factories;

use App\Models\Referral;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Referral>
 */
class ReferralFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'destination' => 'RSUD Harapan Ibu',
            'reason' => 'Memerlukan evaluasi spesialis obstetri',
            'findings' => 'Tekanan darah meningkat pada ANC trimester 3',
            'action_taken' => 'Edukasi pasien dan observasi tekanan darah',
            'referred_at' => now(),
            'status' => Referral::STATUS_TERKIRIM,
            'feedback' => null,
        ];
    }
}
