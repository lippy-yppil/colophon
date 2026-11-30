<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="alexandria">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Colophon') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=EB+Garamond:wght@400;500&family=Fraunces:wght@600;700&display=swap" rel="stylesheet">
        <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="antialiased">
        @php
            // [warna, tinggi, lebar] punggung buku dekoratif
            $spines = [
                ['#A63D2F', 150, 26], ['#C27A2C', 190, 34], ['#5B3F8C', 130, 24], ['#1F5F7A', 210, 38],
                ['#2E7D6B', 165, 28], ['#B5546B', 195, 32], ['#8A6D1F', 140, 26], ['#2F3E46', 180, 36],
                ['#A63D2F', 120, 24], ['#1F5F7A', 170, 30],
            ];
        @endphp

        <div class="min-h-screen grid lg:grid-cols-2">

            {{-- Panel brand (hanya layar lebar) --}}
            <aside class="relative hidden lg:flex flex-col justify-between overflow-hidden p-12 text-[#f8f1df]"
                   style="background: linear-gradient(115deg, #263b32 0%, #385344 58%, #6b5035 100%)">
                <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full border border-white/10"></div>
                <div class="absolute -right-8 -top-8 h-64 w-64 rounded-full border border-white/10"></div>

                <a href="{{ url('/') }}" class="relative text-3xl font-semibold tracking-wide"
                   style="font-family: var(--font-display)">
                    Colophon
                </a>

                <div class="relative max-w-md">
                    <p class="text-xs uppercase tracking-[.3em] text-[#d9c7a3]">Pinjam · Baca · Kembalikan</p>
                    <h2 class="mt-4 text-4xl leading-tight" style="font-family: var(--font-display)">
                        Setiap buku menemukan pembacanya.
                    </h2>
                    <p class="mt-4 leading-relaxed text-[#e7dfcf]">
                        Pajang koleksimu, temukan bacaan dari pembaca lain di kotamu,
                        dan catat setiap peminjaman dengan rapi.
                    </p>
                </div>

                <div class="relative">
                    <div class="flex items-end gap-1.5 px-2">
                        @foreach ($spines as [$color, $height, $width])
                            <span class="rounded-t-sm shadow-md"
                                  @style(['background-color: '.$color, 'height: '.$height.'px', 'width: '.$width.'px'])></span>
                        @endforeach
                    </div>
                    <div class="h-3 rounded-b"
                         style="background: linear-gradient(to bottom, #a8693f, #7a4b2a); box-shadow: 0 8px 14px -6px rgba(0,0,0,.5)"></div>
                </div>
            </aside>

            {{-- Panel form --}}
            <main class="flex flex-col justify-center px-6 py-10 sm:px-12 lg:px-16">
                <a href="{{ url('/') }}" class="lg:hidden mb-10 text-2xl font-semibold"
                   style="font-family: var(--font-display); color: var(--accent-2)">
                    Colophon
                </a>

                <div class="w-full max-w-md mx-auto">
                    {{ $slot }}
                </div>
            </main>
        </div>
    </body>
</html>