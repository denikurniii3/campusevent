@extends('layouts.app')

@section('title', 'Cek Status Tiket — KampusEvent UMK')

@section('content')
@php use App\Support\Format; @endphp

<div class="max-w-[780px] mx-auto px-4 sm:px-6 py-8 sm:py-12 space-y-6">
    @if (session('success'))
        <div class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 text-sm text-emerald-900 space-y-1 print:hidden">
            <p class="font-bold">Booking Berhasil Disimpan</p>
            <p>{{ session('success') }}</p>
        </div>
    @endif

    <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-8 space-y-6 shadow-xs print:border-0 print:shadow-none print:p-0">
        <div class="flex items-center justify-between gap-4 print:hidden">
            <div>
                <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">E-Ticket Kampus UMK</p>
                <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900">Cek Status Pendaftaran &amp; E-Ticket</h1>
            </div>
            <a href="{{ route('portal.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">
                &larr; Portal Event
            </a>
        </div>

        <form method="GET" action="{{ route('tiket.cek') }}" class="space-y-3 print:hidden">
            <label for="kode" class="block text-xs font-medium text-slate-700">Masukkan Kode Tiket Anda</label>
            <div class="flex gap-2">
                <input id="kode"
                       type="text"
                       name="kode"
                       value="{{ $kode }}"
                       placeholder="Contoh: KMP-2612-8841"
                       class="flex-1 px-4 py-2.5 text-sm font-mono uppercase bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-700">
                <button type="submit"
                        class="px-5 py-2.5 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-xs shrink-0">
                    Cek Tiket
                </button>
            </div>

            @if ($contohKode->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2 pt-1 text-xs text-slate-500">
                    <span>Contoh cepat:</span>
                    @foreach ($contohKode as $sample)
                        <a href="{{ route('tiket.cek', ['kode' => $sample]) }}"
                           class="px-2 py-0.5 rounded bg-slate-100 hover:bg-blue-50 font-mono text-blue-700 transition-colors">
                            {{ $sample }}
                        </a>
                    @endforeach
                </div>
            @endif
        </form>

        @if ($searched && ! $pendaftaran)
            <div class="p-4 text-sm text-rose-800 bg-rose-50 border border-rose-200 rounded-xl">
                Kode tiket <span class="font-mono font-semibold">{{ $kode }}</span> tidak ditemukan. Periksa kembali penulisan kode registrasi Anda.
            </div>
        @endif

        @if ($pendaftaran)
            @php
                $regStatus = Format::registrationStatus($pendaftaran->status_pendaftaran);
                $payStatus = $pendaftaran->pembayaran ? Format::paymentStatus($pendaftaran->pembayaran->status_bayar) : null;
                $qrCells = Format::qrCells($pendaftaran->kode_tiket);
            @endphp
            <!-- Boarding-Pass Style E-Ticket -->
            <div class="border border-slate-200 rounded-2xl overflow-hidden bg-white shadow-sm">
                <div class="bg-gradient-to-r from-slate-900 to-blue-900 px-6 py-4 text-white flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="text-[11px] uppercase tracking-wider text-blue-200 font-semibold">E-Ticket Resmi · KampusEvent UMK</p>
                        <p class="text-lg font-extrabold font-mono tracking-tight mt-0.5">{{ $pendaftaran->kode_tiket }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-white text-slate-900">
                        {{ $regStatus['label'] }}
                    </span>
                </div>

                <div class="p-6 flex flex-col sm:flex-row items-start justify-between gap-6">
                    <div class="space-y-3 flex-1 min-w-0">
                        <div>
                            <p class="text-[11px] font-medium text-slate-500 uppercase tracking-wide">Acara</p>
                            <h2 class="text-lg font-bold text-slate-900 mt-0.5">{{ $pendaftaran->event->judul ?? 'Event' }}</h2>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs pt-1">
                            <div>
                                <p class="text-slate-500">Peserta</p>
                                <p class="font-semibold text-slate-900">{{ $pendaftaran->nama_peserta }}</p>
                                <p class="font-mono text-slate-500">{{ $pendaftaran->nim_peserta }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Varian Tiket</p>
                                <p class="font-semibold text-slate-900">{{ $pendaftaran->tiket->nama_tiket ?? '-' }}</p>
                                <p class="text-slate-500">{{ Format::rupiah($pendaftaran->pembayaran->jumlah_bayar ?? 0) }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Jadwal</p>
                                <p class="font-semibold text-slate-900">{{ Format::tanggalId($pendaftaran->event->tanggal_mulai ?? null) }}</p>
                                <p class="text-slate-500">{{ $pendaftaran->event->waktu_mulai ?? '' }}</p>
                            </div>
                            <div>
                                <p class="text-slate-500">Lokasi</p>
                                <p class="font-semibold text-slate-900">{{ $pendaftaran->event->lokasi ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="sm:border-l sm:border-dashed sm:border-slate-200 sm:pl-6 flex flex-col items-center justify-center shrink-0 gap-2 self-center sm:self-stretch">
                        <div class="grid grid-cols-7 gap-1 p-2.5 bg-white border border-slate-200 rounded-xl w-28 h-28"
                             aria-label="Kode QR untuk {{ $pendaftaran->kode_tiket }}">
                            @foreach ($qrCells as $filled)
                                <div class="rounded-[1px] {{ $filled ? 'bg-slate-900' : 'bg-slate-100' }}"></div>
                            @endforeach
                        </div>
                        <span class="text-[10px] font-mono text-slate-500">{{ $pendaftaran->kode_tiket }}</span>
                    </div>
                </div>

                <div class="px-6 py-4 bg-slate-50 border-t border-dashed border-slate-200 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="px-2.5 py-1 rounded-lg font-medium {{ $regStatus['class'] }}">
                            Pendaftaran: {{ $regStatus['label'] }}
                        </span>
                        @if ($pendaftaran->pembayaran && $payStatus)
                            <span class="px-2.5 py-1 rounded-lg font-medium {{ $payStatus['class'] }}">
                                Pembayaran: {{ $payStatus['label'] }}
                            </span>
                        @endif
                    </div>

                    <button type="button" onclick="window.print()"
                            class="print:hidden inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-slate-800 bg-white hover:bg-slate-100 border border-slate-200 rounded-xl transition-colors">
                        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect width="12" height="8" x="6" y="14"/>
                        </svg>
                        Cetak E-Ticket
                    </button>
                </div>
            </div>

            @if ($pendaftaran->status_pendaftaran === 'pending')
                <p class="text-xs text-amber-800 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 print:hidden">
                    Tiket Anda sedang menunggu verifikasi pembayaran oleh bendahara panitia. Status akan otomatis berubah menjadi Terkonfirmasi setelah disetujui.
                </p>
            @elseif ($pendaftaran->status_pendaftaran === 'confirmed')
                <p class="text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl px-4 py-3 print:hidden">
                    Tiket Anda aktif! Tunjukkan kode tiket di atas kepada panitia saat hari-H untuk proses Check-in.
                </p>
            @elseif ($pendaftaran->status_pendaftaran === 'cancelled')
                <p class="text-xs text-rose-800 bg-rose-50 border border-rose-200 rounded-xl px-4 py-3 print:hidden">
                    Pendaftaran ini dibatalkan{{ $pendaftaran->pembayaran?->catatan_admin ? ' (' . $pendaftaran->pembayaran->catatan_admin . ')' : '' }}.
                </p>
            @endif
        @endif
    </div>
</div>
@endsection
