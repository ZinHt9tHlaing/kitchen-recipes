@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? $title . ' . Kitchen' : 'Kitchen . Cook something wonderful' }}</title>

    @fonts

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-stone-50 font-sans text-stone-800 antialiased">
    <header class="sticky top-0 z-10 border-b border-stone-200 bg-white/90 backdrop-blur-2xl">
        <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4">
            <a href="{{ route('home') }}" class="font-display text-brand-600 text-2xl font-bold">Kitchen</a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="{{ route('recipes.index') }}" class="hover:text-brand-600">
                    Recipes</a>
            </div>
        </nav>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 py-8 text-center text-sm text-stone-500">
        Recipes . Built with Laravel {{ app()->version() }}
    </footer>
</body>

</html>
