<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Mồng tơi', 'Dứa', 'Củ dền', 'Nho xanh', 'Cải bắp', 'Táo']),
            'category' => fake()->randomElement(['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật']),
            'price' => fake()->numberBetween(10, 50) * 1000,
            'original_price' => fake()->numberBetween(55, 100) * 1000,
            'image' => fake()->imageUrl(640, 480, 'food', true),
            'description' => fake()->text(200),
            'sodium' => fake()->numberBetween(1, 20) . 'mg',
            'fiber' => fake()->numberBetween(1, 10) . 'g',
            'vitamin_c' => fake()->numberBetween(10, 50) . 'mg',
        ];
    }
}
