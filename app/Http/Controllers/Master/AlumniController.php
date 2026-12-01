<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;
use App\Models\RiwayatKelas;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Carbon;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        // Opsional: Aktifkan jika Anda menggunakan Policy milik Siswa untuk keamanan
        // Gate::authorize('viewAny', Siswa::class);

        $tahunLulusFilter = $request->tahun_lulus;

        // Ambil data siswa yang berstatus Lulus beserta relasi kelas dan riwayatnya
        $query = Siswa::with(['kelas', 'riwayatKelas.tahunAjaran'])
                      ->where('status_siswa', 'Lulus');

        // Jika admin melakukan filter berdasarkan tahun kelulusan
        if ($tahunLulusFilter) {
            $query->whereHas('riwayatKelas', function ($q) use ($tahunLulusFilter) {
                $q->where('keterangan', 'Lulus')
                  ->where(function ($yearQuery) use ($tahunLulusFilter) {
                      $yearQuery->whereHas('tahunAjaran', function ($tahunAjaranQuery) use ($tahunLulusFilter) {
                          $tahunAjaranQuery->whereYear('tanggal_selesai', $tahunLulusFilter);
                      })->orWhere(function ($legacyQuery) use ($tahunLulusFilter) {
                          $legacyQuery->whereNull('tahun_ajaran_id')
                              ->whereYear('created_at', $tahunLulusFilter);
                      });
                  });
            });
        }

        $alumniList = $query->orderBy('nama_siswa', 'asc')->get();

        // Ambil daftar tahun kelulusan yang unik dari tabel riwayat_kelas untuk dropdown filter
        $daftarTahunLulus = RiwayatKelas::with('tahunAjaran')
            ->where('keterangan', 'Lulus')
            ->get()
            ->map(fn ($riwayat) => $riwayat->tahunAjaran?->tanggal_selesai?->year
                ?? ($riwayat->tahun_ajaran_id ? null : Carbon::parse($riwayat->created_at)->year))
            ->filter()
            ->unique()
            ->sortDesc()
            ->values();

        return view('master.alumni.index', compact('alumniList', 'daftarTahunLulus', 'tahunLulusFilter'));
    }
}
