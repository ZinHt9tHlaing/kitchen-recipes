<?php

use App\Models\Category;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

use function Pest\Laravel\actingAs;

it('lets a cook share a recipe with a photo', function () {
    Storage::fake();

    $user = User::factory()->create();
    $category = Category::factory()->create();

    actingAs($user)->post(route('recipes.store'), [
        'title' => 'Chicken Pilau',
        'category_id' => $category->id,
        'description' => 'Fragrant spiced rice.',
        'ingredients' => 'Rice.\nChicken',
        'instructions' => 'Fry.\nSimmer',
        'minutes' => 60,
        'servings' => 6,
        'image' => UploadedFile::fake()->image('pilau.jpg'),
    ])->assertRedirect();

    $recipe = Recipe::first();

    expect($recipe->title)->toBe('Chicken Pilau')
        ->and($recipe->user_id)->toBe($user->id);

    Storage::assertExists($recipe->image_path);
});

it('validates the recipe form', function () {
    $user = User::factory()->create();
    actingAs($user)
        ->post(route('recipes.store'), [])
        ->assertSessionHasErrors(['title', 'category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings']);
});

it('lets the owner update their recipe', function () {
    $recipe = Recipe::factory()->create();

    actingAs($recipe->user)->put(route('recipes.update', $recipe), [
        ...$recipe->only('category_id', 'description', 'ingredients', 'instructions', 'minutes', 'servings'),
        'title' => 'Chicken Pilau',
    ])->assertRedirect(route('recipes.show', $recipe));
});

it('stops other cooks from editing or deleting a recipe', function () {
    $recipe = Recipe::factory()->create();
    $user = User::factory()->create();

    actingAs($user)->get(route('recipes.edit', $recipe))->assertForbidden();
    actingAs($user)->put(route('recipes.update', $recipe), [])->assertForbidden();
    actingAs($user)->delete(route('recipes.destroy', $recipe))->assertForbidden();

    expect($recipe->fresh())->not->toBeNull();
});

it('lets the owner delete their recipe', function () {
    $recipe = Recipe::factory()->create();

    actingAs($recipe->user)
        ->delete(route('recipes.destroy', $recipe))
        ->assertRedirect(route('recipes.index'));

    expect(Recipe::count())->toBe(0);
});
