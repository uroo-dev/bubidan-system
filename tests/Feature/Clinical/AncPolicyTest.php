<?php

namespace Tests\Feature\Clinical;

use App\Enums\UserRole;
use App\Models\AncExamination;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Tests\TestCase;

class AncPolicyTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue(Gate::forUser($bidan)->allows('viewAny', AncExamination::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('create', AncExamination::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('view', AncExamination::class));
        $this->assertTrue(Gate::forUser($bidan)->allows('update', AncExamination::class));
    }

    public function test_asisten_cannot_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertFalse(Gate::forUser($asisten)->allows('viewAny', AncExamination::class));
        $this->assertFalse(Gate::forUser($asisten)->allows('create', AncExamination::class));
        $this->assertFalse(Gate::forUser($asisten)->allows('update', AncExamination::class));
    }

    public function test_admin_cannot_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->assertFalse(Gate::forUser($admin)->allows('viewAny', AncExamination::class));
        $this->assertFalse(Gate::forUser($admin)->allows('create', AncExamination::class));
    }

    public function test_owner_cannot_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertFalse(Gate::forUser($owner)->allows('viewAny', AncExamination::class));
        $this->assertFalse(Gate::forUser($owner)->allows('create', AncExamination::class));
    }

    public function test_pasien_cannot_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $pasien = User::factory()->withRole(UserRole::Pasien)->create();

        $this->assertFalse(Gate::forUser($pasien)->allows('viewAny', AncExamination::class));
    }

    public function test_inactive_user_cannot_access_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $inactive = User::factory()->inactive()->withRole(UserRole::Bidan)->create();

        $this->assertFalse(Gate::forUser($inactive)->allows('viewAny', AncExamination::class));
    }
}
