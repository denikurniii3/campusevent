@extends('layouts.admin')

@section('title', ($kategori->exists ? 'Edit' : 'Tambah') . ' Kategori Event — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">kategori_event</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $kategori->exists ? 'Edit' : 'Tambah' }} Kategori Event</h1>
    </div>
    <a href="{{ route('admin.kategori.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}"
          class="space-y-4">
        @csrf
        @if ($kategori->exists)
            @method('PUT')
        @endif

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Nama Kategori</label>
            <input required type="text" name="nama_kategori" value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
                   placeholder="Contoh: Kuliah Umum"
                   class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Slug URL</label>
            <input type="text" name="slug" value="{{ old('slug', $kategori->slug) }}"
                   placeholder="otomatis jika dikosongkan"
                   class="w-full px-3 py-2 text-sm font-mono border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Deskripsi</label>
            <textarea required rows="3" name="deskripsi"
                      class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.kategori.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Kategori
            </button>
        </div>
    </form>
</div>
@endsection
