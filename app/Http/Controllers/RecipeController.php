<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recipe\StoreRecipeRequest;
use App\Http\Requests\Recipe\UpdateRecipeRequest;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Illuminate\Routing\Attributes\Controllers\Middleware;
use Illuminate\Support\Facades\Storage;

#[Middleware('auth', except: ['index', 'show'])]
class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $recipes = Recipe::query()
            ->forCards()
            ->search(request('search'))
            ->inCategory($request->query('category'))
            ->readyWithin($request->integer('minutes'))
            ->latest()
            ->paginate(6)
            ->withQueryString();

        return view('recipes.index', [
            'recipes' => $recipes,
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    public function create()
    {
        return view('recipes.create', [
            'recipe' => new Recipe,
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRecipeRequest $request)
    {
        $attributes = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            // image store in storage/app/public/recipes
            $attributes['image_path'] = $request->file('image')->store('recipes');
        }

        $recipe = $request->user()->recipes()->create($attributes);

        return redirect()->route('recipes.show', $recipe)
            ->with('status', 'Your recipe has been created!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Recipe $recipe)
    {
        $recipe->loadCount('fans');

        return view('recipes.show', ['recipe' => $recipe]);
    }

    #[Authorize('update', 'recipe')]
    public function edit(Recipe $recipe)
    {
        return view('recipes.edit', [
            'recipe' => $recipe,
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    #[Authorize('update', 'recipe')]
    public function update(UpdateRecipeRequest $request, Recipe $recipe)
    {
        $attributes = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            if ($recipe->image_path) {
                Storage::delete($recipe->image_path);
            }

            $attributes['image_path'] = $request->file('image')->store('recipes');
        }

        $recipe->update($attributes);

        return redirect()->route('recipes.show', $recipe)
            ->with('status', 'Recipe updated!');
    }

    /**
     * Remove the specified resource from storage.
     */
    #[Authorize('delete', 'recipe')]
    public function destroy(Recipe $recipe)
    {
        if ($recipe->image_path) {
            Storage::delete($recipe->image_path);
        }

        $recipe->delete();

        return redirect()->route('recipes.index')
            ->with('status', 'Recipe deleted!');
    }
}
