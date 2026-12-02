@extends('layouts.app')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
@php
    // Data contoh sesuai struktur tabel `siswa` dan `absen` di database `absensi_siswa`
    $daftarSiswa = [
        ['id_siswa' => 1, 'nis' => '1001', 'nama_siswa' => 'LION ASLAM MAULANA', 'kelas_siswa' => 'X'],
        ['id_siswa' => 2, 'nis' => '1002', 'nama_siswa' => 'M IHSAN ALL DAFFA', 'kelas_siswa' => 'XI'],
        ['id_siswa' => 3, 'nis' => '1003', 'nama_siswa' => 'M RAFA FADILLAH', 'kelas_siswa' => 'XII'],
        ['id_siswa' => 4, 'nis' => '1004', 'nama_siswa' => 'REYHAN JULVIANTO', 'kelas_siswa' => 'X'],
        ['id_siswa' => 5, 'nis' => '1005', 'nama_siswa' => 'PIRA ADITYA', 'kelas_siswa' => 'XI'],
        ['id_siswa' => 6, 'nis' => '1010', 'nama_siswa' => 'juragan MBG', 'kelas_siswa' => 'XI'],
    ];

    $daftarAbsen = [
        ['id_absen' => 1, 'id_siswa' => 1, 'nis' => '1001', 'nama_siswa' => 'LION ASLAM MAULANA', 'kelas_siswa' => 'X', 'tanggal' => '2026-11-04', 'keterangan' => 'Hadir', 'catatan' => null],
        ['id_absen' => 2, 'id_siswa' => 2, 'nis' => '1002', 'nama_siswa' => 'M IHSAN ALL DAFFA', 'kelas_siswa' => 'XI', 'tanggal' => '2026-11-04', 'keterangan' => 'Izin', 'catatan' => 'Acara keluarga di luar kota'],
        ['id_absen' => 3, 'id_siswa' => 3, 'nis' => '1003', 'nama_siswa' => 'M RAFA FADILLAH', 'kelas_siswa' => 'XII', 'tanggal' => '2026-11-04', 'keterangan' => 'Sakit', 'catatan' => 'Demam, ada surat dokter'],
        ['id_absen' => 4, 'id_siswa' => 4, 'nis' => '1004', 'nama_siswa' => 'REYHAN JULVIANTO', 'kelas_siswa' => 'X', 'tanggal' => '2026-11-04', 'keterangan' => 'Alpa', 'catatan' => 'Tidak ada kabar dari orang tua'],
        ['id_absen' => 5, 'id_siswa' => 5, 'nis' => '1005', 'nama_siswa' => 'PIRA ADITYA', 'kelas_siswa' => 'XI', 'tanggal' => '2026-11-04', 'keterangan' => 'Hadir', 'catatan' => 'Terlambat 15 menit'],
        ['id_absen' => 6, 'id_siswa' => 6, 'nis' => '1010', 'nama_siswa' => 'juragan MBG', 'kelas_siswa' => 'XI', 'tanggal' => '2026-11-03', 'keterangan' => 'Izin', 'catatan' => 'ngantar mbg'],
    ];

    $totalSiswa = count($daftarSiswa);
    $totalAbsen = count($daftarAbsen);
    $totalHadir = count(array_filter($daftarAbsen, fn($a) => $a['keterangan'] === 'Hadir'));
    $totalIzin  = count(array_filter($daftarAbsen, fn($a) => $a['keterangan'] === 'Izin'));
    $totalSakit = count(array_filter($daftarAbsen, fn($a) => $a['keterangan'] === 'Sakit'));
    $totalAlpa  = count(array_filter($daftarAbsen, fn($a) => $a['keterangan'] === 'Alpa'));

    $persenHadir = $totalAbsen > 0 ? round(($totalHadir / $totalAbsen) * 100, 1) : 0;
    $ringCircumference = 150.79;
    $ringOffset = round($ringCircumference * (1 - ($persenHadir / 100)), 2);

    $badgeStyles = [
        'Hadir' => 'bg-emerald-500/10 text-emerald-600 dark:text-emerald-400',
        'Izin'  => 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
        'Sakit' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
        'Alpa'  => 'bg-rose-500/10 text-rose-600 dark:text-rose-400',
    ];
@endphp

<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold tracking-tight">Dashboard Kehadiran</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Rekap presensi siswa SMKN 1 KOTA BENGKULU kelas X, XI, dan XII.</p>
    </div>
    <div class="flex items-center gap-2.5">
        <a href="{{ url('/absensi') }}" class="w-full sm:w-auto text-center px-4 py-2.5 sm:py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-zinc-950 text-xs font-semibold shadow-sm">
            + Input Presensi Hari Ini
        </a>
    </div>
</div>

