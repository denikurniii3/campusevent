@extends('layouts.admin')

@section('title', 'Tiket & Kuota — Panel Admin')

@section('admin_content')
@php use App\Support\Format; @endphp

<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-0.5 min-w-0">
        <p class="text-xs text-slate-500">
            Panel Admin / <span class="font-mono text-slate-700">tiket</span>
        </p>
        <h1 class="text-xl font-bold text-slate-900 truncate">Tiket &amp; Kuota</h1>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <form method="GET" action="{{ route('admin.tiket.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari tiket atau event..."
                   class="w-44 sm:w-56 px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
            @if ($q !== '')
                <a href="{{ route('admin.tiket.index') }}" class="text-xs text-slate-500 hover:text-slate-900">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.tiket.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition-colors whitespace-nowrap shrink-0">
            + Tambah Tiket
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                    <th class="py-3 px-4">Varian Tiket</th>
                    <th class="py-3 px-4">Event Terkait</th>
                    <th class="py-3 px-4 text-right">Harga</th>
                    <th class="py-3 px-4 text-right">Sisa / Awal</th>
                    <th class="py-3 px-4 text-right">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($tickets as $tkt)
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4">
                            <p class="font-semibold text-slate-900">{{ $tkt->nama_tiket }}</p>
                            <p class="text-xs text-slate-500">{{ $tkt->benefit }}</p>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-700 max-w-xs">{{ $tkt->event->judul ?? '-' }}</td>
                        <td class="py-3 px-4 text-right font-semibold tabular-nums text-slate-900">{{ Format::rupiah($tkt->harga) }}</td>
                        <td class="py-3 px-4 text-right font-mono text-xs tabular-nums text-slate-700">{{ $tkt->kuota_tersedia }} / {{ $tkt->kuota_awal }}</td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-2">
                                <a href="{{ route('admin.tiket.edit', $tkt) }}"
                                   class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.tiket.destroy', $tkt) }}"
                                      data-confirm="Hapus varian tiket {{ $tkt->nama_tiket }}?">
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
                        <td colspan="5" class="py-8 text-center text-sm text-slate-500">Tidak ada data tiket.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
