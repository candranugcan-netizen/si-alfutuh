<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $tahunAjarans = DB::table('tahun_ajarans')->orderBy('id')->get();

            foreach ($tahunAjarans->groupBy('nama') as $nama => $records) {
                $canonical = $records->firstWhere('semester', 'Ganjil') ?? $records->first();
                $rentangTanggal = $this->rentangTanggal($nama);
                $tanggalMulai = $canonical->tanggal_mulai ?? $rentangTanggal['mulai'] ?? null;
                $tanggalSelesai = $canonical->tanggal_selesai ?? $rentangTanggal['selesai'] ?? null;
                $isActive = $records->contains(fn ($record) => (bool) $record->is_active);

                DB::table('tahun_ajarans')
                    ->where('id', $canonical->id)
                    ->update([
                        'tanggal_mulai' => $tanggalMulai,
                        'tanggal_selesai' => $tanggalSelesai,
                        'semester' => 'Ganjil',
                        'is_active' => $isActive,
                    ]);

                foreach ($records->where('id', '!=', $canonical->id) as $duplicate) {
                    $this->ensureEraporCanBeMerged($duplicate->id, $canonical->id);

                    foreach (['erapor', 'aktivitas_kenangan', 'riwayat_kelas', 'siswa', 'ppdb_pendaftaran', 'e_ijazahs'] as $table) {
                        if (Schema::hasTable($table) && Schema::hasColumn($table, 'tahun_ajaran_id')) {
                            DB::table($table)
                                ->where('tahun_ajaran_id', $duplicate->id)
                                ->update(['tahun_ajaran_id' => $canonical->id]);
                        }
                    }

                    DB::table('tahun_ajarans')->where('id', $duplicate->id)->delete();
                }
            }

            $tahunAjarans = DB::table('tahun_ajarans')->get();
            foreach ($tahunAjarans as $tahunAjaran) {
                if (!$tahunAjaran->tanggal_mulai || !$tahunAjaran->tanggal_selesai) {
                    continue;
                }

                $tahunMulai = (int) substr($tahunAjaran->tanggal_mulai, 0, 4);
                $tahunSelesai = (int) substr($tahunAjaran->tanggal_selesai, 0, 4);

                if (Schema::hasColumn('siswa', 'tahun_masuk')) {
                    DB::table('siswa')
                        ->whereNull('tahun_ajaran_id')
                        ->where('tahun_masuk', $tahunMulai)
                        ->update(['tahun_ajaran_id' => $tahunAjaran->id]);
                }

                if (Schema::hasTable('ppdb_pendaftaran')) {
                    DB::table('ppdb_pendaftaran')
                        ->whereNull('tahun_ajaran_id')
                        ->whereBetween('created_at', [$tahunAjaran->tanggal_mulai, $tahunAjaran->tanggal_selesai . ' 23:59:59'])
                        ->update(['tahun_ajaran_id' => $tahunAjaran->id]);
                }

                if (Schema::hasTable('e_ijazahs')) {
                    DB::table('e_ijazahs')
                        ->whereNull('tahun_ajaran_id')
                        ->where('tahun_lulus', $tahunSelesai)
                        ->update(['tahun_ajaran_id' => $tahunAjaran->id]);
                }
            }
        });
    }

    public function down(): void
    {
        // Consolidated historical references cannot be split back without ambiguity.
    }

    private function rentangTanggal(string $nama): array
    {
        if (!preg_match('/^(\d{4})\/(\d{4})$/', trim($nama), $matches)) {
            return [];
        }

        $tahunMulai = (int) $matches[1];
        $tahunSelesai = (int) $matches[2];

        if ($tahunSelesai <= $tahunMulai) {
            return [];
        }

        return [
            'mulai' => sprintf('%04d-07-01', $tahunMulai),
            'selesai' => sprintf('%04d-06-30', $tahunSelesai),
        ];
    }

    private function ensureEraporCanBeMerged(int $duplicateId, int $canonicalId): void
    {
        if (!Schema::hasTable('erapor')) {
            return;
        }

        $hasCollision = DB::table('erapor as duplicate')
            ->join('erapor as canonical', function ($join) use ($duplicateId, $canonicalId) {
                $join->on('duplicate.siswa_id', '=', 'canonical.siswa_id')
                    ->on('duplicate.semester', '=', 'canonical.semester')
                    ->where('canonical.tahun_ajaran_id', '=', $canonicalId);
            })
            ->where('duplicate.tahun_ajaran_id', $duplicateId)
            ->exists();

        if ($hasCollision) {
            throw new RuntimeException('Penggabungan tahun ajaran akan menabrak data e-Rapor dengan semester yang sama.');
        }
    }
};