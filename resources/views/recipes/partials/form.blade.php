@csrf

<x-form.input label="Recipe name" name="title" :value="$recipe->title" placeholder="Recipe name" required />

{{-- category input --}}
<div>
    <label for="category_id" class="block text-sm font-semibold text-stone-700">
        Category
    </label>
    <select name="category_id" id="category_id" required
        class="focus:ring-brand-500 mt-2 block w-full rounded-xl border-0 bg-white px-4 py-3 ring-1 ring-stone-300 focus:outline-none focus:ring-1">
        <option value="">Choose a category...</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $recipe->category_id ?? '') == $category->id)>
                {{ $category->emoji }} {{ $category->name }}
            </option>
        @endforeach
    </select>

    @error('category_id')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<x-form.input label="Short description" name="description" :value="$recipe->description"
    placeholder="One line that makes people hungry" required />

<div class="grid gap-5 sm:grid-cols-2">
    <x-form.input label="Ready in (minutes)" name="minutes" type="number" min="1" :value="$recipe->minutes" required />

    <x-form.input label="Serves" name="servings" type="number" min="1" :value="$recipe->servings" required />
</div>

<x-form.textarea label="Ingredients" name="ingredients" :value="$recipe->ingredients" hint="One ingredient per line" required />

<x-form.textarea label="Method" name="instructions" :value="$recipe->instructions"
    hint="One step per line. We'll number them for you." required />

{{-- image input --}}
<div>
    <label for="image" class="text-brand-700 block text-sm font-semibold">
        Photo <span class="font-normal text-stone-500">(optional)</span>
    </label>

    @php
        $existingImage = $recipe->image_path
            ? (str_starts_with($recipe->image_path, 'http')
                ? $recipe->image_path
                : Storage::url($recipe->image_path))
            : null;
    @endphp

    <img id="image-preview" src="{{ $existingImage ?? '' }}" alt="{{ $recipe->title ?? 'Recipe preview' }}"
        class="{{ $existingImage ? '' : 'hidden' }} mt-2 h-32 w-32 rounded-3xl object-cover">

    <input type="file" id="image" name="image" accept="image/*" onchange="previewRecipeImage(event)"
        class="file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100 mt-2 block w-full text-sm text-stone-600 file:mr-4 file:rounded-full file:border-0 file:px-4 file:py-2 file:font-semibold">

    @error('image')
        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

{{-- Preview image script --}}
<script>
    function previewRecipeImage(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('image-preview');

        if (!file) return;

        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
</script>
