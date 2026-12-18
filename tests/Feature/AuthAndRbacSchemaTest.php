<?php

namespace Tests\Feature;

use App\Enums\EmploymentStatus;
use App\Enums\StaffProfession;
use App\Enums\UserRole;
use App\Models\StaffProfile;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthAndRbacSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_authentication_and_rbac_tables_and_columns_exist(): void
    {
        foreach ([
            'users',
            'password_reset_tokens',
            'sessions',
            'staff_profiles',
            'roles',
            'permissions',
            'model_has_roles',
            'model_has_permissions',
            'role_has_permissions',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table [{$table}] to exist.");
        }

        $this->assertTrue(Schema::hasColumns('users', [
            'id',
            'name',
            'email',
            'phone',
            'email_verified_at',
            'password',
            'is_active',
            'last_login_at',
            'remember_token',
            'two_factor_secret',
            'two_factor_recovery_codes',
            'two_factor_confirmed_at',
            'created_at',
            'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('staff_profiles', [
            'id',
            'user_id',
            'employee_number',
            'full_name',
            'professional_title',
            'profession',
            'license_number',
            'license_expiry_date',
            'address',
            'employment_status',
            'joined_at',
            'created_at',
            'updated_at',
        ]));
    }

    public function test_user_and_staff_profile_have_one_to_one_relationship_and_casts(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->withRole(UserRole::Midwife)->create([
            'is_active' => true,
            'last_login_at' => '2026-12-18 10:00:00',
        ]);

        $user->forceFill([
            'two_factor_secret' => 'TOTP-SECRET-1234',
            'two_factor_recovery_codes' => ['code-alpha', 'code-beta'],
            'two_factor_confirmed_at' => now(),
        ])->save();

        $profile = StaffProfile::factory()->midwife()->create([
            'user_id' => $user->id,
            'full_name' => $user->name,
        ]);

        $user->refresh();
        $profile->refresh();

        $this->assertTrue($user->staffProfile->is($profile));
        $this->assertTrue($profile->user->is($user));
        $this->assertTrue($user->isActive());
        $this->assertTrue($user->isStaff());
        $this->assertSame(StaffProfession::Midwife, $profile->profession);
        $this->assertSame(EmploymentStatus::Active, $profile->employment_status);

        $rawUser = DB::table('users')->where('id', $user->id)->first();
        $this->assertNotNull($rawUser);
        $this->assertNotSame('TOTP-SECRET-1234', $rawUser->two_factor_secret);
        $this->assertSame('TOTP-SECRET-1234', $user->two_factor_secret);
        $this->assertSame(['code-alpha', 'code-beta'], $user->two_factor_recovery_codes);
    }

    public function test_user_cannot_have_duplicate_staff_profile(): void
    {
        $user = User::factory()->create();
        StaffProfile::factory()->create(['user_id' => $user->id]);

        $this->expectException(QueryException::class);

        StaffProfile::factory()->create(['user_id' => $user->id]);
    }

    public function test_user_with_staff_profile_cannot_be_deleted_directly(): void
    {
        $user = User::factory()->create();
        StaffProfile::factory()->create(['user_id' => $user->id]);

        $this->expectException(QueryException::class);

        $user->delete();
    }

    public function test_authentication_and_rbac_migrations_roll_back_and_remigrate_cleanly(): void
    {
        $this->artisan('migrate:rollback')->assertSuccessful();
        $this->assertFalse(Schema::hasTable('staff_profiles'));
        $this->assertFalse(Schema::hasTable('users'));

        $this->artisan('migrate')->assertSuccessful();
        $this->assertTrue(Schema::hasTable('staff_profiles'));
        $this->assertTrue(Schema::hasTable('users'));
    }
}
