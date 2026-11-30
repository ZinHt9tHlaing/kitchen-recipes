@props(['recipe', 'size' => 'text-7xl'])

{{-- if no cover image, show emoji --}}
<div
    {{ $attributes->merge(['class' => 'bg-linear-to-br from-brand-100 relative flex items-center justify-center overflow-hidden to-amber-100']) }}>
    @if ($recipe->imageUrl)
        <img src="{{ $recipe->imageUrl }}" alt="{{ $recipe->title }}" class="absolute inset-0 size-full object-cover">
    @else
        <span class="{{ $size }}">{{ $recipe->category->emoji }}</span>
    @endif

    {{ $slot }}
</div>
