@extends('layouts.app')

@section('title', 'Data Siswa')
@section('breadcrumb', 'Data Siswa')

@section('content')


<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-xl md:text-2xl font-bold tracking-tight">Direktori Master Siswa</h1>
        <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">Kelola daftar siswa SMKN 1 KOTA BENGKULU kelas X, XI, dan XII.</p>
    </div>
    <button type="button" onclick="openSiswaModal('add')" class="w-full sm:w-auto px-4 py-2.5 sm:py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 dark:bg-zinc-100 dark:hover:bg-zinc-200 text-white dark:text-zinc-950 text-xs font-semibold shadow-sm">
        + Tambah Siswa Baru
    </button>
</div>

<!-- Daftar Siswa -->
<div class="rounded-2xl bg-white dark:bg-[#121215] border border-zinc-200/80 dark:border-zinc-800/80 shadow-luxury overflow-hidden">
    <!-- Header & Filter (1 baris rapi di Laptop, stacked di HP) -->
    <div class="p-4 md:p-5 border-b border-zinc-200/80 dark:border-zinc-800/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <h2 class="text-sm font-semibold">Daftar Siswa Terdaftar</h2>
            <span id="siswaTotalBadge" class="px-2 py-0.5 text-[11px] font-mono rounded-full bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-300">{{ count($daftarSiswa) }} siswa</span>
        </div>
        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2">
            <select id="siswaFilterKelas" onchange="renderSiswa()" class="px-3 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                <option value="">Semua Kelas</option>
                <option value="X">Kelas X</option>
                <option value="XI">Kelas XI</option>
                <option value="XII">Kelas XII</option>
            </select>
            <input type="text" id="siswaSearch" oninput="renderSiswa()" placeholder="Cari NIS atau nama siswa..." class="sm:w-56 px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
        </div>
    </div>

    <!-- TAMPILAN LAPTOP / DESKTOP: Tabel HTML Asli -->
    <div class="hidden md:block overflow-x-auto">
        <table class="w-full text-left border-collapse" id="siswaTable">
            <thead>
                <tr class="border-b border-zinc-200/80 dark:border-zinc-800 text-[11px] font-mono uppercase text-zinc-400 bg-zinc-50/50 dark:bg-zinc-900/40">
                    <th class="py-3 px-5">NIS</th>
                    <th class="py-3 px-5">Nama Siswa</th>
                    <th class="py-3 px-5">Kelas</th>
                    <th class="py-3 px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody id="siswaTableBody" class="divide-y divide-zinc-200/60 dark:divide-zinc-800/60 text-xs">
            </tbody>
        </table>
    </div>

    <!-- TAMPILAN HP (< 768px): Kartu Per Siswa -->
    <div id="siswaCards" class="md:hidden divide-y divide-zinc-200/60 dark:divide-zinc-800/60">
    </div>

    <div id="siswaEmpty" class="hidden p-8 text-center text-xs text-zinc-400">
        Tidak ada data siswa yang cocok.
    </div>
</div>

