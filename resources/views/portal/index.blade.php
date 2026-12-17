@extends('layouts.app')

@section('title', 'Portal Informasi Event UMK — KampusEvent')

@section('content')
@php use App\Support\Format; @endphp

<!-- Soft Hero Backdrop -->
<div class="bg-gradient-to-b from-blue-50/60 via-slate-50 to-slate-50 border-b border-slate-200/60">
    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
        <!-- Hero Split Section -->
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8 items-stretch">
            <div class="lg:col-span-7 flex flex-col justify-between bg-white border border-slate-200/90 rounded-2xl p-7 sm:p-10 shadow-sm">
                <div class="space-y-5">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200/80 text-blue-700 text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-blue-600 animate-pulse"></span>
                        Portal Resmi Event · Universitas Muria Kudus
                    </div>

                    <h1 class="text-3xl sm:text-4xl lg:text-[42px] font-extrabold tracking-tight text-slate-900 leading-[1.14] [text-wrap:balance]">
                        Temukan agenda kampus UMK &amp; booking e-ticket dalam hitungan detik.
                    </h1>

                    <p class="text-sm sm:text-base text-slate-600 leading-relaxed max-w-xl">
                        Ikuti seminar nasional, workshop teknis, hackathon, dan festival UKM di lingkungan Universitas Muria Kudus. Kuota kursi diperbarui otomatis dan langsung terkunci saat penuh.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-8">
                    <a href="#daftar-event"
                       class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-sm shadow-blue-700/20 transition-all whitespace-nowrap shrink-0">
                        Jelajahi &amp; Booking Event
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M5 12h14"/><path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>
                    <a href="{{ route('tiket.cek') }}"
                       class="inline-flex items-center gap-2 px-5 py-3 text-sm font-semibold text-slate-800 bg-slate-100 hover:bg-slate-200 rounded-xl transition-colors whitespace-nowrap shrink-0">
                        <svg class="w-4 h-4 text-slate-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                            <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                        </svg>
                        Cek Tiket Saya
                    </a>
                </div>
            </div>

            <!-- Right Hero Featured Event -->
            <div class="lg:col-span-5">
                @if ($featuredEvent)
                    @php
                        $featRemaining = $featuredEvent->tiket->sum('kuota_tersedia');
                    @endphp
                    <a href="{{ route('portal.show', $featuredEvent) }}"
                       class="group relative w-full h-full min-h-[320px] rounded-2xl overflow-hidden border border-slate-200 text-left block shadow-sm focus-visible:outline-2 focus-visible:outline-blue-700">
                        @if ($featuredEvent->poster_url)
                            <img src="{{ $featuredEvent->poster_url }}" alt="{{ $featuredEvent->judul }}"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        @else
                            <div class="w-full h-full bg-gradient-to-br from-slate-800 to-slate-900"></div>
                        @endif
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/95 via-slate-950/45 to-slate-950/15"></div>

                        <div class="absolute top-4 left-4 right-4 flex items-center justify-between gap-2">
                            <span class="px-2.5 py-1 rounded-lg bg-white/90 backdrop-blur-sm text-slate-900 text-[11px] font-bold">
                                Acara Pilihan UMK
                            </span>
                            <span class="px-2.5 py-1 rounded-lg bg-emerald-500/90 backdrop-blur-sm text-white text-[11px] font-semibold tabular-nums">
                                Sisa {{ $featRemaining }} Kursi
                            </span>
                        </div>

                        <div class="absolute bottom-0 inset-x-0 p-6 sm:p-7 text-white space-y-2.5">
                            <div class="flex items-center gap-2 text-xs text-slate-200 font-medium">
                                <span>{{ Format::tanggalId($featuredEvent->tanggal_mulai) }}</span>
                                <span aria-hidden="true">·</span>
                                <span>{{ $featuredEvent->waktu_mulai }}</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-bold leading-snug [text-wrap:balance] group-hover:text-blue-200 transition-colors">
                                {{ $featuredEvent->judul }}
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-300 flex items-center gap-1.5 truncate">
                                <svg class="w-3.5 h-3.5 shrink-0 text-blue-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                                </svg>
                                <span class="truncate">{{ $featuredEvent->lokasi }}</span>
                            </p>
                        </div>
                    </a>
                @endif
            </div>
        </section>

        <!-- 4-Column Metric Strip with Icons -->
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-xl bg-blue-50 text-blue-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-medium text-slate-500">Event Aktif UMK</p>
                    <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ $totalPublished }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><path d="m9 11 3 3L22 4"/>
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-medium text-slate-500">Event Terlaksana</p>
                    <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ $totalCompleted }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-xl bg-indigo-50 text-indigo-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-medium text-slate-500">Sisa Slot Kursi</p>
                    <p class="text-2xl font-bold text-blue-700 tabular-nums">{{ $totalQuotaRemaining }}</p>
                </div>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-xl bg-amber-50 text-amber-700 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <div>
                    <p class="text-xs font-medium text-slate-500">Peserta Terdaftar</p>
                    <p class="text-2xl font-bold text-slate-900 tabular-nums">{{ $totalRegistrations }}</p>
                </div>
            </div>
        </section>
    </div>