<!-- Bento 4 Metric Cards (2x2 di HP, 4 kolom di Laptop) -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4">
    <!-- Card 1: Tingkat Kehadiran dengan SVG Ring -->
    <div class="p-4 md:p-5 rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury flex items-center justify-between gap-2">
        <div class="min-w-0">
            <p class="text-[11px] md:text-xs font-medium text-zinc-500 dark:text-zinc-400 truncate">Tingkat Kehadiran</p>
            <p class="text-xl md:text-2xl font-bold font-mono tracking-tight mt-1.5">{{ $persenHadir }}%</p>
            <span class="inline-flex items-center text-[10px] md:text-[11px] font-medium text-emerald-600 dark:text-emerald-400 mt-2">
                {{ $totalAbsen }} log • {{ $totalSiswa }} siswa
            </span>
        </div>
        <svg class="w-11 h-11 md:w-14 md:h-14 shrink-0 -rotate-90" viewBox="0 0 60 60">
            <circle cx="30" cy="30" r="24" stroke="currentColor" stroke-width="5" fill="transparent" class="text-zinc-100 dark:text-zinc-800"/>
            <circle cx="30" cy="30" r="24" stroke="currentColor" stroke-width="5" fill="transparent" stroke-dasharray="{{ $ringCircumference }}" stroke-dashoffset="{{ $ringOffset }}" stroke-linecap="round" class="text-emerald-500"/>
        </svg>
    </div>

    <!-- Card 2: Hadir -->
    <div class="p-4 md:p-5 rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury">
        <div class="flex items-center justify-between gap-1">
            <p class="text-[11px] md:text-xs font-medium text-zinc-500 dark:text-zinc-400">Total Hadir</p>
            <span class="px-1.5 md:px-2 py-0.5 text-[9px] md:text-[10px] font-mono rounded-md bg-emerald-500/10 text-emerald-600 dark:text-emerald-400">HADIR</span>
        </div>
        <p class="text-xl md:text-2xl font-bold font-mono tracking-tight mt-1.5">{{ $totalHadir }} <span class="text-xs font-normal text-zinc-400">/ {{ $totalAbsen }}</span></p>
        <p class="text-[10px] md:text-[11px] text-zinc-500 mt-2">Tercatat hadir di sistem</p>
    </div>

    <!-- Card 3: Izin & Sakit -->
    <div class="p-4 md:p-5 rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury">
        <div class="flex items-center justify-between gap-1">
            <p class="text-[11px] md:text-xs font-medium text-zinc-500 dark:text-zinc-400">Izin & Sakit</p>
            <span class="px-1.5 md:px-2 py-0.5 text-[9px] md:text-[10px] font-mono rounded-md bg-amber-500/10 text-amber-600 dark:text-amber-400">IZIN</span>
        </div>
        <p class="text-xl md:text-2xl font-bold font-mono tracking-tight mt-1.5">{{ $totalIzin + $totalSakit }}</p>
        <p class="text-[10px] md:text-[11px] text-zinc-500 mt-2">{{ $totalIzin }} Izin • {{ $totalSakit }} Sakit</p>
    </div>

    <!-- Card 4: Alpa -->
    <div class="p-4 md:p-5 rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury">
        <div class="flex items-center justify-between gap-1">
            <p class="text-[11px] md:text-xs font-medium text-zinc-500 dark:text-zinc-400">Tanpa Keterangan</p>
            <span class="px-1.5 md:px-2 py-0.5 text-[9px] md:text-[10px] font-mono rounded-md bg-rose-500/10 text-rose-600 dark:text-rose-400">ALPA</span>
        </div>
        <p class="text-xl md:text-2xl font-bold font-mono tracking-tight mt-1.5">{{ $totalAlpa }}</p>
        <p class="text-[10px] md:text-[11px] text-rose-600 dark:text-rose-400 mt-2">Perlu tindak lanjut wali kelas</p>
    </div>
</div>

