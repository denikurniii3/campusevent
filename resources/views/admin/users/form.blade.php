@extends('layouts.admin')

@section('title', ($user->exists ? 'Edit' : 'Tambah') . ' Pengguna — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">users</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $user->exists ? 'Edit' : 'Tambah' }} Pengguna</h1>
    </div>
    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $user->exists ? route('admin.users.update', $user) : route('admin.users.store') }}"
          class="space-y-4">
        @csrf
        @if ($user->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Lengkap</label>
                <input required type="text" name="nama" value="{{ old('nama', $user->nama) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">NIM / ID Staff</label>
                <input required type="text" name="nim" value="{{ old('nim', $user->nim) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                <input required type="email" name="email" value="{{ old('email', $user->email) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">No. HP</label>
                <input required type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Role Hak Akses</label>
                <select name="role" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="panitia" {{ old('role', $user->role) === 'panitia' ? 'selected' : '' }}>Panitia</option>
                    <option value="peserta" {{ old('role', $user->role) === 'peserta' ? 'selected' : '' }}>Peserta</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">
                    Password {{ $user->exists ? '(Kosongkan jika tidak diubah)' : '(Opsional, default: password)' }}
                </label>
                <input type="password" name="password"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.users.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Pengguna
            </button>
        </div>
    </form>
</div>
@endsection
