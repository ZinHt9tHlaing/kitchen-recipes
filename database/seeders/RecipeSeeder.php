<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $recipes = require database_path('seeders/data/recipes.php');

        foreach ($recipes as $dayAgo => $recipe) {
            Recipe::factory()->create([
                'user_id' => User::where('email', $recipe['cook'])->value('id'),
                'category_id' => Category::where('slug', $recipe['category'])->value('id'),
                'title' => $recipe['title'],
                'slug' => $recipe['slug'],
                'description' =>  $recipe['description'],
                'ingredients' =>  $recipe['ingredients'],
                'instructions' =>  $recipe['instructions'],
                'minutes' =>  $recipe['minutes'],
                'servings' => $recipe['servings'],
                'created_at' => now()->subDays($dayAgo),
            ]);
        }
    }
}
