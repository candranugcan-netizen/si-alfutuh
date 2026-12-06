<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudKelas;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class KelasController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_kelas') && Schema::hasTable('taud_tahun_akademik');
        $tahunAkademikList = Schema::hasTable('taud_tahun_akademik')
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')->get()
            : collect();
        $activeTA = TaudTahunAkademik::getActive();

        $kelasList = collect();
        if ($tableReady) {
            $query = TaudKelas::with('tahunAkademik')->withCount(['siswa' => function ($q) {
                $q->where('status_siswa', 'Aktif');
            }]);

            if ($request->filled('taud_tahun_akademik_id')) {
                $query->where('taud_tahun_akademik_id', $request->taud_tahun_akademik_id);
            }
            if ($request->filled('search')) {
                $query->where('nama_kelas', 'like', '%' . $request->search . '%');
            }

            $kelasList = $query->orderBy('nama_kelas')->get();
        }

        return view('taud.admin.kelas', compact('tableReady', 'kelasList', 'tahunAkademikList', 'activeTA'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'taud_tahun_akademik_id' => ['nullable', 'exists:taud_tahun_akademik,id'],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'kelompok' => ['nullable', 'string', 'max:50'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        if (empty($validated['taud_tahun_akademik_id'])) {
            $validated['taud_tahun_akademik_id'] = optional(TaudTahunAkademik::getActive())->id;
        }

        TaudKelas::create($validated);

        return redirect()->route('taud.admin.kelas.index')
            ->with('success', 'Data Kelas / Halaqah TAUD berhasil ditambahkan.');
    }

    public function update(Request $request, TaudKelas $kela)
    {
        $validated = $request->validate([
            'taud_tahun_akademik_id' => ['nullable', 'exists:taud_tahun_akademik,id'],
            'nama_kelas' => ['required', 'string', 'max:100'],
            'kelompok' => ['nullable', 'string', 'max:50'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $kela->update($validated);

        return redirect()->route('taud.admin.kelas.index')
            ->with('success', 'Data Kelas / Halaqah TAUD berhasil diperbarui.');
    }

    public function destroy(TaudKelas $kela)
    {
        $kela->delete();

        return redirect()->route('taud.admin.kelas.index')
            ->with('success', 'Data Kelas / Halaqah TAUD berhasil dihapus.');
    }
}
