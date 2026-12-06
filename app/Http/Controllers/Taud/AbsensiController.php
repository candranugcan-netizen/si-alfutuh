<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudAbsensi;
use App\Models\TaudKelas;
use App\Models\TaudSiswa;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AbsensiController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_absensi')
            && Schema::hasTable('taud_siswa')
            && Schema::hasTable('taud_kelas');

        $activeTA = TaudTahunAkademik::getActive();
        $kelasList = Schema::hasTable('taud_kelas')
            ? TaudKelas::orderBy('nama_kelas')->get()
            : collect();

        $selectedKelas = $request->taud_kelas_id;
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $tanggalDiLuarSemester = $activeTA ? !$activeTA->containsDate($tanggal) : false;

        $siswas = collect();
        if ($tableReady && $selectedKelas) {
            $siswas = TaudSiswa::where('taud_kelas_id', $selectedKelas)
                ->where('status_siswa', 'Aktif')
                ->with(['absensi' => function ($q) use ($tanggal) {
                    $q->where('tanggal', $tanggal);
                }])
                ->orderBy('nama_siswa')
                ->get();
        }

        return view('taud.admin.absensi', compact(
            'tableReady',
            'activeTA',
            'kelasList',
            'selectedKelas',
            'tanggal',
            'tanggalDiLuarSemester',
            'siswas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'kehadiran' => ['required', 'array'],
            'kehadiran.*' => ['required', 'in:Hadir,Sakit,Izin,Alfa'],
        ]);

        $tanggal = $request->tanggal;
        $activeTA = TaudTahunAkademik::getActive();

        if ($activeTA && !$activeTA->containsDate($tanggal)) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tanggal absensi harus berada dalam rentang semester aktif ({$activeTA->tanggal_mulai->translatedFormat('d M Y')} – {$activeTA->tanggal_selesai->translatedFormat('d M Y')}).");
        }

        foreach ($request->kehadiran as $siswaId => $status) {
            TaudAbsensi::updateOrCreate(
                ['taud_siswa_id' => $siswaId, 'tanggal' => $tanggal],
                [
                    'taud_tahun_akademik_id' => $activeTA?->id,
                    'status' => $status,
                    'keterangan' => $request->keterangan[$siswaId] ?? null,
                ]
            );
        }

        return redirect()->back()
            ->with('success', 'Absensi santri tanggal ' . date('d/m/Y', strtotime($tanggal)) . ' berhasil disimpan.');
    }
}
