<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create(['name' => 'Test User', 'email' => 'test@example.com',]);
        User::factory()->create(['name' => 'Amina Juma', 'email' => 'amina@recipes.com',]);
        User::factory()->create(['name' => 'Sofia Rossi', 'email' => 'sofia@recipes.com',]);
        User::factory()->create(['name' => 'Ahmed Hassan', 'email' => 'ahmed@recipes.com',]);
        User::factory()->create(['name' => 'Nadia Ali', 'email' => 'nadia@recipes.com',]);

        $this->call([
            CategorySeeder::class,
            RecipeSeeder::class
        ]);
    }
}
