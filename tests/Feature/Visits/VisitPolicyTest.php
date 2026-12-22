<?php

namespace Tests\Feature\Visits;

use App\Enums\UserRole;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class VisitPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_view_any_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($bidan)->allows('viewAny', Visit::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('create', Visit::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('update', Visit::class));
    }

    public function test_asisten_can_view_and_create_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertTrue(Gate::forUser($asisten)->allows('viewAny', Visit::class));
        $this->assertTrue(Gate::forUser($asisten)->allows('create', Visit::class));
        $this->assertFalse(Gate::forUser($asisten)->allows('delete', Visit::class));
    }

    public function test_admin_can_view_and_create_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->assertTrue(Gate::forUser($admin)->allows('viewAny', Visit::class));
        $this->assertTrue(Gate::forUser($admin)->allows('create', Visit::class));
        $this->assertTrue(Gate::forUser($admin)->allows('delete', Visit::class));
    }

    public function test_owner_cannot_manage_visits(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($owner)->allows('viewAny', Visit::class));
        $this->assertFalse(Gate::forUser($owner)->allows('create', Visit::class));
    }

    public function test_pasien_cannot_view_visits(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $pasien = User::factory()->withRole(UserRole::Pasien)->create();

        $this->assertFalse(Gate::forUser($pasien)->allows('viewAny', Visit::class));
    }

    public function test_inactive_user_cannot_access_visits(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $inactive = User::factory()->inactive()->withRole(UserRole::Admin)->create();

        $this->assertFalse(Gate::forUser($inactive)->allows('viewAny', Visit::class));
    }
}
