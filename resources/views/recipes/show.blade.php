<x-layout :title="$recipe['title']">
    <article class="mx-auto max-w-3xl">
        <a href="{{ route('recipes.index') }}" class="text-brand-600 text-sm font-medium hover:underline">
            &larr; All recipes
        </a>

        <div
            class="bg-linear-to-br from-brand-100 mt-4 flex aspect-video items-center justify-center rounded-3xl to-amber-100 text-9xl">
            {{ $recipe->category->emoji }}
        </div>

        <p class="text-brand-600 mt-8 text-sm font-semibold uppercase tracking-wide">{{ $recipe->category->name }}</p>

        <h1 class="font-display mt-8 text-4xl font-bold sm:text-5xl">{{ $recipe->title }}</h1>
        <p class="mt-3 text-lg text-stone-600">{{ $recipe->description }}</p>



        <div class="mt-6 flex gap-3 text-sm font-medium">
            <span class="rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">
                ⏱{{ $recipe->minutes }}
            </span>
            <span class="rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">
                🍽️ Serves {{ $recipe->servings }}
            </span>
            <a href="{{ route('cooks.show', $recipe->user) }}"
                class="hover:text-brand-600 rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">🧑‍🍳
                {{ $recipe->user->name }}</a>
            <span class="rounded-full bg-white px-4 py-2 text-stone-500 ring-1 ring-stone-200">
                Shared {{ $recipe->created_at?->diffForHumans() }}
            </span>
        </div>

        <div class="mt-10 grid gap-10 md:grid-cols-3">
            <section class="rounded-2xl bg-white p-6 ring-1 ring-stone-200">
                <h2 class="font-display text-2xl font-semibold">Ingredients</h2>

                <ul class="mt-4 space-y-3">
                    @foreach ($recipe->ingredientLists as $ingredient)
                        <li class="flex gap-3">
                            <span class="bg-brand-500 mt-1.5 size-2 shrink-0 rounded-full"></span>
                            <span>{{ $ingredient }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="md:col-span-2">
                <h2 class="font-display text-2xl font-semibold">Methods</h2>

                <ul class="mt-4 space-y-3">
                    @foreach ($recipe->steps as $step)
                        <li class="flex gap-3">
                            <span
                                class="bg-brand-600 flex size-8 shrink-0 items-center justify-center rounded-full text-sm font-semibold text-white">{{ $loop->iteration }}</span>
                            <p class="pt-1 leading-relaxed">{{ $step }}</p>
                        </li>
                    @endforeach
                </ul>
            </section>
        </div>
    </article>
</x-layout>
