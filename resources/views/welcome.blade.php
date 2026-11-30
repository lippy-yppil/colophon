<!DOCTYPE html>
<html lang="id" data-theme="alexandria">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Colophon') }} · Pinjam buku antar pembaca</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Fraunces:wght@600;700&display=swap" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">

        <header class="max-w-6xl mx-auto px-6 py-6 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-2xl font-semibold"
               style="font-family: var(--font-display); color: var(--accent-2)">Colophon</a>

            <nav class="flex items-center gap-3 text-sm">
                <a href="{{ route('login') }}" class="px-3 py-2 font-medium hover:underline">Masuk</a>
                <a href="{{ route('register') }}"
                   class="rounded-lg px-4 py-2 font-semibold text-white transition hover:opacity-90"
                   style="background: var(--accent)">Daftar</a>
            </nav>
        </header>

        <main class="max-w-6xl mx-auto px-6 pb-16 space-y-16">

            {{-- Hero --}}
            <section class="relative overflow-hidden rounded-2xl p-8 sm:p-14 text-[#f8f1df] shadow-lg"
                     style="background: linear-gradient(115deg, #263b32 0%, #385344 58%, #6b5035 100%)">
                <div class="absolute -right-16 -top-20 h-72 w-72 rounded-full border border-white/10"></div>
                <div class="absolute -right-2 top-0 h-52 w-52 rounded-full border border-white/10"></div>

                <div class="relative max-w-2xl">
                    <p class="text-xs uppercase tracking-[.3em] text-[#d9c7a3]">Pinjam buku antar pembaca</p>
                    <h1 class="mt-4 text-4xl sm:text-5xl leading-tight" style="font-family: var(--font-display)">
                        Rak bukumu, rak buku komunitasmu.
                    </h1>
                    <p class="mt-5 text-lg leading-relaxed text-[#e7dfcf]">
                        Pajang buku yang kamu punya, temukan bacaan dari pembaca lain di kotamu,
                        dan catat setiap peminjaman dengan transparan.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('register') }}"
                           class="rounded-lg bg-[#f1e5c9] px-6 py-3 text-sm font-semibold text-[#263b32] transition hover:bg-white">
                            Mulai sekarang
                        </a>
                        <a href="{{ route('login') }}"
                           class="rounded-lg border border-white/35 px-6 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                            Sudah punya akun
                        </a>
                    </div>
                </div>
            </section>

            {{-- Cuplikan rak --}}
            @if ($featuredBooks->isNotEmpty())
                <section>
                    <div class="mb-4">
                        <p class="text-xs uppercase tracking-[.22em]" style="color: var(--muted)">Dari rak komunitas</p>
                        <h2 class="mt-1 text-2xl font-semibold" style="font-family: var(--font-display)">
                            Sedang tersedia untuk dipinjam
                        </h2>
                    </div>
                    <x-shelf-row :books="$featuredBooks" />
                </section>
            @endif

            {{-- Cara kerja --}}
            <section>
                <div class="mb-6">
                    <p class="text-xs uppercase tracking-[.22em]" style="color: var(--muted)">Cara kerja</p>
                    <h2 class="mt-1 text-2xl font-semibold" style="font-family: var(--font-display)">
                        Tiga langkah, satu akun
                    </h2>
                </div>

                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ([
                        ['1', 'Isi rakmu', 'Tambahkan buku yang ingin kamu pinjamkan, lengkap dengan genre dan kondisinya.'],
                        ['2', 'Cari dan ajukan pinjam', 'Telusuri buku dari semua pengguna, saring per kota, lalu ajukan peminjaman.'],
                        ['3', 'Serahkan dan kembalikan', 'Pemilik menyetujui dan mencatat serah-terima. Status selalu terlihat di kartu peminjaman.'],
                    ] as [$number, $title, $text])
                        <article class="rounded-xl border bg-[var(--surface)] p-6 shadow-sm"
                                 style="border-color: #dfd2b9">
                            <p class="text-3xl font-semibold" style="font-family: var(--font-display); color: var(--accent)">
                                {{ $number }}
                            </p>
                            <h3 class="mt-3 text-lg font-semibold">{{ $title }}</h3>
                            <p class="mt-1 text-sm" style="color: var(--muted)">{{ $text }}</p>
                        </article>
                    @endforeach
                </div>
            </section>
        </main>

        <footer class="border-t py-6 text-center text-xs tracking-wide"
                style="border-color: #dfd2b9; color: var(--muted)">
            COLOPHON · WHERE BOOKS FIND THEIR READERS
        </footer>
    </body>
</html>