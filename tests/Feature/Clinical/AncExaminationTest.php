<?php

namespace Tests\Feature\Clinical;

use App\Enums\UserRole;
use App\Models\AncExamination;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AncExaminationTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_record_anc_examination_with_risk_flags(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create([
            'birth_date' => now()->subYears(26)->toDateString(),
        ]);
        $pregnancy = Pregnancy::factory()->create([
            'patient_id' => $patient->id,
            'height_cm' => 158.0,
        ]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'user_id' => $bidan->id,
            'service_type' => Visit::SERVICE_ANC,
            'systolic' => 110,
            'diastolic' => 75,
        ]);

        $this->actingAs($bidan);

        $response = $this->post(route('anc.store'), [
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'lila_cm' => 25.5,
            'fundal_height' => 22.0,
            'fetal_heart_rate' => 140,
            'presentation' => 'Kepala',
            'hb' => 12.2,
            'urine_protein' => 'negatif',
            'hiv_result' => 'non-reaktif',
            'syphilis_result' => 'non-reaktif',
            'hbsag_result' => 'non-reaktif',
            'iron_tablets' => 30,
            'td_dose' => 'TT2',
            'assessment' => 'Kehamilan normal',
            'plan' => 'Kontrol 4 minggu lagi',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $exam = AncExamination::where('visit_id', $visit->id)->first();
        $this->assertNotNull($exam);
        $this->assertSame([], $exam->risk_flags);
    }

    public function test_anc_examination_risk_flags_are_computed_automatically(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create([
            'birth_date' => now()->subYears(37)->toDateString(),
        ]);
        $pregnancy = Pregnancy::factory()->create([
            'patient_id' => $patient->id,
            'height_cm' => 143.5,
        ]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'user_id' => $bidan->id,
            'service_type' => Visit::SERVICE_ANC,
            'systolic' => 145,
            'diastolic' => 95,
        ]);

        $this->actingAs($bidan);

        $this->post(route('anc.store'), [
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'lila_cm' => 22.0,
            'fundal_height' => 20.0,
            'fetal_heart_rate' => 168,
            'presentation' => 'Kepala',
            'hb' => 10.2,
            'urine_protein' => 'positif',
            'hiv_result' => 'reaktif',
            'syphilis_result' => 'non-reaktif',
            'hbsag_result' => 'non-reaktif',
            'iron_tablets' => 30,
            'td_dose' => 'TT2',
            'assessment' => 'Berisiko',
            'plan' => 'Rujukan ke rumah sakit',
        ]);

        $exam = AncExamination::where('visit_id', $visit->id)->first();
        $this->assertNotNull($exam);
        $this->assertSame([
            'Tekanan darah tinggi',
            'Waspada preeklamsia',
            'Risiko kurang energi kronis',
            'Anemia',
            'Usia berisiko',
            'Tinggi badan berisiko',
            'Periksa ulang janin',
            'Perlu rujukan',
        ], $exam->risk_flags);
    }

    public function test_anc_examination_can_be_viewed(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $pregnancy = Pregnancy::factory()->create(['patient_id' => $patient->id]);
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $exam = AncExamination::factory()->create([
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
        ]);

        $this->actingAs($bidan);

        // Verify exam exists in database
        $this->assertDatabaseHas('anc_examinations', [
            'id' => $exam->id,
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
        ]);

        $response = $this->get(route('anc.show', $exam));
        $response->assertOk();
    }

    public function test_asisten_cannot_record_anc_examination(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();
        $pregnancy = Pregnancy::factory()->create(['patient_id' => $patient->id]);
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($asisten);

        $response = $this->post(route('anc.store'), [
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'lila_cm' => 25.0,
            'hb' => 12.0,
        ]);

        $response->assertForbidden();
    }
}
