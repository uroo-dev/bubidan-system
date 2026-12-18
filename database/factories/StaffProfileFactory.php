<?php

namespace Database\Factories;

use App\Enums\EmploymentStatus;
use App\Enums\StaffProfession;
use App\Models\StaffProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StaffProfile>
 */
class StaffProfileFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'employee_number' => fake()->unique()->numerify('STF-####'),
            'full_name' => fake()->name(),
            'professional_title' => 'A.Md.Keb',
            'profession' => StaffProfession::Midwife,
            'license_number' => fake()->numerify('STRB-########'),
            'license_expiry_date' => now()->addYears(3)->toDateString(),
            'address' => fake()->address(),
            'employment_status' => EmploymentStatus::Active,
            'joined_at' => now()->subYear()->toDateString(),
        ];
    }

    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'professional_title' => 'S.Keb',
            'profession' => StaffProfession::Owner,
            'license_number' => null,
            'license_expiry_date' => null,
        ]);
    }

    public function administrator(): static
    {
        return $this->state(fn (array $attributes) => [
            'professional_title' => null,
            'profession' => StaffProfession::Administrator,
            'license_number' => null,
            'license_expiry_date' => null,
        ]);
    }

    public function midwife(): static
    {
        return $this->state(fn (array $attributes) => [
            'professional_title' => 'S.Tr.Keb., Bdn.',
            'profession' => StaffProfession::Midwife,
            'license_number' => fake()->numerify('SIPB-########'),
            'license_expiry_date' => now()->addYears(3)->toDateString(),
        ]);
    }

    public function pediatrician(): static
    {
        return $this->state(fn (array $attributes) => [
            'professional_title' => 'dr., Sp.A',
            'profession' => StaffProfession::Pediatrician,
            'license_number' => fake()->numerify('SIPD-########'),
            'license_expiry_date' => now()->addYears(3)->toDateString(),
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'employment_status' => EmploymentStatus::Inactive,
        ]);
    }
}
