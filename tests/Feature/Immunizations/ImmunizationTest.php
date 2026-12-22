<?php

namespace Tests\Feature\Immunizations;

use App\Enums\UserRole;
use App\Models\Immunization;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ImmunizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_record_immunization(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();

        $this->actingAs($bidan);

        $response = $this->post(route('immunizations.store'), [
            'patient_id' => $patient->id,
            'vaccine_name' => 'BCG',
            'dose_number' => 1,
            'given_date' => now()->toDateString(),
            'batch_number' => 'BCG-2026-001',
            'given_at' => 'TPMB BUANA BIDAN',
        ]);

        $response->assertRedirect(route('immunizations.index'));
        $response->assertSessionHas('success');

        $immunization = Immunization::where('patient_id', $patient->id)->first();
        $this->assertNotNull($immunization);
        $this->assertSame('BCG', $immunization->vaccine_name);
        $this->assertSame(1, $immunization->dose_number);
        $this->assertSame('BCG-2026-001', $immunization->batch_number);
    }

    public function test_immunization_can_be_recorded_outside_clinic(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($bidan);

        $response = $this->post(route('immunizations.store'), [
            'patient_id' => $patient->id,
            'visit_id' => $visit->id,
            'vaccine_name' => 'Campak-Rubela',
            'dose_number' => 1,
            'given_date' => now()->subMonth()->toDateString(),
            'batch_number' => 'MR-2026-002',
            'given_at' => 'Posyandu Melati',
        ]);

        $response->assertRedirect();

        $immunization = Immunization::where('patient_id', $patient->id)
            ->where('given_at', 'Posyandu Melati')
            ->first();
        $this->assertNotNull($immunization);
        $this->assertSame($visit->id, $immunization->visit_id);
    }

    public function test_immunization_can_be_viewed_in_index(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();
        $immunization = Immunization::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($asisten);

        $response = $this->get(route('immunizations.index'));
        $response->assertOk();
        $response->assertSee($patient->full_name);
    }

    public function test_asisten_cannot_create_immunization(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();

        $this->actingAs($asisten);

        $response = $this->post(route('immunizations.store'), [
            'patient_id' => $patient->id,
            'vaccine_name' => 'BCG',
            'dose_number' => 1,
            'given_date' => now()->toDateString(),
        ]);

        $response->assertForbidden();
    }
}