<!-- Riwayat Presensi -->
<div class="rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury overflow-hidden">
    <!-- Header & Filter (1 baris rapi di Laptop, 2 kolom + cari di HP) -->
    <div class="p-4 md:p-5 border-b border-zinc-200/80 dark:border-zinc-800/80 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-semibold">Riwayat Log Presensi</h2>
            <p class="text-xs text-zinc-500">Daftar log kehadiran terbaru yang tercatat pada sistem.</p>
        </div>
        <div class="grid grid-cols-2 md:flex md:flex-wrap items-center gap-2">
            <select id="dashFilterKelas" onchange="filterDash()" class="px-3 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                <option value="">Semua Kelas</option>
                <option value="X">Kelas X</option>
                <option value="XI">Kelas XI</option>
                <option value="XII">Kelas XII</option>
            </select>
            <select id="dashFilterKet" onchange="filterDash()" class="px-3 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                <option value="">Semua Keterangan</option>
                <option value="Hadir">Hadir</option>
                <option value="Izin">Izin</option>
                <option value="Sakit">Sakit</option>
                <option value="Alpa">Alpa</option>
            </select>
            <input type="text" id="dashSearch" oninput="filterDash()" placeholder="Cari NIS, nama, atau catatan..." class="col-span-2 md:w-56 px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
        </div>
    </div>

    <!-- TAMPILAN LAPTOP / DESKTOP: Tabel HTML Asli -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse" id="dashTable">
            <thead>
                <tr class="border-b border-zinc-200/80 dark:border-zinc-800 text-[11px] font-mono uppercase text-zinc-400 bg-zinc-50/50 dark:bg-zinc-900/40">
                    <th class="py-3 px-5">NIS</th>
                    <th class="py-3 px-5">Nama Siswa</th>
                    <th class="py-3 px-5">Kelas</th>
                    <th class="py-3 px-5">Tanggal</th>
                    <th class="py-3 px-5">Keterangan</th>
                    <th class="py-3 px-5">Catatan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-200/60 dark:divide-zinc-800/60 text-xs">
                @foreach($daftarAbsen as $a)
                <tr class="dash-row hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40" data-kelas="{{ $a['kelas_siswa'] }}" data-keterangan="{{ $a['keterangan'] }}">
                    <td class="py-3.5 px-5 font-mono text-zinc-500">{{ $a['nis'] ?? '-' }}</td>
                    <td class="py-3.5 px-5 font-medium">{{ $a['nama_siswa'] }}</td>
                    <td class="py-3.5 px-5 font-mono">
                        <span class="px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">{{ $a['kelas_siswa'] }}</span>
                    </td>
                    <td class="py-3.5 px-5 font-mono text-zinc-500">{{ $a['tanggal'] }}</td>
                    <td class="py-3.5 px-5">
                        <span class="px-2.5 py-1 rounded-full text-[11px] font-medium {{ $badgeStyles[$a['keterangan']] ?? 'bg-zinc-100 text-zinc-600' }}">
                            {{ $a['keterangan'] }}
                        </span>
                    </td>
                    <td class="py-3.5 px-5 text-zinc-500 dark:text-zinc-400">{{ $a['catatan'] ?: '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- TAMPILAN HP (< 768px): Kartu Per Siswa -->
    <div class="md:hidden divide-y divide-zinc-200/60 dark:divide-zinc-800/60" id="dashCards">
        @foreach($daftarAbsen as $a)
        <div class="dash-card p-4 space-y-2.5" data-kelas="{{ $a['kelas_siswa'] }}" data-keterangan="{{ $a['keterangan'] }}">
            <div class="flex items-start justify-between gap-2">
                <div class="min-w-0">
                    <p class="font-semibold text-sm text-zinc-900 dark:text-zinc-100 leading-snug">{{ $a['nama_siswa'] }}</p>
                    <div class="flex flex-wrap items-center gap-1.5 mt-1 text-[11px] font-mono text-zinc-500">
                        <span>NIS {{ $a['nis'] ?? '-' }}</span>
                        <span>•</span>
                        <span class="px-1.5 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">Kelas {{ $a['kelas_siswa'] }}</span>
                        <span>•</span>
                        <span>{{ $a['tanggal'] }}</span>
                    </div>
                </div>
                <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-medium {{ $badgeStyles[$a['keterangan']] ?? 'bg-zinc-100 text-zinc-600' }}">
                    {{ $a['keterangan'] }}
                </span>
            </div>
            @if($a['catatan'])
            <p class="text-xs text-zinc-500 dark:text-zinc-400 bg-zinc-50 dark:bg-zinc-900/70 px-3 py-2 rounded-xl">
                <span class="font-medium text-zinc-600 dark:text-zinc-300">Catatan:</span> {{ $a['catatan'] }}
            </p>
            @endif
        </div>
        @endforeach
    </div>

    <div id="dashEmpty" class="hidden p-8 text-center text-xs text-zinc-400">
        Tidak ada data presensi yang cocok dengan filter.
    </div>
</div>

@push('scripts')
<script>
function filterDash() {
    const q = document.getElementById('dashSearch').value.toLowerCase();
    const kelas = document.getElementById('dashFilterKelas').value;
    const ket = document.getElementById('dashFilterKet').value;
    let visibleCount = 0;

    document.querySelectorAll('#dashTable tbody tr.dash-row').forEach(r => {
        const show = r.innerText.toLowerCase().includes(q)
            && (!kelas || r.dataset.kelas === kelas)
            && (!ket || r.dataset.keterangan === ket);
        r.style.display = show ? '' : 'none';
        if (show) visibleCount++;
    });

    document.querySelectorAll('#dashCards .dash-card').forEach(c => {
        const show = c.innerText.toLowerCase().includes(q)
            && (!kelas || c.dataset.kelas === kelas)
            && (!ket || c.dataset.keterangan === ket);
        c.style.display = show ? '' : 'none';
    });

    document.getElementById('dashEmpty').classList.toggle('hidden', visibleCount > 0);
}
</script>
@endpush
@endsection
