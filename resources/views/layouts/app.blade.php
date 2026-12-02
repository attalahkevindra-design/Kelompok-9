<!DOCTYPE html>
<html lang="id" class="h-full antialiased">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Dashboard') — E-Absensi SMKN 1 KOTA BENGKULU</title>

    <!-- Google Fonts: Plus Jakarta Sans & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                        mono: ['"JetBrains Mono"', 'monospace'],
                    },
                    boxShadow: {
                        'luxury': '0 1px 2px rgba(0,0,0,0.03), 0 8px 24px -4px rgba(0,0,0,0.04)',
                    }
                }
            }
        }
    </script>
    <style>
        * { transition: background-color 0.15s ease, border-color 0.15s ease; }
        body { -webkit-tap-highlight-color: transparent; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(161, 161, 170, 0.3); border-radius: 9999px; }
    </style>
</head>
<body class="min-h-dvh md:h-full bg-[#FAFAFA] dark:bg-[#09090B] text-zinc-950 dark:text-zinc-50 font-sans selection:bg-emerald-500/20 selection:text-emerald-600">

<div class="flex min-h-dvh md:h-screen md:overflow-hidden">
    <!-- SIDEBAR (Laptop / Desktop >= 768px) -->
    <aside class="hidden md:flex w-64 shrink-0 border-r border-zinc-200/80 dark:border-zinc-800/80 bg-white/80 dark:bg-[#121215]/80 backdrop-blur-xl flex-col justify-between z-20">
        <div>
            <!-- Brand Header -->
            <div class="h-16 px-5 flex items-center border-b border-zinc-200/80 dark:border-zinc-800/80">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-8 h-8 shrink-0 rounded-xl bg-zinc-900 dark:bg-emerald-500 flex items-center justify-center text-white dark:text-zinc-950 font-bold text-xs shadow-sm">
                        S1
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold tracking-tight leading-tight truncate">SMKN 1 KOTA BENGKULU</p>
                        <p class="text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">E-Absensi Siswa</p>
                    </div>
                </div>
            </div>

            <!-- Navigation Links -->
            <nav class="p-3 space-y-1">
                <p class="px-2.5 pt-2 pb-1.5 text-[10px] font-mono uppercase tracking-wider text-zinc-400">Menu Utama</p>

                <a href="{{ url('/dashboard') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium {{ request()->is('dashboard') || request()->is('/') ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-950 shadow-sm' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/60' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ url('/absensi') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium {{ request()->is('absensi*') ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-950 shadow-sm' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/60' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
                    <span>Input Presensi</span>
                </a>

                <a href="{{ url('/siswa') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-xs font-medium {{ request()->is('siswa*') ? 'bg-zinc-900 text-white dark:bg-zinc-100 dark:text-zinc-950 shadow-sm' : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800/60' }}">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Data Siswa</span>
                </a>
            </nav>
        </div>

        <div class="p-4 border-t border-zinc-200/80 dark:border-zinc-800/80">
            <p class="text-[11px] text-zinc-400 leading-relaxed">Sistem Presensi Siswa<br>SMKN 1 KOTA BENGKULU</p>
        </div>
    </aside>

    <!-- MAIN WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0 md:overflow-hidden">
        <!-- TOPBAR -->
        <header class="sticky top-0 md:static h-14 md:h-16 shrink-0 border-b border-zinc-200/80 dark:border-zinc-800/80 bg-white/85 md:bg-white/75 dark:bg-[#121215]/85 md:dark:bg-[#121215]/75 backdrop-blur-xl px-4 md:px-6 flex items-center justify-between gap-3 z-20">
            <!-- Mobile Brand + Page Title (< 768px) -->
            <div class="flex items-center gap-2.5 min-w-0 md:hidden">
                <div class="w-8 h-8 shrink-0 rounded-xl bg-zinc-900 dark:bg-emerald-500 flex items-center justify-center text-white dark:text-zinc-950 font-bold text-xs shadow-sm">
                    S1
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold tracking-tight leading-tight truncate">SMKN 1 KOTA BENGKULU</p>
                    <p class="text-[11px] text-zinc-500 dark:text-zinc-400 truncate">@yield('breadcrumb', 'Dashboard')</p>
                </div>
            </div>

            <!-- Desktop Breadcrumb (>= 768px) -->
            <div class="hidden md:flex items-center gap-2 text-xs text-zinc-500 dark:text-zinc-400">
                <span class="font-medium text-zinc-900 dark:text-zinc-200">SMKN 1 KOTA BENGKULU</span>
                <span>/</span>
                <span>@yield('breadcrumb', 'Dashboard')</span>
            </div>

            <!-- Theme Toggle -->
            <button type="button" onclick="toggleTheme()" aria-label="Ganti tema terang atau gelap" class="p-2 rounded-xl border border-zinc-200/80 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800 text-zinc-600 dark:text-zinc-300 shrink-0 active:scale-95 transition-transform">
                <svg id="iconMoon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                <svg id="iconSun" class="hidden" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
            </button>
        </header>

        <!-- PAGE CONTENT -->
        <main class="flex-1 md:overflow-y-auto px-4 py-5 md:p-6 lg:p-8 pb-24 md:pb-8">
            <div class="max-w-7xl mx-auto space-y-5 md:space-y-6">
                @yield('content')
            </div>
        </main>
    </div>
