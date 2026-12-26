<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\TahunAjaran;
use App\Http\Requests\Master\StoreTahunAjaranRequest;
use App\Http\Requests\Master\UpdateTahunAjaranRequest;
use App\Services\TahunAjaranService;
use Illuminate\Support\Facades\Schema;

class TahunAjaranController extends Controller
{
    protected $tahunAjaranService;

    public function __construct(TahunAjaranService $tahunAjaranService)
    {
        $this->tahunAjaranService = $tahunAjaranService;
    }

    public function index()
    {
        $hasEnhancedCols = Schema::hasColumn('tahun_ajarans', 'tahun_mulai');

        $query = TahunAjaran::query();
        if ($hasEnhancedCols) {
            $query->orderByDesc('tahun_mulai')
                ->orderByRaw("CASE WHEN semester = 'Genap' THEN 1 ELSE 2 END");
        } else {
            $query->latest();
        }

        $tahunAjarans = $query->get();
        $active = $tahunAjarans->firstWhere('is_active', true);

        return view('master.tahun_ajaran.index', compact('tahunAjarans', 'active', 'hasEnhancedCols'));
    }

    public function create()
    {
        return redirect()->route('tahun-ajaran.index');
    }

    public function store(StoreTahunAjaranRequest $request)
    {
        $data = $request->validated();
        $tahunMulai = $this->tahunAjaranService->resolveTahunMulai($data);
        $range = TahunAjaran::computeDateRange($tahunMulai, $data['semester']);

        $exists = TahunAjaran::where('nama', $range['nama'])
            ->where('semester', $data['semester'])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tahun Ajaran {$range['nama']} Semester {$data['semester']} sudah terdaftar.");
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['buka_penerimaan'] = $request->boolean('buka_penerimaan');
        $data['buka_kenaikan'] = $request->boolean('buka_kenaikan');
        $data['buka_kelulusan'] = $request->boolean('buka_kelulusan');

        $this->tahunAjaranService->createTahunAjaran($data);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun Ajaran {$range['nama']} Semester {$data['semester']} berhasil ditambahkan.");
    }

    public function edit(TahunAjaran $tahunAjaran)
    {
        return redirect()->route('tahun-ajaran.index');
    }

    public function update(UpdateTahunAjaranRequest $request, TahunAjaran $tahunAjaran)
    {
        $data = $request->validated();
        $tahunMulai = $this->tahunAjaranService->resolveTahunMulai($data);
        $range = TahunAjaran::computeDateRange($tahunMulai, $data['semester']);

        $duplicate = TahunAjaran::where('nama', $range['nama'])
            ->where('semester', $data['semester'])
            ->where('id', '!=', $tahunAjaran->id)
            ->exists();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tahun Ajaran {$range['nama']} Semester {$data['semester']} sudah digunakan data lain.");
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['buka_penerimaan'] = $request->boolean('buka_penerimaan');
        $data['buka_kenaikan'] = $request->boolean('buka_kenaikan');
        $data['buka_kelulusan'] = $request->boolean('buka_kelulusan');

        $this->tahunAjaranService->updateTahunAjaran($tahunAjaran, $data);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun Ajaran {$range['nama']} Semester {$data['semester']} berhasil diperbarui.");
    }

    public function activate(TahunAjaran $tahunAjaran)
    {
        $this->tahunAjaranService->activate($tahunAjaran);

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun Ajaran {$tahunAjaran->nama} Semester {$tahunAjaran->semester} sekarang aktif.");
    }

    public function destroy(TahunAjaran $tahunAjaran)
    {
        if ($tahunAjaran->is_active) {
            return redirect()->route('tahun-ajaran.index')
                ->with('error', 'Tahun Ajaran yang sedang aktif tidak dapat dihapus. Aktifkan periode lain terlebih dahulu.');
        }

        $label = "{$tahunAjaran->nama} ({$tahunAjaran->semester})";
        $tahunAjaran->delete();

        return redirect()->route('tahun-ajaran.index')
            ->with('success', "Tahun Ajaran {$label} berhasil dihapus.");
    }
}
