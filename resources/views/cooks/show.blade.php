<x-layout :title="$cook->name">
    <header class="flex flex-wrap items-center gap-5">
        <div
            class="bg-brand-600 font-display flex size-20 shrink-0 items-center justify-center rounded-full text-3xl font-bold text-white">
            {{ str($cook->name)->substr(0, 1) }}
        </div>

        <div>
            <h1 class="font-display text-4xl font-bold">{{ $cook->name }}</h1>
            <p class="mt-1 text-stone-500">
                {{ $recipes->count() }} {{ str('recipe')->plural($recipes->count()) }} shared . cooking since
                {{ $cook->created_at->format('F Y') }}
            </p>
        </div>

        {{-- Mail preview is only for development --}}
        @if (Route::has('mail.preview') && auth()->id() === $cook->id)
            <a href="{{ route('mail.preview') }}"
                class="bg-brand-600 hover:bg-brand-700 relative ml-auto inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-medium text-white transition">
                Mail Preview
            </a>
        @endif
    </header>

    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @forelse ($recipes as $recipe)
            <x-recipes.recipe-card :recipe="$recipe" />
        @empty
            <p class="text-stone-500">{{ $cook->name }} hasn't shared a recipe yet.</p>
        @endforelse
    </div>
</x-layout>
