<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PembayaranController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $payments = Pembayaran::with('pendaftaran.event')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('metode_pembayaran', 'like', "%{$q}%")
                    ->orWhereHas('pendaftaran', function ($reg) use ($q) {
                        $reg->where('kode_tiket', 'like', "%{$q}%")
                            ->orWhere('nama_peserta', 'like', "%{$q}%");
                    });
            })
            ->latest('id')
            ->get();

        return view('admin.pembayaran.index', compact('payments', 'q'));
    }

    public function create()
    {
        $registrations = Pendaftaran::with('tiket')->latest('id')->get();

        return view('admin.pembayaran.form', [
            'pembayaran' => new Pembayaran(['metode_pembayaran' => 'QRIS Kampus', 'status_bayar' => 'menunggu', 'jumlah_bayar' => 0]),
            'registrations' => $registrations,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'metode_pembayaran' => 'required|in:Gratis,QRIS Kampus,Transfer Bank,Tunai Sekretariat',
            'jumlah_bayar' => 'required|integer|min:0',
            'bukti_bayar' => 'required|string|max:255',
            'status_bayar' => 'required|in:menunggu,terverifikasi,ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $validated['tanggal_bayar'] = now();

        Pembayaran::create($validated);

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', 'Data pembayaran berhasil dicatat.');
    }

    public function edit(Pembayaran $pembayaran)
    {
        $registrations = Pendaftaran::with('tiket')->latest('id')->get();

        return view('admin.pembayaran.form', compact('pembayaran', 'registrations'));
    }

    public function update(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'pendaftaran_id' => 'required|exists:pendaftaran,id',
            'metode_pembayaran' => 'required|in:Gratis,QRIS Kampus,Transfer Bank,Tunai Sekretariat',
            'jumlah_bayar' => 'required|integer|min:0',
            'bukti_bayar' => 'required|string|max:255',
            'status_bayar' => 'required|in:menunggu,terverifikasi,ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        try {
            DB::transaction(function () use ($pembayaran, $validated) {
                $pendaftaran = Pendaftaran::where('id', $validated['pendaftaran_id'])
                    ->lockForUpdate()
                    ->first();

                if ($pendaftaran) {
                    $wasCancelled = $pendaftaran->status_pendaftaran === 'cancelled';

                    if ($validated['status_bayar'] === 'terverifikasi') {
                        if ($wasCancelled) {
                            $tiket = Tiket::where('id', $pendaftaran->tiket_id)->lockForUpdate()->first();
                            if ($tiket && $tiket->kuota_tersedia <= 0) {
                                throw new \RuntimeException('Kuota tiket sudah habis, tidak dapat memverifikasi ulang pendaftaran yang dibatalkan.');
                            }
                            $tiket?->decrement('kuota_tersedia');
                        }
                        if ($pendaftaran->status_pendaftaran !== 'checked_in') {
                            $pendaftaran->update(['status_pendaftaran' => 'confirmed']);
                        }
                    } elseif ($validated['status_bayar'] === 'ditolak') {
                        if (! $wasCancelled) {
                            $tiket = Tiket::where('id', $pendaftaran->tiket_id)->lockForUpdate()->first();
                            $tiket?->increment('kuota_tersedia');
                        }
                        $pendaftaran->update(['status_pendaftaran' => 'cancelled']);
                    } else {
                        if ($wasCancelled) {
                            $tiket = Tiket::where('id', $pendaftaran->tiket_id)->lockForUpdate()->first();
                            if ($tiket && $tiket->kuota_tersedia <= 0) {
                                throw new \RuntimeException('Kuota tiket sudah habis, tidak dapat mengembalikan status ke menunggu.');
                            }
                            $tiket?->decrement('kuota_tersedia');
                        }
                        $pendaftaran->update(['status_pendaftaran' => 'pending']);
                    }
                }

                $pembayaran->update($validated);
            });

            return redirect()
                ->route('admin.pembayaran.index')
                ->with('success', "Data pembayaran #{$pembayaran->id} berhasil diperbarui dan disinkronkan.");
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['status_bayar' => $e->getMessage()]);
        }
    }

    public function verify(Request $request, Pembayaran $pembayaran)
    {
        $validated = $request->validate([
            'status_bayar' => 'required|in:terverifikasi,ditolak',
            'catatan_admin' => 'nullable|string',
        ]);

        $kodeTiket = '';

        DB::transaction(function () use ($pembayaran, $validated, &$kodeTiket) {
            $pendaftaran = Pendaftaran::where('id', $pembayaran->pendaftaran_id)
                ->lockForUpdate()
                ->first();

            $kodeTiket = $pendaftaran?->kode_tiket ?? "#{$pembayaran->id}";

            $pembayaran->update([
                'status_bayar' => $validated['status_bayar'],
                'catatan_admin' => $validated['catatan_admin'] ?? ($validated['status_bayar'] === 'terverifikasi'
                    ? 'Dana terkonfirmasi bendahara'
                    : 'Bukti pembayaran tidak sesuai'),
            ]);

            if ($pendaftaran) {
                if ($validated['status_bayar'] === 'terverifikasi') {
                    $pendaftaran->update(['status_pendaftaran' => 'confirmed']);
                } elseif ($validated['status_bayar'] === 'ditolak') {
                    if ($pendaftaran->status_pendaftaran !== 'cancelled') {
                        $tiket = Tiket::where('id', $pendaftaran->tiket_id)->lockForUpdate()->first();
                        if ($tiket) {
                            $tiket->increment('kuota_tersedia');
                        }
                    }
                    $pendaftaran->update(['status_pendaftaran' => 'cancelled']);
                }
            }
        });

        $redirectTo = $request->input('redirect_to') === 'dashboard'
            ? route('admin.dashboard')
            : route('admin.pembayaran.index');

        if ($validated['status_bayar'] === 'terverifikasi') {
            return redirect($redirectTo)
                ->with('success', "Pembayaran {$kodeTiket} diverifikasi. Status tiket otomatis Confirmed.");
        }

        return redirect($redirectTo)
            ->with('error', "Pembayaran {$kodeTiket} ditolak. Status menjadi Cancelled dan kuota tiket dikembalikan +1.");
    }

    public function destroy(Pembayaran $pembayaran)
    {
        $id = $pembayaran->id;
        $pembayaran->delete();

        return redirect()
            ->route('admin.pembayaran.index')
            ->with('success', "Catatan pembayaran #{$id} berhasil dihapus.");
    }
}
