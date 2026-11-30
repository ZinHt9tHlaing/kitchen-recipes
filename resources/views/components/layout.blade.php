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

            <div class="flex items-center gap-5 whitespace-nowrap text-sm font-medium sm:gap-5">
                <a href="{{ route('recipes.index') }}" class="hover:text-brand-600">
                    Recipes
                </a>

                <a href="{{ route('favourites.index') }}" class="hover:text-brand-600">
                    ❤️ <span class="hidden md:inline">Favourites</span>
                </a>

                {{-- already logged in --}}
                @auth
                    <a href="{{ route('recipes.create') }}"
                        class="bg-brand-600 hover:bg-brand-700 rounded-full px-4 py-2 text-white">
                        Share a recipe
                    </a>

                    <a href="{{ route('cooks.show', auth()->user()) }}" class="hover:text-brand-600">
                        {{ auth()->user()->name }}
                    </a>

                    {{-- logout --}}
                    <form action="{{ route('auth.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="text-brand-600 hover:underline">Log out</button>
                    </form>
                @endauth

                {{-- not logged in --}}
                @guest
                    <a href="{{ route('guest.login') }}" class="hover:text-brand-600">
                        Log in
                    </a>
                    <a href="{{ route('guest.register') }}"
                        class="bg-brand-600 hover:bg-brand-700 rounded-full px-4 py-2 text-white">
                        Sign Up
                    </a>
                @endguest
            </div>
        </nav>

    </header>


    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-10">
        {{-- flash message --}}
        @if (session('status'))
            <p
                class="mb-8 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800 ring-1 ring-emerald-200">
                {{ session('status') }}</p>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-stone-200 py-8 text-center text-sm text-stone-500">
        Recipes . Built with Laravel {{ app()->version() }}
    </footer>
</body>

</html>
