@extends('layouts.admin')

@section('title', ($pendaftaran->exists ? 'Edit' : 'Tambah') . ' Pendaftaran — Panel Admin')

@section('admin_content')
<div class="bg-white border border-slate-200 rounded-xl px-5 py-4 flex items-center justify-between">
    <div>
        <p class="text-xs text-slate-500">Panel Admin / <span class="font-mono text-slate-700">pendaftaran</span></p>
        <h1 class="text-xl font-bold text-slate-900">{{ $pendaftaran->exists ? 'Edit' : 'Tambah' }} Pendaftaran Peserta</h1>
    </div>
    <a href="{{ route('admin.pendaftaran.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">&larr; Kembali</a>
</div>

<div class="bg-white border border-slate-200 rounded-xl p-6 max-w-2xl">
    <form method="POST"
          action="{{ $pendaftaran->exists ? route('admin.pendaftaran.update', $pendaftaran) : route('admin.pendaftaran.store') }}"
          class="space-y-4">
        @csrf
        @if ($pendaftaran->exists)
            @method('PUT')
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Event</label>
                <select id="reg-event-select" name="event_id" onchange="filterTicketsByEvent()"
                        class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    @foreach ($events as $ev)
                        <option value="{{ $ev->id }}" {{ (string) old('event_id', $pendaftaran->event_id) === (string) $ev->id ? 'selected' : '' }}>
                            {{ $ev->judul }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Varian Tiket</label>
                <select id="reg-tiket-select" name="tiket_id"
                        class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                    @foreach ($tickets as $t)
                        <option value="{{ $t->id }}"
                                data-event-id="{{ $t->event_id }}"
                                {{ (string) old('tiket_id', $pendaftaran->tiket_id) === (string) $t->id ? 'selected' : '' }}>
                            {{ $t->nama_tiket }} (Sisa {{ $t->kuota_tersedia }})
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Peserta</label>
                <input required type="text" name="nama_peserta" value="{{ old('nama_peserta', $pendaftaran->nama_peserta) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">NIM</label>
                <input required type="text" name="nim_peserta" value="{{ old('nim_peserta', $pendaftaran->nim_peserta) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Email</label>
                <input required type="email" name="email_peserta" value="{{ old('email_peserta', $pendaftaran->email_peserta) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">No. HP</label>
                <input required type="text" name="no_hp" value="{{ old('no_hp', $pendaftaran->no_hp) }}"
                       class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg">
            </div>
        </div>

        <div>
            <label class="block text-xs font-medium text-slate-700 mb-1">Status Pendaftaran</label>
            <select name="status_pendaftaran" class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-white">
                <option value="pending" {{ old('status_pendaftaran', $pendaftaran->status_pendaftaran) === 'pending' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="confirmed" {{ old('status_pendaftaran', $pendaftaran->status_pendaftaran) === 'confirmed' ? 'selected' : '' }}>Terkonfirmasi</option>
                <option value="checked_in" {{ old('status_pendaftaran', $pendaftaran->status_pendaftaran) === 'checked_in' ? 'selected' : '' }}>Sudah Check-in</option>
                <option value="cancelled" {{ old('status_pendaftaran', $pendaftaran->status_pendaftaran) === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
            </select>
        </div>

        <div class="flex justify-end gap-2 pt-2">
            <a href="{{ route('admin.pendaftaran.index') }}" class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 rounded-lg">Batal</a>
            <button type="submit" class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-lg">
                Simpan Pendaftaran
            </button>
        </div>
    </form>
</div>

<script>
    function filterTicketsByEvent() {
        const eventSelect = document.getElementById('reg-event-select');
        const ticketSelect = document.getElementById('reg-tiket-select');
        if (!eventSelect || !ticketSelect) return;

        const selectedEventId = eventSelect.value;
        let firstVisible = null;
        let currentVisible = false;

        Array.from(ticketSelect.options).forEach((opt) => {
            const match = opt.dataset.eventId === selectedEventId;
            opt.hidden = !match;
            opt.disabled = !match;
            if (match && !firstVisible) firstVisible = opt;
            if (match && opt.selected) currentVisible = true;
        });

        if (!currentVisible && firstVisible) {
            firstVisible.selected = true;
        }
    }

    document.addEventListener('DOMContentLoaded', filterTicketsByEvent);
</script>
@endsection
