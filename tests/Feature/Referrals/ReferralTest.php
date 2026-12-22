<?php

namespace Tests\Feature\Referrals;

use App\Enums\UserRole;
use App\Models\AncExamination;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\Referral;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferralTest extends TestCase
{
    use RefreshDatabase;

    public function test_bidan_can_create_referral_with_auto_fill_data(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create([
            'full_name' => 'Siti Aminah',
            'allergies' => 'Obat penicillin',
            'medical_history' => 'Hipertensi',
        ]);
        $pregnancy = Pregnancy::factory()->create(['patient_id' => $patient->id]);
        $visit = Visit::factory()->create([
            'patient_id' => $patient->id,
            'user_id' => $bidan->id,
            'service_type' => Visit::SERVICE_ANC,
            'systolic' => 150,
            'diastolic' => 95,
            'weight' => 60.0,
            'temperature' => 37.2,
        ]);
        $ancExam = AncExamination::factory()->create([
            'visit_id' => $visit->id,
            'pregnancy_id' => $pregnancy->id,
            'risk_flags' => ['Tekanan darah tinggi', 'Anemia'],
        ]);

        $this->actingAs($bidan);

        $response = $this->post(route('referrals.store'), [
            'visit_id' => $visit->id,
            'destination' => 'Rumah Sakit Umum Daerah',
            'reason' => 'Preeklamsia suspect',
            'findings' => 'TD 150/95, protein urine positif',
            'action_taken' => 'Tablet Fe, IST',
        ]);

        $response->assertRedirect(route('referrals.index'));
        $response->assertSessionHas('success');

        $referral = Referral::where('visit_id', $visit->id)->first();
        $this->assertNotNull($referral);
        $this->assertSame('Rumah Sakit Umum Daerah', $referral->destination);
        $this->assertSame('terkirim', $referral->status);
    }

    public function test_referral_can_be_printed_as_pdf(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $referral = Referral::factory()->create(['visit_id' => $visit->id]);

        $this->actingAs($bidan);

        $response = $this->get(route('referrals.print', $referral));
        $response->assertOk();
    }

    public function test_referral_feedback_can_be_updated(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $referral = Referral::factory()->create([
            'visit_id' => $visit->id,
            'status' => 'terkirim',
        ]);

        $this->actingAs($bidan);

        $response = $this->patch(route('referrals.feedback', $referral), [
            'status' => 'selesai',
            'feedback' => 'Pasien sudah diobati dan pulang',
        ]);

        $response->assertRedirect(route('referrals.show', $referral));

        $referral->refresh();
        $this->assertSame('selesai', $referral->status);
        $this->assertSame('Pasien sudah diobati dan pulang', $referral->feedback);
    }

    public function test_asisten_cannot_create_referral(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($asisten);

        $response = $this->post(route('referrals.store'), [
            'visit_id' => $visit->id,
            'destination' => 'Rumah Sakit',
            'reason' => 'Darurat',
        ]);

        $response->assertForbidden();
    }
}
