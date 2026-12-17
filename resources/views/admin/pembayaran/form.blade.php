@extends('layouts.admin')

@section('title', ($pembayaran->exists ? 'Edit' : 'Catat') . ' Pembayaran — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">pembayaran</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $pembayaran->exists ? 'Edit' : 'Catat' }} Pembayaran</h1>
    </div>
    <a href="{{ route('admin.pembayaran.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $pembayaran->exists ? route('admin.pembayaran.update', $pembayaran) : route('admin.pembayaran.store') }}"
          class="space-y-4">
        @csrf
        @if ($pembayaran->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Pendaftaran Terkait</label>
            <select name="pendaftaran_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                @foreach ($registrations as $r)
                    <option value="{{ $r->id }}" {{ (string) old('pendaftaran_id', $pembayaran->pendaftaran_id) === (string) $r->id ? 'selected' : '' }}>
                        {{ $r->kode_tiket }} — {{ $r->nama_peserta }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Metode Pembayaran</label>
                <select name="metode_pembayaran" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    <option value="QRIS Kampus" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'QRIS Kampus' ? 'selected' : '' }}>QRIS Kampus</option>
                    <option value="Transfer Bank" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'Transfer Bank' ? 'selected' : '' }}>Transfer Bank</option>
                    <option value="Tunai Sekretariat" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'Tunai Sekretariat' ? 'selected' : '' }}>Tunai Sekretariat</option>
                    <option value="Gratis" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'Gratis' ? 'selected' : '' }}>Gratis</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nominal (IDR)</label>
                <input required min="0" type="number" name="jumlah_bayar" value="{{ old('jumlah_bayar', $pembayaran->jumlah_bayar) }}"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Bukti Bayar</label>
                <input required type="text" name="bukti_bayar" value="{{ old('bukti_bayar', $pembayaran->bukti_bayar ?: 'bukti_bayar.jpg') }}"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status Verifikasi</label>
                <select name="status_bayar" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    <option value="menunggu" {{ old('status_bayar', $pembayaran->status_bayar) === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                    <option value="terverifikasi" {{ old('status_bayar', $pembayaran->status_bayar) === 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="ditolak" {{ old('status_bayar', $pembayaran->status_bayar) === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Admin</label>
            <input type="text" name="catatan_admin" value="{{ old('catatan_admin', $pembayaran->catatan_admin) }}"
                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.pembayaran.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Pembayaran
            </button>
        </div>
    </form>
</div>
@endsection
