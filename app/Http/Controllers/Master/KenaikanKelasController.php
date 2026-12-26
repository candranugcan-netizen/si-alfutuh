<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use App\Http\Requests\Master\ProsesKenaikanKelasRequest;
use App\Services\KenaikanKelasService;

class KenaikanKelasController extends Controller
{
    protected $kenaikanKelasService;

    public function __construct(KenaikanKelasService $kenaikanKelasService)
    {
        $this->kenaikanKelasService = $kenaikanKelasService;
    }

    public function index(Request $request)
    {
        $kelasId = $request->kelas_id;
        $kelasList = Kelas::all();
        $tahunAjaranList = TahunAjaran::all();
        $tahunAktif = TahunAjaran::getActive();

        $siswaList = [];
        // Jika admin sudah memilih filter kelas, ambil siswa di kelas tersebut yang berstatus Aktif
        if ($kelasId) {
            $siswaList = Siswa::where('kelas_id', $kelasId)
                              ->where('status_siswa', 'Aktif')
                              ->orderBy('nama_siswa', 'asc')
                              ->get();
        }

        return view('master.kenaikan_kelas.index', compact('kelasList', 'tahunAjaranList', 'siswaList', 'kelasId', 'tahunAktif'));
    }

    public function process(ProsesKenaikanKelasRequest $request)
    {
        $validated = $request->validated();
        $tahunAktif = TahunAjaran::getActive();

        if ($tahunAktif && array_key_exists('buka_kenaikan', $tahunAktif->getAttributes())) {
            $aksi = strtolower((string) ($validated['aksi'] ?? $request->input('aksi', '')));
            $isKelulusan = str_contains($aksi, 'lulus');

            if ($isKelulusan && !$tahunAktif->buka_kelulusan) {
                return redirect()->back()->with('error', "Proses kelulusan pada Tahun Ajaran {$tahunAktif->nama} Semester {$tahunAktif->semester} sedang ditutup. Buka melalui menu Tahun Ajaran terlebih dahulu.");
            }
            if (!$isKelulusan && !$tahunAktif->buka_kenaikan) {
                return redirect()->back()->with('error', "Proses kenaikan kelas pada Tahun Ajaran {$tahunAktif->nama} Semester {$tahunAktif->semester} sedang ditutup. Buka melalui menu Tahun Ajaran terlebih dahulu.");
            }
        }

        $this->kenaikanKelasService->prosesMutasiMassal($validated);

        return redirect()->back()->with('success', 'Proses mutasi kelas berhasil dieksekusi secara massal!');
    }
}