<!-- MODAL TAMBAH / EDIT SISWA (Bottom-sheet di HP, Centered Modal di Laptop) -->
<div id="siswaModal" onclick="if (event.target === this) closeSiswaModal()" class="fixed inset-0 z-50 hidden items-end sm:items-center justify-center bg-zinc-950/40 backdrop-blur-sm sm:p-4">
    <div class="w-full sm:max-w-md rounded-t-2xl sm:rounded-2xl border-t sm:border border-zinc-200 dark:border-zinc-800 bg-white dark:bg-[#141418] shadow-2xl overflow-hidden pb-[env(safe-area-inset-bottom)]">
        <div class="px-5 py-4 border-b border-zinc-200/80 dark:border-zinc-800 flex items-center justify-between">
            <h3 id="siswaModalTitle" class="text-sm font-semibold">Tambah Siswa Baru</h3>
            <button type="button" onclick="closeSiswaModal()" aria-label="Tutup modal" class="p-1.5 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-500 hover:text-zinc-800 dark:hover:text-zinc-200">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
            </button>
        </div>

        <form id="siswaForm"
      method="POST"
      action="{{ route('siswa.store') }}"
      class="p-5 space-y-4">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" id="inputIdSiswa" name="id_siswa">

            <div>
                <label for="inputNis" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">NIS <span class="text-[11px] font-normal text-zinc-400">(opsional, unik)</span></label>
                <input type="text" id="inputNis" name="nis" maxlength="20" inputmode="numeric" placeholder="Contoh: 1011" class="w-full px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs font-mono focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label for="inputNamaSiswa" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Nama Siswa <span class="text-rose-500">*</span></label>
                <input type="text" id="inputNamaSiswa" name="nama_siswa" maxlength="155" required placeholder="Masukkan nama lengkap siswa" class="w-full px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
            </div>

            <div>
                <label for="inputKelasSiswa" class="block text-xs font-medium text-zinc-700 dark:text-zinc-300 mb-1.5">Kelas <span class="text-rose-500">*</span></label>
                <select id="inputKelasSiswa" name="kelas_siswa" required class="w-full px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-900 text-sm md:text-xs focus:outline-none focus:border-emerald-500">
                    <option value="X">X</option>
                    <option value="XI">XI</option>
                    <option value="XII">XII</option>
                </select>
            </div>

            <div class="pt-2 grid grid-cols-2 sm:flex sm:items-center sm:justify-end gap-2">
                <button type="button" onclick="closeSiswaModal()" class="px-3.5 py-2.5 md:py-2 rounded-xl border border-zinc-200 dark:border-zinc-800 text-xs font-medium text-zinc-600 dark:text-zinc-400 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    Batal
                </button>
                <button type="submit" class="px-4 py-2.5 md:py-2 rounded-xl bg-zinc-900 hover:bg-zinc-800 dark:bg-emerald-500 dark:hover:bg-emerald-400 text-white dark:text-zinc-950 text-xs font-semibold shadow-sm">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let siswaData = @json($daftarSiswa);
let editingId = null;
let nextSiswaId = siswaData.reduce((max, s) => Math.max(max, s.id_siswa), 0) + 1;

