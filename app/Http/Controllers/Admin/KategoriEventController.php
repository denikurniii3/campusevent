<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class KategoriEventController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $categories = KategoriEvent::withCount('events')
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama_kategori', 'like', "%{$q}%")
                    ->orWhere('slug', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            })
            ->orderBy('id')
            ->get();

        return view('admin.kategori.index', compact('categories', 'q'));
    }

    public function create()
    {
        return view('admin.kategori.form', ['kategori' => new KategoriEvent()]);
    }

    public function store(Request $request)
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : Str::slug((string) $request->input('nama_kategori', '')),
        ]);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:80',
            'slug' => 'required|string|max:100|unique:kategori_event,slug',
            'deskripsi' => 'required|string',
        ]);

        KategoriEvent::create($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$validated['nama_kategori']}\" berhasil ditambahkan.");
    }

    public function edit(KategoriEvent $kategori)
    {
        return view('admin.kategori.form', compact('kategori'));
    }

    public function update(Request $request, KategoriEvent $kategori)
    {
        $slugInput = trim((string) $request->input('slug', ''));
        $request->merge([
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : Str::slug((string) $request->input('nama_kategori', '')),
        ]);

        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:80',
            'slug' => ['required', 'string', 'max:100', Rule::unique('kategori_event', 'slug')->ignore($kategori->id)],
            'deskripsi' => 'required|string',
        ]);

        $kategori->update($validated);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$kategori->nama_kategori}\" berhasil diperbarui.");
    }

    public function destroy(KategoriEvent $kategori)
    {
        if ($kategori->events()->exists()) {
            return redirect()
                ->route('admin.kategori.index')
                ->with('error', 'Kategori tidak bisa dihapus karena masih digunakan oleh data Event.');
        }

        $nama = $kategori->nama_kategori;
        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', "Kategori \"{$nama}\" berhasil dihapus.");
    }
}
