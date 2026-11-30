<x-layout title="All recipes">
    <h1 class="font-display text-4xl font-bold">All recipes</h1>
    <p class="mt-1 text-stone-500">
        {{ $recipes->total() }} {{ str('recipe')->plural($recipes->total()) }} to explore
    </p>

    {{-- Search Form --}}
    <form action="{{ route('recipes.index') }}" method="GET" class="mt-6 flex flex-col gap-3 sm:flex-row">
        <input type="search" name="search" value="{{ request('search') }}" placeholder="Search by dish or ingredient..."
            class="focus:ring-brand-500 flex-1 rounded-xl border-0 bg-white px-4 py-3 text-sm ring-1 ring-stone-200 placeholder:text-stone-400 focus:outline-none focus:ring-2">
        {{-- Minutes Filter --}}
        <select name="minutes"
            class="focus:ring-brand-500 rounded-xl border-0 bg-white px-4 py-3 text-sm ring-1 ring-stone-200 focus:outline-none focus:ring-2">
            <option value="">Any time</option>
            @foreach ([15, 30, 60] as $minute)
                <option value="{{ $minute }}" @selected((int) request('minutes') === $minute)>Under {{ $minute }} min</option>
            @endforeach
        </select>

        @if (request('category'))
            <input type="hidden" name="category" value="{{ request('category') }}">
        @endif

        <button type="submit"
            class="bg-brand-600 hover:bg-brand-700 focus:ring-brand-500 cursor-pointer rounded-xl px-6 py-3 text-sm font-semibold text-white shadow-sm transition focus:outline-none focus:ring-2 focus:ring-offset-2">
            Search
        </button>

        @if (request()->anyFilled(['search', 'minutes', 'category']))
            <a href="{{ route('recipes.index') }}"
                class="inline-flex items-center justify-center rounded-xl bg-white px-4 py-3 text-sm font-medium text-stone-600 ring-1 ring-stone-200 transition hover:bg-stone-100">
                Clear
            </a>
        @endif
    </form>

    {{-- Categories List --}}
    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}" @class([
            'rounded-full px-4 py-2 text-sm font-medium ring-1 transition',
            'bg-brand-600 text-white ring-brand-600' => !request('category'),
            'bg-white text-stone-700 ring-stone-200 hover:ring-brand-500' => request(
                'category'),
        ])>
            All
        </a>

        @foreach ($categories as $category)
            <a href="{{ request()->fullUrlWithQuery(['category' => $category->slug, 'page' => null]) }}"
                @class([
                    'rounded-full px-4 py-2 text-sm font-medium ring-1 transition',
                    'bg-brand-600 text-white ring-brand-600' =>
                        request('category') === $category->slug,
                    'bg-white text-stone-700 ring-stone-200 hover:ring-brand-500' =>
                        request('category') !== $category->slug,
                ])>
                {{ $category->emoji }} {{ $category->name }}
            </a>
        @endforeach
    </div>

    {{-- Recipes List --}}
    <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($recipes as $recipe)
            <x-recipes.recipe-card :recipe="$recipe" />
        @empty
            <div class="rounded-2xl bg-white p-10 text-center ring-1 ring-stone-200 sm:col-span-2 lg:col-span-3">
                <p class="text-5xl">🔍</p>
                <p class="font-display mt-4 text-2xl font-semibold">No recipes match that search.</p>
                <a href="{{ route('recipes.index') }}"
                    class="text-brand-600 mt-4 inline-block font-medium hover:underline">
                    Clear the filters
                </a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $recipes->links() }}
    </div>
</x-layout>
