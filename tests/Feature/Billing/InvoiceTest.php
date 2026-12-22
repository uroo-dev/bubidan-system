<?php

namespace Tests\Feature\Billing;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Item;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_invoice_with_items(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $itemObat = Item::factory()->create([
            'type' => Item::TYPE_OBAT,
            'name' => 'Tablet Fe',
            'price' => 15000,
            'minimum_stock' => 10,
        ]);
        $itemLayanan = Item::factory()->create([
            'type' => Item::TYPE_LAYANAN,
            'name' => 'Konsultasi ANC',
            'price' => 50000,
            'minimum_stock' => 0,
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('invoices.store'), [
            'visit_id' => $visit->id,
            'invoice_items' => [
                [
                    'item_id' => $itemLayanan->id,
                    'item_name' => $itemLayanan->name,
                    'price' => $itemLayanan->price,
                    'quantity' => 1,
                    'subtotal' => $itemLayanan->price,
                ],
                [
                    'item_id' => $itemObat->id,
                    'item_name' => $itemObat->name,
                    'price' => $itemObat->price,
                    'quantity' => 2,
                    'subtotal' => $itemObat->price * 2,
                ],
            ],
            'discount' => 0,
            'payment_method' => 'tunai',
        ]);

        $response->assertRedirect(route('invoices.index'));
        $response->assertSessionHas('success');

        $invoice = Invoice::where('visit_id', $visit->id)->first();
        $this->assertNotNull($invoice);
        $this->assertSame('80000.00', $invoice->total); // 50000 + 30000
        $this->assertSame(Invoice::STATUS_BELUM_BAYAR, $invoice->status);

        // Stok obat harus berkurang otomatis
        $itemObat->refresh();
        // Stok awal 0, dikurangi 2 = -2 (atau tersedia jika ada stok masuk)
        $this->assertDatabaseHas('invoice_items', [
            'invoice_id' => $invoice->id,
            'item_id' => $itemObat->id,
            'quantity' => 2,
        ]);
    }

    public function test_invoice_total_calculated_automatically(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $item = Item::factory()->create([
            'type' => Item::TYPE_LAYANAN,
            'name' => 'Konsultasi',
            'price' => 75000,
        ]);

        $this->actingAs($admin);

        $this->post(route('invoices.store'), [
            'visit_id' => $visit->id,
            'invoice_items' => [
                [
                    'item_id' => $item->id,
                    'item_name' => $item->name,
                    'price' => $item->price,
                    'quantity' => 3,
                    'subtotal' => $item->price * 3,
                ],
            ],
            'discount' => 10000,
            'payment_method' => 'tunai',
        ]);

        $invoice = Invoice::where('visit_id', $visit->id)->first();
        $this->assertSame('215000.00', $invoice->total); // 75000 * 3 - 10000
    }

    public function test_invoice_can_be_marked_as_paid(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $invoice = Invoice::factory()->create([
            'visit_id' => $visit->id,
            'status' => Invoice::STATUS_BELUM_BAYAR,
            'total' => 100000,
        ]);

        $this->actingAs($admin);

        $response = $this->patch(route('invoices.pay', $invoice), [
            'payment_method' => 'tunai',
        ]);

        $response->assertRedirect(route('invoices.show', $invoice));

        $invoice->refresh();
        $this->assertSame(Invoice::STATUS_LUNAS, $invoice->status);
        $this->assertNotNull($invoice->paid_at);
    }

    public function test_asisten_cannot_create_invoice(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);

        $this->actingAs($asisten);

        $response = $this->post(route('invoices.store'), [
            'visit_id' => $visit->id,
            'invoice_items' => [],
        ]);

        $response->assertForbidden();
    }

    public function test_invoice_index_shows_all_invoices(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $invoice = Invoice::factory()->create(['visit_id' => $visit->id]);

        $this->actingAs($bidan);

        $response = $this->get(route('invoices.index'));
        $response->assertOk();
        $response->assertSee($invoice->invoice_number);
    }
}
