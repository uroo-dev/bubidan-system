<?php

namespace Database\Factories;

use App\Models\Immunization;
use App\Models\Patient;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Immunization>
 */
class ImmunizationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory()->child(),
            'visit_id' => Visit::factory()->state(['service_type' => Visit::SERVICE_IMUNISASI]),
            'vaccine_name' => 'BCG',
            'dose_number' => 1,
            'given_date' => now()->toDateString(),
            'batch_number' => fake()->bothify('BCG-####??'),
            'given_at' => 'klinik',
        ];
    }
}
