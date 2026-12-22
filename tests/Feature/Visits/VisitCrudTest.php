<?php

namespace Tests\Feature\Visits;

use App\Enums\ServiceType;
use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_create_visit_with_queue_number(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();

        $this->actingAs($bidan);

        $response = $this->post(route('visits.store'), [
            'patient_id' => $patient->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'Kontrol rutin kehamilan',
            'weight' => 58.50,
            'height' => 156.0,
            'systolic' => 110,
            'diastolic' => 70,
            'temperature' => 36.6,
            'notes' => 'Pasien baru ANC',
        ]);

        $response->assertRedirect(route('visits.index'));
        $response->assertSessionHas('success');

        $visit = Visit::where('patient_id', $patient->id)->where('service_type', ServiceType::ANC)->first();
        $this->assertNotNull($visit);
        $this->assertSame(1, $visit->queue_number);
        $this->assertSame(Visit::STATUS_MENUNGGU, $visit->status);
        $this->assertSame($bidan->id, $visit->user_id);
    }

    public function test_visit_can_be_viewed_in_index(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();

        $this->actingAs($bidan);

        // Create visit via store endpoint (which auto-generates queue number)
        $this->post(route('visits.store'), [
            'patient_id' => $patient->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'Kontrol rutin kehamilan',
        ]);

        // Verify visit exists in database
        $this->assertDatabaseHas('visits', [
            'patient_id' => $patient->id,
            'service_type' => ServiceType::ANC->value,
        ]);

        $response = $this->get(route('visits.index'));
        $response->assertOk();
    }

    public function test_visit_can_be_updated(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($bidan);

        $response = $this->patch(route('visits.update', $visit), [
            'patient_id' => $patient->id,
            'service_type' => ServiceType::KB->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'Kontrol KB',
            'weight' => 59.0,
            'height' => 156.0,
            'systolic' => 115,
            'diastolic' => 75,
            'temperature' => 36.7,
            'kb_method' => 'Suntik 3 Bulan',
            'notes' => 'Update KB',
            'next_visit_date' => now()->addWeeks(4)->toDateString(),
        ]);

        $response->assertRedirect(route('visits.show', $visit));

        $visit->refresh();
        $this->assertSame(ServiceType::KB->value, $visit->service_type);
        $this->assertSame('Suntik 3 Bulan', $visit->kb_method);
    }

    public function test_visit_status_can_be_changed_to_selesai(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'status' => Visit::STATUS_MENUNGGU,
        ]);

        $this->actingAs($bidan);

        $response = $this->patch(route('visits.update-status', $visit), [
            'status' => Visit::STATUS_SELESAI,
        ]);

        $response->assertRedirect(route('visits.index'));

        $visit->refresh();
        $this->assertSame(Visit::STATUS_SELESAI, $visit->status);
    }

    public function test_visit_can_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($admin);

        $response = $this->delete(route('visits.destroy', $visit));
        $response->assertRedirect(route('visits.index'));

        $this->assertNull(Visit::find($visit->id));
    }

    public function test_asisten_can_create_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();

        $this->actingAs($asisten);

        $response = $this->post(route('visits.store'), [
            'patient_id' => $patient->id,
            'service_type' => ServiceType::UMUM->value,
            'visit_date' => now()->toDateString(),
            'complait' => 'Demam',
            'weight' => 60.0,
            'height' => 160.0,
            'systolic' => 120,
            'diastolic' => 80,
            'temperature' => 38.0,
        ]);

        $response->assertRedirect(route('visits.index'));
    }
}
