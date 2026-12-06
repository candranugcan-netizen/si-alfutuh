<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudKelas;
use App\Models\TaudRiwayatKelas;
use App\Models\TaudSiswa;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KenaikanKelasController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_riwayat_kelas')
            && Schema::hasTable('taud_siswa')
            && Schema::hasTable('taud_kelas')
            && Schema::hasTable('taud_tahun_akademik');

        $kelasList = Schema::hasTable('taud_kelas')
            ? TaudKelas::orderBy('nama_kelas')->get()
            : collect();
        $tahunAkademikList = Schema::hasTable('taud_tahun_akademik')
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')->get()
            : collect();
        $activeTA = TaudTahunAkademik::getActive();

        $kelasId = $request->taud_kelas_id;
        $siswaList = collect();

        if ($tableReady && $kelasId) {
            $siswaList = TaudSiswa::where('taud_kelas_id', $kelasId)
                ->where('status_siswa', 'Aktif')
                ->orderBy('nama_siswa')
                ->get();
        }

        return view('taud.admin.kenaikan_kelas', compact(
            'tableReady',
            'kelasList',
            'tahunAkademikList',
            'activeTA',
            'kelasId',
            'siswaList'
        ));
    }

    public function process(Request $request)
    {
        $validated = $request->validate([
            'siswa_ids' => ['required', 'array', 'min:1'],
            'siswa_ids.*' => ['integer', 'exists:taud_siswa,id'],
            'keterangan' => ['required', Rule::in(['Naik Kelas', 'Tinggal Kelas', 'Lulus'])],
            'taud_tahun_akademik_id' => ['required', 'exists:taud_tahun_akademik,id'],
            'kelas_tujuan_id' => ['nullable', 'exists:taud_kelas,id'],
        ]);

        $tahunAkademik = TaudTahunAkademik::findOrFail($validated['taud_tahun_akademik_id']);

        if ($validated['keterangan'] === 'Lulus' && !$tahunAkademik->buka_kelulusan) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Proses Kelulusan pada Tahun Akademik {$tahunAkademik->tahun_ajaran} ({$tahunAkademik->semester}) belum dibuka. Aktifkan terlebih dahulu di menu Tahun Ajaran.");
        }

        if ($validated['keterangan'] !== 'Lulus') {
            if (!$tahunAkademik->buka_kenaikan) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "Proses Kenaikan Kelas pada Tahun Akademik {$tahunAkademik->tahun_ajaran} ({$tahunAkademik->semester}) belum dibuka. Aktifkan terlebih dahulu di menu Tahun Ajaran.");
            }
            if (empty($validated['kelas_tujuan_id'])) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Kelas tujuan wajib dipilih untuk proses Naik Kelas atau Tinggal Kelas.');
            }
        }

        DB::transaction(function () use ($validated, $tahunAkademik) {
            foreach ($validated['siswa_ids'] as $siswaId) {
                $siswa = TaudSiswa::lockForUpdate()->find($siswaId);
                if (!$siswa) {
                    continue;
                }

                TaudRiwayatKelas::create([
                    'taud_siswa_id' => $siswa->id,
                    'taud_kelas_id' => $siswa->taud_kelas_id,
                    'taud_tahun_akademik_id' => $tahunAkademik->id,
                    'keterangan' => $validated['keterangan'],
                ]);

                if ($validated['keterangan'] === 'Lulus') {
                    $siswa->update([
                        'status_siswa' => 'Lulus',
                        'taud_tahun_akademik_id' => $tahunAkademik->id,
                    ]);
                } else {
                    $siswa->update([
                        'taud_kelas_id' => $validated['kelas_tujuan_id'],
                        'taud_tahun_akademik_id' => $tahunAkademik->id,
                        'status_siswa' => 'Aktif',
                    ]);
                }
            }
        });

        return redirect()->route('taud.admin.kenaikan-kelas.index')
            ->with('success', 'Proses ' . $validated['keterangan'] . ' santri berhasil dijalankan.');
    }
}
