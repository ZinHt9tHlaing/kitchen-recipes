<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recipe>
 */
class RecipeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->randomElement(['Smoky', 'Zesty', 'Golden', 'Crispy', 'Creamy', 'Spicy'])
            . ' ' . fake()->randomElement(['Lemon', 'Garlic', 'Coconut', 'Honey', 'Ginger', 'Tomato'])
            . ' ' . fake()->randomElement(['Chicken', 'Noodles', 'Salad', 'Soup', 'Tacos', 'Curry']);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'description' => fake()->sentence(),
            'ingredients' => implode("\n", fake()->words(6)),
            'instructions' => implode("\n", fake()->sentences(6)),
            'minutes' => fake()->randomElement([10, 15, 20, 30, 45, 60, 90]),
            'servings' => fake()->numberBetween(1, 8),
        ];
    }
}
