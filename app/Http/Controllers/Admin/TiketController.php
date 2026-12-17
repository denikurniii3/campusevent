<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Tiket;
use Illuminate\Http\Request;

class TiketController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $tickets = Tiket::with('event')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama_tiket', 'like', "%{$q}%")
                    ->orWhereHas('event', function ($ev) use ($q) {
                        $ev->where('judul', 'like', "%{$q}%");
                    });
            })
            ->orderBy('id')
            ->get();

        return view('admin.tiket.index', compact('tickets', 'q'));
    }

    public function create()
    {
        $events = Event::orderBy('judul')->get();

        return view('admin.tiket.form', [
            'tiket' => new Tiket(['harga' => 0, 'kuota_awal' => 50, 'kuota_tersedia' => 50]),
            'events' => $events,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama_tiket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota_awal' => 'required|integer|min:1',
            'benefit' => 'nullable|string|max:255',
        ]);

        $validated['kuota_tersedia'] = $validated['kuota_awal'];

        Tiket::create($validated);

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', "Varian tiket \"{$validated['nama_tiket']}\" berhasil ditambahkan.");
    }

    public function edit(Tiket $tiket)
    {
        $events = Event::orderBy('judul')->get();

        return view('admin.tiket.form', compact('tiket', 'events'));
    }

    public function update(Request $request, Tiket $tiket)
    {
        $validated = $request->validate([
            'event_id' => 'required|exists:events,id',
            'nama_tiket' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'kuota_awal' => 'required|integer|min:1',
            'kuota_tersedia' => 'required|integer|min:0|lte:kuota_awal',
            'benefit' => 'nullable|string|max:255',
        ], [
            'kuota_tersedia.lte' => 'Kuota tersedia tidak boleh melebihi kuota awal.',
        ]);

        $tiket->update($validated);

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', "Varian tiket \"{$tiket->nama_tiket}\" berhasil diperbarui.");
    }

    public function destroy(Tiket $tiket)
    {
        if ($tiket->pendaftaran()->exists()) {
            return redirect()
                ->route('admin.tiket.index')
                ->with('error', 'Varian tiket tidak dapat dihapus karena sudah dibeli/dipesan peserta.');
        }

        $nama = $tiket->nama_tiket;
        $tiket->delete();

        return redirect()
            ->route('admin.tiket.index')
            ->with('success', "Varian tiket \"{$nama}\" berhasil dihapus.");
    }
}
