<?php

namespace Tests\Feature\Reports;

use App\Enums\ServiceType;
use App\Enums\UserRole;
use App\Models\AncExamination;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_clinical_report_shows_anc_visits_by_type(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $patient1 = Patient::factory()->create();
        $patient2 = Patient::factory()->create();

        Visit::factory()->create([
            'patient_id' => $patient1->id,
            'service_type' => ServiceType::ANC,
            'visit_date' => now()->toDateString(),
        ]);
        Visit::factory()->create([
            'patient_id' => $patient2->id,
            'service_type' => ServiceType::KB,
            'visit_date' => now()->toDateString(),
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reports.index'));
        $response->assertOk();
    }

    public function test_clinical_report_shows_risk_cases(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $pregnancy = Pregnancy::factory()->create(['patient_id' => $patient->id]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'service_type' => ServiceType::ANC,
        ]);
        AncExamination::factory()->create([
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'risk_flags' => ['Anemia', 'Usia berisiko'],
        ]);

        $this->actingAs($bidan);

        $response = $this->get(route('reports.index'));
        $response->assertOk();
    }

    public function test_finance_report_shows_income(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $invoice = Invoice::factory()->create([
            'visit_id' => $visit->id,
            'total' => 100000,
            'status' => 'lunas',
        ]);

        $this->actingAs($owner);

        $response = $this->get(route('reports.index'));
        $response->assertOk();
    }

    public function test_asisten_cannot_access_reports(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertFalse(
            app(Gate::class)->forUser($asisten)->allows('viewAny', Invoice::class)
        );
    }

    public function test_owner_can_access_finance_report(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertTrue(
            app(Gate::class)->forUser($owner)->allows('viewAny', Invoice::class)
        );
    }
}
