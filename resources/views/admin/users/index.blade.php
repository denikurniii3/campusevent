@extends('layouts.admin')

@section('title', 'Pengguna — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-0.5 min-w-0">
        <p class="text-xs text-slate-500">
            Panel Admin / <span class="font-mono text-slate-700">users</span>
        </p>
        <h1 class="text-xl font-bold text-slate-900 truncate">Pengguna</h1>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari nama, email, role..."
                   class="w-44 sm:w-56 px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
            @if ($q !== '')
                <a href="{{ route('admin.users.index') }}" class="text-xs text-slate-500 hover:text-slate-900">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition-colors whitespace-nowrap shrink-0">
            + Tambah Pengguna
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                    <th class="py-3 px-4">Nama &amp; NIM</th>
                    <th class="py-3 px-4">Email</th>
                    <th class="py-3 px-4">No. HP</th>
                    <th class="py-3 px-4">Role</th>
                    <th class="py-3 px-4 text-right">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($users as $u)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4">
                            <p class="font-semibold text-slate-900">{{ $u->nama }}</p>
                            <p class="text-xs font-mono text-slate-500">{{ $u->nim }}</p>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-700">{{ $u->email }}</td>
                        <td class="py-3 px-4 text-xs font-mono text-slate-600">{{ $u->no_hp }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded bg-slate-100 text-slate-800 border border-slate-200 capitalize">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.users.edit', $u) }}"
                                   class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                      data-confirm="Hapus pengguna {{ $u->nama }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1 text-xs font-medium text-rose-700 bg-rose-50 hover:bg-rose-100 rounded">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-sm text-slate-500">Tidak ada data pengguna.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
