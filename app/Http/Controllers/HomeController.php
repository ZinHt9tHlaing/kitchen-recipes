<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Single action controller
     */
    public function __invoke(Request $request)
    {
        return view('home', [
            'recipes' => Recipe::query()->forCards()->latest()->take(6)->get(),
            'mostLoved' => Recipe::query()->forCards()->orderByDesc('fans_count')->take(3)->get(),
            'categories' => Category::withCount('recipes')->orderBy('name')->get()
        ]);
    }
}
