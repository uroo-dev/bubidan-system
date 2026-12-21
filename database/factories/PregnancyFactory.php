<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\Pregnancy;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Pregnancy>
 */
class PregnancyFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $lmp = now()->subWeeks(20);

        return [
            'patient_id' => Patient::factory(),
            'gravida' => 1,
            'para' => 0,
            'abortus' => 0,
            'lmp_date' => $lmp->toDateString(),
            'due_date' => $lmp->copy()->addDays(280)->toDateString(),
            'height_cm' => 156.0,
            'status' => Pregnancy::STATUS_AKTIF,
        ];
    }
}
