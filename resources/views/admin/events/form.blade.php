@extends('layouts.admin')

@section('title', ($event->exists ? 'Edit' : 'Tambah') . ' Event — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">events</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $event->exists ? 'Edit' : 'Tambah' }} Data Event</h1>
    </div>
    <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}"
          class="space-y-4">
        @csrf
        @if ($event->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Judul Event</label>
            <input required type="text" name="judul" value="{{ old('judul', $event->judul) }}"
                   placeholder="Contoh: Seminar Keamanan Web & Laravel"
                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kategori</label>
                <select name="kategori_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    @foreach ($categories as $c)
                        <option value="{{ $c->id }}" {{ (string) old('kategori_id', $event->kategori_id) === (string) $c->id ? 'selected' : '' }}>
                            {{ $c->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Panitia Penanggung Jawab</label>
                <select name="user_id" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ (string) old('user_id', $event->user_id) === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->nama }} ({{ $u->role }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                <input required type="date" name="tanggal_mulai"
                       value="{{ old('tanggal_mulai', $event->tanggal_mulai ? $event->tanggal_mulai->format('Y-m-d') : '2026-12-22') }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Waktu Mulai</label>
                <input required type="text" name="waktu_mulai" value="{{ old('waktu_mulai', $event->waktu_mulai) }}"
                       placeholder="09:00 WIB"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status Publikasi</label>
                <select name="status" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    <option value="published" {{ old('status', $event->status) === 'published' ? 'selected' : '' }}>Published (Tampil)</option>
                    <option value="draft" {{ old('status', $event->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="selesai" {{ old('status', $event->status) === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Lokasi Gedung / Ruangan</label>
                <input required type="text" name="lokasi" value="{{ old('lokasi', $event->lokasi) }}"
                       placeholder="Auditorium Gedung J"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Poster Cover</label>
                <select name="poster_url" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    @foreach ($posterOptions as $url => $label)
                        <option value="{{ $url }}" {{ old('poster_url', $event->poster_url) === $url ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi Acara</label>
            <textarea required rows="4" name="deskripsi"
                      class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">{{ old('deskripsi', $event->deskripsi) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.events.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Event
            </button>
        </div>
    </form>
</div>
@endsection
