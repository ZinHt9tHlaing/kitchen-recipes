<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\RouteKey;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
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
    'image_path',
])] // set fillable fields🍝
#[RouteKey('slug')] // set slug as route key in routes api

class Recipe extends Model
{
    use HasFactory, Notifiable;

    #[Scope] // set search scope
    protected function search(Builder $query, ?string $search): void
    {
        if (!$search) {
            return;
        }

        $query->where(function (Builder $query) use ($search) {
            $searchTerm = '%' . mb_strtolower(trim($search)) . '%';
            $query->whereLike('title', $searchTerm)
                ->orWhereLike('ingredients', $searchTerm);
        });
    }

    #[Scope] // set in_category scope
    protected function inCategory(Builder $query, ?string $slug): void
    {
        if (!$slug) {
            return;
        }

        $query->whereRelation('category', 'slug', $slug);
    }

    #[Scope] // set ready_within scope
    protected function readyWithin(Builder $query, ?string $minutes): void
    {
        if (!$minutes) {
            return;
        }

        $query->where('minutes', '<=', $minutes);
    }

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

    // get image url
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn() => $this->image_path ? Storage::url($this->image_path) : null);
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

    #[Scope]
    protected function forCards(Builder $query)
    {
        // include user and category, and count of fans
        $query->with(['user', 'category'])->withCount('fans');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function fans(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'favourites')->withTimestamps();
    }
}
