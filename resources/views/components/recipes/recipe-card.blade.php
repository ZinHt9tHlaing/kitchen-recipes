@props(['recipe'])

<a href="{{ route('recipes.show', $recipe) }}"
    class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:-translate-y-1 hover:shadow-lg">
    <div
        class="aspect-4/3 bg-linear-to-br from-brand-100 relative flex items-center justify-center to-amber-100 text-7xl">
        {{ $recipe->category->emoji }}

        <span
            class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-stone-700">{{ $recipe->category->name }}</span>
    </div>
    <div class="p-5">
        <h3 class="font-display group-hover:text-brand-600 text-xl font-semibold">{{ $recipe->title }}</h3>
        <p class="mt-2 text-sm text-stone-600">{{ $recipe->description }}</p>
        <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-stone-500">
            {{ $recipe->minutes }} min . Serves {{ $recipe->servings }} . BY {{ $recipe->user->name }}
        </p>
    </div>
</a>
