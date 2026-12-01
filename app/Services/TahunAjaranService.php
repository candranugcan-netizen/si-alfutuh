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
            $this->ensureNoOverlappingRange($data['tanggal_mulai'], $data['tanggal_selesai']);

            return TahunAjaran::create([
                'nama' => $data['nama'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'semester' => 'Ganjil',
                'is_active' => false,
            ]);
        });
    }

    public function updateTahunAjaran(TahunAjaran $tahunAjaran, array $data)
    {
        return DB::transaction(function () use ($tahunAjaran, $data) {
            $this->ensureNoOverlappingRange($data['tanggal_mulai'], $data['tanggal_selesai'], $tahunAjaran);

            return $tahunAjaran->update([
                'nama' => $data['nama'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'semester' => 'Ganjil',
            ]);
        });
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
