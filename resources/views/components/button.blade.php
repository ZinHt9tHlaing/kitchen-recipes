<button
    {{ $attributes([
        'type' => 'submit',
        'class' => 'bg-brand-600 hover:bg-brand-700 w-full rounded-full px-6 py-3 font-semibold text-white shadow-sm',
    ]) }}>
    {{ $slot }}
</button>
