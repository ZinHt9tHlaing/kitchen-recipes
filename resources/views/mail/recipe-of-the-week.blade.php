<x-mail::message>
    # {{ $recipe->category->emoji }} {{ $recipe->title }}

    This week, more Kitchen cooks saved **{{ $recipe->title }}** than any other recipe.

    > {{ $recipe->description }}

    Ready in {{ $recipe->minutes }} minutes . Kitchen {{ $recipe->servings }} . by {{ $recipe->user->name }}

    <x-mail::button :url="route('recipes.show', $recipe)">
        Cook it tonight
    </x-mail::button>

    Happy cooking,<br>
    {{ config('app.name') }}
</x-mail::message>
