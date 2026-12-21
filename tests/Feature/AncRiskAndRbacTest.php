<?php

namespace Tests\Feature;

use App\Enums\PermissionName;
use App\Enums\UserRole;
use App\Models\AncExamination;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AncRiskAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_anc_examination_computes_zero_risk_flags_for_normal_pregnancy(): void
    {
        $patient = Patient::factory()->create([
            'birth_date' => now()->subYears(26)->toDateString(),
        ]);
        $pregnancy = Pregnancy::factory()->create([
            'patient_id' => $patient->id,
            'height_cm' => 158.0,
        ]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'systolic' => 110,
            'diastolic' => 75,
        ]);
        $exam = AncExamination::factory()->create([
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'lila_cm' => 25.5,
            'hb' => 12.1,
            'urine_protein' => 'negatif',
            'fetal_heart_rate' => 142,
            'hiv_result' => 'non-reaktif',
            'syphilis_result' => 'non-reaktif',
            'hbsag_result' => 'non-reaktif',
        ]);

        $this->assertSame([], $exam->hitungRisiko());
    }

    public function test_anc_examination_computes_all_expected_risk_flags(): void
    {
        $patient = Patient::factory()->create([
            'birth_date' => now()->subYears(37)->toDateString(),
        ]);
        $pregnancy = Pregnancy::factory()->create([
            'patient_id' => $patient->id,
            'height_cm' => 143.5,
        ]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'systolic' => 145,
            'diastolic' => 95,
        ]);
        $exam = AncExamination::factory()->create([
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'lila_cm' => 22.0,
            'hb' => 10.2,
            'urine_protein' => 'Positif',
            'fetal_heart_rate' => 168,
            'hiv_result' => 'Reaktif',
            'syphilis_result' => 'Reaktif',
            'hbsag_result' => 'non-reaktif',
        ]);

        $this->assertSame([
            'Tekanan darah tinggi',
            'Waspada preeklamsia',
            'Risiko kurang energi kronis',
            'Anemia',
            'Usia berisiko',
            'Tinggi badan berisiko',
            'Periksa ulang janin',
            'Perlu rujukan',
        ], $exam->hitungRisiko());
    }

    public function test_role_permission_seeder_sets_up_five_roles_eighteen_permissions_and_demo_users_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(RolePermissionSeeder::class);

        $this->assertSame(count(UserRole::cases()), Role::query()->count());
        $this->assertSame(count(PermissionName::cases()), Permission::query()->count());
        $this->assertSame(5, Role::query()->count());
        $this->assertSame(18, Permission::query()->count());

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();
        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue($owner->hasRole('owner'));
        $this->assertTrue($owner->can('users.manage'));
        $this->assertTrue($owner->can('audit.view'));
        $this->assertFalse($owner->can('clinical.record'));
        $this->assertFalse($owner->can('billing.manage'));

        $this->assertTrue($bidan->hasAllRoles(['bidan', 'admin']));
        $this->assertTrue($bidan->can('clinical.record'));
        $this->assertTrue($bidan->can('lab.view-sensitive'));
        $this->assertTrue($bidan->can('billing.manage'));
        $this->assertFalse($bidan->can('users.manage'));

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $this->assertTrue($asisten->can('vitals.record'));
        $this->assertFalse($asisten->can('clinical.record'));
        $this->assertFalse($asisten->can('billing.manage'));

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $this->assertTrue($admin->can('billing.manage'));
        $this->assertTrue($admin->can('patients.manage'));
        $this->assertFalse($admin->can('clinical.view'));
        $this->assertFalse($admin->can('clinical.record'));

        $pasien = User::factory()->withRole(UserRole::Pasien)->create();
        $this->assertTrue($pasien->can('portal.view'));
        $this->assertFalse($pasien->isStaff());
        $this->assertFalse($pasien->can('patients.view'));
    }

    public function test_user_policy_enforces_active_status_and_users_manage_permission(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();
        $inactiveOwner = User::factory()->inactive()->withRole(UserRole::Owner)->create();
        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $pasien = User::factory()->withRole(UserRole::Pasien)->create();

        $this->assertTrue(Gate::forUser($owner)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($owner)->allows('deactivate', $bidan));
        $this->assertFalse(Gate::forUser($owner)->allows('deactivate', $owner));
        $this->assertFalse(Gate::forUser($owner)->allows('delete', $bidan));

        $this->assertFalse(Gate::forUser($inactiveOwner)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($bidan)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($pasien)->allows('view', $pasien));
        $this->assertFalse(Gate::forUser($pasien)->allows('view', $bidan));
    }
}
