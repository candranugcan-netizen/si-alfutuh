<?php

namespace App\Services;

use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;

class TahunAjaranService
{
    public function resolveTahunMulai(array $data): int
    {
        if (!empty($data['tahun_mulai'])) {
            return (int) $data['tahun_mulai'];
        }
        if (!empty($data['nama']) && preg_match('/(\d{4})/', (string) $data['nama'], $m)) {
            return (int) $m[1];
        }
        return (int) date('Y');
    }

    public function createTahunAjaran(array $data): TahunAjaran
    {
        return DB::transaction(function () use ($data) {
            $tahunMulai = $this->resolveTahunMulai($data);
            $semester = $data['semester'];
            $range = TahunAjaran::computeDateRange($tahunMulai, $semester);

            $isActive = !empty($data['is_active']);
            if (!$isActive && !TahunAjaran::where('is_active', true)->exists()) {
                $isActive = true;
            }

            if ($isActive) {
                TahunAjaran::where('is_active', true)->update(['is_active' => false]);
            }

            return TahunAjaran::create([
                'nama' => $range['nama'],
                'tahun_mulai' => $tahunMulai,
                'tahun_selesai' => $range['tahun_selesai'],
                'semester' => $semester,
                'tanggal_mulai' => $range['tanggal_mulai'],
                'tanggal_selesai' => $range['tanggal_selesai'],
                'is_active' => $isActive,
                'buka_penerimaan' => !empty($data['buka_penerimaan']),
                'buka_kenaikan' => !empty($data['buka_kenaikan']),
                'buka_kelulusan' => !empty($data['buka_kelulusan']),
                'keterangan' => $data['keterangan'] ?? null,
            ]);
        });
    }

    public function updateTahunAjaran(TahunAjaran $tahunAjaran, array $data): bool
    {
        return DB::transaction(function () use ($tahunAjaran, $data) {
            $tahunMulai = $this->resolveTahunMulai($data);
            $semester = $data['semester'];
            $range = TahunAjaran::computeDateRange($tahunMulai, $semester);

            $isActive = !empty($data['is_active']);
            if ($isActive) {
                TahunAjaran::where('id', '!=', $tahunAjaran->id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            return $tahunAjaran->update([
                'nama' => $range['nama'],
                'tahun_mulai' => $tahunMulai,
                'tahun_selesai' => $range['tahun_selesai'],
                'semester' => $semester,
                'tanggal_mulai' => $range['tanggal_mulai'],
                'tanggal_selesai' => $range['tanggal_selesai'],
                'is_active' => $isActive,
                'buka_penerimaan' => !empty($data['buka_penerimaan']),
                'buka_kenaikan' => !empty($data['buka_kenaikan']),
                'buka_kelulusan' => !empty($data['buka_kelulusan']),
                'keterangan' => $data['keterangan'] ?? null,
            ]);
        });
    }

    public function activate(TahunAjaran $tahunAjaran): void
    {
        DB::transaction(function () use ($tahunAjaran) {
            TahunAjaran::where('is_active', true)->update(['is_active' => false]);
            $tahunAjaran->update(['is_active' => true]);
        });
    }
}
