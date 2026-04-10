<?php

namespace Database\Factories;

use App\Models\Model;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Model>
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
            'name'=>fake()->name(),
            'description'=>fake()->sentence(),
            'price'=>fake()->randomFloat(2, 5000, 500000),
            'quantity'=>fake()->numberBetween(1, 100),
            'category_id'=>CategoryFactory::factory(),
        ];
    }
}
