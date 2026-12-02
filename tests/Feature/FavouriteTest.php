<?php

use App\Models\Recipe;
use App\Models\User;
use App\Notifications\RecipeFavourited;
use Illuminate\Support\Facades\Notification;

use function Pest\Laravel\actingAs;

it('saves and unSaves a favourite', function () {
    $user = User::factory()->create();
    $recipe = Recipe::factory()->create();

    actingAs($user)->post(route('recipes.favourite.toggle', $recipe));
    expect($user->hasFavourited($recipe))->toBeTrue();

    actingAs($user)->post(route('recipes.favourite.toggle', $recipe));
    expect($user->hasFavourited($recipe))->toBeFalse();
});

it('tells the cook when someone saves their recipe', function () {
    Notification::fake();

    $fan = User::factory()->create();
    $recipe = Recipe::factory()->create();

    actingAs($fan)->post(route('recipes.favourite.toggle', $recipe));
    Notification::assertSentTo($recipe->user, RecipeFavourited::class);
});

it('does not notify your about saving your own recipe', function () {
    Notification::fake();

    $recipe = Recipe::factory()->create();

    actingAs($recipe->user)->post(route('recipes.favourite.toggle', $recipe));
    Notification::assertNothingSent();
});