</div>

<div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-10 space-y-12">
    <!-- 3-Step Quick Guide (Agar Pengunjung Langsung Paham Alurnya) -->
    <section class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex items-start gap-3.5">
            <span class="w-7 h-7 rounded-lg bg-slate-900 text-white text-xs font-bold flex items-center justify-center shrink-0">1</span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Pilih Event &amp; Varian Tiket</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Cek sisa slot kursi yang tersedia. Event dengan kuota 0 otomatis terkunci.</p>
            </div>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex items-start gap-3.5">
            <span class="w-7 h-7 rounded-lg bg-blue-700 text-white text-xs font-bold flex items-center justify-center shrink-0">2</span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Isi Data &amp; Konfirmasi</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Tiket gratis langsung aktif. Tiket berbayar diverifikasi oleh bendahara panitia.</p>
            </div>
        </div>
        <div class="bg-white border border-slate-200/80 rounded-2xl p-5 flex items-start gap-3.5">
            <span class="w-7 h-7 rounded-lg bg-emerald-700 text-white text-xs font-bold flex items-center justify-center shrink-0">3</span>
            <div>
                <h3 class="text-sm font-bold text-slate-900">Simpan &amp; Cetak E-Ticket</h3>
                <p class="text-xs text-slate-600 mt-1 leading-relaxed">Gunakan kode tiket <span class="font-mono font-semibold text-slate-800">KMP-YYMM-XXXX</span> untuk cek status &amp; check-in hari-H.</p>
            </div>
        </div>
    </section>

    <!-- Event Discovery & Booking Section -->
    <section id="daftar-event" class="space-y-6">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-1">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">
                    Jadwal Event Kampus UMK Mendatang
                </h2>
                <p class="text-sm text-slate-600">
                    Menampilkan <span class="font-semibold text-slate-900">{{ $events->count() }}</span> acara aktif siap booking.
                </p>
            </div>

            <form method="GET" action="{{ route('portal.index') }}#daftar-event" class="relative w-full md:w-80 flex gap-2">
                @if ($kategoriSlug && $kategoriSlug !== 'all')
                    <input type="hidden" name="kategori" value="{{ $kategoriSlug }}">
                @endif
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
                    </svg>
                    <input type="text"
                           name="q"
                           value="{{ $q }}"
                           placeholder="Cari event atau lokasi..."
                           class="w-full pl-9 pr-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-blue-700">
                </div>
                <button type="submit"
                        class="px-4 py-2.5 text-xs font-semibold text-white bg-slate-900 hover:bg-blue-700 rounded-xl transition-colors shrink-0">
                    Cari
                </button>
            </form>
        </div>

        <!-- Category Filter Segmented Control -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1">
            <a href="{{ route('portal.index', array_filter(['q' => $q])) }}#daftar-event"
               class="px-4 py-2 text-xs font-semibold rounded-xl transition-all whitespace-nowrap shrink-0 {{ ($kategoriSlug === 'all' || $kategoriSlug === '') ? 'bg-slate-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                Semua Kategori
            </a>
            @foreach ($categories as $cat)
                <a href="{{ route('portal.index', array_filter(['kategori' => $cat->slug, 'q' => $q])) }}#daftar-event"
                   class="px-4 py-2 text-xs font-semibold rounded-xl transition-all whitespace-nowrap shrink-0 {{ $kategoriSlug === $cat->slug ? 'bg-slate-900 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-700 hover:bg-slate-100' }}">
                    {{ $cat->nama_kategori }}
                </a>
            @endforeach
        </div>

        <!-- Event Cards Grid -->
        @if ($events->isEmpty())
            <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center space-y-3">
                <p class="text-base font-bold text-slate-900">
                    Tidak ada event yang cocok dengan filter saat ini
                </p>
                <p class="text-sm text-slate-500">
                    Coba hapus kata kunci pencarian atau pilih kategori lain.
                </p>
                <div class="pt-2 flex justify-center gap-3">
                    <a href="{{ route('portal.index') }}#daftar-event"
                       class="px-4 py-2 text-xs font-semibold bg-slate-100 hover:bg-slate-200 text-slate-800 rounded-xl">
                        Reset Filter
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($events as $ev)
                    @php
                        $minPrice = $ev->tiket->isNotEmpty() ? $ev->tiket->min('harga') : 0;
                        $remaining = $ev->tiket->sum('kuota_tersedia');
                        $totalSlot = $ev->tiket->sum('kuota_awal');
                        $isFull = $ev->tiket->isNotEmpty() && $remaining <= 0;
                        $filledPct = $totalSlot > 0 ? min(100, round((($totalSlot - $remaining) / $totalSlot) * 100)) : 0;
                    @endphp
                    <article class="group bg-white border border-slate-200/90 rounded-2xl overflow-hidden flex flex-col justify-between transition-all hover:shadow-md hover:border-slate-300">
                        <div>
                            <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                                @if ($ev->poster_url)
                                    <img src="{{ $ev->poster_url }}" alt="{{ $ev->judul }}"
                                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105 {{ $isFull ? 'opacity-75 grayscale-[35%]' : '' }}">
                                @else
                                    <div class="w-full h-full flex items-center justify-center bg-slate-800 text-slate-300 text-xs font-medium p-6 text-center">
                                        {{ $ev->judul }}
                                    </div>
                                @endif
                                <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                    <span class="px-2.5 py-1 text-[11px] font-semibold bg-white/95 backdrop-blur-sm text-blue-700 rounded-lg shadow-xs">
                                        {{ $ev->kategori->nama_kategori ?? 'Umum' }}
                                    </span>
                                    @if ($isFull)
                                        <span class="px-2.5 py-1 text-[11px] font-bold bg-rose-600 text-white rounded-lg shadow-xs">
                                            Kuota Penuh
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="p-6 space-y-3">
                                <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                                    <span>{{ Format::tanggalId($ev->tanggal_mulai) }}</span>
                                    <span aria-hidden="true">·</span>
                                    <span>{{ $ev->waktu_mulai }}</span>
                                </div>

                                <h3 class="text-lg font-bold text-slate-900 leading-snug group-hover:text-blue-700 transition-colors">
                                    {{ $ev->judul }}
                                </h3>

                                <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">
                                    {{ $ev->deskripsi }}
                                </p>

                                <p class="text-xs text-slate-500 flex items-center gap-1.5 pt-1 truncate">
                                    <svg class="w-3.5 h-3.5 shrink-0 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                                    </svg>
                                    <span class="truncate">{{ $ev->lokasi }}</span>
                                </p>
                            </div>
                        </div>

                        <div class="px-6 pb-6 pt-4 border-t border-slate-100 space-y-3">
                            <div class="space-y-1.5">
                                <div class="flex items-center justify-between text-xs">
                                    <span class="{{ $isFull ? 'font-semibold text-rose-700' : 'text-slate-500' }}">
                                        {{ $isFull ? 'Slot Penuh' : "Tersisa {$remaining} dari {$totalSlot} kursi" }}
                                    </span>
                                    <span class="font-mono text-[11px] text-slate-400 tabular-nums">{{ $filledPct }}% terisi</span>
                                </div>
                                <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $isFull ? 'bg-rose-600' : 'bg-blue-600' }}" style="width: {{ $filledPct }}%"></div>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4 pt-1">
                                <div>
                                    <p class="text-[11px] text-slate-500">Mulai dari</p>
                                    <p class="text-base font-bold text-slate-900 tabular-nums">
                                        {{ $ev->tiket->isNotEmpty() ? Format::rupiah($minPrice) : 'Belum ada tiket' }}
                                    </p>
                                </div>

                                @if ($isFull)
                                    <a href="{{ route('portal.show', $ev) }}"
                                       class="px-4 py-2.5 text-xs font-semibold text-slate-500 bg-slate-100 border border-slate-200 rounded-xl whitespace-nowrap shrink-0">
                                        Kuota Habis
                                    </a>
                                @else
                                    <a href="{{ route('portal.show', $ev) }}"
                                       class="px-4 py-2.5 text-xs font-semibold text-white bg-slate-900 hover:bg-blue-700 rounded-xl transition-colors whitespace-nowrap shrink-0">
                                        Booking Tiket
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
