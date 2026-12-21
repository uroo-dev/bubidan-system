<?php

namespace Database\Factories;

use App\Models\Item;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Item>
 */
class ItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => Item::TYPE_LAYANAN,
            'name' => 'Pemeriksaan ANC',
            'unit' => 'kunjungan',
            'price' => 75000.00,
            'minimum_stock' => 0,
            'is_active' => true,
        ];
    }

    public function medicine(): static
    {
        return $this->state(fn (array $attributes): array => [
            'type' => Item::TYPE_OBAT,
            'name' => 'Tablet Tambah Darah (Fe)',
            'unit' => 'strip',
            'price' => 15000.00,
            'minimum_stock' => 10,
        ]);
    }
}
