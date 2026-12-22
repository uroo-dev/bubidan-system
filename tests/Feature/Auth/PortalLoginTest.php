<?php

namespace Tests\Feature\Auth;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_login_with_phone_number(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'phone' => '081234567890',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password123'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $response = $this->post(route('portal.login'), [
            'phone' => '081234567890',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('portal.dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_patient_cannot_login_with_wrong_password(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'phone' => '081234567890',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password123'),
            'phone' => '081234567890',
            'is_active' => true,
        ]);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $response = $this->post(route('portal.login'), [
            'phone' => '081234567890',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_inactive_patient_cannot_login(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'phone' => '081234567890',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password123'),
            'phone' => '081234567890',
            'is_active' => false,
        ]);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $response = $this->post(route('portal.login'), [
            'phone' => '081234567890',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    public function test_staff_cannot_login_with_portal_login(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $response = $this->post(route('portal.login'), [
            'phone' => $bidan->phone,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
    }
}