function renderSiswa() {
    const q = document.getElementById('siswaSearch').value.toLowerCase();
    const kelas = document.getElementById('siswaFilterKelas').value;

    const filtered = siswaData.filter(s => {
        const text = `${s.nis || ''} ${s.nama_siswa} ${s.kelas_siswa}`.toLowerCase();
        return text.includes(q) && (!kelas || s.kelas_siswa === kelas);
    });

    const tbody = document.getElementById('siswaTableBody');
    const cards = document.getElementById('siswaCards');
    tbody.innerHTML = '';
    cards.innerHTML = '';

    filtered.forEach(s => {
        // 1. Baris Tabel (Desktop)
        const tr = document.createElement('tr');
        tr.className = 'hover:bg-zinc-50/80 dark:hover:bg-zinc-800/40';

        const tdNis = document.createElement('td');
        tdNis.className = 'py-3.5 px-5 font-mono text-zinc-500';
        tdNis.textContent = s.nis || '-';

        const tdNama = document.createElement('td');
        tdNama.className = 'py-3.5 px-5 font-medium';
        tdNama.textContent = s.nama_siswa;

        const tdKelas = document.createElement('td');
        tdKelas.className = 'py-3.5 px-5 font-mono';
        const badgeKelas = document.createElement('span');
        badgeKelas.className = 'px-2 py-0.5 rounded-md bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300';
        badgeKelas.textContent = s.kelas_siswa;
        tdKelas.appendChild(badgeKelas);

        const tdAksi = document.createElement('td');
        tdAksi.className = 'py-3.5 px-5 text-right space-x-3';

        const btnEdit = document.createElement('button');
        btnEdit.type = 'button';
        btnEdit.className = 'text-zinc-500 hover:text-zinc-900 dark:hover:text-white font-medium';
        btnEdit.textContent = 'Edit';
        btnEdit.onclick = () => openSiswaModal('edit', s.id_siswa);

        const btnHapus = document.createElement('button');
        btnHapus.type = 'button';
        btnHapus.className = 'text-rose-500 hover:text-rose-600 dark:hover:text-rose-400 font-medium';
        btnHapus.textContent = 'Hapus';
        btnHapus.onclick = () => deleteSiswa(s.id_siswa);

        tdAksi.append(btnEdit, btnHapus);
        tr.append(tdNis, tdNama, tdKelas, tdAksi);
        tbody.appendChild(tr);

        // 2. Kartu Siswa (HP)
        const card = document.createElement('div');
        card.className = 'p-4 flex items-center justify-between gap-3';

        const info = document.createElement('div');
        info.className = 'min-w-0';

        const namaEl = document.createElement('p');
        namaEl.className = 'font-semibold text-sm text-zinc-900 dark:text-zinc-100 truncate';
        namaEl.textContent = s.nama_siswa;

        const meta = document.createElement('div');
        meta.className = 'flex items-center gap-2 mt-1 text-[11px] font-mono text-zinc-500';

        const nisSpan = document.createElement('span');
        nisSpan.textContent = `NIS ${s.nis || '-'}`;

        const dot = document.createElement('span');
        dot.textContent = '•';

        const kelasSpan = document.createElement('span');
        kelasSpan.className = 'px-1.5 py-0.5 rounded bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300';
        kelasSpan.textContent = `Kelas ${s.kelas_siswa}`;

        meta.append(nisSpan, dot, kelasSpan);
        info.append(namaEl, meta);

        const actions = document.createElement('div');
        actions.className = 'shrink-0 flex items-center gap-1.5';

        const mEdit = document.createElement('button');
        mEdit.type = 'button';
        mEdit.className = 'px-3 py-1.5 rounded-lg bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300 font-medium text-xs';
        mEdit.textContent = 'Edit';
        mEdit.onclick = () => openSiswaModal('edit', s.id_siswa);

        const mHapus = document.createElement('button');
        mHapus.type = 'button';
        mHapus.className = 'px-3 py-1.5 rounded-lg bg-rose-500/10 text-rose-600 dark:text-rose-400 font-medium text-xs';
        mHapus.textContent = 'Hapus';
        mHapus.onclick = () => deleteSiswa(s.id_siswa);

        actions.append(mEdit, mHapus);
        card.append(info, actions);
        cards.appendChild(card);
    });

    document.getElementById('siswaTotalBadge').textContent = `${filtered.length} siswa`;
    document.getElementById('siswaEmpty').classList.toggle('hidden', filtered.length > 0);
}

function openSiswaModal(mode, id = null) {
    editingId = mode === 'edit' ? id : null;
    const modal = document.getElementById('siswaModal');
    const title = document.getElementById('siswaModalTitle');
    const form = document.getElementById('siswaForm');

    if (mode === 'edit') {
        const s = siswaData.find(item => item.id_siswa === id);
        if (!s) return;
        title.textContent = 'Edit Data Siswa';
        document.getElementById('inputIdSiswa').value = s.id_siswa;
        document.getElementById('inputNis').value = s.nis || '';
        document.getElementById('inputNamaSiswa').value = s.nama_siswa;
        document.getElementById('inputKelasSiswa').value = s.kelas_siswa;
            form.action = `/siswa/${id}`;
        document.getElementById('formMethod').value = 'PUT';
    } else {
            form.action = "{{ route('siswa.store') }}";
        document.getElementById('formMethod').value = 'POST';
        title.textContent = 'Tambah Siswa Baru';
        document.getElementById('siswaForm').reset();
        document.getElementById('inputIdSiswa').value = '';
            form.reset();
        document.getElementById('inputIdSiswa').value = '';
    }

    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.getElementById('inputNis').focus();
}

function closeSiswaModal() {
    const modal = document.getElementById('siswaModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    editingId = null;
}



function deleteSiswa(id) {
    const s = siswaData.find(item => item.id_siswa === id);
    if (!s) return;
    if (confirm(`Hapus data siswa "${s.nama_siswa}" dari daftar?`)) {
        siswaData = siswaData.filter(item => item.id_siswa !== id);
        renderSiswa();
        showToast(`Data siswa ${s.nama_siswa} dihapus`);
    }
}

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeSiswaModal();
});

renderSiswa();
</script>
@endpush
@endsection
