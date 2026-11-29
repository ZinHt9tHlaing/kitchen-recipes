<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Breakfast', 'slug' => 'breakfast', 'emoji' => '🍣'],
            ['name' => 'Lunch', 'slug' => 'lunch', 'emoji' => '🥗'],
            ['name' => 'Dinner', 'slug' => 'dinner', 'emoji' => '🍝'],
            ['name' => 'Dessert', 'slug' => 'dessert', 'emoji' => '🍰'],
            ['name' => 'Drinks', 'slug' => 'drinks', 'emoji' => '🍹'],
            ['name' => 'Snacks', 'slug' => 'snacks', 'emoji' => '🍕'],
        ];

        foreach ($categories as $category) {

            Category::create($category);
        }
    }
}
