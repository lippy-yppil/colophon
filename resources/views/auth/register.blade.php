<x-guest-layout>
    @php
        $field = 'block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm';
    @endphp

    <p class="text-xs uppercase tracking-[.25em]" style="color: var(--muted)">Daftar</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-semibold" style="font-family: var(--font-display)">
        Mulai rak bukumu
    </h1>
    <p class="mt-2 text-sm" style="color: var(--muted)">
        Satu akun untuk meminjam dan meminjamkan buku.
    </p>

    <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <x-input-label for="name" value="Nama" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name"
                          :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email"
                          :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="region_id" value="Kota" />
            <select id="region_id" name="region_id" class="{{ $field }}" required>
                <option value="">Pilih kota</option>
                @foreach ($regions as $region)
                    <option value="{{ $region->id }}" @selected(old('region_id') == $region->id)>
                        {{ $region->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs" style="color: var(--muted)">
                Dipakai untuk menampilkan buku dari kotamu lebih dulu.
            </p>
            <x-input-error :messages="$errors->get('region_id')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <x-input-label for="password" value="Kata sandi" />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password"
                              required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Ulangi kata sandi" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
                              name="password_confirmation" required autocomplete="new-password" />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-lg px-5 py-3 text-sm font-semibold text-white transition hover:opacity-90"
                style="background: var(--accent)">
            Buat akun
        </button>
    </form>

    <p class="mt-6 text-center text-sm">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold underline" style="color: var(--accent)">Masuk</a>
    </p>
</x-guest-layout>