<?php

namespace Database\Factories;

use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Visit>
 */
class VisitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'patient_id' => Patient::factory(),
            'user_id' => User::factory(),
            'visit_date' => now()->toDateString(),
            'queue_number' => fake()->numberBetween(1, 30),
            'service_type' => Visit::SERVICE_ANC,
            'status' => Visit::STATUS_MENUNGGU,
            'complaint' => 'Kontrol rutin kehamilan',
            'weight' => 58.50,
            'height' => 156.0,
            'systolic' => 110,
            'diastolic' => 70,
            'temperature' => 36.6,
            'kb_method' => null,
            'notes' => null,
            'next_visit_date' => now()->addWeeks(4)->toDateString(),
            'reminded_at' => null,
        ];
    }
}
