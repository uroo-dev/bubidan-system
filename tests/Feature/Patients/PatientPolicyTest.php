<?php

namespace Tests\Feature\Patients;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class PatientPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_view_any_patient(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($owner)->allows('viewAny', Patient::class));
    }

    public function test_bidan_can_view_any_patient(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($bidan)->allows('viewAny', Patient::class));
    }

    public function test_asisten_can_view_any_patient(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertTrue(Gate::forUser($asisten)->allows('viewAny', Patient::class));
    }

    public function test_admin_can_view_any_patient(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Patient::class));
    }

    public function test_pasien_cannot_view_any_patient(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $pasien = User::factory()->withRole(UserRole::Pasien)->create();

        $this->assertFalse(Gate::forUser($pasien)->allows('viewAny', Patient::class));
    }

    public function test_owner_cannot_manage_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertFalse(Gate::forUser($owner)->allows('create', Patient::class));
        $this->assertFalse(Gate::forUser($owner)->allows('update', Patient::class));
        $this->assertFalse(Gate::forUser($owner)->allows('delete', Patient::class));
    }

    public function test_bidan_can_manage_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        // Bidan (satu role) dapat create dan update, tapi tidak dapat delete
        $bidan = User::factory()->withRole(UserRole::Bidan)->create();

        $this->assertTrue(Gate::forUser($bidan)->allows('create', Patient::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('update', Patient::class));
        $this->assertFalse(Gate::forUser($bidan)->allows('delete', Patient::class));
    }

    public function test_asisten_cannot_manage_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertFalse(Gate::forUser($asisten)->allows('create', Patient::class));
        $this->assertFalse(Gate::forUser($asisten)->allows('update', Patient::class));
        $this->assertFalse(Gate::forUser($asisten)->allows('delete', Patient::class));
    }

    public function test_admin_can_create_and_update_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->assertTrue(Gate::forUser($admin)->allows('create', Patient::class));
        $this->assertTrue(Gate::forUser($admin)->allows('update', Patient::class));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', Patient::class));
    }

    public function test_inactive_user_cannot_access_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $inactiveAdmin = User::factory()->inactive()->withRole(UserRole::Admin)->create();

        $this->assertFalse(Gate::forUser($inactiveAdmin)->allows('viewAny', Patient::class));
        $this->assertFalse(Gate::forUser($inactiveAdmin)->allows('create', Patient::class));
    }
}
