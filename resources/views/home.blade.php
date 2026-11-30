<x-layout>
    <section class="bg-linear-to-br from-brand-500 to-brand-700 rounded-3xl px-6 py-16 text-center text-white sm:px-12">
        <h1 class="font-display text-4xl font-bold sm:text-6xl">Cook something wonderful tonight</h1>
        <p class="text-brand-100 mx-auto mt-4 max-w-xl text-lg">Discover recipes from home cooks around the world, and
            share your own.</p>
        {{-- <a href="{{ route('recipes.index') }}"
            class="text-brand-700 hover:bg-brand-50 mt-8 inline-block rounded-full bg-white px-6 py-3 font-semibold shadow">Browse
            recipes</a> --}}

        <form action="{{ route('recipes.index') }}" method="GET"
            class="mx-auto mt-8 flex max-w-xl rounded-full bg-white p-1.5 shadow-lg">
            <input type="search" name="search" placeholder="Try searching recipes..."
                class="min-w-0 flex-1 rounded-full border-0 bg-transparent px-5 text-stone-800 focus:outline-none" />
            <button type="submit"
                class="bg-brand-600 hover:bg-brand-700 rounded-full px-6 py-3 font-semibold">Search</button>
        </form>
    </section>

    <section class="mt-14">
        <h2 class="font-display text-3xl font-semibold">Browse by category</h2>
        <div class="mt-6 grid grid-cols-2 gap-6 sm:grid-cols-3 lg:grid-cols-6">
            @foreach ($categories as $category)
                <a href="{{ route('recipes.index', ['category' => $category->slug]) }}"
                    class="rounded-2xl bg-white p-5 text-center ring-1 ring-stone-200 transition hover:-translate-y-1 hover:shadow-lg">
                    <span class="text-5xl">{{ $category->emoji }}</span>
                    <p class="mt-3 font-semibold">{{ $category->name }}</p>
                    <p class="text-sm text-stone-500">
                        {{ $category->recipes_count }} {{ str('recipe')->plural($category->recipes_count) }}
                    </p>
                </a>
            @endforeach
        </div>
    </section>

    <section class="mt-4">
        <h2 class="font-display text-3xl font-semibold">Most loved</h2>
        <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($mostLoved as $recipe)
                <x-recipes.recipe-card :recipe="$recipe" />
            @endforeach
        </div>
    </section>

    <section class="mt-6 flex items-end justify-between">
        <h2 class="font-display text-3xl font-semibold">Fresh from the kitchen</h2>
        <a href="{{ route('recipes.index') }}" class="text-brand-600 font-medium hover:underline">See all &rarr;</a>
    </section>

    <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($recipes as $recipe)
            <x-recipes.recipe-card :recipe="$recipe" />
        @endforeach
    </div>
</x-layout>
