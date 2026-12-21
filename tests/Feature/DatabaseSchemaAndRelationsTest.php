<?php

namespace Tests\Feature;

use App\Models\AncExamination;
use App\Models\AuditLog;
use App\Models\Immunization;
use App\Models\Invoice;
use App\Models\InvoiceItem;
use App\Models\Item;
use App\Models\Patient;
use App\Models\Pregnancy;
use App\Models\Referral;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_core_tables_and_columns_exist(): void
    {
        foreach ([
            'users',
            'password_reset_tokens',
            'sessions',
            'roles',
            'permissions',
            'model_has_roles',
            'model_has_permissions',
            'role_has_permissions',
            'patients',
            'pregnancies',
            'visits',
            'anc_examinations',
            'immunizations',
            'referrals',
            'items',
            'invoices',
            'invoice_items',
            'stock_movements',
            'audit_logs',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table [{$table}] to exist.");
        }

        $this->assertTrue(Schema::hasColumns('users', [
            'id', 'name', 'email', 'phone', 'license_number', 'is_active',
            'email_verified_at', 'password', 'remember_token', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('patients', [
            'id', 'user_id', 'patient_number', 'nik_encrypted', 'nik_hash',
            'full_name', 'gender', 'birth_date', 'phone', 'address', 'blood_type',
            'allergies', 'medical_history', 'mother_id', 'guardian_name',
            'birth_weight', 'birth_length', 'gestational_age_at_birth',
        ]));

        $this->assertTrue(Schema::hasColumns('pregnancies', [
            'id', 'patient_id', 'gravida', 'para', 'abortus',
            'lmp_date', 'due_date', 'height_cm', 'status',
        ]));

        $this->assertTrue(Schema::hasColumns('visits', [
            'id', 'patient_id', 'user_id', 'visit_date', 'queue_number',
            'service_type', 'status', 'complaint', 'weight', 'height',
            'systolic', 'diastolic', 'temperature', 'kb_method', 'notes',
            'next_visit_date', 'reminded_at',
        ]));

        $this->assertTrue(Schema::hasColumns('anc_examinations', [
            'id', 'visit_id', 'pregnancy_id', 'lila_cm', 'fundal_height',
            'fetal_heart_rate', 'presentation', 'hb', 'urine_protein',
            'hiv_result', 'syphilis_result', 'hbsag_result', 'iron_tablets',
            'td_dose', 'assessment', 'plan', 'risk_flags',
        ]));

        $this->assertTrue(Schema::hasColumns('stock_movements', [
            'id', 'item_id', 'user_id', 'invoice_item_id', 'quantity', 'expiry_date', 'note',
        ]));

        $this->assertTrue(Schema::hasColumns('audit_logs', [
            'id', 'user_id', 'action', 'subject_type', 'subject_id',
            'old_values', 'new_values', 'reason',
        ]));
    }

    public function test_migrations_roll_back_and_remigrate_cleanly(): void
    {
        $this->artisan('migrate:rollback')->assertSuccessful();
        $this->assertFalse(Schema::hasTable('patients'));
        $this->assertFalse(Schema::hasTable('stock_movements'));

        $this->artisan('migrate')->assertSuccessful();
        $this->assertTrue(Schema::hasTable('patients'));
        $this->assertTrue(Schema::hasTable('stock_movements'));
    }

    public function test_eloquent_relationships_and_patient_helpers_work_across_all_models(): void
    {
        $bidan = User::factory()->withLicense('SIPB-001')->create();
        $portalUser = User::factory()->create();

        $firstNumber = Patient::generateNumber();
        $this->assertSame('RM-'.now()->year.'-00001', $firstNumber);

        $mother = Patient::factory()->create([
            'user_id' => $portalUser->id,
            'patient_number' => $firstNumber,
            'nik_encrypted' => 'encrypted-nik-payload',
            'nik_hash' => hash('sha256', '3201010101900001'),
        ]);

        $secondNumber = Patient::generateNumber();
        $this->assertSame('RM-'.now()->year.'-00002', $secondNumber);

        $child = Patient::factory()->child($mother)->create([
            'patient_number' => $secondNumber,
        ]);

        $pregnancy = Pregnancy::factory()->create(['patient_id' => $mother->id]);
        $ancVisit = Visit::factory()->create([
            'patient_id' => $mother->id,
            'user_id' => $bidan->id,
            'service_type' => Visit::SERVICE_ANC,
        ]);
        $ancExam = AncExamination::factory()->create([
            'visit_id' => $ancVisit->id,
            'pregnancy_id' => $pregnancy->id,
        ]);
        $referral = Referral::factory()->create(['visit_id' => $ancVisit->id]);

        $immVisit = Visit::factory()->create([
            'patient_id' => $child->id,
            'user_id' => $bidan->id,
            'service_type' => Visit::SERVICE_IMUNISASI,
        ]);
        $immunization = Immunization::factory()->create([
            'patient_id' => $child->id,
            'visit_id' => $immVisit->id,
        ]);

        $medicine = Item::factory()->medicine()->create();
        $invoice = Invoice::factory()->create(['visit_id' => $ancVisit->id]);
        $invoiceItem = InvoiceItem::factory()->create([
            'invoice_id' => $invoice->id,
            'item_id' => $medicine->id,
            'item_name' => $medicine->name,
            'price' => $medicine->price,
            'quantity' => 1,
            'subtotal' => $medicine->price,
        ]);
        $movement = StockMovement::factory()->create([
            'item_id' => $medicine->id,
            'user_id' => $bidan->id,
            'invoice_item_id' => $invoiceItem->id,
            'quantity' => -1,
        ]);

        $this->actingAs($bidan);
        $auditLog = AuditLog::catat(
            'update',
            $ancExam,
            ['assessment' => 'Normal'],
            ['assessment' => 'Perlu pemantauan'],
            'Pembaruan hasil kontrol',
        );

        // User & Patient relations + hidden sensitive NIK fields
        $this->assertTrue($portalUser->patient->is($mother));
        $this->assertTrue($mother->user->is($portalUser));
        $this->assertTrue($child->mother->is($mother));
        $this->assertTrue($mother->children->contains($child));
        $this->assertArrayNotHasKey('nik_encrypted', $mother->toArray());
        $this->assertArrayNotHasKey('nik_hash', $mother->toArray());

        // Pregnancy, Visit, ANC, Referral, Immunization relations
        $this->assertTrue($mother->pregnancies->contains($pregnancy));
        $this->assertTrue($pregnancy->patient->is($mother));
        $this->assertTrue($pregnancy->ancExaminations->contains($ancExam));
        $this->assertTrue($ancVisit->patient->is($mother));
        $this->assertTrue($ancVisit->bidan->is($bidan));
        $this->assertTrue($ancVisit->ancExam->is($ancExam));
        $this->assertTrue($ancVisit->referrals->contains($referral));
        $this->assertTrue($referral->visit->is($ancVisit));
        $this->assertTrue($ancExam->visit->is($ancVisit));
        $this->assertTrue($ancExam->pregnancy->is($pregnancy));
        $this->assertTrue($child->immunizations->contains($immunization));
        $this->assertTrue($immVisit->immunizations->contains($immunization));
        $this->assertTrue($immunization->patient->is($child));
        $this->assertTrue($immunization->visit->is($immVisit));

        // Finance & Inventory relations
        $this->assertTrue($ancVisit->invoice->is($invoice));
        $this->assertTrue($invoice->visit->is($ancVisit));
        $this->assertTrue($invoice->items->contains($invoiceItem));
        $this->assertTrue($invoiceItem->invoice->is($invoice));
        $this->assertTrue($invoiceItem->item->is($medicine));
        $this->assertTrue($invoiceItem->stockMovements->contains($movement));
        $this->assertTrue($medicine->stockMovements->contains($movement));
        $this->assertTrue($medicine->invoiceItems->contains($invoiceItem));
        $this->assertTrue($movement->item->is($medicine));
        $this->assertTrue($movement->user->is($bidan));
        $this->assertTrue($movement->invoiceItem->is($invoiceItem));

        // AuditLog relations & values
        $this->assertTrue($auditLog->user->is($bidan));
        $this->assertTrue($bidan->auditLogs->contains($auditLog));
        $this->assertTrue($auditLog->subject->is($ancExam));
        $this->assertSame(['assessment' => 'Normal'], $auditLog->old_values);
        $this->assertSame(['assessment' => 'Perlu pemantauan'], $auditLog->new_values);
    }

    public function test_patient_user_id_must_be_unique(): void
    {
        $user = User::factory()->create();
        Patient::factory()->create(['user_id' => $user->id]);

        $this->expectException(QueryException::class);

        Patient::factory()->create(['user_id' => $user->id]);
    }
}
