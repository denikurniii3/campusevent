<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()
                ->route('admin.login')
                ->with('error', 'Silakan login sebagai Admin atau Panitia untuk mengakses Panel Admin.');
        }

        if (! in_array(Auth::user()->role, ['admin', 'panitia'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('admin.login')
                ->with('error', 'Akses ditolak. Akun peserta tidak memiliki izin Panel Admin.');
        }

        return $next($request);
    }
}
