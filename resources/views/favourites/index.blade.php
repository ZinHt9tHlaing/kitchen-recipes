<x-layout title="Your favourites">
    <h1 class="font-display text-4xl font-bold">Your favourites</h1>
    <p class="mt-1 text-stone-500">Every recipe you've saved, newest first.</p>

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($recipes as $recipe)
            <x-recipes.recipe-card :recipe="$recipe" />
        @empty
            <div
                class="rounded-2xl border border-stone-100 bg-white p-10 text-center ring-stone-200 sm:col-span-2 lg:col-span-3">
                <p class="text-5xl">🩶</p>
                <p class="font-display mt-4 text-2xl font-semibold">Nothing saved yet.</p>
                <a href="{{ route('recipes.index') }}"
                    class="text-brand-100 mt-4 inline-block font-medium hover:underline">
                    Find something delicious
                </a>
            </div>
        @endforelse
    </div>
</x-layout>
