<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs uppercase tracking-[.25em] text-[var(--muted)]">
                    COLOPHON · YOUR READING SPACE
                </p>
                <h1 class="mt-1 text-3xl sm:text-4xl font-semibold"
                    style="font-family:var(--font-display)">
                    Dashboard
                </h1>
            </div>
            <p class="text-sm text-[var(--muted)]">
                {{ now()->translatedFormat('l, d F Y') }}
            </p>
        </div>
    </x-slot>

    @php
        $activeLoans = $myLoans->filter(fn ($loan) =>
            in_array($loan->status->value, ['approved', 'borrowed'], true)
        );

        $pendingRequests = $incomingLoans->filter(fn ($loan) =>
            $loan->status->value === 'requested'
        );

        $overdueLoans = $myLoans->filter(fn ($loan) =>
            $loan->isOverdue()
        );
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        @include('loans._alerts')

        {{-- WELCOME SECTION --}}
        <section class="relative overflow-hidden rounded-2xl p-6 sm:p-9 text-[#f8f1df] shadow-lg"
            style="background:linear-gradient(115deg,#263b32 0%,#385344 58%,#6b5035 100%)">

            <div class="absolute -right-10 -top-16 h-64 w-64 rounded-full border border-white/10"></div>
            <div class="absolute -right-1 top-0 h-48 w-48 rounded-full border border-white/10"></div>

            <div class="relative grid gap-6 md:grid-cols-[1fr_auto] md:items-end">

                <div class="max-w-2xl">
                    <p class="text-xs uppercase tracking-[.3em] text-[#d9c7a3]">
                        WELCOME BACK
                    </p>

                    <h2 class="mt-3 text-3xl sm:text-4xl leading-tight"
                        style="font-family:var(--font-display)">
                        Halo, {{ auth()->user()->name }}.
                    </h2>

                    <p class="mt-3 max-w-xl text-base leading-relaxed text-[#e7dfcf]">
                        Setiap buku memiliki cerita.
                        Kelola koleksimu, pantau peminjaman,
                        dan temukan bacaan baru dari komunitas Colophon.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('books.create') }}"
                        class="rounded-lg bg-[#f1e5c9] px-5 py-3 text-sm font-semibold text-[#263b32] transition hover:bg-white">
                        + Tambah Buku
                    </a>

                    <a href="{{ route('search.index') }}"
                        class="rounded-lg border border-white/35 px-5 py-3 text-sm font-semibold text-white transition hover:bg-white/10">
                        Jelajahi Buku ↗
                    </a>
                </div>

            </div>
        </section>


        {{-- STATISTICS --}}
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[var(--muted)]">Buku di Rak Saya</p>
                    <span class="text-2xl">▤</span>
                </div>

                <p class="mt-3 text-3xl font-semibold"
                    style="font-family:var(--font-display)">
                    {{ $myBooksCount }}
                </p>

                <a href="{{ route('books.index') }}"
                    class="mt-2 inline-block text-sm font-medium text-[var(--accent)] hover:underline">
                    Kelola koleksi →
                </a>
            </article>


            <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[var(--muted)]">Permintaan Masuk</p>
                    <span class="text-2xl">✉</span>
                </div>

                <p class="mt-3 text-3xl font-semibold"
                    style="font-family:var(--font-display)">
                    {{ $pendingRequests->count() }}
                </p>

                <p class="mt-2 text-sm text-[var(--muted)]">
                    Menunggu keputusanmu
                </p>
            </article>


            <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[var(--muted)]">Pinjaman Aktif</p>
                    <span class="text-2xl">⇄</span>
                </div>

                <p class="mt-3 text-3xl font-semibold"
                    style="font-family:var(--font-display)">
                    {{ $activeLoans->count() }}
                </p>

                <a href="#pinjaman-saya"
                    class="mt-2 inline-block text-sm font-medium text-[var(--accent)] hover:underline">
                    Lihat pinjaman →
                </a>
            </article>


            <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-[var(--muted)]">Terlambat</p>
                    <span class="text-2xl">⌛</span>
                </div>

                <p class="mt-3 text-3xl font-semibold {{ $overdueLoans->isNotEmpty() ? 'text-red-700' : '' }}"
                    style="font-family:var(--font-display)">
                    {{ $overdueLoans->count() }}
                </p>

                <p class="mt-2 text-sm text-[var(--muted)]">
                    Perlu segera diperhatikan
                </p>
            </article>

        </section>


        {{-- MAIN CONTENT --}}
        <div class="grid items-start gap-8 xl:grid-cols-2">

            {{-- RAK SAYA --}}
            <section class="space-y-4">

                <div class="flex items-end justify-between gap-3 border-b border-[#d8c8aa] pb-3">
                    <div>
                        <p class="text-xs uppercase tracking-[.22em] text-[var(--muted)]">
                            SEBAGAI PEMILIK
                        </p>

                        <h2 class="mt-1 text-2xl font-semibold"
                            style="font-family:var(--font-display)">
                            Rak Saya
                        </h2>
                    </div>

                    <a href="{{ route('books.index') }}"
                        class="text-sm font-medium text-[var(--accent)] hover:underline">
                        Lihat Semua →
                    </a>
                </div>


                @if ($myBooksCount === 0)
                    <div class="rounded-xl border border-dashed border-[#c9b998] bg-[var(--surface)] px-6 py-9 text-center">
                        <div class="text-4xl">📚</div>

                        <h3 class="mt-3 text-xl font-semibold"
                            style="font-family:var(--font-display)">
                            Rakmu masih kosong
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm text-[var(--muted)]">
                            Mulai isi rak dengan buku yang ingin kamu bagikan kepada pembaca lain.
                        </p>

                        <a href="{{ route('books.create') }}"
                            class="mt-5 inline-flex rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">
                            Tambah Buku Pertama
                        </a>
                    </div>
                @endif


                {{-- PERMINTAAN MASUK --}}
                <div class="space-y-3">

                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Permintaan Masuk</h3>

                        <span class="rounded-full bg-[#eadcc2] px-3 py-1 text-xs font-semibold text-[#65543b]">
                            {{ $pendingRequests->count() }} menunggu
                        </span>
                    </div>


                    @forelse ($incomingLoans as $loan)

                        <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-4 shadow-sm transition hover:shadow-md sm:p-5">

                            <div class="flex items-start justify-between gap-3">

                                <div class="min-w-0">
                                    <p class="text-xs uppercase tracking-wider text-[var(--muted)]">
                                        Buku Milikmu
                                    </p>

                                    <h4 class="mt-1 text-lg font-semibold leading-snug"
                                        style="font-family:var(--font-display)">
                                        {{ $loan->book->title }}
                                    </h4>

                                    <p class="mt-1 text-sm text-[var(--muted)]">
                                        Diminta oleh
                                        <strong class="text-[var(--ink)]">
                                            {{ $loan->borrower->name }}
                                        </strong>

                                        @if ($loan->borrower->region)
                                            · {{ $loan->borrower->region->name }}
                                        @endif
                                    </p>
                                </div>

                                <x-loan-stamp :loan="$loan" />

                            </div>


                            @if ($loan->due_date)
                                <p class="mt-3 text-sm text-[var(--muted)]">
                                    Tenggat: {{ $loan->due_date->translatedFormat('d M Y') }}
                                </p>
                            @endif


                            @if ($loan->borrower_note)
                                <blockquote class="mt-3 rounded-lg bg-[#f2eadb] px-3 py-2 text-sm italic text-[#665b49]">
                                    “{{ $loan->borrower_note }}”
                                </blockquote>
                            @endif


                            {{-- AKSI PERMINTAAN --}}
                            @if ($loan->status->value === 'requested')

                                <form method="POST"
                                    action="{{ route('loans.approve', $loan) }}"
                                    class="mt-4 space-y-3">

                                    @csrf
                                    @method('PATCH')

                                    <textarea name="owner_note"
                                        rows="2"
                                        maxlength="500"
                                        placeholder="Catatan atau titik temu (opsional)"
                                        class="w-full rounded-lg border-[#d8c8aa] bg-[#fffdf7] text-sm focus:border-[var(--accent)] focus:ring-[var(--accent)]"></textarea>

                                    <div class="flex flex-wrap gap-2">

                                        <button class="rounded-lg bg-[#315b43] px-4 py-2 text-sm font-semibold text-white hover:bg-[#254735]">
                                            Setujui
                                        </button>

                                        <button formaction="{{ route('loans.reject', $loan) }}"
                                            class="rounded-lg border border-[#b96b5e] px-4 py-2 text-sm font-semibold text-[#9b3c32] hover:bg-[#fbefeb]">
                                            Tolak
                                        </button>

                                    </div>
                                </form>


                            @elseif ($loan->status->value === 'approved')

                                <form method="POST"
                                    action="{{ route('loans.handover', $loan) }}"
                                    class="mt-4">

                                    @csrf
                                    @method('PATCH')

                                    <button class="rounded-lg bg-[#315b43] px-4 py-2 text-sm font-semibold text-white hover:bg-[#254735]">
                                        Tandai Buku Diserahkan
                                    </button>

                                </form>


                            @elseif ($loan->status->value === 'borrowed')

                                <form method="POST"
                                    action="{{ route('loans.return', $loan) }}"
                                    class="mt-4">

                                    @csrf
                                    @method('PATCH')

                                    <button class="rounded-lg bg-[#315b43] px-4 py-2 text-sm font-semibold text-white hover:bg-[#254735]">
                                        Tandai Buku Dikembalikan
                                    </button>

                                </form>

                            @endif


                            <a href="{{ route('loans.show', $loan) }}"
                                class="mt-3 inline-block text-sm font-medium text-[var(--accent)] hover:underline">
                                Buka Kartu Peminjaman →
                            </a>

                        </article>

                    @empty

                        <div class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-5 text-sm text-[var(--muted)]">
                            Belum ada permintaan peminjaman untuk bukumu.
                        </div>

                    @endforelse

                </div>
            </section>



            {{-- PINJAMAN SAYA --}}
            <section id="pinjaman-saya" class="space-y-4">

                <div class="flex items-end justify-between gap-3 border-b border-[#d8c8aa] pb-3">

                    <div>
                        <p class="text-xs uppercase tracking-[.22em] text-[var(--muted)]">
                            SEBAGAI PEMINJAM
                        </p>

                        <h2 class="mt-1 text-2xl font-semibold"
                            style="font-family:var(--font-display)">
                            Pinjaman Saya
                        </h2>
                    </div>

                    <a href="{{ route('search.index') }}"
                        class="text-sm font-medium text-[var(--accent)] hover:underline">
                        Cari Buku →
                    </a>

                </div>


                @forelse ($myLoans as $loan)

                    @php
                        $statusValue = $loan->status->value;
                        $isOverdue = $loan->isOverdue();
                    @endphp

                    <article class="rounded-xl border border-[#dfd2b9] bg-[var(--surface)] p-4 shadow-sm transition hover:shadow-md sm:p-5">

                        <div class="flex items-start justify-between gap-3">

                            <div class="min-w-0">
                                <p class="text-xs uppercase tracking-wider text-[var(--muted)]">
                                    Koleksi Pinjaman
                                </p>

                                <h4 class="mt-1 text-lg font-semibold leading-snug"
                                    style="font-family:var(--font-display)">
                                    {{ $loan->book->title }}
                                </h4>

                                <p class="mt-1 text-sm text-[var(--muted)]">
                                    oleh {{ $loan->book->author }}
                                </p>
                            </div>

                            <x-loan-stamp :loan="$loan" />

                        </div>


                        <div class="mt-3 flex flex-wrap gap-x-4 gap-y-1 text-sm text-[var(--muted)]">

                            <span>
                                Pemilik:
                                <strong class="text-[var(--ink)]">
                                    {{ $loan->book->owner->name }}
                                </strong>
                            </span>

                            @if ($loan->book->owner->region)
                                <span>
                                    ⌖ {{ $loan->book->owner->region->name }}
                                </span>
                            @endif

                        </div>


                        @if ($loan->due_date)
                            <p class="mt-2 text-sm {{ $isOverdue ? 'font-semibold text-red-700' : 'text-[var(--muted)]' }}">
                                {{ $isOverdue ? 'Terlambat · ' : 'Tenggat · ' }}
                                {{ $loan->due_date->translatedFormat('d M Y') }}
                            </p>
                        @endif


                        @if ($loan->owner_note)
                            <blockquote class="mt-3 rounded-lg bg-[#f2eadb] px-3 py-2 text-sm italic text-[#665b49]">
                                Catatan pemilik: “{{ $loan->owner_note }}”
                            </blockquote>
                        @endif


                        <div class="mt-4 flex flex-wrap items-center gap-3">

                            <a href="{{ route('loans.show', $loan) }}"
                                class="text-sm font-semibold text-[var(--accent)] hover:underline">
                                Lihat Kartu Pinjam →
                            </a>

                            @if (in_array($statusValue, ['requested', 'approved'], true))

                                <form method="POST"
                                    action="{{ route('loans.cancel', $loan) }}"
                                    onsubmit="return confirm('Batalkan permintaan ini?')">

                                    @csrf
                                    @method('PATCH')

                                    <button class="text-sm font-medium text-red-700 hover:underline">
                                        Batalkan
                                    </button>

                                </form>

                            @endif

                        </div>

                    </article>

                @empty

                    <div class="rounded-xl border border-dashed border-[#c9b998] bg-[var(--surface)] px-6 py-9 text-center">

                        <div class="text-4xl">⌕</div>

                        <h3 class="mt-3 text-xl font-semibold"
                            style="font-family:var(--font-display)">
                            Belum Ada Pinjaman
                        </h3>

                        <p class="mx-auto mt-2 max-w-sm text-sm text-[var(--muted)]">
                            Temukan buku menarik dari rak pengguna lain dan ajukan peminjaman.
                        </p>

                        <a href="{{ route('search.index') }}"
                            class="mt-5 inline-flex rounded-lg bg-[var(--accent)] px-4 py-2.5 text-sm font-semibold text-white hover:opacity-90">
                            Jelajahi Buku
                        </a>

                    </div>

                @endforelse

            </section>

        </div>


        {{-- FOOTER --}}
        <footer class="border-t border-[#d8c8aa] pt-5 text-center text-xs tracking-wide text-[var(--muted)]">
            COLOPHON · WHERE BOOKS FIND THEIR READERS
        </footer>

    </div>
</x-app-layout>
