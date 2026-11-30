<x-layout :title="$recipe['title']">
    <article class="mx-auto max-w-3xl">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('recipes.index') }}" class="text-brand-600 text-sm font-medium hover:underline">
                &larr; All recipes
            </a>

            @auth
                @can('update', $recipe)
                    <div class="flex items-center gap-2 text-sm font-medium">
                        <a href="{{ route('recipes.edit', $recipe) }}"
                            class="hover:ring-brand-500 rounded-full bg-white px-4 py-2 ring-1 ring-stone-200">Edit</a>
                        <form action="{{ route('recipes.destroy', $recipe) }}" method="POST"
                            onsubmit="return confirm('Are you sure to delete this recipe?')">
                            @csrf
                            @method('DELETE')
                            <button
                                class="rounded-full bg-white px-4 py-2 text-red-600 ring-1 ring-stone-200 hover:ring-red-500">
                                Delete
                            </button>
                        </form>
                    </div>
                @endcan

            @endauth
        </div>

        {{-- if no cover image, show emoji --}}
        <x-recipes.recipe-cover :recipe="$recipe" size="text-9xl" class="mt-4 aspect-video rounded-3xl" />

        <p class="text-brand-600 mt-8 text-sm font-semibold uppercase tracking-wide">{{ $recipe->category->name }}</p>

        <h1 class="font-display mt-8 text-4xl font-bold sm:text-5xl">{{ $recipe->title }}</h1>
        <p class="mt-3 text-lg text-stone-600">{{ $recipe->description }}</p>

        <div class="mt-6 flex gap-3 text-sm font-medium">
            @auth
                <form action="{{ route('recipes.favourite.toggle', $recipe) }}" method="POST">
                    @csrf
                    @if (auth()->user()->hasFavourited($recipe))
                        <button type="submit"
                            class="ring-brand-600 bg-brand-600 hover:bg-brand-700 mt-2 flex items-center gap-2 rounded-full px-4 py-2 text-white ring-1">
                            ❤️ Saved . {{ $recipe->fans_count }}
                        </button>
                    @else
                        <button type="submit"
                            class="text-brand-600 ring-brand-500 hover:bg-brand-50 rounded-full bg-white px-4 py-2 ring-1">
                            🩶 Save . {{ $recipe->fans_count }}
                        </button>
                    @endif
                </form>
            @else
                <a href="{{ route('guest.login') }}"
                    class="text-brand-600 ring-brand-500 hover:ring-brand-50 rounded-full bg-white px-4 py-2 ring-1">
                    🩶 Save . {{ $recipe->fans_count }}
                </a>
            @endauth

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
                        <li class="flex items-center gap-3">
                            <span class="bg-brand-500 size-2 shrink-0 rounded-full"></span>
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
