<?php

namespace Tests\Feature\Portal;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_access_own_portal_dashboard(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
        ]);
        $user = User::factory()->create([
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
        ]);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertSee('Siti Aminah');
    }

    public function test_patient_cannot_access_other_patient_data(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient1 = Patient::factory()->create(['full_name' => 'Pasien Satu']);
        $patient2 = Patient::factory()->create(['full_name' => 'Pasien Dua']);
        $user1 = User::factory()->create(['email' => 'satu@example.com']);
        $user2 = User::factory()->create(['email' => 'dua@example.com']);
        $patient1->update(['user_id' => $user1->id]);
        $patient2->update(['user_id' => $user2->id]);
        $user1->assignRole(UserRole::Pasien);
        $user2->assignRole(UserRole::Pasien);

        $this->actingAs($user1);

        // Dashboard shows only authenticated patient's data
        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertSee('Pasien Satu');
        $response->assertDontSee('Pasien Dua');
    }

    public function test_staff_cannot_access_patient_portal(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->actingAs($bidan);

        $response = $this->get(route('portal.dashboard'));
        $response->assertForbidden();
    }

    public function test_portal_is_read_only_no_edit_buttons(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create(['full_name' => 'Siti Aminah']);
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertDontSee('Ubah');
        $response->assertDontSee('Hapus');
        $response->assertDontSee('Edit');
    }

    public function test_sensitive_test_results_not_shown_in_portal(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create(['full_name' => 'Siti Aminah']);
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        $response = $this->get(route('portal.kesehatan'));
        $response->assertOk();
        $response->assertDontSee('HIV');
        $response->assertDontSee('Sifilis');
        $response->assertDontSee('Hepatitis B');
        $response->assertDontSee('Reaktif');
        $response->assertSee('Golongan Darah');
        $response->assertSee('Alergi');
    }
}
