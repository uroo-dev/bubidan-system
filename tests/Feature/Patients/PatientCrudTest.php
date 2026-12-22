<?php

namespace Tests\Feature\Patients;

use App\Enums\UserRole;
use App\Models\Patient;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PatientCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_patient_can_be_created_with_automatic_medical_record_number(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $response = $this->post(route('patients.store'), [
            'full_name' => 'Siti Rahayu',
            'nik' => '3201010101900001',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 1',
            'blood_type' => 'O',
            'allergies' => 'Obat penicillin',
            'medical_history' => 'Hipertensi',
            'mother_id' => null,
        ]);

        $response->assertRedirect(route('patients.index'));
        $response->assertSessionHas('success');

        $patient = Patient::where('nik_hash', hash('sha256', '3201010101900001'))->first();
        $this->assertNotNull($patient);
        $this->assertSame('Siti Rahayu', $patient->full_name);
        $this->assertStringStartsWith('RM-'.now()->year.'-', $patient->patient_number);
    }

    public function test_patient_number_follows_rm_yyyy_00001_format(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $this->post(route('patients.store'), [
            'full_name' => 'Pasien Pertama',
            'nik' => '3201010101900001',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 1',
        ]);

        $this->post(route('patients.store'), [
            'full_name' => 'Pasien Kedua',
            'nik' => '3201010101900002',
            'gender' => 'P',
            'birth_date' => '1985-05-05',
            'phone' => '081234567891',
            'address' => 'Jl. Mawar No. 2',
        ]);

        $first = Patient::orderBy('id')->first();
        $second = Patient::orderBy('id')->skip(1)->first();

        $this->assertSame('RM-'.now()->year.'-00001', $first->patient_number);
        $this->assertSame('RM-'.now()->year.'-00002', $second->patient_number);
    }

    public function test_duplicate_nik_cannot_be_registered_twice(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $this->post(route('patients.store'), [
            'full_name' => 'Pertama',
            'nik' => '3201010101900001',
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567890',
            'address' => 'Jl. Melati No. 1',
        ]);

        $response = $this->post(route('patients.store'), [
            'full_name' => 'Kedua',
            'nik' => '3201010101900001',
            'gender' => 'L',
            'birth_date' => '1988-03-03',
            'phone' => '081234567899',
            'address' => 'Jl. Mawar No. 2',
        ]);

        $response->assertSessionHasErrors('nik');
    }

    public function test_patient_can_be_viewed_in_index(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::factory()->withRole(UserRole::Bidan)->create();

        $this->actingAs($bidan);

        $patient = Patient::factory()->create();

        $response = $this->get(route('patients.index'));
        $response->assertOk();
        $response->assertSee($patient->full_name);
    }

    public function test_patient_can_be_updated(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $patient = Patient::factory()->create([
            'full_name' => 'Nama Lama',
            'phone' => '081234567890',
        ]);

        $response = $this->patch(route('patients.update', $patient), [
            'full_name' => 'Nama Baru',
            'nik' => $patient->nik_hash ? '3201010101900003' : null,
            'gender' => 'P',
            'birth_date' => '1990-01-01',
            'phone' => '081234567891',
            'address' => 'Jl. Baru No. 1',
            'blood_type' => 'A',
            'allergies' => null,
            'medical_history' => null,
            'mother_id' => null,
        ]);

        $response->assertRedirect(route('patients.show', $patient));

        $patient->refresh();
        $this->assertSame('Nama Baru', $patient->full_name);
        $this->assertSame('081234567891', $patient->phone);
    }

    public function test_patient_can_be_deleted(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $patient = Patient::factory()->create();

        $response = $this->delete(route('patients.destroy', $patient));
        $response->assertRedirect(route('patients.index'));

        $this->assertNull(Patient::find($patient->id));
    }

    public function test_child_patient_can_be_linked_to_mother(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $mother = Patient::factory()->create(['full_name' => 'Ibu Budi']);

        $response = $this->post(route('patients.store'), [
            'full_name' => 'Anak Budi',
            'nik' => '3201010101900004',
            'gender' => 'L',
            'birth_date' => '2024-01-01',
            'phone' => null,
            'address' => 'Jl. Melati No. 1',
            'mother_id' => $mother->id,
            'guardian_name' => 'Ibu Budi',
            'birth_weight' => 3.20,
            'birth_length' => 49.50,
            'gestational_age_at_birth' => 39,
        ]);

        $response->assertRedirect(route('patients.index'));

        $child = Patient::where('full_name', 'Anak Budi')->first();
        $this->assertNotNull($child);
        $this->assertSame($mother->id, $child->mother_id);
        $this->assertTrue($mother->children->contains($child));
    }

    public function test_patient_index_shows_allergies_and_medical_history_prominently(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::factory()->withRole(UserRole::Bidan)->create();

        $this->actingAs($bidan);

        $patient = Patient::factory()->create([
            'full_name' => 'Pasien Alergi',
            'allergies' => 'Obat penicillin',
            'medical_history' => 'Diabetes',
        ]);

        $response = $this->get(route('patients.show', $patient));
        $response->assertOk();
        $response->assertSee('Obat penicillin');
        $response->assertSee('Diabetes');
    }
}
