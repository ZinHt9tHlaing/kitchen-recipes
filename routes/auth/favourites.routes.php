<?php

use App\Http\Controllers\FavouriteController;
use Illuminate\Support\Facades\Route;

Route::controller(FavouriteController::class)
    ->middleware('auth')
    ->group(function () {
        Route::get('/favourites', 'index')->name('favourites.index');
        Route::post('/recipes/{recipe}/favourite', 'toggle')->name('recipes.favourite.toggle');
    });
