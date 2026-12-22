<?php

namespace Tests\Feature\Reminders;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_reminder_list_shows_patients_with_visit_today(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create(['phone' => '081234567890']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->toDateString(),
            'reminded_at' => null,
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reminders.index'));
        $response->assertOk();
        $response->assertSee($patient->full_name);
    }

    public function test_reminder_list_shows_patients_within_3_days(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create(['phone' => '081234567891']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->addDays(2)->toDateString(),
            'reminded_at' => null,
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reminders.index'));
        $response->assertOk();
        $response->assertSee($patient->full_name);
    }

    public function test_reminder_list_shows_overdue_patients(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create(['phone' => '081234567892']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->subDays(1)->toDateString(),
            'reminded_at' => null,
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reminders.index'));
        $response->assertOk();
        $response->assertSee($patient->full_name);
    }

    public function test_reminder_message_does_not_contain_diagnosis(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create(['phone' => '081234567893']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->toDateString(),
            'reminded_at' => null,
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reminders.index'));
        $response->assertOk();
        // Pesan pengingat tidak boleh berisi diagnosis
        $response->assertDontSee('hipertensi');
        $response->assertDontSee('anemia');
        $response->assertDontSee('preeklamsia');
    }

    public function test_patient_is_removed_from_reminder_after_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create(['phone' => '081234567894']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->toDateString(),
            'reminded_at' => null,
            'status' => Visit::STATUS_MENUNGGU,
        ]);

        $this->actingAs($bidan);

        // Tandai kunjungan sebagai selesai → hapus dari pengingat
        $this->patch(route('visits.update-status', $visit), [
            'status' => Visit::STATUS_SELESAI,
        ]);

        $visit->refresh();
        $this->assertNotNull($visit->reminded_at);
        $this->assertSame(Visit::STATUS_SELESAI, $visit->status);
    }

    public function test_asisten_can_send_reminder(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create(['phone' => '081234567895']);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'next_visit_date' => now()->toDateString(),
        ]);

        $this->actingAs($asisten);

        $response = $this->get(route('reminders.index'));
        $response->assertOk();
    }
}
