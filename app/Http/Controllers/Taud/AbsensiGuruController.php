<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudAbsensiGuru;
use App\Models\TaudGuru;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class AbsensiGuruController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_absensi_guru') && Schema::hasTable('taud_guru');
        $activeTA = TaudTahunAkademik::getActive();
        $tanggal = $request->tanggal ?? date('Y-m-d');
        $tanggalDiLuarSemester = $activeTA ? !$activeTA->containsDate($tanggal) : false;

        $absensi = collect();
        $guruBelumAbsen = collect();

        if ($tableReady) {
            $absensi = TaudAbsensiGuru::with('guru')
                ->where('tanggal', $tanggal)
                ->orderBy('waktu_masuk')
                ->get();

            $sudahIds = $absensi->pluck('taud_guru_id')->all();
            $guruBelumAbsen = TaudGuru::where('status_aktif', true)
                ->whereNotIn('id', $sudahIds)
                ->orderBy('nama_guru')
                ->get();
        }

        return view('taud.admin.absensi_guru', compact(
            'tableReady',
            'activeTA',
            'tanggal',
            'tanggalDiLuarSemester',
            'absensi',
            'guruBelumAbsen'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'absensi' => ['required', 'array'],
        ]);

        $tanggal = $request->tanggal;
        $activeTA = TaudTahunAkademik::getActive();

        if ($activeTA && !$activeTA->containsDate($tanggal)) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tanggal absensi guru harus berada dalam rentang semester aktif ({$activeTA->tanggal_mulai->translatedFormat('d M Y')} – {$activeTA->tanggal_selesai->translatedFormat('d M Y')}).");
        }

        foreach ($request->absensi as $data) {
            if (!empty($data['taud_guru_id']) && !empty($data['status'])) {
                TaudAbsensiGuru::updateOrCreate(
                    [
                        'taud_guru_id' => $data['taud_guru_id'],
                        'tanggal' => $tanggal,
                    ],
                    [
                        'taud_tahun_akademik_id' => $activeTA?->id,
                        'status' => $data['status'],
                        'waktu_masuk' => $data['waktu_masuk'] ?? null,
                        'waktu_pulang' => $data['waktu_pulang'] ?? null,
                        'keterangan' => $data['keterangan'] ?? null,
                    ]
                );
            }
        }

        return redirect()->route('taud.admin.absensi-guru.index', ['tanggal' => $tanggal])
            ->with('success', 'Data absensi guru tanggal ' . date('d/m/Y', strtotime($tanggal)) . ' berhasil disimpan.');
    }

    public function destroy(TaudAbsensiGuru $absensi)
    {
        $absensi->delete();

        return redirect()->back()->with('success', 'Catatan absensi guru berhasil dihapus.');
    }
}
