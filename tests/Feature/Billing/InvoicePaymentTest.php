<?php

namespace Tests\Feature\Billing;

use App\Enums\UserRole;
use App\Models\Invoice;
use App\Models\Patient;
use App\Models\User;
use App\Models\Visit;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoicePaymentTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_cannot_be_paid_twice(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $patient = Patient::factory()->create();
        $visit = Visit::factory()->create(['patient_id' => $patient->id]);
        $invoice = Invoice::factory()->create([
            'visit_id' => $visit->id,
            'status' => Invoice::STATUS_LUNAS,
            'paid_at' => now(),
        ]);

        $this->actingAs($admin);

        $response = $this->patch(route('invoices.pay', $invoice), [
            'payment_method' => 'tunai',
        ]);

        $response->assertRedirect(route('invoices.show', $invoice));

        $invoice->refresh();
        $this->assertSame(Invoice::STATUS_LUNAS, $invoice->status);
    }

    public function test_bidan_can_view_invoices(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue(
            app(Gate::class)->forUser($bidan)->allows('viewAny', Invoice::class)
        );
    }

    public function test_asisten_cannot_view_invoices(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertFalse(
            app(Gate::class)->forUser($asisten)->allows('viewAny', Invoice::class)
        );
    }

    public function test_owner_cannot_create_invoice(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $owner = User::query()->where('email', 'owner@bubidan.test')->firstOrFail();

        $this->assertFalse(
            app(Gate::class)->forUser($owner)->allows('create', Invoice::class)
        );
    }
}
