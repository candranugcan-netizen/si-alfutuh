<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudSiswa;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_siswa')
            && Schema::hasTable('taud_riwayat_kelas')
            && Schema::hasTable('taud_tahun_akademik');

        $tahunAkademikList = Schema::hasTable('taud_tahun_akademik')
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')->get()
            : collect();

        $alumniList = collect();
        if ($tableReady) {
            $query = TaudSiswa::with(['kelas', 'tahunAkademik', 'riwayatKelas.tahunAkademik'])
                ->where('status_siswa', 'Lulus');

            if ($request->filled('taud_tahun_akademik_id')) {
                $taId = $request->taud_tahun_akademik_id;
                $query->where(function ($q) use ($taId) {
                    $q->whereHas('riwayatKelas', function ($rq) use ($taId) {
                        $rq->where('keterangan', 'Lulus')
                           ->where('taud_tahun_akademik_id', $taId);
                    })->orWhere('taud_tahun_akademik_id', $taId);
                });
            }

            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('nama_siswa', 'like', "%{$s}%")
                      ->orWhere('nis', 'like', "%{$s}%")
                      ->orWhere('nama_wali', 'like', "%{$s}%");
                });
            }

            $alumniList = $query->orderBy('nama_siswa')->get();
        }

        return view('taud.admin.alumni', compact('tableReady', 'alumniList', 'tahunAkademikList'));
    }
}
