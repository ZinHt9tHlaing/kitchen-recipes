<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');

// Recipe routes
require __DIR__ . '/recipes/recipes.routes.php';
