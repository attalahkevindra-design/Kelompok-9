<?php

namespace App\Http\Controllers;

use App\Models\Absen;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AbsenController extends Controller
{
    // Menampilkan halaman absensi
    public function index(Request $request)
    {
        $tanggal = $request->input('tanggal', now()->toDateString());

        $daftarSiswa = Siswa::with([
            'absens' => function ($query) use ($tanggal) {
                $query->whereDate('tanggal', $tanggal);
            }
        ])->orderBy('nama_siswa')->get()
          ->map(function ($siswa) {
              $absen = $siswa->absens->first();

              return [
                  'id_siswa' => $siswa->id_siswa,
                  'nis' => $siswa->nis,
                  'nama_siswa' => $siswa->nama_siswa,
                  'kelas_siswa' => $siswa->kelas_siswa,
                  'keterangan' => $absen?->keterangan ?? 'Hadir',
                  'catatan' => $absen?->catatan ?? '',
              ];
          });

        return view('absensi', compact('daftarSiswa', 'tanggal'));
    }

    // Menyimpan data absensi
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'absen' => ['required', 'array'],
            'absen.*.id_siswa' => ['required', 'exists:siswa,id_siswa'],
            'absen.*.keterangan' => [
                'required',
                Rule::in(['Hadir', 'Izin', 'Sakit', 'Alpa']),
            ],
            'absen.*.catatan' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated) {
            foreach ($validated['absen'] as $data) {
                Absen::updateOrCreate(
                    [
                        'id_siswa' => $data['id_siswa'],
                        'tanggal' => $validated['tanggal'],
                    ],
                    [
                        'keterangan' => $data['keterangan'],
                        'catatan' => $data['catatan'] ?? null,
                    ]
                );
            }
        });

        return redirect()
            ->route('absen.index', ['tanggal' => $validated['tanggal']])
            ->with('success', 'Data absensi berhasil disimpan.');
    }

    // Menampilkan riwayat absensi
    public function show($id)
    {
        $absen = Absen::with('siswa')->findOrFail($id);

        return response()->json($absen);
    }

    // Memperbarui data absensi
    public function update(Request $request, $id)
    {
        $absen = Absen::findOrFail($id);

        $validated = $request->validate([
            'keterangan' => [
                'required',
                Rule::in(['Hadir', 'Izin', 'Sakit', 'Alpa']),
            ],
            'catatan' => ['nullable', 'string', 'max:255'],
        ]);

        $absen->update($validated);

        return redirect()
            ->back()
            ->with('success', 'Data absensi berhasil diperbarui.');
    }

    // Menghapus data absensi
    public function destroy($id)
    {
        $absen = Absen::findOrFail($id);

        $absen->delete();

        return redirect()
            ->back()
            ->with('success', 'Data absensi berhasil dihapus.');
    }
}
