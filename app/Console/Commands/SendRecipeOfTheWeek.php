<?php

namespace App\Console\Commands;

use App\Mail\RecipeOfTheWeek;
use App\Models\Recipe;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;

// php artisan kitchen:send-recipe-of-the-week
#[Signature('kitchen:send-recipe-of-the-week')]
#[Description('Email every cook the most loved recipe of the past week.')]
class SendRecipeOfTheWeek extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Find the most loved recipe of the past week
        $recipe = Recipe::withCount([
            'fans' => function (Builder $query) {
                $query->where('favourites.created_at', '>=', now()->subWeek());
            }
        ])->orderByDesc(('fans_count'))->first();

        if (!$recipe || $recipe->fans_count === 0) {
            $this->warn('Nobody saved a recipe this week, so there is nothing to send.');
            return;
        }

        $users = User::all();

        // Send the email
        foreach ($users as $user) {
            // Queue the email
            Mail::to($user)->queue(new RecipeOfTheWeek($recipe));
        }

        $this->info("Sent \"{$recipe->title}\" to {$users->count()} cooks.");
    }
}
