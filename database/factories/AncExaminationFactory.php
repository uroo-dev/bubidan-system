<?php

namespace Database\Factories;

use App\Models\AncExamination;
use App\Models\Pregnancy;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AncExamination>
 */
class AncExaminationFactory extends Factory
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
            'pregnancy_id' => Pregnancy::factory(),
            'lila_cm' => 25.0,
            'fundal_height' => 22.0,
            'fetal_heart_rate' => 140,
            'presentation' => 'Kepala',
            'hb' => 12.2,
            'urine_protein' => 'negatif',
            'hiv_result' => 'non-reaktif',
            'syphilis_result' => 'non-reaktif',
            'hbsag_result' => 'non-reaktif',
            'iron_tablets' => 30,
            'td_dose' => 'TT2',
            'assessment' => 'Kehamilan normal',
            'plan' => 'Lanjutkan suplemen Fe dan kontrol 4 minggu lagi',
            'risk_flags' => [],
        ];
    }
}
