<?php

use App\Http\Controllers\RegisteredUserController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::prefix('guest')
    ->name('guest.')
    ->middleware('guest')
    ->group(function () {
        Route::controller(RegisteredUserController::class)->group(function () {
            Route::get('/register', 'create')->name('register');
            Route::post('/register', 'store');
        });

        Route::controller(SessionController::class)->group(function () {
            Route::get('/login', 'create')->name('login');
            Route::post('/login', 'store')->middleware('throttle:5,1'); // 5 attempts in 1 minute
        });
    });

Route::prefix('auth')
    ->name('auth.')
    ->controller(SessionController::class)
    ->middleware('auth')
    ->group(function () {
        Route::post('/logout', 'destroy')->name('logout');
        Route::get('/me', 'me')->name('me');
    });
