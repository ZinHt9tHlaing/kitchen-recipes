<?php

use App\Http\Controllers\CookController;
use App\Http\Controllers\HomeController;
use App\Mail\RecipeOfTheWeek;
use App\Models\Recipe;
use App\Models\User;
use App\Notifications\RecipeFavourited;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cooks/{user}', [CookController::class, 'show'])->name('cooks.show');

// Recipe routes
require __DIR__ . '/recipes/recipes.routes.php';
// Auth routes
require __DIR__ . '/auth/auth.routes.php';
// Favourite routes
require __DIR__ . '/auth/favourites.routes.php';

// Mail preview for local development
if (app()->environment('local')) {
    Route::get('/mail-preview', function () {
        $recipe = Recipe::first();

        // Send notification to user with ID 2
        return (new RecipeFavourited($recipe, User::find(2)))->toMail($recipe->user);
    })->name('mail.preview');
}

// Mail recipe preview
Route::get('/mail-preview/recipe-of-the-week', function () {
    return new RecipeOfTheWeek(Recipe::first());
})->name('mail.recipe-of-the-week');
