<?php

use App\Mail\RecipeOfTheWeek;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

use function Pest\Laravel\artisan;

it('emails every cook the most loved recipe of the week', function () {
    Mail::fake();

    $winner = Recipe::factory()->create(['title' => 'Chicken Pilau']);
    $runnerUp = Recipe::factory()->create();

    // User::factory(3)->hasAttached($winner, [], 'favourites')->create();
    User::factory(3)->create()->each(fn(User $user) => $user->favourites()->attach($winner));
    User::factory()->create()->favourites()->attach($runnerUp);

    artisan('kitchen:send-recipe-of-the-week')
        ->expectsOutputToContain('Sent "Chicken Pilau"')
        ->assertSuccessful();

    Mail::assertQueued(RecipeOfTheWeek::class, fn(RecipeOfTheWeek $mail) => $mail->recipe->is($winner));
    Mail::assertQueuedCount(User::count());
});

it('sends nothing when nobody saved a recipe this week', function () {
    Mail::fake();

    Recipe::factory()->create();

    artisan('kitchen:send-recipe-of-the-week')
        ->assertSuccessful();

    Mail::assertNothingQueued();
});
