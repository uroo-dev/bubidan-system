<?php

namespace Database\Factories;

use App\Models\Item;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_id' => Item::factory()->medicine(),
            'user_id' => User::factory(),
            'invoice_item_id' => null,
            'quantity' => 50,
            'expiry_date' => now()->addYear()->toDateString(),
            'note' => 'Stok awal masuk',
        ];
    }
}
