<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PendaftaranController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $registrations = Pendaftaran::with(['event', 'tiket', 'pembayaran'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('kode_tiket', 'like', "%{$q}%")
                    ->orWhere('nama_peserta', 'like', "%{$q}%")
                    ->orWhere('nim_peserta', 'like', "%{$q}%")
                    ->orWhere('email_peserta', 'like', "%{$q}%");
            })
            ->latest('id')
            ->get();

        return view('admin.pendaftaran.index', compact('registrations', 'q'));
    }

    public function create()
    {
        $events = Event::with('tiket')->orderBy('judul')->get();
        $tickets = Tiket::with('event')->orderBy('event_id')->get();

        return view('admin.pendaftaran.form', [
            'pendaftaran' => new Pendaftaran(['status_pendaftaran' => 'confirmed']),
            'events' => $events,
            'tickets' => $tickets,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'tiket_id' => 'required|exists:tiket,id',
            'nama_peserta' => 'required|string|max:120',
            'email_peserta' => 'required|email|max:120',
            'nim_peserta' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
            'status_pendaftaran' => 'required|in:pending,confirmed,checked_in,cancelled',
        ]);

        try {
            $kodeUnik = DB::transaction(function () use ($validated) {
                $tiket = Tiket::where('id', $validated['tiket_id'])
                    ->where('event_id', $validated['event_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $tiket) {
                    throw new \RuntimeException('Varian tiket yang dipilih tidak sesuai dengan event.');
                }

                if ($validated['status_pendaftaran'] !== 'cancelled') {
                    if ($tiket->kuota_tersedia <= 0) {
                        throw new \RuntimeException('Kuota tiket yang dipilih sudah habis.');
                    }
                    $tiket->decrement('kuota_tersedia');
                }

                $kodeUnik = $this->generateUniqueTicketCode();

                $pendaftaran = Pendaftaran::create([
                    'user_id' => null,
                    'event_id' => $validated['event_id'],
                    'tiket_id' => $tiket->id,
                    'kode_tiket' => $kodeUnik,
                    'nama_peserta' => $validated['nama_peserta'],
                    'email_peserta' => $validated['email_peserta'],
                    'nim_peserta' => $validated['nim_peserta'],
                    'no_hp' => $validated['no_hp'],
                    'status_pendaftaran' => $validated['status_pendaftaran'],
                    'tanggal_daftar' => now(),
                ]);

                $isGratis = $tiket->harga === 0;
                Pembayaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'metode_pembayaran' => $isGratis ? 'Gratis' : 'Tunai Sekretariat',
                    'jumlah_bayar' => $tiket->harga,
                    'bukti_bayar' => $isGratis ? 'AUTO-FREE-TICKET' : 'OTS-PANITIA',
                    'status_bayar' => $validated['status_pendaftaran'] === 'confirmed' || $validated['status_pendaftaran'] === 'checked_in'
                        ? 'terverifikasi'
                        : ($validated['status_pendaftaran'] === 'cancelled' ? 'ditolak' : 'menunggu'),
                    'tanggal_bayar' => now(),
                    'catatan_admin' => 'Didaftarkan melalui Panel Admin',
                ]);

                return $kodeUnik;
            });

            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('success', "Pendaftaran peserta ({$kodeUnik}) berhasil ditambahkan.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['tiket_id' => $e->getMessage()]);
        }
    }

    public function edit(Pendaftaran $pendaftaran)
    {
        $events = Event::with('tiket')->orderBy('judul')->get();
        $tickets = Tiket::with('event')->orderBy('event_id')->get();

        return view('admin.pendaftaran.form', compact('pendaftaran', 'events', 'tickets'));
    }

    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'tiket_id' => 'required|exists:tiket,id',
            'nama_peserta' => 'required|string|max:120',
            'email_peserta' => 'required|email|max:120',
            'nim_peserta' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
            'status_pendaftaran' => 'required|in:pending,confirmed,checked_in,cancelled',
        ]);

        try {
            DB::transaction(function () use ($pendaftaran, $validated) {
                $oldTiketId = (int) $pendaftaran->tiket_id;
                $newTiketId = (int) $validated['tiket_id'];
                $oldStatus = $pendaftaran->status_pendaftaran;
                $newStatus = $validated['status_pendaftaran'];

                $newTiket = Tiket::where('id', $newTiketId)
                    ->where('event_id', $validated['event_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $newTiket) {
                    throw new \RuntimeException('Varian tiket yang dipilih tidak sesuai dengan event.');
                }

                $wasActive = $oldStatus !== 'cancelled';
                $willBeActive = $newStatus !== 'cancelled';

                if ($oldTiketId === $newTiketId) {
                    if ($wasActive && ! $willBeActive) {
                        $newTiket->increment('kuota_tersedia');
                    } elseif (! $wasActive && $willBeActive) {
                        if ($newTiket->kuota_tersedia <= 0) {
                            throw new \RuntimeException('Kuota tiket sudah habis, tidak dapat mengaktifkan kembali pendaftaran.');
                        }
                        $newTiket->decrement('kuota_tersedia');
                    }
                } else {
                    if ($wasActive) {
                        $oldTiket = Tiket::where('id', $oldTiketId)->lockForUpdate()->first();
                        if ($oldTiket) {
                            $oldTiket->increment('kuota_tersedia');
                        }
                    }
                    if ($willBeActive) {
                        if ($newTiket->kuota_tersedia <= 0) {
                            throw new \RuntimeException('Kuota varian tiket tujuan sudah habis.');
                        }
                        $newTiket->decrement('kuota_tersedia');
                    }
                }

                $pendaftaran->update($validated);
            });

            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('success', "Data pendaftaran {$pendaftaran->kode_tiket} berhasil diperbarui.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['tiket_id' => $e->getMessage()]);
        }
    }

    public function quickCheckIn(Request $request)
    {
        $request->validate([
            'kode_tiket' => 'required|string|max:30',
        ]);

        $kode = strtoupper(trim((string) $request->input('kode_tiket')));
        $pendaftaran = Pendaftaran::where('kode_tiket', $kode)->first();

        if (! $pendaftaran) {
            return back()->with('error', "Kode tiket {$kode} tidak ditemukan.");
        }

        if ($pendaftaran->status_pendaftaran === 'cancelled') {
            return back()->with('error', "Tiket {$kode} berstatus dibatalkan dan tidak dapat check-in.");
        }

        if ($pendaftaran->status_pendaftaran === 'pending') {
            return back()->with('error', "Tiket {$kode} masih menunggu verifikasi pembayaran.");
        }

        if ($pendaftaran->status_pendaftaran === 'checked_in') {
            return back()->with('success', "{$pendaftaran->nama_peserta} ({$kode}) sudah melakukan check-in sebelumnya.");
        }

        $pendaftaran->update(['status_pendaftaran' => 'checked_in']);

        return back()->with('success', "Check-in berhasil! {$pendaftaran->nama_peserta} ({$kode}) ditandai Sudah Check-in.");
    }

    public function checkIn(Pendaftaran $pendaftaran)
    {
        if ($pendaftaran->status_pendaftaran === 'cancelled') {
            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('error', "Tiket {$pendaftaran->kode_tiket} berstatus dibatalkan dan tidak dapat check-in.");
        }

        if ($pendaftaran->status_pendaftaran === 'pending') {
            return redirect()
                ->route('admin.pendaftaran.index')
                ->with('error', "Tiket {$pendaftaran->kode_tiket} masih menunggu verifikasi pembayaran.");
        }

        $pendaftaran->update(['status_pendaftaran' => 'checked_in']);

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', "{$pendaftaran->nama_peserta} ({$pendaftaran->kode_tiket}) ditandai Sudah Check-in.");
    }

    public function destroy(Pendaftaran $pendaftaran)
    {
        $kode = $pendaftaran->kode_tiket;

        DB::transaction(function () use ($pendaftaran) {
            if ($pendaftaran->status_pendaftaran !== 'cancelled') {
                $tiket = Tiket::where('id', $pendaftaran->tiket_id)->lockForUpdate()->first();
                if ($tiket) {
                    $tiket->increment('kuota_tersedia');
                }
            }

            $pendaftaran->delete();
        });

        return redirect()
            ->route('admin.pendaftaran.index')
            ->with('success', "Pendaftaran {$kode} dihapus & kuota disesuaikan.");
    }

    private function generateUniqueTicketCode(): string
    {
        $prefix = 'KMP-' . now()->format('ym') . '-';
        for ($i = 0; $i < 20; $i++) {
            $code = $prefix . random_int(1000, 9999);
            if (! Pendaftaran::where('kode_tiket', $code)->exists()) {
                return $code;
            }
        }

        return $prefix . substr((string) time(), -4);
    }
}
