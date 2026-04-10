<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
 */
class Order_ItemsFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
                'order_id'=>OrderFactory::factory(),
                'product_id'=>ProductFactory::factory(),
                'quantity'=>fake()->numberBetween(1, 100),
                'price'=>fake()->randomFloat(2, 5000, 500000),
        ];
    }
}
