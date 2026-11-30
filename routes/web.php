<?php

use App\Http\Controllers\CookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::get('/cooks/{user}', [CookController::class, 'show'])->name('cooks.show');

// Recipe routes
require __DIR__ . '/recipes/recipes.routes.php';
// Auth routes
require __DIR__ . '/auth/auth.routes.php';
// Favourite routes
require __DIR__ . '/auth/favourites.routes.php';

