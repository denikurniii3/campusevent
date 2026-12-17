<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KampusEvent UMK — Portal Informasi & Booking Tiket Event')</title>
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
        html {
            font-family: var(--font-sans);
            scroll-behavior: smooth;
        }
        h1, h2, h3, h4 {
            font-family: var(--font-display);
        }
        .tabular-nums {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased selection:bg-blue-100 selection:text-blue-900">
    <!-- Public Navigation Bar -->
    <header class="sticky top-0 z-40 bg-white/90 backdrop-blur-md border-b border-slate-200/80 print:hidden">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('portal.index') }}" class="flex items-center gap-3 shrink-0 group focus-visible:outline-2 focus-visible:outline-blue-700 rounded-lg">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center shadow-sm shadow-blue-700/20 group-hover:scale-105 transition-transform">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900" style="font-family: var(--font-display)">
                        KampusEvent <span class="text-blue-700">UMK</span>
                    </span>
                    <span class="block text-[11px] font-medium text-slate-500">Universitas Muria Kudus</span>
                </span>
            </a>

            <nav aria-label="Navigasi publik UMK" class="flex items-center gap-1 sm:gap-1.5 overflow-x-auto py-1">
                <a href="{{ route('portal.index') }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all whitespace-nowrap shrink-0 {{ request()->routeIs('portal.index') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                    Info Event UMK
                </a>
                <a href="{{ route('portal.index') }}#daftar-event"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all whitespace-nowrap shrink-0 text-slate-600 hover:text-slate-900 hover:bg-slate-100/80">
                    Booking Tiket
                </a>
                <a href="{{ route('portal.completed') }}"
                   class="px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium transition-all whitespace-nowrap shrink-0 {{ request()->routeIs('portal.completed') ? 'bg-blue-50 text-blue-700 font-semibold' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100/80' }}">
                    Event Selesai
                </a>
                <a href="{{ route('tiket.cek') }}"
                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-lg text-xs sm:text-sm font-semibold transition-all whitespace-nowrap shrink-0 {{ request()->routeIs('tiket.cek') ? 'bg-slate-900 text-white shadow-xs' : 'bg-slate-100 text-slate-800 hover:bg-slate-200' }}">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>
                        <path d="M13 5v2"/><path d="M13 17v2"/><path d="M13 11v2"/>
                    </svg>
                    Cek Tiket
                </a>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200/80 mt-16 print:hidden">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <div class="flex items-center gap-2.5">
                <span class="w-6 h-6 rounded-lg bg-gradient-to-br from-blue-600 to-indigo-700 text-white inline-flex items-center justify-center font-bold text-[11px]">U</span>
                <p><span class="font-semibold text-slate-700">KampusEvent UMK</span> — Portal Informasi Event &amp; Booking Tiket Universitas Muria Kudus</p>
            </div>
            <div class="flex items-center gap-5 font-medium">
                <a href="{{ route('portal.index') }}" class="hover:text-blue-700 transition-colors">Info Event</a>
                <a href="{{ route('portal.completed') }}" class="hover:text-blue-700 transition-colors">Event Selesai</a>
                <a href="{{ route('tiket.cek') }}" class="hover:text-blue-700 transition-colors">Cek Tiket</a>
                <a href="{{ route('admin.login') }}" class="text-slate-400 hover:text-slate-700 transition-colors">Login Panitia</a>
            </div>
        </div>
    </footer>
</body>
</html>
