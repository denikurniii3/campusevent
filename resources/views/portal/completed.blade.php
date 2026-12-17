@extends('layouts.app')

@section('title', 'Event Terlaksana UMK — KampusEvent')

@section('content')
@php use App\Support\Format; @endphp

<div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-8">
    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-5 shadow-2xs">
        <div class="space-y-1.5">
            <span class="inline-block px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-700 text-[11px] font-semibold uppercase tracking-wide">
                Arsip Kegiatan Kampus UMK
            </span>
            <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900">
                Event yang Sudah Berjalan / Selesai
            </h1>
            <p class="text-sm text-slate-600 max-w-2xl">
                Dokumentasi jadwal kegiatan Universitas Muria Kudus yang telah terlaksana. Pendaftaran untuk acara di halaman ini sudah ditutup.
            </p>
        </div>

        <form method="GET" action="{{ route('portal.completed') }}" class="relative w-full md:w-80 flex gap-2 shrink-0">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari arsip event..."
                   class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl text-slate-900 placeholder:text-slate-400 focus:bg-white focus:outline-none focus:border-blue-700">
            <button type="submit" class="px-4 py-2.5 text-xs font-semibold text-white bg-slate-900 hover:bg-blue-700 rounded-xl shrink-0">
                Cari
            </button>
        </form>
    </div>

    @if ($events->isEmpty())
        <div class="bg-white border border-slate-200 rounded-2xl p-12 text-center space-y-3">
            <p class="text-base font-bold text-slate-900">Belum ada arsip event yang selesai</p>
            <p class="text-sm text-slate-500">Lihat daftar event aktif yang sedang membuka pendaftaran.</p>
            <div class="pt-2">
                <a href="{{ route('portal.index') }}" class="inline-block px-4 py-2.5 text-xs font-semibold bg-blue-700 text-white rounded-xl">
                    Lihat Event Mendatang
                </a>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($events as $ev)
                <article class="bg-white border border-slate-200/90 rounded-2xl overflow-hidden flex flex-col justify-between shadow-2xs hover:shadow-md transition-all">
                    <div>
                        <div class="relative aspect-video w-full overflow-hidden bg-slate-100">
                            @if ($ev->poster_url)
                                <img src="{{ $ev->poster_url }}" alt="{{ $ev->judul }}" class="w-full h-full object-cover grayscale-[30%]">
                            @endif
                            <div class="absolute top-3 left-3 right-3 flex items-center justify-between gap-2">
                                <span class="px-2.5 py-1 text-[11px] font-semibold bg-white/95 text-blue-700 rounded-lg">
                                    {{ $ev->kategori->nama_kategori ?? 'Umum' }}
                                </span>
                                <span class="px-2.5 py-1 text-[11px] font-semibold bg-slate-900/90 text-white rounded-lg">
                                    Selesai
                                </span>
                            </div>
                        </div>
                        <div class="p-6 space-y-3">
                            <p class="text-xs text-slate-500 font-medium">
                                {{ Format::tanggalId($ev->tanggal_mulai) }} · {{ $ev->waktu_mulai }}
                            </p>
                            <h2 class="text-lg font-bold text-slate-900 leading-snug">{{ $ev->judul }}</h2>
                            <p class="text-sm text-slate-600 line-clamp-2 leading-relaxed">{{ $ev->deskripsi }}</p>
                        </div>
                    </div>

                    <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-4">
                        <span class="text-xs text-slate-500 truncate">{{ $ev->lokasi }}</span>
                        <a href="{{ route('portal.show', $ev) }}"
                           class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl whitespace-nowrap shrink-0 transition-colors">
                            Lihat Info
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
