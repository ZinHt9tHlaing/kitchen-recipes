<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

// Route::prefix('recipes')
//     ->name('recipes.')
//     ->controller(RecipeController::class)
//     ->group(function () {
//         Route::get('/', 'index')->name('index');
//         Route::get('{recipe}', 'show')->name('show');
//     });

Route::resource('recipes', RecipeController::class)
    ->only(['index', 'show', 'create', 'store', 'edit', 'update', 'destroy']);
