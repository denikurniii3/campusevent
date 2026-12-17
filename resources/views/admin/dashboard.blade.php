@extends('layouts.admin')

@section('title', 'Panel Admin — Ringkasan')

@section('admin_content')
@php use App\Support\Format; @endphp

<!-- Top Breadcrumb + Action Bar -->
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-0.5 min-w-0">
        <p class="text-xs text-slate-500">
            Panel Admin / <span class="font-mono text-slate-700">Ringkasan Sistem</span>
        </p>
        <h1 class="text-xl font-bold text-slate-900 truncate">Dashboard Kontrol Panitia</h1>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <a href="{{ route('admin.events.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition-colors whitespace-nowrap shrink-0">
            + Buat Event
        </a>
    </div>
</div>

<!-- 4-Column Metric Strip -->
<div class="grid grid-cols-2 lg:grid-cols-4 bg-white border border-slate-200 rounded-xl divide-y lg:divide-y-0 lg:divide-x divide-slate-200">
    <div class="p-5 space-y-1">
        <p class="text-xs text-slate-500">Total Pemasukan Terverifikasi</p>
        <p class="text-xl font-bold text-slate-900 tabular-nums">{{ Format::rupiah((int) $totalRevenue) }}</p>
    </div>
    <div class="p-5 space-y-1">
        <p class="text-xs text-slate-500">Menunggu Verifikasi Bayar</p>
        <p class="text-xl font-bold text-amber-700 tabular-nums">{{ $pendingPaymentsCount }} transaksi</p>
    </div>
    <div class="p-5 space-y-1">
        <p class="text-xs text-slate-500">Event Aktif / Total</p>
        <p class="text-xl font-bold text-slate-900 tabular-nums">{{ $publishedEventsCount }} / {{ $totalEvents }} acara</p>
    </div>
    <div class="p-5 space-y-1">
        <p class="text-xs text-slate-500">Check-in / Terdaftar</p>
        <p class="text-xl font-bold text-blue-700 tabular-nums">{{ $checkedInCount }} / {{ $totalRegistrations }} peserta</p>
    </div>
</div>

<!-- Quick Check-in & Event Quota Progress -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Quick Check-in -->
    <div class="lg:col-span-5 bg-white border border-slate-200 rounded-xl p-5 space-y-4">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Quick Check-in Hari-H</h2>
            <p class="text-xs text-slate-500">Masukkan atau scan kode tiket peserta untuk menandai kehadiran.</p>
        </div>

        <form method="POST" action="{{ route('admin.pendaftaran.quick-checkin') }}"
              data-confirm="Tandai peserta dengan kode tiket ini sebagai Sudah Check-in?"
              class="flex gap-2">
            @csrf
            <input required type="text" name="kode_tiket" placeholder="Contoh: KMP-2612-8841"
                   class="flex-1 px-3 py-2 text-xs font-mono uppercase border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
            <button type="submit"
                    class="px-4 py-2 text-xs font-semibold text-white bg-slate-900 hover:bg-blue-700 rounded-lg shrink-0">
                Check-in
            </button>
        </form>
    </div>

    <!-- Okupansi Kursi Event Aktif -->
    <div class="lg:col-span-7 bg-white border border-slate-200 rounded-xl p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-bold text-slate-900">Pantauan Slot Kursi Event Aktif</h2>
            <a href="{{ route('admin.tiket.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">Kelola Kuota</a>
        </div>
        <div class="space-y-3">
            @forelse ($activeEvents->take(4) as $ev)
                @php
                    $awal = $ev->tiket->sum('kuota_awal');
                    $sisa = $ev->tiket->sum('kuota_tersedia');
                    $terisi = max(0, $awal - $sisa);
                    $pct = $awal > 0 ? round(($terisi / $awal) * 100) : 0;
                @endphp
                <div class="space-y-1">
                    <div class="flex items-center justify-between text-xs">
                        <span class="font-medium text-slate-800 truncate pr-2">{{ $ev->judul }}</span>
                        <span class="font-mono text-slate-500 tabular-nums shrink-0">Sisa {{ $sisa }} / {{ $awal }}</span>
                    </div>
                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                        <div class="h-full rounded-full {{ $sisa === 0 && $awal > 0 ? 'bg-rose-600' : 'bg-blue-600' }}"
                             style="width: {{ $pct }}%"></div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-slate-500">Belum ada event berstatus published.</p>
            @endforelse
        </div>
    </div>
</div>

<!-- Antrean Verifikasi Pembayaran Terbaru -->
<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="px-5 py-4 border-b border-slate-200 flex items-center justify-between">
        <div>
            <h2 class="text-sm font-bold text-slate-900">Antrean Verifikasi Pembayaran Terbaru</h2>
            <p class="text-xs text-slate-500">Klik Verifikasi untuk langsung mengonfirmasi tiket peserta.</p>
        </div>
        <a href="{{ route('admin.pembayaran.index') }}" class="text-xs font-semibold text-blue-700 hover:underline">
            Lihat Semua
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                    <th class="py-3 px-4">Kode Tiket</th>
                    <th class="py-3 px-4">Peserta</th>
                    <th class="py-3 px-4">Metode &amp; Bukti</th>
                    <th class="py-3 px-4 text-right">Nominal</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($recentPayments as $pay)
                    @php $statusInfo = Format::paymentStatus($pay->status_bayar); @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4 font-mono text-xs text-slate-700">
                            {{ $pay->pendaftaran->kode_tiket ?? '-' }}
                        </td>
                        <td class="py-3 px-4">
                            <p class="font-medium text-slate-900">{{ $pay->pendaftaran->nama_peserta ?? 'Tidak diketahui' }}</p>
                            <p class="text-xs text-slate-500">{{ $pay->pendaftaran->nim_peserta ?? '' }}</p>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <p>{{ $pay->metode_pembayaran }}</p>
                            @if (str_starts_with((string) $pay->bukti_bayar, '/uploads/'))
                                <a href="{{ $pay->bukti_bayar }}" target="_blank" rel="noopener" class="font-mono text-blue-700 hover:underline">Lihat Bukti &nearr;</a>
                            @else
                                <p class="font-mono text-slate-400">{{ $pay->bukti_bayar }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-semibold tabular-nums text-slate-900">
                            {{ Format::rupiah($pay->jumlah_bayar) }}
                        </td>
                        <td class="py-3 px-4">
                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded {{ $statusInfo['class'] }}">
                                {{ $statusInfo['label'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            @if ($pay->status_bayar === 'menunggu')
                                <div class="inline-flex items-center gap-1.5">
                                    <form method="POST" action="{{ route('admin.pembayaran.verify', $pay) }}"
                                          data-confirm="Verifikasi pembayaran {{ $pay->pendaftaran->kode_tiket ?? '' }}? Status tiket akan berubah menjadi Confirmed.">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_bayar" value="terverifikasi">
                                        <input type="hidden" name="catatan_admin" value="Terverifikasi dari ringkasan">
                                        <input type="hidden" name="redirect_to" value="dashboard">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded">
                                            Verifikasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pembayaran.verify', $pay) }}"
                                          data-confirm="Tolak pembayaran {{ $pay->pendaftaran->kode_tiket ?? '' }}? Status menjadi Cancelled dan kuota dikembalikan +1.">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_bayar" value="ditolak">
                                        <input type="hidden" name="catatan_admin" value="Bukti pembayaran tidak sesuai">
                                        <input type="hidden" name="redirect_to" value="dashboard">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded">
                                            Tolak
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-8 text-center text-sm text-slate-500">Belum ada transaksi pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
