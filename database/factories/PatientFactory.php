<?php

namespace Database\Factories;

use App\Models\Patient;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Patient>
 */
class PatientFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => null,
            'patient_number' => 'RM-'.now()->year.'-'.fake()->unique()->numerify('#####'),
            'nik_encrypted' => null,
            'nik_hash' => null,
            'full_name' => fake()->name('female'),
            'gender' => 'P',
            'birth_date' => fake()->dateTimeBetween('-35 years', '-20 years')->format('Y-m-d'),
            'phone' => fake()->numerify('08##########'),
            'address' => fake()->address(),
            'blood_type' => fake()->randomElement(['A', 'B', 'AB', 'O']),
            'allergies' => null,
            'medical_history' => null,
            'mother_id' => null,
            'guardian_name' => null,
            'birth_weight' => null,
            'birth_length' => null,
            'gestational_age_at_birth' => null,
        ];
    }

    public function child(?Patient $mother = null): static
    {
        return $this->state(fn (array $attributes): array => [
            'full_name' => fake()->firstName(),
            'gender' => fake()->randomElement(['L', 'P']),
            'birth_date' => fake()->dateTimeBetween('-2 years', '-1 week')->format('Y-m-d'),
            'mother_id' => $mother?->id ?? Patient::factory(),
            'guardian_name' => $mother?->full_name ?? fake()->name('female'),
            'birth_weight' => 3.20,
            'birth_length' => 49.50,
            'gestational_age_at_birth' => 39,
        ]);
    }
}
