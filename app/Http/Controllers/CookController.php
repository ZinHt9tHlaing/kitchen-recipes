<?php

namespace App\Http\Controllers;

use App\Models\User;

class CookController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('cooks.show', [
            'cook' => $user,
            'recipes' => $user->recipes()->forCards()->latest()->get()
        ]);
    }
}
