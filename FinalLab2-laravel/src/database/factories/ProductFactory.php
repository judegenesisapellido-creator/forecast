<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        $brands = ['Logitech', 'Razer', 'Corsair', 'Keychron', 'HyperX'];
        $types = ['Mouse', 'Keyboard', 'Headset'];
        return [
            'name' => $this->faker->randomElement($brands) . ' ' . $this->faker->randomElement($types),
            'current_inventory' => $this->faker->numberBetween(5, 200),
            'avg_sales_per_week' => $this->faker->numberBetween(5, 50),
            'days_to_replenish' => $this->faker->numberBetween(2, 14),
        ];
    }
}
