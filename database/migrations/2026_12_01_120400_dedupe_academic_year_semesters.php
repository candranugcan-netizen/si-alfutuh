<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $duplicates = DB::table('tahun_ajarans')
                ->select('nama', 'semester')
                ->groupBy('nama', 'semester')
                ->havingRaw('COUNT(*) > 1')
                ->get();

            foreach ($duplicates as $duplicateGroup) {
                $records = DB::table('tahun_ajarans')
                    ->where('nama', $duplicateGroup->nama)
                    ->where('semester', $duplicateGroup->semester)
                    ->orderBy('id')
                    ->get();
                $canonical = $records->first();

                foreach ($records->skip(1) as $duplicate) {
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
        });

        Schema::table('tahun_ajarans', function ($table) {
            $table->unique(['nama', 'semester'], 'tahun_ajarans_nama_semester_unique');
        });
    }

    public function down(): void
    {
        Schema::table('tahun_ajarans', function ($table) {
            $table->dropUnique('tahun_ajarans_nama_semester_unique');
        });
    }

    private function ensureEraporCanBeMerged(int $duplicateId, int $canonicalId): void
    {
        if (!Schema::hasTable('erapor')) {
            return;
        }

        $hasCollision = DB::table('erapor as duplicate')
            ->join('erapor as canonical', function ($join) use ($canonicalId) {
                $join->on('duplicate.siswa_id', '=', 'canonical.siswa_id')
                    ->on('duplicate.semester', '=', 'canonical.semester')
                    ->where('canonical.tahun_ajaran_id', '=', $canonicalId);
            })
            ->where('duplicate.tahun_ajaran_id', $duplicateId)
            ->exists();

        if ($hasCollision) {
            throw new RuntimeException('Penggabungan semester tahun ajaran akan menabrak data e-Rapor.');
        }
    }
};
