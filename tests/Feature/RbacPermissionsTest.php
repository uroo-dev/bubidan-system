<?php

namespace Tests\Feature;

use App\Enums\PermissionName;
use App\Enums\UserRole;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RbacPermissionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_five_roles_and_granular_permissions_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(count(UserRole::cases()), Role::query()->count());
        $this->assertSame(count(PermissionName::cases()), Permission::query()->count());

        foreach (UserRole::cases() as $roleEnum) {
            $this->assertDatabaseHas('roles', ['name' => $roleEnum->value]);
        }

        foreach (PermissionName::cases() as $permissionEnum) {
            $this->assertDatabaseHas('permissions', ['name' => $permissionEnum->value]);
        }

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseCount('staff_profiles', 4);
    }

    public function test_roles_enforce_prd_least_privilege_boundaries(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $owner = User::factory()->withRole(UserRole::Owner)->create();
        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $midwife = User::factory()->withRole(UserRole::Midwife)->create();
        $pediatrician = User::factory()->withRole(UserRole::Pediatrician)->create();
        $parent = User::factory()->withRole(UserRole::Parent)->create();

        // Owner manages practice, staff, finance, and audit metadata, but does not auto-read clinical records.
        $this->assertTrue($owner->can(PermissionName::UsersManage->value));
        $this->assertTrue($owner->can(PermissionName::SettingsManage->value));
        $this->assertTrue($owner->can(PermissionName::AuditLogsView->value));
        $this->assertFalse($owner->can(PermissionName::MedicalRecordsView->value));
        $this->assertFalse($owner->can(PermissionName::PregnancyCreate->value));
        $this->assertFalse($owner->can(PermissionName::ChildHealthCreate->value));
        $this->assertFalse($owner->can(PermissionName::PrescriptionsCreate->value));

        // Admin manages registration, queues, and finance, but never clinical records or staff accounts.
        $this->assertTrue($admin->can(PermissionName::PatientsCreate->value));
        $this->assertTrue($admin->can(PermissionName::PatientsVerifyGuardian->value));
        $this->assertTrue($admin->can(PermissionName::AppointmentsManage->value));
        $this->assertTrue($admin->can(PermissionName::FinanceManage->value));
        $this->assertFalse($admin->can(PermissionName::MedicalRecordsCreate->value));
        $this->assertFalse($admin->can(PermissionName::MedicalRecordsCorrect->value));
        $this->assertFalse($admin->can(PermissionName::PregnancyCreate->value));
        $this->assertFalse($admin->can(PermissionName::ChildHealthCreate->value));
        $this->assertFalse($admin->can(PermissionName::UsersManage->value));

        // Midwife handles maternal care and clinical records, not user/clinic settings management.
        $this->assertTrue($midwife->can(PermissionName::PregnancyCreate->value));
        $this->assertTrue($midwife->can(PermissionName::MedicalRecordsCreate->value));
        $this->assertTrue($midwife->can(PermissionName::MedicalRecordsCorrect->value));
        $this->assertFalse($midwife->can(PermissionName::ChildHealthCreate->value));
        $this->assertFalse($midwife->can(PermissionName::UsersManage->value));
        $this->assertFalse($midwife->can(PermissionName::SettingsManage->value));

        // Pediatrician handles child health and immunizations, not maternal pregnancy or user management.
        $this->assertTrue($pediatrician->can(PermissionName::ChildHealthCreate->value));
        $this->assertTrue($pediatrician->can(PermissionName::ChildRecordsCorrect->value));
        $this->assertTrue($pediatrician->can(PermissionName::ImmunizationManage->value));
        $this->assertTrue($pediatrician->can(PermissionName::PrescriptionsCreate->value));
        $this->assertFalse($pediatrician->can(PermissionName::PregnancyCreate->value));
        $this->assertFalse($pediatrician->can(PermissionName::UsersManage->value));

        // Parent only receives portal access and self-booking, never clinic-wide permissions.
        $this->assertTrue($parent->can(PermissionName::PortalAccess->value));
        $this->assertTrue($parent->can(PermissionName::AppointmentsBookOwn->value));
        $this->assertFalse($parent->isStaff());
        $this->assertFalse($parent->can(PermissionName::PatientsView->value));
        $this->assertFalse($parent->can(PermissionName::MedicalRecordsView->value));
        $this->assertFalse($parent->can(PermissionName::FinanceView->value));
        $this->assertFalse($parent->can(PermissionName::UsersManage->value));
    }

    public function test_user_and_staff_profile_policies_enforce_role_ownership_and_active_status(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $owner = User::factory()->withRole(UserRole::Owner)->create();
        $inactiveOwner = User::factory()->inactive()->withRole(UserRole::Owner)->create();
        $midwife = User::factory()->withRole(UserRole::Midwife)->create();
        $parent = User::factory()->withRole(UserRole::Parent)->create();

        $ownerProfile = StaffProfile::factory()->owner()->create(['user_id' => $owner->id]);
        $midwifeProfile = StaffProfile::factory()->midwife()->create(['user_id' => $midwife->id]);

        // Active owner manages users and staff profiles, cannot deactivate self or hard-delete users.
        $this->assertTrue(Gate::forUser($owner)->allows('viewAny', User::class));
        $this->assertTrue(Gate::forUser($owner)->allows('create', User::class));
        $this->assertTrue(Gate::forUser($owner)->allows('assignRoles', $midwife));
        $this->assertTrue(Gate::forUser($owner)->allows('deactivate', $midwife));
        $this->assertFalse(Gate::forUser($owner)->allows('deactivate', $owner));
        $this->assertFalse(Gate::forUser($owner)->allows('delete', $midwife));
        $this->assertTrue(Gate::forUser($owner)->allows('view', $midwifeProfile));
        $this->assertTrue(Gate::forUser($owner)->allows('update', $midwifeProfile));
        $this->assertFalse(Gate::forUser($owner)->allows('delete', $midwifeProfile));

        // Inactive owner is denied everything regardless of role/permissions.
        $this->assertFalse(Gate::forUser($inactiveOwner)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($inactiveOwner)->allows('view', $ownerProfile));
        $this->assertFalse(Gate::forUser($inactiveOwner)->allows('update', $midwife));

        // Staff can view own profile and user record, but cannot view/edit other staff or create users.
        $this->assertTrue(Gate::forUser($midwife)->allows('view', $midwife));
        $this->assertTrue(Gate::forUser($midwife)->allows('view', $midwifeProfile));
        $this->assertFalse(Gate::forUser($midwife)->allows('viewAny', User::class));
        $this->assertFalse(Gate::forUser($midwife)->allows('view', $ownerProfile));
        $this->assertFalse(Gate::forUser($midwife)->allows('create', StaffProfile::class));
        $this->assertFalse(Gate::forUser($midwife)->allows('update', $midwifeProfile));

        // Parent cannot view any staff profile or manage users.
        $this->assertTrue(Gate::forUser($parent)->allows('view', $parent));
        $this->assertFalse(Gate::forUser($parent)->allows('view', $midwife));
        $this->assertFalse(Gate::forUser($parent)->allows('viewAny', StaffProfile::class));
        $this->assertFalse(Gate::forUser($parent)->allows('view', $midwifeProfile));
    }
}
