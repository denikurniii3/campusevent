<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($q !== '', function ($query) use ($q) {
                $query->where('nama', 'like', "%{$q}%")
                    ->orWhere('email', 'like', "%{$q}%")
                    ->orWhere('nim', 'like', "%{$q}%")
                    ->orWhere('role', 'like', "%{$q}%");
            })
            ->orderBy('id')
            ->get();

        return view('admin.users.index', compact('users', 'q'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => new User(['role' => 'panitia'])]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => 'required|email|max:120|unique:users,email',
            'nim' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
            'role' => 'required|in:admin,panitia,peserta',
            'password' => 'nullable|string|min:6',
        ]);

        $validated['password'] = Hash::make($validated['password'] ?: 'password');

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Pengguna \"{$validated['nama']}\" berhasil ditambahkan.");
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'nim' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
            'role' => 'required|in:admin,panitia,peserta',
            'password' => 'nullable|string|min:6',
        ]);

        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Data pengguna \"{$user->nama}\" berhasil diperbarui.");
    }

    public function destroy(User $user)
    {
        if ($user->events()->exists()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Pengguna tidak bisa dihapus karena terdaftar sebagai penanggung jawab Event.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('success', "Pengguna \"{$nama}\" berhasil dihapus.");
    }
}
