<?php

namespace Tests\Feature\Visits;

use App\Actions\Visits\CreateVisitAction;
use App\Enums\ServiceType;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VisitQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_queue_number_starts_at_one_for_new_day(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();

        $this->actingAs($bidan);

        $action = new CreateVisitAction;
        $action->execute([
            'patient_id' => $patient->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'ANC',
        ]);

        $visit = Visit::where('patient_id', $patient->id)->first();
        $this->assertSame(1, $visit->queue_number);
    }

    public function test_queue_number_is_separate_per_service_type(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient1 = Patient::factory()->create();
        $patient2 = Patient::factory()->create();

        $this->actingAs($bidan);

        $action = new CreateVisitAction;
        // ANC visit
        $action->execute([
            'patient_id' => $patient1->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'ANC',
        ]);
        // KB visit same day
        $action->execute([
            'patient_id' => $patient2->id,
            'service_type' => ServiceType::KB->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'KB',
        ]);

        $vAnc = Visit::where('patient_id', $patient1->id)->first();
        $vKb = Visit::where('patient_id', $patient2->id)->first();

        $this->assertSame(1, $vAnc->queue_number);
        $this->assertSame(1, $vKb->queue_number);
    }

    public function test_queue_number_for_old_visit_does_not_affect_new_visit(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patientOld = Patient::factory()->create();
        $patientNew = Patient::factory()->create();

        $this->actingAs($bidan);

        $action = new CreateVisitAction;
        // Visit kemarin
        $action->execute([
            'patient_id' => $patientOld->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->subDay()->toDateString(),
            'complaint' => 'Kemarin',
        ]);
        // Visit hari ini
        $action->execute([
            'patient_id' => $patientNew->id,
            'service_type' => ServiceType::ANC->value,
            'visit_date' => now()->toDateString(),
            'complaint' => 'Hari ini',
        ]);

        $vOld = Visit::where('patient_id', $patientOld->id)->first();
        $vNew = Visit::where('patient_id', $patientNew->id)->first();

        $this->assertSame(1, $vOld->queue_number);
        $this->assertSame(1, $vNew->queue_number);
    }
}
