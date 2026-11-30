<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use Illuminate\Http\Request;

class FavouriteController extends Controller
{
    public function index(Request $request)
    {
        return view('favourites.index', [
            'recipes' => $request->user()->favourites()
                ->forCards()
                ->latest('favourites.created_at')
                ->get()
        ]);
    }

    public function toggle(Request $request, Recipe $recipe)
    {
        $request->user()->favourites()->toggle($recipe);

        return back();
    }
}
