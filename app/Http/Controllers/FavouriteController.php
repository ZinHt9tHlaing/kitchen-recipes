<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Notifications\RecipeFavourited;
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
        $changes = $request->user()->favourites()->toggle($recipe);

        // Send notification if the recipe was added to favourites by someone else
        if ($changes['attached'] && $recipe->user_id !== $request->user()->id) {
            $recipe->user->notify(new RecipeFavourited($recipe, $request->user()));
        }

        return back();
    }
}
