<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\KategoriEvent;
use App\Models\User;
use Illuminate\Http\Request;

class EventController extends Controller
{
    private const POSTER_OPTIONS = [
        '/images/event_ai_summit_1796958475131.jpg' => 'Auditorium Seminar AI',
        '/images/event_laravel_workshop_1796958476490.jpg' => 'Lab Coding Workshop',
        '/images/event_campus_festival_1796958475953.jpg' => 'Panggung Festival Kampus',
        '/images/event_hackathon_arena_1796958476478.jpg' => 'Arena Hackathon Mahasiswa',
    ];

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $events = Event::with(['kategori', 'user'])
            ->when($q !== '', function ($query) use ($q) {
                $query->where('judul', 'like', "%{$q}%")
                    ->orWhere('lokasi', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->latest('id')
            ->get();

        return view('admin.events.index', compact('events', 'q'));
    }

    public function create()
    {
        $categories = KategoriEvent::orderBy('nama_kategori')->get();
        $users = User::whereIn('role', ['admin', 'panitia'])->orderBy('nama')->get();
        $posterOptions = self::POSTER_OPTIONS;

        return view('admin.events.form', [
            'event' => new Event(['status' => 'published', 'waktu_mulai' => '09:00 WIB']),
            'categories' => $categories,
            'users' => $users,
            'posterOptions' => $posterOptions,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_event,id',
            'user_id' => 'required|exists:users,id',
            'judul' => 'required|string|max:180',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'waktu_mulai' => 'required|string|max:20',
            'poster_url' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,selesai',
        ]);

        Event::create($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event \"{$validated['judul']}\" berhasil ditambahkan.");
    }

    public function edit(Event $event)
    {
        $categories = KategoriEvent::orderBy('nama_kategori')->get();
        $users = User::whereIn('role', ['admin', 'panitia'])->orderBy('nama')->get();
        $posterOptions = self::POSTER_OPTIONS;

        return view('admin.events.form', compact('event', 'categories', 'users', 'posterOptions'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'kategori_id' => 'required|exists:kategori_event,id',
            'user_id' => 'required|exists:users,id',
            'judul' => 'required|string|max:180',
            'deskripsi' => 'required|string',
            'lokasi' => 'required|string|max:150',
            'tanggal_mulai' => 'required|date',
            'waktu_mulai' => 'required|string|max:20',
            'poster_url' => 'nullable|string|max:255',
            'status' => 'required|in:draft,published,selesai',
        ]);

        $event->update($validated);

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event \"{$event->judul}\" berhasil diperbarui.");
    }

    public function destroy(Event $event)
    {
        if ($event->pendaftaran()->exists()) {
            return redirect()
                ->route('admin.events.index')
                ->with('error', 'Event tidak dapat dihapus karena sudah memiliki peserta terdaftar.');
        }

        $judul = $event->judul;
        $event->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Event \"{$judul}\" berhasil dihapus.");
    }
}
