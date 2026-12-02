@extends('layouts.app')

@section('title', 'Input Presensi')
@section('breadcrumb', 'Input Presensi')

@section('content')
@php
    // Daftar siswa & contoh data presensi tanggal 2026-11-04 sesuai tabel `siswa` dan `absen`
    $daftarSiswa = [
        ['id_siswa' => 1, 'nis' => '1001', 'nama_siswa' => 'LION ASLAM MAULANA', 'kelas_siswa' => 'X', 'keterangan' => 'Hadir', 'catatan' => ''],
        ['id_siswa' => 2, 'nis' => '1002', 'nama_siswa' => 'M IHSAN ALL DAFFA', 'kelas_siswa' => 'XI', 'keterangan' => 'Izin', 'catatan' => 'Acara keluarga di luar kota'],
        ['id_siswa' => 3, 'nis' => '1003', 'nama_siswa' => 'M RAFA FADILLAH', 'kelas_siswa' => 'XII', 'keterangan' => 'Sakit', 'catatan' => 'Demam, ada surat dokter'],
        ['id_siswa' => 4, 'nis' => '1004', 'nama_siswa' => 'REYHAN JULVIANTO', 'kelas_siswa' => 'X', 'keterangan' => 'Alpa', 'catatan' => 'Tidak ada kabar dari orang tua'],
        ['id_siswa' => 5, 'nis' => '1005', 'nama_siswa' => 'PIRA ADITYA', 'kelas_siswa' => 'XI', 'keterangan' => 'Hadir', 'catatan' => 'Terlambat 15 menit'],
        ['id_siswa' => 6, 'nis' => '1010', 'nama_siswa' => 'juragan MBG', 'kelas_siswa' => 'XI', 'keterangan' => 'Hadir', 'catatan' => ''],
    ];

    $statusStyles = [
        'Hadir' => 'peer-checked:text-emerald-600 dark:peer-checked:text-emerald-400',
        'Izin'  => 'peer-checked:text-sky-600 dark:peer-checked:text-sky-400',
        'Sakit' => 'peer-checked:text-amber-600 dark:peer-checked:text-amber-400',
        'Alpa'  => 'peer-checked:text-rose-600 dark:peer-checked:text-rose-400',
    ];
@endphp

