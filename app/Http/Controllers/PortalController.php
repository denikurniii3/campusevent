<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Tiket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PortalController extends Controller
{
    public function index(Request $request)
    {
        $kategoriSlug = $request->query('kategori', 'all');
        $q = trim((string) $request->query('q', ''));

        $categories = KategoriEvent::orderBy('id')->get();

        $publishedBase = Event::with(['kategori', 'tiket'])
            ->where('status', 'published')
            ->orderBy('tanggal_mulai');

        $allPublished = (clone $publishedBase)->get();
        $featuredEvent = $allPublished->first();

        $eventsQuery = clone $publishedBase;

        if ($kategoriSlug !== 'all' && $kategoriSlug !== '') {
            $eventsQuery->whereHas('kategori', function ($query) use ($kategoriSlug) {
                $query->where('slug', $kategoriSlug);
            });
        }

        if ($q !== '') {
            $eventsQuery->where(function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            });
        }

        $events = $eventsQuery->get();

        $totalPublished = $allPublished->count();
        $totalCompleted = Event::where('status', 'selesai')->count();
        $totalCategories = $categories->count();
        $totalQuotaRemaining = $allPublished->sum(fn ($ev) => $ev->tiket->sum('kuota_tersedia'));
        $totalRegistrations = Pendaftaran::count();

        return view('portal.index', compact(
            'categories',
            'events',
            'featuredEvent',
            'kategoriSlug',
            'q',
            'totalPublished',
            'totalCompleted',
            'totalCategories',
            'totalQuotaRemaining',
            'totalRegistrations'
        ));
    }

    public function completed(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $events = Event::with(['kategori', 'tiket'])
            ->where('status', 'selesai')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('judul', 'like', "%{$q}%")
                        ->orWhere('lokasi', 'like', "%{$q}%")
                        ->orWhere('deskripsi', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('tanggal_mulai')
            ->get();

        return view('portal.completed', compact('events', 'q'));
    }

    public function show(Event $event)
    {
        if (! in_array($event->status, ['published', 'selesai'], true)) {
            abort(404);
        }

        $event->load(['kategori', 'tiket']);

        return view('portal.show', compact('event'));
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'tiket_id' => 'required|exists:tiket,id',
            'nama_peserta' => 'required|string|max:120',
            'email_peserta' => 'required|email|max:120',
            'nim_peserta' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
            'metode_pembayaran' => 'nullable|in:Gratis,QRIS Kampus,Transfer Bank,Tunai Sekretariat',
            'bukti_bayar' => 'nullable|string|max:255',
            'bukti_bayar_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:2048',
        ]);

        $uploadedPath = null;
        if ($request->hasFile('bukti_bayar_file')) {
            $file = $request->file('bukti_bayar_file');
            $filename = 'bukti_' . now()->format('YmdHis') . '_' . random_int(100, 999) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/bukti'), $filename);
            $uploadedPath = '/uploads/bukti/' . $filename;
        }

        try {
            $kodeUnik = DB::transaction(function () use ($validated, $uploadedPath) {
                $event = Event::where('id', $validated['event_id'])
                    ->where('status', 'published')
                    ->first();

                if (! $event) {
                    throw new \RuntimeException('Event tidak tersedia atau pendaftaran sudah ditutup.');
                }

                $tiket = Tiket::where('id', $validated['tiket_id'])
                    ->where('event_id', $event->id)
                    ->lockForUpdate()
                    ->first();

                if (! $tiket) {
                    throw new \RuntimeException('Varian tiket tidak valid untuk event ini.');
                }

                if ($tiket->kuota_tersedia <= 0) {
                    throw new \RuntimeException('Kuota untuk varian tiket ini sudah habis.');
                }

                $tiket->decrement('kuota_tersedia');

                $isGratis = $tiket->harga === 0;
                $kodeUnik = $this->generateUniqueTicketCode();

                $pendaftaran = Pendaftaran::create([
                    'user_id' => auth()->id(),
                    'event_id' => $event->id,
                    'tiket_id' => $tiket->id,
                    'kode_tiket' => $kodeUnik,
                    'nama_peserta' => $validated['nama_peserta'],
                    'email_peserta' => $validated['email_peserta'],
                    'nim_peserta' => $validated['nim_peserta'],
                    'no_hp' => $validated['no_hp'],
                    'status_pendaftaran' => $isGratis ? 'confirmed' : 'pending',
                    'tanggal_daftar' => now(),
                ]);

                $metode = $isGratis ? 'Gratis' : ($validated['metode_pembayaran'] ?? 'QRIS Kampus');
                $bukti = $isGratis
                    ? 'AUTO-FREE-TICKET'
                    : ($uploadedPath ?? (($validated['bukti_bayar'] ?? null) ?: ($metode === 'Tunai Sekretariat' ? 'BAYAR-DI-SEKRETARIAT' : 'bukti_transfer_qris.jpg')));

                Pembayaran::create([
                    'pendaftaran_id' => $pendaftaran->id,
                    'metode_pembayaran' => $metode,
                    'jumlah_bayar' => $tiket->harga,
                    'bukti_bayar' => $bukti,
                    'status_bayar' => $isGratis ? 'terverifikasi' : 'menunggu',
                    'tanggal_bayar' => now(),
                    'catatan_admin' => $isGratis
                        ? 'Tiket gratis terkonfirmasi otomatis'
                        : 'Menunggu verifikasi bendahara',
                ]);

                return $kodeUnik;
            });

            return redirect()
                ->route('tiket.cek', ['kode' => $kodeUnik])
                ->with('success', "Pendaftaran berhasil! Kuota tiket otomatis berkurang. Kode E-Ticket Anda: {$kodeUnik}");
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['tiket_id' => $e->getMessage()]);
        }
    }

    public function cekTiket(Request $request)
    {
        $kode = strtoupper(trim((string) $request->query('kode', '')));
        $pendaftaran = null;
        $searched = $kode !== '';

        if ($searched) {
            $pendaftaran = Pendaftaran::with(['event.kategori', 'tiket', 'pembayaran'])
                ->where('kode_tiket', $kode)
                ->first();
        }

        $contohKode = Pendaftaran::latest('id')->limit(3)->pluck('kode_tiket');

        return view('portal.cek-tiket', compact('kode', 'pendaftaran', 'searched', 'contohKode'));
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
