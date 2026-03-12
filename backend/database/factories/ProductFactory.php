<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->words(3, true),
            'sku' => strtoupper(fake()->unique()->bothify('???-####')),
            'description' => fake()->optional()->sentence(),
            'supplier_id' => Supplier::factory(),
            'cost_price' => fake()->randomFloat(2, 1, 50),
            'selling_price' => fake()->randomFloat(2, 5, 100),
            'stock_quantity' => fake()->numberBetween(0, 100),
            'low_stock_threshold' => 5,
        ];
    }
}
