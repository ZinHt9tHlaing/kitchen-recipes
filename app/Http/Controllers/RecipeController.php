<?php

namespace App\Http\Controllers;

use App\Http\Requests\Recipe\StoreRecipeRequest;
use App\Models\Category;
use App\Models\Recipe;
use Illuminate\Http\Request;
use Illuminate\Routing\Attributes\Controllers\Middleware;

#[Middleware('auth', except: ['index', 'show'])]
class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $recipes = Recipe::with(['user', 'category'])
            ->search(request('search'))
            ->inCategory($request->query('category'))
            ->readyWithin($request->integer('minutes'))
            ->latest()
            ->paginate(5)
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
        return view('recipes.show', ['recipe' => $recipe]);
    }

    public function edit(Request $request, string $id)
    {
        return view('recipes.create', [
            'recipe' => new Recipe,
            'categories' => Category::orderBy('name')->get()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
