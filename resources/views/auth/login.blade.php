<x-guest-layout>
    <p class="text-xs uppercase tracking-[.25em]" style="color: var(--muted)">Masuk</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-semibold" style="font-family: var(--font-display)">
        Selamat datang kembali
    </h1>
    <p class="mt-2 text-sm" style="color: var(--muted)">
        Masuk untuk mengelola rakmu dan memantau peminjaman.
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <div class="flex items-center justify-between">
                <x-input-label for="password" value="Kata sandi" />
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm underline" style="color: var(--muted)">
                        Lupa kata sandi?
                    </a>
                @endif
            </div>
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                          required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <label for="remember_me" class="inline-flex items-center gap-2 text-sm">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
            Ingat saya
        </label>

        <button type="submit"
                class="w-full rounded-lg px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90"
                style="background: var(--accent)">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold underline" style="color: var(--accent)">Daftar</a>
    </p>

    @if (app()->environment('local'))
        <p class="mt-6 rounded-lg px-3 py-2 text-center text-xs"
           style="background: color-mix(in srgb, var(--accent) 8%, transparent); color: var(--muted)">
            Akun demo: demo@colophon.test · kata sandi: password
        </p>
    @endif
</x-guest-layout>