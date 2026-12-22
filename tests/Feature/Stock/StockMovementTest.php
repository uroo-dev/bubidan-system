<?php

namespace Tests\Feature\Stock;

use App\Enums\UserRole;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Contracts\Auth\Access\Gate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMovementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_receive_stock(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $item = Item::factory()->create([
            'type' => Item::TYPE_OBAT,
            'name' => 'Paracetamol',
            'minimum_stock' => 5,
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('stock.receive'), [
            'item_id' => $item->id,
            'quantity' => 50,
            'expiry_date' => now()->addMonths(6)->toDateString(),
            'note' => 'Stok masuk baru',
        ]);

        $response->assertRedirect(route('items.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'quantity' => 50,
        ]);
    }

    public function test_admin_can_adjust_stock(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();
        $item = Item::factory()->create([
            'type' => Item::TYPE_OBAT,
            'name' => 'Vitamin C',
        ]);

        $this->actingAs($admin);

        $response = $this->post(route('stock.adjust'), [
            'item_id' => $item->id,
            'quantity' => -5,
            'note' => 'Koreksi stok rusak',
        ]);

        $response->assertRedirect(route('items.index'));

        $this->assertDatabaseHas('stock_movements', [
            'item_id' => $item->id,
            'quantity' => -5,
        ]);
    }

    public function test_item_can_be_created(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $admin = User::factory()->withRole(UserRole::Admin)->create();

        $this->actingAs($admin);

        $response = $this->post(route('items.store'), [
            'type' => Item::TYPE_OBAT,
            'name' => 'Obat Sakit Kepala',
            'unit' => 'strip',
            'price' => 20000,
            'minimum_stock' => 10,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('items.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('items', [
            'name' => 'Obat Sakit Kepala',
            'type' => Item::TYPE_OBAT,
        ]);
    }

    public function test_asisten_can_view_stock(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();

        $this->assertTrue(
            app(Gate::class)->forUser($asisten)->allows('viewAny', Item::class)
        );
    }

    public function test_bidan_can_view_stock(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $bidan = User::query()->where('email', 'bidan@bubidan.test')->firstOrFail();

        $this->assertTrue(
            app(Gate::class)->forUser($bidan)->allows('viewAny', Item::class)
        );
    }

    public function test_asisten_cannot_manage_stock(): void
    {
        $this->seed(RolePermissionSeeder::class);

        $asisten = User::factory()->withRole(UserRole::Asisten)->create();
        $item = Item::factory()->create();

        $this->assertFalse(
            app(Gate::class)->forUser($asisten)->allows('create', Item::class)
        );
        $this->assertFalse(
            app(Gate::class)->forUser($asisten)->allows('update', Item::class)
        );
        $this->assertFalse(
            app(Gate::class)->forUser($asisten)->allows('delete', Item::class)
        );
    }
}
