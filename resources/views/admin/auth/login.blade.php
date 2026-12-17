<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin — KampusEvent UMK</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style type="text/tailwindcss">
        @theme {
            --font-display: "Plus Jakarta Sans", ui-sans-serif, system-ui, sans-serif;
            --font-sans: "DM Sans", ui-sans-serif, system-ui, sans-serif;
            --font-mono: "JetBrains Mono", ui-monospace, SFMono-Regular, monospace;
        }
        html { font-family: var(--font-sans); }
        h1, h2 { font-family: var(--font-display); }
    </style>
</head>
<body class="min-h-screen bg-gradient-to-br from-slate-50 via-blue-50/40 to-slate-100 text-slate-900 flex flex-col justify-center items-center p-4">
    <div class="w-full max-w-md space-y-6">
        <div class="text-center space-y-2.5">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white shadow-md shadow-blue-700/20">
                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                </svg>
            </div>
            <h1 class="text-2xl font-extrabold tracking-tight text-slate-900">
                KampusEvent <span class="text-blue-700">UMK</span>
            </h1>
            <p class="text-xs text-slate-500">Panel Kontrol Admin &amp; Panitia Universitas Muria Kudus</p>
        </div>

        <div class="bg-white border border-slate-200/90 rounded-2xl p-6 sm:p-8 space-y-5 shadow-sm">
            <div>
                <h2 class="text-lg font-bold text-slate-900">Masuk ke Panel Admin</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola event, kuota tiket, verifikasi bayar, dan check-in peserta.</p>
            </div>

            @if (session('success'))
                <div class="p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-900 text-xs space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-medium text-slate-700 mb-1">Email Admin / Panitia</label>
                    <input id="email" required type="email" name="email" value="{{ old('email') }}"
                           placeholder="admin@kampusevent.ac.id"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-700">
                </div>

                <div>
                    <label for="password" class="block text-xs font-medium text-slate-700 mb-1">Password</label>
                    <input id="password" required type="password" name="password"
                           placeholder="••••••••"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:border-blue-700">
                </div>

                <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 accent-blue-700">
                    Ingat sesi login saya
                </label>

                <button type="submit"
                        class="w-full py-2.5 text-sm font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl shadow-xs shadow-blue-700/20 transition-all">
                    Masuk Panel Admin
                </button>
            </form>

            <div class="pt-4 border-t border-slate-100 text-xs text-slate-500 space-y-2">
                <p class="font-semibold text-slate-700">Akun Pengujian Cepat (klik untuk isi):</p>
                <div class="flex flex-wrap gap-2">
                    <button type="button"
                            onclick="document.getElementById('email').value='admin@kampusevent.ac.id';document.getElementById('password').value='password';"
                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 font-mono text-[11px] text-slate-700 transition-colors">
                        Admin (admin@kampusevent.ac.id)
                    </button>
                    <button type="button"
                            onclick="document.getElementById('email').value='raka.himsi@kampus.ac.id';document.getElementById('password').value='password';"
                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-blue-50 hover:text-blue-700 font-mono text-[11px] text-slate-700 transition-colors">
                        Panitia (raka.himsi@kampus.ac.id)
                    </button>
                </div>
            </div>
        </div>

        <div class="text-center">
            <a href="{{ route('portal.index') }}" class="text-xs font-medium text-slate-500 hover:text-blue-700 transition-colors">
                &larr; Kembali ke Portal Publik UMK
            </a>
        </div>
    </div>
</body>
</html>
