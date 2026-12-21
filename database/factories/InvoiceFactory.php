<?php

namespace Database\Factories;

use App\Models\Invoice;
use App\Models\Visit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'visit_id' => Visit::factory(),
            'invoice_number' => 'INV-'.now()->format('Ymd').'-'.fake()->unique()->numerify('####'),
            'discount' => 0.00,
            'total' => 75000.00,
            'status' => Invoice::STATUS_BELUM_BAYAR,
            'payment_method' => null,
            'paid_at' => null,
        ];
    }
}
