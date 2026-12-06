<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudTahunAkademik;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class TahunAkademikController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('taud_tahun_akademik');
        $items = $tableReady
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')
                ->orderByRaw("CASE WHEN semester = 'Genap' THEN 1 ELSE 2 END")
                ->get()
            : collect();

        $active = $tableReady ? $items->firstWhere('is_active', true) : null;

        return view('taud.admin.tahun_akademik', compact('tableReady', 'items', 'active'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tahun_mulai' => ['required', 'integer', 'min:2020', 'max:2100'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $tahunMulai = (int) $validated['tahun_mulai'];
        $range = TaudTahunAkademik::computeDateRange($tahunMulai, $validated['semester']);

        $exists = TaudTahunAkademik::where('tahun_ajaran', $range['tahun_ajaran'])
            ->where('semester', $validated['semester'])
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tahun Akademik {$range['tahun_ajaran']} Semester {$validated['semester']} sudah terdaftar.");
        }

        $isActive = $request->boolean('is_active');
        // Jika belum ada tahun akademik aktif sama sekali, otomatis aktifkan yang pertama dibuat
        if (!$isActive && !TaudTahunAkademik::where('is_active', true)->exists()) {
            $isActive = true;
        }

        DB::transaction(function () use ($validated, $range, $tahunMulai, $isActive, $request) {
            if ($isActive) {
                TaudTahunAkademik::where('is_active', true)->update(['is_active' => false]);
            }

            TaudTahunAkademik::create([
                'tahun_ajaran' => $range['tahun_ajaran'],
                'tahun_mulai' => $tahunMulai,
                'tahun_selesai' => $range['tahun_selesai'],
                'semester' => $validated['semester'],
                'tanggal_mulai' => $range['tanggal_mulai'],
                'tanggal_selesai' => $range['tanggal_selesai'],
                'is_active' => $isActive,
                'buka_penerimaan' => $request->boolean('buka_penerimaan'),
                'buka_kenaikan' => $request->boolean('buka_kenaikan'),
                'buka_kelulusan' => $request->boolean('buka_kelulusan'),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('taud.admin.tahun-ajaran.index')
            ->with('success', "Tahun Akademik {$range['tahun_ajaran']} ({$validated['semester']}) berhasil ditambahkan.");
    }

    public function update(Request $request, TaudTahunAkademik $tahunAkademik)
    {
        $validated = $request->validate([
            'tahun_mulai' => ['required', 'integer', 'min:2020', 'max:2100'],
            'semester' => ['required', Rule::in(['Ganjil', 'Genap'])],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);

        $tahunMulai = (int) $validated['tahun_mulai'];
        $range = TaudTahunAkademik::computeDateRange($tahunMulai, $validated['semester']);

        $duplicate = TaudTahunAkademik::where('tahun_ajaran', $range['tahun_ajaran'])
            ->where('semester', $validated['semester'])
            ->where('id', '!=', $tahunAkademik->id)
            ->exists();

        if ($duplicate) {
            return redirect()->back()
                ->withInput()
                ->with('error', "Tahun Akademik {$range['tahun_ajaran']} Semester {$validated['semester']} sudah digunakan data lain.");
        }

        $isActive = $request->boolean('is_active');

        DB::transaction(function () use ($tahunAkademik, $validated, $range, $tahunMulai, $isActive, $request) {
            if ($isActive) {
                TaudTahunAkademik::where('id', '!=', $tahunAkademik->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $tahunAkademik->update([
                'tahun_ajaran' => $range['tahun_ajaran'],
                'tahun_mulai' => $tahunMulai,
                'tahun_selesai' => $range['tahun_selesai'],
                'semester' => $validated['semester'],
                'tanggal_mulai' => $range['tanggal_mulai'],
                'tanggal_selesai' => $range['tanggal_selesai'],
                'is_active' => $isActive,
                'buka_penerimaan' => $request->boolean('buka_penerimaan'),
                'buka_kenaikan' => $request->boolean('buka_kenaikan'),
                'buka_kelulusan' => $request->boolean('buka_kelulusan'),
                'keterangan' => $validated['keterangan'] ?? null,
            ]);
        });

        return redirect()->route('taud.admin.tahun-ajaran.index')
            ->with('success', "Tahun Akademik {$range['tahun_ajaran']} ({$validated['semester']}) berhasil diperbarui.");
    }

    public function activate(TaudTahunAkademik $tahunAkademik)
    {
        DB::transaction(function () use ($tahunAkademik) {
            TaudTahunAkademik::where('is_active', true)->update(['is_active' => false]);
            $tahunAkademik->update(['is_active' => true]);
        });

        return redirect()->route('taud.admin.tahun-ajaran.index')
            ->with('success', "Tahun Akademik {$tahunAkademik->tahun_ajaran} Semester {$tahunAkademik->semester} sekarang aktif.");
    }

    public function destroy(TaudTahunAkademik $tahunAkademik)
    {
        if ($tahunAkademik->is_active) {
            return redirect()->route('taud.admin.tahun-ajaran.index')
                ->with('error', 'Tahun Akademik yang sedang aktif tidak dapat dihapus. Aktifkan tahun akademik lain terlebih dahulu.');
        }

        $label = "{$tahunAkademik->tahun_ajaran} ({$tahunAkademik->semester})";
        $tahunAkademik->delete();

        return redirect()->route('taud.admin.tahun-ajaran.index')
            ->with('success', "Tahun Akademik {$label} berhasil dihapus.");
    }
}
