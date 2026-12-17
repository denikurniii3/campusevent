@extends('layouts.admin')

@section('title', ($tiket->exists ? 'Edit' : 'Tambah') . ' Tiket — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">tiket</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $tiket->exists ? 'Edit' : 'Tambah' }} Varian Tiket</h1>
    </div>
    <a href="{{ route('admin.tiket.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $tiket->exists ? route('admin.tiket.update', $tiket) : route('admin.tiket.store') }}"
          class="space-y-4">
        @csrf
        @if ($tiket->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Event Terkait</label>
            <select name="event_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" {{ (string) old('event_id', $tiket->event_id) === (string) $ev->id ? 'selected' : '' }}>
                        {{ $ev->judul }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Varian Tiket</label>
            <input required type="text" name="nama_tiket" value="{{ old('nama_tiket', $tiket->nama_tiket) }}"
                   placeholder="Contoh: Reguler / VIP"
                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Harga (IDR, 0 = Gratis)</label>
                <input required min="0" type="number" name="harga" value="{{ old('harga', $tiket->harga) }}"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kuota Awal</label>
                <input required min="1" type="number" name="kuota_awal" value="{{ old('kuota_awal', $tiket->kuota_awal) }}"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg">
            </div>
        </div>

        @if ($tiket->exists)
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kuota Tersedia Saat Ini</label>
                <input required min="0" type="number" name="kuota_tersedia" value="{{ old('kuota_tersedia', $tiket->kuota_tersedia) }}"
                       class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg">
            </div>
        @endif

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Benefit Tiket</label>
            <input type="text" name="benefit" value="{{ old('benefit', $tiket->benefit) }}"
                   placeholder="E-Sertifikat, snack, modul"
                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.tiket.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Tiket
            </button>
        </div>
    </form>
</div>
@endsection
