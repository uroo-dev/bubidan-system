<?php

namespace Tests\Feature\Portal;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalActivationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_patient_account_with_activation_token(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'phone' => '081234567890',
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('portal.accounts.store'), [
            'patient_id' => $patient->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $patient->refresh();
        $this->assertNotNull($patient->user_id);
        $this->assertNotNull($patient->user->activation_token);
        $this->assertFalse($patient->user->is_active);
    }

    public function test_activation_token_is_single_use(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'phone' => '081234567890',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
            'is_active' => false,
        ]);
        $patient->update(['user_id' => $user->id]);

        $token = 'test-activation-token-123';
        $user->activation_token = $token;
        $user->activation_expires_at = now()->addHours(24);
        $user->save();

        // First activation should succeed
        $response = $this->post(route('portal.activate'), [
            'token' => $token,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('portal.login'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue($user->is_active);
        $this->assertNull($user->activation_token);
        $this->assertNull($user->activation_expires_at);

        // Second activation with same token should fail
        $response = $this->post(route('portal.activate'), [
            'token' => $token,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('token');
    }

    public function test_expired_activation_token_cannot_be_used(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'phone' => '081234567890',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
            'is_active' => false,
        ]);
        $patient->update(['user_id' => $user->id]);

        $token = 'expired-token-123';
        $user->activation_token = $token;
        $user->activation_expires_at = now()->subHour(); // Expired
        $user->save();

        $response = $this->post(route('portal.activate'), [
            'token' => $token,
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('token');
    }

    public function test_invalid_activation_token_cannot_be_used(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $response = $this->post(route('portal.activate'), [
            'token' => 'invalid-token',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('token');
    }
}