<form id="presensiForm"
      method="POST"
      action="{{ route('absen.store') }}"
      class="space-y-5 md:space-y-6">
    @csrf

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl md:text-2xl font-bold tracking-tight">Lembar Presensi Harian</h1>
            <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Pilih tanggal, tentukan status kehadiran (Hadir, Izin, Sakit, Alpa), lalu simpan.</p>
        </div>
        <div class="grid grid-cols-2 sm:flex items-center gap-2.5">
            <button type="button" onclick="markAllPresent()" class="px-3.5 py-2.5 sm:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 hover:bg-zinc-50 dark:hover:bg-zinc-800 text-xs font-medium">
                ✓ Tandai Semua Hadir
            </button>
            <button type="submit" class="px-4 py-2.5 sm:py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-semibold shadow-sm">
                Simpan Presensi
            </button>
        </div>
    </div>

    <!-- Filter Tanggal, Kelas & Ringkasan Live -->
    <div class="p-4 rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury flex flex-col lg:flex-row lg:items-center justify-between gap-3.5">
        <div class="grid grid-cols-2 sm:flex sm:items-center gap-3">
            <div>
                <label for="tanggalPresensi" class="block text-[10px] font-mono uppercase text-zinc-400 mb-1">Tanggal Presensi</label>
                <input type="date" id="tanggalPresensi"
                name="tanggal"
                value="{{ $tanggal }}"
    required class="w-full px-3 py-2 md:py-1.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs font-mono focus:outline-none focus:border-emerald-500">
            </div>
            <div>
                <label for="filterKelasAbsen" class="block text-[10px] font-mono uppercase text-zinc-400 mb-1">Filter Kelas</label>
                <select id="filterKelasAbsen" onchange="filterAbsenTable()" class="w-full px-3 py-2 md:py-1.5 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                    <option value="">Semua Kelas</option>
                    <option value="X">Kelas X</option>
                    <option value="XI">Kelas XI</option>
                    <option value="XII">Kelas XII</option>
                </select>
            </div>
        </div>

        <!-- Ringkasan Status Real-time -->
        <div class="grid grid-cols-4 sm:flex sm:items-center gap-1.5 sm:gap-2 text-[11px] sm:text-xs font-mono text-center">
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-emerald-500/10 text-emerald-600 dark:text-emerald-400"><span class="hidden sm:inline">Hadir: </span><span class="sm:hidden">H:</span><strong id="countHadir">0</strong></span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-sky-500/10 text-sky-600 dark:text-sky-400"><span class="hidden sm:inline">Izin: </span><span class="sm:hidden">I:</span><strong id="countIzin">0</strong></span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-amber-500/10 text-amber-600 dark:text-amber-400"><span class="hidden sm:inline">Sakit: </span><span class="sm:hidden">S:</span><strong id="countSakit">0</strong></span>
            <span class="px-2.5 py-1.5 sm:py-1 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400"><span class="hidden sm:inline">Alpa: </span><span class="sm:hidden">A:</span><strong id="countAlpa">0</strong></span>
        </div>
    </div>

    <!-- Tabel Presensi (Tabel HTML Asli di Laptop >= 768px, Kartu di HP < 768px) -->
    <div class="rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury overflow-hidden">
        <div class="md:overflow-x-auto">
            <table class="w-full text-left border-collapse block md:table" id="absenTable">
                <thead class="hidden md:table-header-group">
                    <tr class="border-b border-zinc-200/80 dark:border-zinc-800 text-[11px] font-mono uppercase text-zinc-400 bg-zinc-50/50 dark:bg-zinc-900/40">
                        <th class="py-3 px-5">NIS</th>
                        <th class="py-3 px-5">Nama Siswa</th>
                        <th class="py-3 px-5">Kelas</th>
                        <th class="py-3 px-5">Keterangan</th>
                        <th class="py-3 px-5">Catatan</th>
                    </tr>
                </thead>
                <tbody class="block md:table-row-group divide-y divide-zinc-200/60 dark:divide-zinc-800/60 text-xs">
                    @foreach($daftarSiswa as $s)
                    <tr class="absen-row block md:table-row p-4 md:p-0 space-y-3 md:space-y-0 hover:bg-zinc-50/60 dark:hover:bg-zinc-800/30" data-kelas="{{ $s['kelas_siswa'] }}">
                        <!-- NIS (Desktop) + Hidden ID -->
                        <td class="hidden md:table-cell py-3.5 px-5 font-mono text-zinc-500">
                            {{ $s['nis'] ?? '-' }}
                            <input type="hidden" name="absen[{{ $s['id_siswa'] }}][id_siswa]" value="{{ $s['id_siswa'] }}">
                        </td>

                        <!-- Nama Siswa (Desktop) / Header Kartu (HP) -->
                        <td class="block md:table-cell md:py-3.5 md:px-5 font-medium">
                            <div class="flex items-start justify-between gap-2 md:block">
                                <div class="min-w-0">
                                    <p class="font-semibold md:font-medium text-sm md:text-xs text-zinc-900 dark:text-zinc-100 leading-snug">{{ $s['nama_siswa'] }}</p>
                                    <p class="md:hidden text-[11px] font-mono text-zinc-500 mt-0.5">NIS {{ $s['nis'] ?? '-' }}</p>
                                </div>
                                <span class="md:hidden shrink-0 px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 text-[11px] font-mono">
                                    Kelas {{ $s['kelas_siswa'] }}
                                </span>
                            </div>
                        </td>

                        <!-- Kelas (Desktop) -->
                        <td class="hidden md:table-cell py-3.5 px-5 font-mono">
                            <span class="px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">{{ $s['kelas_siswa'] }}</span>
                        </td>

                        <!-- Keterangan Radio -->
                        <td class="block md:table-cell md:py-3.5 md:px-5">
                            <div class="grid grid-cols-4 md:inline-flex p-1 rounded-xl bg-zinc-100 dark:bg-zinc-900 border border-zinc-200/70 dark:border-zinc-800 gap-1">
                                @foreach(['Hadir', 'Izin', 'Sakit', 'Alpa'] as $st)
                                <label class="cursor-pointer">
                                    <input type="radio"
                                           name="absen[{{ $s['id_siswa'] }}][keterangan]"
                                           value="{{ $st }}"
                                           onchange="updateAbsenSummary()"
                                           class="peer sr-only status-radio"
                                           {{ $s['keterangan'] === $st ? 'checked' : '' }}>
                                    <span class="block text-center px-2 py-2 md:py-1 md:px-2.5 rounded-lg text-xs md:text-[11px] font-medium text-zinc-500 peer-checked:bg-white dark:peer-checked:bg-zinc-800 peer-checked:shadow-sm {{ $statusStyles[$st] }}">
                                        {{ $st }}
                                    </span>
                                </label>
                                @endforeach
                            </div>
                        </td>

                        <!-- Catatan -->
                        <td class="block md:table-cell md:py-3.5 md:px-5">
                            <input type="text"
                                   name="absen[{{ $s['id_siswa'] }}][catatan]"
                                   value="{{ $s['catatan'] }}"
                                   maxlength="255"
                                   placeholder="Catatan (opsional)..."
                                   class="w-full md:min-w-[180px] px-3 py-2 md:py-1.5 rounded-xl md:rounded-lg border border-zinc-200 dark:border-zinc-800 bg-zinc-50/50 md:bg-transparent dark:bg-zinc-900/50 md:dark:bg-transparent text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</form>

@push('scripts')
<script>
function updateAbsenSummary() {
    const counts = { Hadir: 0, Izin: 0, Sakit: 0, Alpa: 0 };
    document.querySelectorAll('#absenTable tbody tr.absen-row').forEach(row => {
        if (row.style.display === 'none') return;
        const checked = row.querySelector('.status-radio:checked');
        if (checked && counts.hasOwnProperty(checked.value)) {
            counts[checked.value]++;
        }
    });
    document.getElementById('countHadir').textContent = counts.Hadir;
    document.getElementById('countIzin').textContent = counts.Izin;
    document.getElementById('countSakit').textContent = counts.Sakit;
    document.getElementById('countAlpa').textContent = counts.Alpa;
}

function filterAbsenTable() {
    const kelas = document.getElementById('filterKelasAbsen').value;
    document.querySelectorAll('#absenTable tbody tr.absen-row').forEach(row => {
        row.style.display = (!kelas || row.dataset.kelas === kelas) ? '' : 'none';
    });
    updateAbsenSummary();
}

function markAllPresent() {
    document.querySelectorAll('#absenTable tbody tr.absen-row').forEach(row => {
        if (row.style.display === 'none') return;
        const radioHadir = row.querySelector('.status-radio[value="Hadir"]');
        if (radioHadir) radioHadir.checked = true;
    });
    updateAbsenSummary();
    showToast('Seluruh siswa yang tampil ditandai Hadir');
}

function handleSavePresensi(e) {
    e.preventDefault();
    const tanggal = document.getElementById('tanggalPresensi').value;
    showToast(`Presensi tanggal ${tanggal} berhasil disimpan!`);
}

updateAbsenSummary();
</script>
@endpush
@endsection
