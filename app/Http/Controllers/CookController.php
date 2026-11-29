<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class CookController extends Controller
{
    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        return view('cooks.show', [
            'cook' => $user,
            'recipes' => $user->recipes()->with(['user', 'category'])->latest()->get()
        ]);
    }
}
