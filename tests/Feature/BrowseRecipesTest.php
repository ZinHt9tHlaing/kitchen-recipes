<?php

use App\Models\Category;
use App\Models\Recipe;

use function Pest\Laravel\get;

it('shows the newest recipes on the home page', function () {
    Recipe::factory()->create(['title' => "Chicken Pilau"]);

    get('/')
        ->assertOk() // HTTP status code 200
        ->assertSee('Chicken Pilau'); // text is present in the response
});

it('shows a recipe with its ingredients and steps', function () {
    Recipe::factory()->create(['title' => "Chicken"]);
    $recipe = Recipe::factory()->create([
        'ingredients' => "2 cups basmati rice\n1 onion",
        'instructions' => "Fry the onion. \nAdd the rice.",
    ]);

    get(route('recipes.show', $recipe))
        ->assertOk()
        ->assertSee('2 cups basmati rice')
        ->assertSee('Add the rice');
});

it('find recipes by title or ingredients', function () {
    Recipe::factory()->create(['title' => "Chicken Pilau", 'ingredients' => 'rice']);
    Recipe::factory()->create(['title' => "Banana Bread", 'ingredients' => 'bananas']);

    get(route('recipes.index', ['search' => 'pilau']))
        ->assertOk()
        ->assertSee('Chicken Pilau')
        ->assertDontSee('Banana Bread');

    get(route('recipes.index', ['search' => 'bananas']))
        ->assertOk()
        ->assertSee('Banana Bread')
        ->assertDontSee('Chicken Pilau');
});

it('filters recipes by category', function () {
    $drinks = Category::factory()->create(['slug' => 'drinks']);

    Recipe::factory()->for($drinks)->create(['title' => "Masala Chai"]);
    Recipe::factory()->create(['title' => "Chicken Pilau"]);

    get(route('recipes.index', ['category' => 'drinks']))
        ->assertOk()
        ->assertSee('Masala Chai')
        ->assertDontSee('Chicken Pilau');
});
