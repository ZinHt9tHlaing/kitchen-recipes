<x-layout title="Sign in">
    <div class="mx-auto max-w-md rounded-3xl bg-white p-8 shadow-sm ring-1 ring-stone-200">
        <h1 class="font-display text-3xl font-bold">Welcome back</h1>
        <p class="mt-2 text-stone-500">Log in to share and save recipes.</p>

        <form action="{{ route('guest.login') }}" method="POST" class="mt-8 space-y-5">
            {{-- a hidden input with secret token for csrf --}}
            @csrf

            <x-form.input label="Email" name="email" type="email" required />
            <x-form.input label="Password" name="password" type="password" required />

            {{-- A secret token is created and stored in the `remember_token` column of the `users` table. --}}
            <label class="flex items-center gap-2 text-sm text-stone-600">
                <input type="checkbox" name="remember" class="accent-brand-600 size-4 rounded">
                Remember me
            </label>

            <x-button>Log in</x-button>
        </form>

        <p class="mt-6 text-center text-sm text-stone-500">
            Don't have an account?
            <a href="{{ route('guest.register') }}" class="font-semibold text-stone-600 hover:underline">Create an
                account</a>
        </p>
    </div>
</x-layout>
