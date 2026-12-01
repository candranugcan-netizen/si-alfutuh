<?php

namespace App\Services;

use App\Models\TahunAjaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TahunAjaranService
{
    public function createTahunAjaran(array $data)
    {
        return DB::transaction(function () use ($data) {
            $rentangTanggal = $this->rentangTanggal($data['nama'], $data['semester']);
            $this->ensureNoOverlappingRange($rentangTanggal['mulai'], $rentangTanggal['selesai']);

            return TahunAjaran::create([
                'nama' => $data['nama'],
                'tanggal_mulai' => $rentangTanggal['mulai'],
                'tanggal_selesai' => $rentangTanggal['selesai'],
                'semester' => $data['semester'],
                'is_active' => false,
            ]);
        });
    }

    public function updateTahunAjaran(TahunAjaran $tahunAjaran, array $data)
    {
        return DB::transaction(function () use ($tahunAjaran, $data) {
            $rentangTanggal = $this->rentangTanggal($data['nama'], $data['semester']);
            $this->ensureNoOverlappingRange($rentangTanggal['mulai'], $rentangTanggal['selesai'], $tahunAjaran);

            return $tahunAjaran->update([
                'nama' => $data['nama'],
                'tanggal_mulai' => $rentangTanggal['mulai'],
                'tanggal_selesai' => $rentangTanggal['selesai'],
                'semester' => $data['semester'],
            ]);
        });
    }

    private function rentangTanggal(string $nama, string $semester): array
    {
        if (!preg_match('/^(\d{4})\/(\d{4})$/', $nama, $tahun) || (int) $tahun[2] !== (int) $tahun[1] + 1) {
            throw ValidationException::withMessages([
                'nama' => 'Tahun ajaran harus menggunakan format tahun berurutan, misalnya 2026/2027.',
            ]);
        }

        return $semester === 'Ganjil'
            ? [
                'mulai' => $tahun[1] . '-07-01',
                'selesai' => $tahun[1] . '-12-31',
            ]
            : [
                'mulai' => $tahun[2] . '-01-01',
                'selesai' => $tahun[2] . '-06-30',
            ];
    }

    private function ensureNoOverlappingRange(string $tanggalMulai, string $tanggalSelesai, ?TahunAjaran $ignore = null): void
    {
        $query = TahunAjaran::query()
            ->whereDate('tanggal_mulai', '<=', $tanggalSelesai)
            ->whereDate('tanggal_selesai', '>=', $tanggalMulai);

        if ($ignore) {
            $query->whereKeyNot($ignore->id);
        }

        if ($query->exists()) {
            throw ValidationException::withMessages([
                'tanggal_mulai' => 'Rentang tanggal bertabrakan dengan tahun ajaran yang sudah terdaftar.',
            ]);
        }
    }
}
