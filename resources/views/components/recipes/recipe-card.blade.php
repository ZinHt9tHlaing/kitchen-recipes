<a href="{{ route('recipes.show', $recipe) }}"
    class="group overflow-hidden rounded-2xl bg-white shadow-sm ring-1 ring-stone-200 transition hover:-translate-y-1 hover:shadow-lg">

    {{-- if no cover image, show emoji --}}
    <x-recipes.recipe-cover :recipe="$recipe" class="aspect-4/3">
        <span class="absolute left-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-stone-700">
            {{ $recipe->category->name }}
        </span>

        <span class="absolute right-3 top-3 rounded-full bg-white/90 px-3 py-1 text-xs font-semibold text-stone-600">
            {{ $recipe->fans_count > 0 ? "❤️": "🩶" }} {{ $recipe->fans_count ?? 0 }}
        </span>
    </x-recipes.recipe-cover>

    <div class="p-5">

        <h3 class="font-display group-hover:text-brand-600 text-xl font-semibold">{{ $recipe->title }}</h3>
        <p class="mt-2 text-sm text-stone-600">{{ $recipe->description }}</p>
        <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-stone-500">
            {{ $recipe->minutes }} min . Serves {{ $recipe->servings }} . BY <span
                class="text-brand-500">{{ $recipe->user->name }}</span>
        </p>
    </div>
</a>
