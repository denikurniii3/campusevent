<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — KampusEvent UMK')</title>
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
        html { font-family: var(--font-sans); scroll-behavior: smooth; }
        h1, h2, h3, h4 { font-family: var(--font-display); }
        .tabular-nums { font-variant-numeric: tabular-nums; }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-slate-50 text-slate-900 antialiased">
    @php
        $pendingPay = $adminCounts['pending_pembayaran'] ?? 0;
        $currentUser = auth()->user();
    @endphp

    <!-- Admin Top Header -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 shrink-0">
                <span class="w-9 h-9 rounded-xl bg-gradient-to-br from-blue-600 to-indigo-700 text-white flex items-center justify-center shadow-sm shadow-blue-700/20">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M22 10v6M2 10l10-5 10 5-10 5z"/>
                        <path d="M6 12v5c3 3 9 3 12 0v-5"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-base font-extrabold tracking-tight text-slate-900" style="font-family: var(--font-display)">
                        KampusEvent <span class="text-blue-700">Admin</span>
                    </span>
                    <span class="block text-[11px] font-medium text-slate-500">Kontrol Penuh Sistem UMK</span>
                </span>
            </a>

            <div class="flex items-center gap-3 sm:gap-4">
                <!-- Pending Payment Notification Pill -->
                <a href="{{ route('admin.pembayaran.index') }}"
                   class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl text-xs font-semibold border transition-colors {{ $pendingPay > 0 ? 'bg-amber-50 border-amber-200 text-amber-900 hover:bg-amber-100' : 'bg-slate-50 border-slate-200 text-slate-600 hover:bg-slate-100' }}"
                   title="Notifikasi Pembayaran Menunggu Verifikasi">
                    <svg class="w-3.5 h-3.5 shrink-0 {{ $pendingPay > 0 ? 'text-amber-600' : '' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/>
                        <path d="M13.73 21a2 2 0 0 1-3.46 0"/>
                    </svg>
                    <span class="hidden sm:inline">{{ $pendingPay > 0 ? "{$pendingPay} Menunggu Verifikasi" : 'Semua Terverifikasi' }}</span>
                    <span class="sm:hidden tabular-nums">{{ $pendingPay }}</span>
                </a>

                @if ($currentUser)
                    <div class="hidden md:flex items-center gap-2.5 pl-3 border-l border-slate-200 text-xs">
                        <span class="w-8 h-8 rounded-full bg-slate-900 text-white font-bold flex items-center justify-center text-xs">
                            {{ strtoupper(substr($currentUser->nama, 0, 1)) }}
                        </span>
                        <div>
                            <p class="font-semibold text-slate-900 leading-tight">{{ $currentUser->nama }}</p>
                            <p class="text-[11px] text-slate-500 capitalize">{{ $currentUser->role }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.logout') }}" data-confirm="Keluar dari Panel Admin sekarang?">
                    @csrf
                    <button type="submit"
                            class="px-3.5 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-rose-50 hover:text-rose-700 rounded-xl transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </header>

    <div class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 py-6 sm:py-8">
        <div class="flex flex-col lg:flex-row gap-6 items-start">
            <!-- Sidebar Navigation (250px on desktop) -->
            <aside class="w-full lg:w-[250px] shrink-0 bg-white border border-slate-200/90 rounded-2xl p-3 space-y-1 shadow-2xs">
                <div class="px-3 py-2.5 border-b border-slate-100 mb-2">
                    <p class="text-xs font-bold text-slate-900">Panel CRUD Master</p>
                    <p class="text-[11px] text-slate-500">6 Tabel Relasional MySQL</p>
                </div>

                @php
                    $navItems = [
                        ['route' => 'admin.dashboard', 'active' => request()->routeIs('admin.dashboard'), 'label' => 'Ringkasan', 'count' => null, 'icon' => '<rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/>'],
                        ['route' => 'admin.kategori.index', 'active' => request()->routeIs('admin.kategori.*'), 'label' => 'Kategori Event', 'count' => $adminCounts['kategori'] ?? 0, 'icon' => '<path d="M4 20h16a2 2 0 0 0 2-2V8a2 2 0 0 0-2-2h-7.93a2 2 0 0 1-1.66-.9l-.82-1.2A2 2 0 0 0 7.93 3H4a2 2 0 0 0-2 2v13c0 1.1.9 2 2 2Z"/>'],
                        ['route' => 'admin.events.index', 'active' => request()->routeIs('admin.events.*'), 'label' => 'Data Event', 'count' => $adminCounts['events'] ?? 0, 'icon' => '<rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4"/><path d="M8 2v4"/><path d="M3 10h18"/>'],
                        ['route' => 'admin.tiket.index', 'active' => request()->routeIs('admin.tiket.*'), 'label' => 'Tiket & Kuota', 'count' => $adminCounts['tiket'] ?? 0, 'icon' => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2Z"/>'],
                        ['route' => 'admin.pendaftaran.index', 'active' => request()->routeIs('admin.pendaftaran.*'), 'label' => 'Pendaftaran', 'count' => $adminCounts['pendaftaran'] ?? 0, 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/>'],
                        ['route' => 'admin.pembayaran.index', 'active' => request()->routeIs('admin.pembayaran.*'), 'label' => 'Pembayaran', 'count' => $adminCounts['pembayaran'] ?? 0, 'icon' => '<rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/>'],
                        ['route' => 'admin.users.index', 'active' => request()->routeIs('admin.users.*'), 'label' => 'Pengguna', 'count' => $adminCounts['users'] ?? 0, 'icon' => '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>'],
                    ];
                @endphp

                <nav class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-1 gap-1">
                    @foreach ($navItems as $item)
                        <a href="{{ route($item['route']) }}"
                           class="flex items-center justify-between gap-2 px-3 py-2.5 text-xs font-semibold rounded-xl transition-all whitespace-nowrap {{ $item['active'] ? 'bg-slate-900 text-white shadow-xs' : 'text-slate-700 hover:bg-slate-100' }}">
                            <span class="flex items-center gap-2.5 truncate">
                                <svg class="w-4 h-4 shrink-0 {{ $item['active'] ? 'text-blue-400' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    {!! $item['icon'] !!}
                                </svg>
                                <span class="truncate">{{ $item['label'] }}</span>
                            </span>
                            @if (!is_null($item['count']))
                                <span class="font-mono text-[11px] tabular-nums px-1.5 py-0.5 rounded-md {{ $item['active'] ? 'bg-slate-800 text-slate-200' : 'bg-slate-100 text-slate-500' }}">
                                    {{ $item['count'] }}
                                </span>
                            @endif
                        </a>
                    @endforeach
                </nav>

                <div class="pt-3 mt-3 border-t border-slate-100">
                    <a href="{{ route('portal.index') }}" target="_blank" rel="noopener"
                       class="w-full flex items-center justify-center gap-2 px-3 py-2 text-xs font-semibold text-slate-600 hover:text-blue-700 hover:bg-blue-50/70 rounded-xl transition-colors">
                        Buka Portal Publik UMK &nearr;
                    </a>
                </div>
            </aside>

            <!-- Main Content Area -->
            <main class="flex-1 min-w-0 w-full space-y-6">
                @if (session('success'))
                    <div id="admin-flash-ok" class="px-4 py-3 rounded-xl border bg-emerald-50 border-emerald-200 text-emerald-900 text-sm flex items-center justify-between gap-4 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-600 shrink-0"></span>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.closest('#admin-flash-ok').remove()" class="text-emerald-700 hover:text-emerald-950 font-bold text-xs px-1.5 py-0.5">&times;</button>
                    </div>
                @endif

                @if (session('error'))
                    <div id="admin-flash-err" class="px-4 py-3 rounded-xl border bg-rose-50 border-rose-200 text-rose-900 text-sm flex items-center justify-between gap-4 shadow-xs">
                        <div class="flex items-center gap-2.5">
                            <span class="w-2 h-2 rounded-full bg-rose-600 shrink-0"></span>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.closest('#admin-flash-err').remove()" class="text-rose-700 hover:text-rose-950 font-bold text-xs px-1.5 py-0.5">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="px-4 py-3 rounded-xl border bg-rose-50 border-rose-200 text-rose-900 text-sm space-y-1">
                        <p class="font-semibold">Periksa kembali input Anda:</p>
                        <ul class="list-disc list-inside text-xs space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('admin_content')
            </main>
        </div>
    </div>

    <!-- Global Admin Confirmation Modal -->
    <div id="admin-confirm-modal" class="hidden fixed inset-0 z-50 bg-slate-950/50 backdrop-blur-[2px] flex items-center justify-center p-4" role="dialog" aria-modal="true">
        <div class="bg-white border border-slate-200 rounded-2xl w-full max-w-md p-6 space-y-4 shadow-xl">
            <div class="space-y-1">
                <p class="text-xs font-semibold text-blue-700 uppercase tracking-wide">Konfirmasi Tindakan Admin</p>
                <h3 class="text-lg font-bold text-slate-900">Terapkan Perubahan Data?</h3>
                <p id="admin-confirm-message" class="text-sm text-slate-600">Apakah Anda yakin ingin melanjutkan tindakan ini?</p>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" id="admin-confirm-cancel"
                        class="px-4 py-2 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-xl">
                    Batal
                </button>
                <button type="button" id="admin-confirm-ok"
                        class="px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl">
                    Ya, Lanjutkan
                </button>
            </div>
        </div>
    </div>

    <script>
        (function () {
            const modal = document.getElementById('admin-confirm-modal');
            const msgEl = document.getElementById('admin-confirm-message');
            const cancelBtn = document.getElementById('admin-confirm-cancel');
            const okBtn = document.getElementById('admin-confirm-ok');
            let pendingForm = null;

            function closeModal() {
                modal.classList.add('hidden');
                pendingForm = null;
            }

            cancelBtn?.addEventListener('click', closeModal);
            modal?.addEventListener('click', (e) => {
                if (e.target === modal) closeModal();
            });
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });

            okBtn?.addEventListener('click', () => {
                if (pendingForm) {
                    const formToSubmit = pendingForm;
                    formToSubmit.dataset.confirmed = 'true';
                    closeModal();
                    formToSubmit.submit();
                }
            });

            document.addEventListener('submit', (e) => {
                const form = e.target;
                if (!(form instanceof HTMLFormElement)) return;
                const method = (form.getAttribute('method') || 'GET').toUpperCase();
                if (method === 'GET' || form.dataset.confirmed === 'true') return;

                const methodField = form.querySelector('input[name="_method"]');
                const realMethod = methodField ? methodField.value.toUpperCase() : method;

                let message = form.dataset.confirm;
                if (!message) {
                    if (realMethod === 'DELETE') {
                        message = 'Data yang dihapus tidak dapat dikembalikan. Yakin ingin menghapus data ini?';
                    } else if (realMethod === 'PUT' || realMethod === 'PATCH') {
                        message = 'Simpan dan terapkan perubahan data ini ke database?';
                    } else {
                        message = 'Tambahkan data baru ini ke sistem?';
                    }
                }

                e.preventDefault();
                pendingForm = form;
                msgEl.textContent = message;

                if (realMethod === 'DELETE') {
                    okBtn.className = 'px-4 py-2 text-xs font-semibold text-white bg-rose-700 hover:bg-rose-800 rounded-xl';
                    okBtn.textContent = 'Ya, Hapus';
                } else {
                    okBtn.className = 'px-4 py-2 text-xs font-semibold text-white bg-blue-700 hover:bg-blue-800 rounded-xl';
                    okBtn.textContent = 'Ya, Simpan';
                }

                modal.classList.remove('hidden');
            });
        })();
    </script>
</body>
</html>
