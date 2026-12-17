@extends('layouts.app')

@section('title', $event->judul . ' — KampusEvent UMK')

@section('content')
@php
    use App\Support\Format;
    $isCompleted = $event->status === 'selesai';
    $totalRemaining = $event->tiket->sum('kuota_tersedia');
    $allSoldOut = $event->tiket->isNotEmpty() && $totalRemaining <= 0;
    $firstAvailable = $event->tiket->firstWhere('kuota_tersedia', '>', 0) ?? $event->tiket->first();
    $selectedTicketId = old('tiket_id', $firstAvailable?->id);
@endphp

<div class="max-w-[1160px] mx-auto px-4 sm:px-6 py-8 sm:py-10 space-y-6">
    <div class="flex items-center justify-between gap-4">
        <a href="{{ $isCompleted ? route('portal.completed') : route('portal.index') }}"
           class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-blue-700 transition-colors">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m15 18-6-6 6-6"/>
            </svg>
            Kembali ke {{ $isCompleted ? 'Event Terlaksana' : 'Portal Event UMK' }}
        </a>

        @if ($isCompleted)
            <span class="px-3 py-1 text-xs font-semibold bg-slate-100 text-slate-700 border border-slate-200 rounded-full">
                Sudah Terlaksana
            </span>
        @elseif ($allSoldOut)
            <span class="px-3 py-1 text-xs font-semibold bg-rose-50 text-rose-800 border border-rose-200 rounded-full">
                Kuota Penuh (Sold Out)
            </span>
        @else
            <span class="px-3 py-1 text-xs font-semibold bg-emerald-50 text-emerald-800 border border-emerald-200 rounded-full tabular-nums">
                Tersedia {{ $totalRemaining }} Kursi
            </span>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
        <!-- Left Column: Event Poster & Details -->
        <div class="lg:col-span-6 space-y-6">
            <div class="bg-white border border-slate-200/90 rounded-2xl overflow-hidden shadow-xs">
                <div class="relative aspect-video bg-slate-100">
                    @if ($event->poster_url)
                        <img src="{{ $event->poster_url }}" alt="{{ $event->judul }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-slate-800 text-slate-300 text-xs p-6 text-center">
                            {{ $event->judul }}
                        </div>
                    @endif
                    <span class="absolute top-4 left-4 px-3 py-1 text-xs font-semibold bg-white/95 backdrop-blur-sm text-blue-700 rounded-lg shadow-xs">
                        {{ $event->kategori->nama_kategori ?? 'Event UMK' }}
                    </span>
                </div>

                <div class="p-6 sm:p-7 space-y-5">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 leading-snug [text-wrap:balance]">
                        {{ $event->judul }}
                    </h1>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 bg-slate-50 border border-slate-200/80 rounded-xl text-xs">
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-blue-700 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>
                            </svg>
                            <div>
                                <p class="text-slate-500">Tanggal &amp; Waktu</p>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ Format::tanggalId($event->tanggal_mulai) }} · {{ $event->waktu_mulai }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 text-blue-700 shrink-0 mt-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/>
                            </svg>
                            <div>
                                <p class="text-slate-500">Lokasi Kegiatan</p>
                                <p class="font-semibold text-slate-900 mt-0.5">{{ $event->lokasi }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <h2 class="text-sm font-bold text-slate-900">Deskripsi Acara</h2>
                        <p class="text-sm text-slate-600 leading-relaxed">{{ $event->deskripsi }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Ticket Selection & Booking Form -->
        <div class="lg:col-span-6 lg:sticky lg:top-24">
            <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-7 shadow-xs space-y-6">
                @if ($errors->any())
                    <div class="p-4 text-sm text-rose-800 bg-rose-50 border border-rose-200 rounded-xl space-y-1">
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                @if ($isCompleted)
                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-700 space-y-2">
                        <p class="font-bold text-slate-900">Pendaftaran Ditutup</p>
                        <p>Event ini sudah selesai dilaksanakan. Silakan lihat daftar event kampus UMK lainnya yang masih membuka pendaftaran.</p>
                        <div class="pt-2">
                            <a href="{{ route('portal.index') }}" class="inline-block px-4 py-2 text-xs font-semibold text-white bg-blue-700 rounded-xl">
                                Lihat Event Aktif
                            </a>
                        </div>
                    </div>
                @elseif ($event->tiket->isEmpty())
                    <div class="p-5 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-600">
                        Belum ada varian tiket yang dibuat panitia untuk acara ini.
                    </div>
                @elseif ($allSoldOut)
                    <div class="p-5 bg-rose-50 border border-rose-200 rounded-xl text-sm text-rose-900 space-y-1.5">
                        <p class="font-bold">Kuota Kursi Sudah Penuh</p>
                        <p>Seluruh slot tiket untuk event ini sudah habis terpesan. Pemesanan tiket tidak dapat dilakukan lagi.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('portal.register') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        <input type="hidden" name="event_id" value="{{ $event->id }}">

                        <!-- Step 1: Pilih Varian Tiket -->
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <h2 class="text-sm font-bold text-slate-900">1. Pilih Varian Tiket</h2>
                                <span class="text-[11px] text-slate-500">1 tiket per transaksi</span>
                            </div>

                            <div class="space-y-2.5">
                                @foreach ($event->tiket as $tkt)
                                    @php $soldOut = $tkt->kuota_tersedia <= 0; @endphp
                                    <label class="block text-left p-4 rounded-xl border transition-all {{ $soldOut ? 'border-slate-200 bg-slate-50 opacity-60 cursor-not-allowed' : 'border-slate-200 hover:border-blue-600 cursor-pointer has-[:checked]:border-blue-700 has-[:checked]:bg-blue-50/40 has-[:checked]:ring-1 has-[:checked]:ring-blue-700' }}">
                                        <div class="flex items-start gap-3">
                                            <input type="radio"
                                                   name="tiket_id"
                                                   value="{{ $tkt->id }}"
                                                   data-harga="{{ $tkt->harga }}"
                                                   data-label="{{ Format::rupiah($tkt->harga) }}"
                                                   {{ $soldOut ? 'disabled' : '' }}
                                                   {{ (string) $selectedTicketId === (string) $tkt->id ? 'checked' : '' }}
                                                   class="mt-1 accent-blue-700"
                                                   onchange="updateTicketSelection(this)">
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center justify-between gap-2">
                                                    <span class="text-sm font-bold text-slate-900">{{ $tkt->nama_tiket }}</span>
                                                    <span class="text-sm font-extrabold text-blue-700 tabular-nums">{{ Format::rupiah($tkt->harga) }}</span>
                                                </div>
                                                @if ($tkt->benefit)
                                                    <p class="text-xs text-slate-600 mt-1">{{ $tkt->benefit }}</p>
                                                @endif
                                                <p class="text-xs mt-2 tabular-nums {{ $soldOut ? 'font-semibold text-rose-700' : 'text-slate-500' }}">
                                                    {{ $soldOut ? 'Slot Penuh (0 kursi)' : "Tersisa {$tkt->kuota_tersedia} dari {$tkt->kuota_awal} kursi" }}
                                                </p>
                                            </div>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <!-- Step 2: Data Peserta & Pembayaran -->
                        <div class="space-y-4 pt-5 border-t border-slate-200">
                            <h2 class="text-sm font-bold text-slate-900">2. Data Peserta &amp; Pembayaran</h2>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                                    <input required type="text" name="nama_peserta" value="{{ old('nama_peserta') }}"
                                           placeholder="Contoh: Deni Kurniawan"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-700">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">NIM / Identitas</label>
                                    <input required type="text" name="nim_peserta" value="{{ old('nim_peserta') }}"
                                           placeholder="Contoh: 202453088"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-700">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Email Aktif</label>
                                    <input required type="email" name="email_peserta" value="{{ old('email_peserta') }}"
                                           placeholder="nama@kampus.ac.id"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-700">
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-slate-700 mb-1">Nomor WhatsApp / HP</label>
                                    <input required type="text" name="no_hp" value="{{ old('no_hp') }}"
                                           placeholder="08xx-xxxx-xxxx"
                                           class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl focus:outline-none focus:border-blue-700">
                                </div>
                            </div>

                            <div id="paid-fields" class="space-y-3.5">
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                                    <div>
                                        <label class="block text-xs font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                                        <select id="metode-bayar-select" name="metode_pembayaran" onchange="updatePaymentGuide()"
                                                class="w-full px-3.5 py-2.5 text-sm border border-slate-200 rounded-xl bg-white focus:outline-none focus:border-blue-700">
                                            <option value="QRIS Kampus" {{ old('metode_pembayaran') === 'QRIS Kampus' ? 'selected' : '' }}>QRIS Kampus</option>
                                            <option value="Transfer Bank" {{ old('metode_pembayaran') === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                                            <option value="Tunai Sekretariat" {{ old('metode_pembayaran') === 'Tunai Sekretariat' ? 'selected' : '' }}>Tunai Sekretariat</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-medium text-slate-700 mb-1">Bukti Bayar (JPG/PNG/PDF)</label>
                                        <input type="file" name="bukti_bayar_file" accept=".jpg,.jpeg,.png,.webp,.pdf"
                                               class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl bg-white file:mr-2.5 file:py-1 file:px-2.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                </div>
                                <div id="payment-guide" class="text-xs text-slate-700 bg-blue-50/70 border border-blue-200 rounded-xl px-3.5 py-2.5 leading-relaxed">
                                    Scan QRIS Resmi Panitia UMK atas nama <span class="font-semibold">BEM / Panitia KampusEvent UMK</span> lalu unggah bukti transaksi.
                                </div>
                            </div>

                            <p id="free-note" class="hidden text-xs text-emerald-800 bg-emerald-50 border border-emerald-200 rounded-xl px-3.5 py-2.5">
                                Tiket gratis otomatis berstatus <span class="font-semibold">Terkonfirmasi</span> tanpa verifikasi bendahara.
                            </p>

                            <div class="flex items-center justify-between gap-4 pt-3 border-t border-slate-100">
                                <div>
                                    <p class="text-[11px] text-slate-500">Total Tagihan</p>
                                    <p id="total-tagihan" class="text-lg font-extrabold text-slate-900 tabular-nums">
                                        {{ $firstAvailable ? Format::rupiah($firstAvailable->harga) : '-' }}
                                    </p>
                                </div>
                                <button type="submit"
                                        class="px-6 py-3 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-sm shadow-blue-700/20 transition-all">
                                    Konfirmasi Booking
                                </button>
                            </div>
                        </div>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>

<script>
    function updateTicketSelection(radio) {
        const harga = Number(radio.dataset.harga || 0);
        const label = radio.dataset.label || '-';
        const paidFields = document.getElementById('paid-fields');
        const freeNote = document.getElementById('free-note');
        const totalEl = document.getElementById('total-tagihan');

        if (totalEl) totalEl.textContent = label;
        if (harga === 0) {
            paidFields?.classList.add('hidden');
            freeNote?.classList.remove('hidden');
        } else {
            paidFields?.classList.remove('hidden');
            freeNote?.classList.add('hidden');
        }
    }

    function updatePaymentGuide() {
        const select = document.getElementById('metode-bayar-select');
        const guide = document.getElementById('payment-guide');
        if (!select || !guide) return;
        const val = select.value;
        if (val === 'Transfer Bank') {
            guide.innerHTML = 'Transfer ke Rekening <span class="font-semibold">BRI 0034-01-002918-53-9</span> a.n. Bendahara Panitia Event UMK, lalu unggah struk transfer.';
        } else if (val === 'Tunai Sekretariat') {
            guide.innerHTML = 'Lakukan pembayaran langsung di <span class="font-semibold">Sekretariat Panitia Gedung PKM UMK</span> maksimal 1x24 jam setelah booking.';
        } else {
            guide.innerHTML = 'Scan QRIS Resmi Panitia UMK atas nama <span class="font-semibold">BEM / Panitia KampusEvent UMK</span> lalu unggah bukti transaksi.';
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        const checked = document.querySelector('input[name="tiket_id"]:checked');
        if (checked) updateTicketSelection(checked);
        updatePaymentGuide();
    });
</script>
@endsection
