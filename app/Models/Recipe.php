<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'user_id',
    'category_id',
    'title',
    'slug',
    'description',
    'ingredients',
    'instructions',
    'minutes',
    'servings',
])] // set fillable fields🍝
#[RouteKey('slug')] // set slug as route key in routes api
class Recipe extends Model
{
    use HasFactory, Notifiable;

    // create a unique slug before saving
    protected static function booted(): void
    {
        static::creating(function (Recipe $recipe): void {
            // generate when slug isn't filled
            if (blank($recipe->slug)) {
                $recipe->slug = Str::slug($recipe->title) . '-' . Str::lower(Str::random(5));
            }
        });
    }

    // split ingredients into an array and remove empty lines
    protected function ingredientLists(): Attribute
    {
        return Attribute::get(fn() => Str::of($this->ingredients)
            ->explode("\n")
            ->map(fn($line) => trim($line))
            ->filter());
    }

    // split instructions into an array and remove empty lines
    protected function steps(): Attribute
    {
        return Attribute::get(fn() => Str::of($this->instructions)
            ->explode("\n")
            ->map(fn($line) => trim($line))
            ->filter());
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
