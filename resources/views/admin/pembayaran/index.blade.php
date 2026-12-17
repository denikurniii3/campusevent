@extends('layouts.admin')

@section('title', 'Pembayaran — Panel Admin')

@section('admin_content')
@php use App\Support\Format; @endphp

<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div class="space-y-0.5 min-w-0">
        <p class="text-xs text-slate-500">
            Panel Admin / <span class="font-mono text-slate-700">pembayaran</span>
        </p>
        <h1 class="text-xl font-bold text-slate-900 truncate">Pembayaran</h1>
    </div>

    <div class="flex items-center gap-3 shrink-0">
        <form method="GET" action="{{ route('admin.pembayaran.index') }}" class="flex items-center gap-2">
            <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode, nama, metode..."
                   class="w-44 sm:w-56 px-3 py-2 text-xs border border-slate-200 rounded-lg focus:outline-none focus:border-blue-700">
            @if ($q !== '')
                <a href="{{ route('admin.pembayaran.index') }}" class="text-xs text-slate-500 hover:text-slate-900">Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.pembayaran.create') }}"
           class="inline-flex items-center gap-1.5 px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg transition-colors whitespace-nowrap shrink-0">
            + Catat Pembayaran
        </a>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="border-b border-slate-200 bg-slate-50 text-xs font-semibold text-slate-600">
                    <th class="py-3 px-4">Kode Tiket</th>
                    <th class="py-3 px-4">Metode &amp; Bukti</th>
                    <th class="py-3 px-4 text-right">Jumlah</th>
                    <th class="py-3 px-4">Status</th>
                    <th class="py-3 px-4">Catatan Admin</th>
                    <th class="py-3 px-4 text-right">Aksi CRUD</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-sm">
                @forelse ($payments as $pay)
                    @php $st = Format::paymentStatus($pay->status_bayar); @endphp
                    <tr class="hover:bg-slate-50/70">
                        <td class="py-3 px-4">
                            <p class="font-mono text-xs text-slate-800">{{ $pay->pendaftaran->kode_tiket ?? '-' }}</p>
                            <p class="text-xs text-slate-500">{{ $pay->pendaftaran->nama_peserta ?? '-' }}</p>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600">
                            <p class="font-medium text-slate-800">{{ $pay->metode_pembayaran }}</p>
                            @if (str_starts_with((string) $pay->bukti_bayar, '/uploads/'))
                                <a href="{{ $pay->bukti_bayar }}" target="_blank" rel="noopener"
                                   class="font-mono text-blue-700 hover:underline">
                                    Lihat Bukti &nearr;
                                </a>
                            @else
                                <p class="font-mono text-slate-400">{{ $pay->bukti_bayar }}</p>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right font-semibold tabular-nums text-slate-900">{{ Format::rupiah($pay->jumlah_bayar) }}</td>
                        <td class="py-3 px-4">
                            <span class="inline-block px-2 py-0.5 text-xs font-medium rounded {{ $st['class'] }}">
                                {{ $st['label'] }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs text-slate-600 max-w-xs truncate">{{ $pay->catatan_admin ?: '-' }}</td>
                        <td class="py-3 px-4 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                @if ($pay->status_bayar === 'menunggu')
                                    <form method="POST" action="{{ route('admin.pembayaran.verify', $pay) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_bayar" value="terverifikasi">
                                        <input type="hidden" name="catatan_admin" value="Dana terkonfirmasi bendahara">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded">
                                            Verifikasi
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.pembayaran.verify', $pay) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_bayar" value="ditolak">
                                        <input type="hidden" name="catatan_admin" value="Bukti pembayaran tidak sesuai">
                                        <button type="submit"
                                                class="px-2.5 py-1 text-xs font-semibold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 rounded">
                                            Tolak
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.pembayaran.edit', $pay) }}"
                                   class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-50 hover:bg-blue-100 rounded">
                                    Edit
                                </a>
                                <form method="POST" action="{{ route('admin.pembayaran.destroy', $pay) }}"
                                      data-confirm="Hapus catatan pembayaran #{{ $pay->id }}?">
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
                        <td colspan="6" class="py-8 text-center text-sm text-slate-500">Tidak ada data pembayaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
