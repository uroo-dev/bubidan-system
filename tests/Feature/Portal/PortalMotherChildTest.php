<?php

namespace Tests\Feature\Portal;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalMotherChildTest extends TestCase
{
    use RefreshDatabase;

    public function test_mother_can_view_own_and_child_data_under_18(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $mother = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'birth_date' => now()->subYears(26)->toDateString(),
        ]);
        $child = Patient::factory()->create([
            'full_name' => 'Aisyah',
            'mother_id' => $mother->id,
            'birth_date' => now()->subYears(2)->toDateString(),
        ]);
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $mother->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        // Dashboard shows mother info
        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertSee('Siti Aminah');

        // KB & Imunisasi page shows child info
        $response = $this->get(route('portal.kb-imunisasi'));
        $response->assertOk();
        $response->assertSee('Aisyah');
    }

    public function test_mother_cannot_view_child_over_18(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $mother = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
        ]);
        $adultChild = Patient::factory()->create([
            'full_name' => 'Budi',
            'mother_id' => $mother->id,
            'birth_date' => now()->subYears(20)->toDateString(),
        ]);
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $mother->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertDontSee('Budi');
    }

    public function test_patient_without_children_only_sees_own_data(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $patient = Patient::factory()->create(['full_name' => 'Siti Aminah']);
        $user = User::factory()->create(['email' => 'siti@example.com']);
        $patient->update(['user_id' => $user->id]);
        $user->assignRole(UserRole::Pasien);

        $this->actingAs($user);

        $response = $this->get(route('portal.dashboard'));
        $response->assertOk();
        $response->assertSee('Siti Aminah');
        $response->assertDontSee('Imunisasi Anak');
    }
}
