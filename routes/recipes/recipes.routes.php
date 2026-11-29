<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::prefix('/recipes')->controller(RecipeController::class)
    ->group(function () {
        Route::get('/', 'index')->name('recipes.index');
        Route::get('/{slug}', 'show')->name('recipes.show');
    });