</div>

<!-- BOTTOM NAVIGATION BAR (Khusus HP < 768px) -->
<nav aria-label="Navigasi Mobile" class="fixed bottom-0 inset-x-0 z-30 md:hidden border-t border-zinc-200/80 dark:border-zinc-800/80 bg-white/95 dark:bg-[#121215]/95 backdrop-blur-xl pb-[env(safe-area-inset-bottom)]">
    <div class="grid grid-cols-3 h-16 max-w-md mx-auto">
        <a href="{{ url('/dashboard') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->is('dashboard') || request()->is('/') ? 'text-zinc-950 dark:text-emerald-400 font-semibold' : 'text-zinc-500 dark:text-zinc-400' }}">
            <span class="px-3.5 py-1 rounded-full {{ request()->is('dashboard') || request()->is('/') ? 'bg-zinc-900/10 dark:bg-emerald-500/15' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg>
            </span>
            <span>Dashboard</span>
        </a>

        <a href="{{ url('/absensi') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->is('absensi*') ? 'text-zinc-950 dark:text-emerald-400 font-semibold' : 'text-zinc-500 dark:text-zinc-400' }}">
            <span class="px-3.5 py-1 rounded-full {{ request()->is('absensi*') ? 'bg-zinc-900/10 dark:bg-emerald-500/15' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </span>
            <span>Presensi</span>
        </a>

        <a href="{{ url('/siswa') }}" class="flex flex-col items-center justify-center gap-1 text-[11px] font-medium {{ request()->is('siswa*') ? 'text-zinc-950 dark:text-emerald-400 font-semibold' : 'text-zinc-500 dark:text-zinc-400' }}">
            <span class="px-3.5 py-1 rounded-full {{ request()->is('siswa*') ? 'bg-zinc-900/10 dark:bg-emerald-500/15' : '' }}">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
            </span>
            <span>Siswa</span>
        </a>
    </div>
</nav>

<!-- TOAST NOTIFICATION -->
<div id="toastBox" class="fixed bottom-20 left-4 right-4 md:left-auto md:right-5 md:bottom-5 z-50 hidden items-center justify-center md:justify-start gap-2.5 px-4 py-3 rounded-xl bg-zinc-900 dark:bg-zinc-100 text-white dark:text-zinc-950 text-xs font-medium shadow-xl">
    <span class="w-2 h-2 shrink-0 rounded-full bg-emerald-400 dark:bg-emerald-600"></span>
    <span id="toastMessage">Berhasil disimpan</span>
</div>

<script>
    function syncThemeIcon() {
        const isDark = document.documentElement.classList.contains('dark');
        document.getElementById('iconMoon').classList.toggle('hidden', isDark);
        document.getElementById('iconSun').classList.toggle('hidden', !isDark);
    }
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }
    syncThemeIcon();

    function toggleTheme() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        syncThemeIcon();
    }

    let toastTimer;
    function showToast(msg) {
        const box = document.getElementById('toastBox');
        document.getElementById('toastMessage').textContent = msg;
        box.classList.remove('hidden');
        box.classList.add('flex');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            box.classList.add('hidden');
            box.classList.remove('flex');
        }, 2800);
    }
</script>
@stack('scripts')
</body>
</html>
