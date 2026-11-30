<x-layout title="Edit recipe">
    <div class="mx-auto max-w-2xl">
        <h1 class="font-display text-4xl font-bold">Edit recipe</h1>
        <p class="mt-2 text-stone-500">Update your recipe</p>

        <form action="{{ route('recipes.update', $recipe) }}" method="POST" enctype="multipart/form-data"
            class="mt-8 space-y-6 rounded-3xl bg-white p-6 shadow-sm ring-1 ring-stone-200 sm:p-8">
            @csrf
            @method('PUT')

            @include('recipes.partials.form')

            <x-button>Save Changes</x-button>
        </form>
    </div>
</x-layout>
