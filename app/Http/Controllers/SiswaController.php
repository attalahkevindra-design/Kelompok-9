<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    // Menampilkan semua siswa
    public function index()
    {
        $daftarSiswa = Siswa::orderBy('id_siswa', 'desc')->get();

        return view('siswa', compact('daftarSiswa'));
    }

    // Menyimpan siswa baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nis' => ['nullable', 'string', 'max:20', 'unique:siswa,nis'],
            'nama_siswa' => ['required', 'string', 'max:155'],
            'kelas_siswa' => ['required', Rule::in(['X', 'XI', 'XII'])],
        ]);

        Siswa::create($validated);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil ditambahkan.');
    }

    // Mengambil detail siswa
    public function show($id)
    {
        $siswa = Siswa::findOrFail($id);

        return response()->json($siswa);
    }

    // Memperbarui data siswa
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $validated = $request->validate([
            'nis' => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('siswa', 'nis')->ignore($siswa->id_siswa, 'id_siswa'),
            ],
            'nama_siswa' => ['required', 'string', 'max:155'],
            'kelas_siswa' => ['required', Rule::in(['X', 'XI', 'XII'])],
        ]);

        $siswa->update($validated);

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    // Menghapus siswa
    public function destroy($id)
    {
        $siswa = Siswa::findOrFail($id);

        // Hapus absensi terkait terlebih dahulu
        $siswa->absens()->delete();

        $siswa->delete();

        return redirect()
            ->route('siswa.index')
            ->with('success', 'Data siswa berhasil dihapus.');
    }
}
