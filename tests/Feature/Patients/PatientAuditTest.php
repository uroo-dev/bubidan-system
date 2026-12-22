<?php

namespace Tests\Feature\Patients;

use App\Enums\UserRole;
use App\Models\AuditLog;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_create_patient_is_recorded_in_audit_log(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $this->post(route('patients.store'), [
            'full_name' => 'Audit Test Patient',
            'nik' => '3201010101900005',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567890',
            'address' => 'Jl. Audit No. 1',
        ]);

        $patient = Patient::where('full_name', 'Audit Test Patient')->first();

        $this->assertNotNull($patient);
        $this->assertTrue(
            AuditLog::where('action', 'create')
                ->where('subject_type', Patient::class)
                ->where('subject_id', $patient->id)
                ->where('user_id', $admin->id)
                ->exists()
        );
    }

    public function test_update_patient_is_recorded_in_audit_log(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $patient = Patient::factory()->create(['full_name' => 'Sebelum']);

        $this->patch(route('patients.update', $patient), [
            'full_name' => 'Sesudah',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567891',
            'address' => 'Jl. Baru No. 1',
            'blood_type' => 'A',
            'allergies' => null,
            'medical_history' => null,
            'mother_id' => null,
        ]);

        $this->assertTrue(
            AuditLog::where('action', 'update')
                ->where('subject_type', Patient::class)
                ->where('subject_id', $patient->id)
                ->where('user_id', $admin->id)
                ->exists()
        );
    }

    public function test_delete_patient_is_recorded_in_audit_log(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $patient = Patient::factory()->create();

        $this->delete(route('patients.destroy', $patient));

        $this->assertTrue(
            AuditLog::where('action', 'delete')
                ->where('subject_type', Patient::class)
                ->where('subject_id', $patient->id)
                ->where('user_id', $admin->id)
                ->exists()
        );
    }
}
