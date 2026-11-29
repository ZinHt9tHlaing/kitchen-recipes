<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RecipeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('recipes.index', ['recipes' => self::recipes()]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        $recipe = collect(self::recipes())->firstWhere('slug', $slug);

        if (!$recipe) {
            abort(404);
        }

        return view('recipes.show', ['recipe' => $recipe]);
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

    public static function recipes(){
        return [
            [
                'id' => 1,
                'title' => 'Creamy Garlic Mushroom Pasta',
                'slug' => 'creamy-garlic-mushroom-pasta',
                'emoji' => '🍝',
                'description' => 'Silky, garlicky, and ready before the water stops boiling.',
                'minutes' => 25,
                'servings' => 2
            ],
            [
                'id' => 2,
                'title' => 'Honey Garlic Glazed Salmon',
                'slug' => 'honey-garlic-glazed-salmon',
                'emoji' => '🐟',
                'description' => 'Crispy pan-seared fillets coated in a sticky, sweet-and-savory glaze.',
                'minutes' => 20,
                'servings' => 2
            ],
            [
                'id' => 3,
                'title' => 'Spicy Beef Bulgogi Bowls',
                'slug' => 'spicy-beef-bulgogi-bowls',
                'emoji' => '🥩',
                'description' => 'Caramelized ground beef over steamed rice with pickled cucumbers and sesame.',
                'minutes' => 30,
                'servings' => 4
            ],
            [
                'id' => 4,
                'title' => 'Crispy Chickpea & Spinach Curry',
                'slug' => 'crispy-chickpea-and-spinach-curry',
                'emoji' => '🍛',
                'description' => 'Rich coconut tomato broth packed with warm spices and hearty greens.',
                'minutes' => 35,
                'servings' => 4
            ],
            [
                'id' => 5,
                'title' => 'Lemon Herb Roast Chicken Thighs',
                'slug' => 'lemon-herb-roast-chicken-thighs',
                'emoji' => '🍗',
                'description' => 'Juicy, golden-skinned chicken roasted on a single pan with baby potatoes.',
                'minutes' => 45,
                'servings' => 4
            ],
            [
                'id' => 6,
                'title' => 'Classic Shakshuka with Feta',
                'slug' => 'classic-shakshuka-with-feta',
                'emoji' => '🍳',
                'description' => 'Poached eggs simmered in a smoky spiced bell pepper and tomato sauce.',
                'minutes' => 25,
                'servings' => 3
            ],
            [
                'id' => 7,
                'title' => '15-Minute Chili Oil Ramen',
                'slug' => '15-minute-chili-oil-ramen',
                'emoji' => '🍜',
                'description' => 'Springy noodles tossed in fragrant scallion oil, soy sauce, and toasted sesame.',
                'minutes' => 15,
                'servings' => 1
            ]
        ];
    }
}
