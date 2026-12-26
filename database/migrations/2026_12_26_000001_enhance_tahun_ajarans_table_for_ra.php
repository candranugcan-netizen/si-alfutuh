<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('tahun_ajarans')) {
            return;
        }

        Schema::table('tahun_ajarans', function (Blueprint $table) {
            if (!Schema::hasColumn('tahun_ajarans', 'tahun_mulai')) {
                $table->unsignedSmallInteger('tahun_mulai')->nullable()->after('nama');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'tahun_selesai')) {
                $table->unsignedSmallInteger('tahun_selesai')->nullable()->after('tahun_mulai');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'tanggal_mulai')) {
                $table->date('tanggal_mulai')->nullable()->after('semester');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'tanggal_selesai')) {
                $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'buka_penerimaan')) {
                $table->boolean('buka_penerimaan')->default(true)->after('is_active');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'buka_kenaikan')) {
                $table->boolean('buka_kenaikan')->default(false)->after('buka_penerimaan');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'buka_kelulusan')) {
                $table->boolean('buka_kelulusan')->default(false)->after('buka_kenaikan');
            }
            if (!Schema::hasColumn('tahun_ajarans', 'keterangan')) {
                $table->string('keterangan', 255)->nullable()->after('buka_kelulusan');
            }
        });

        // Backfill kolom baru untuk data tahun ajaran RA lama tanpa menimpa data yang sudah ada
        $rows = DB::table('tahun_ajarans')->get();
        foreach ($rows as $row) {
            if ($row->tahun_mulai && $row->tanggal_mulai && $row->tanggal_selesai) {
                continue;
            }

            $tahunMulai = null;
            if (preg_match('/(\d{4})/', (string) $row->nama, $m)) {
                $tahunMulai = (int) $m[1];
            } else {
                $tahunMulai = (int) date('Y');
            }

            $tahunSelesai = $tahunMulai + 1;
            $semester = ($row->semester === 'Genap') ? 'Genap' : 'Ganjil';

            if ($semester === 'Ganjil') {
                $tglMulai = sprintf('%04d-07-01', $tahunMulai);
                $tglSelesai = sprintf('%04d-12-31', $tahunMulai);
            } else {
                $tglMulai = sprintf('%04d-01-01', $tahunSelesai);
                $tglSelesai = sprintf('%04d-06-30', $tahunSelesai);
            }

            DB::table('tahun_ajarans')
                ->where('id', $row->id)
                ->update([
                    'tahun_mulai' => $row->tahun_mulai ?: $tahunMulai,
                    'tahun_selesai' => $row->tahun_selesai ?: $tahunSelesai,
                    'tanggal_mulai' => $row->tanggal_mulai ?: $tglMulai,
                    'tanggal_selesai' => $row->tanggal_selesai ?: $tglSelesai,
                ]);
        }
    }

    public function down(): void
    {
        if (!Schema::hasTable('tahun_ajarans')) {
            return;
        }

        Schema::table('tahun_ajarans', function (Blueprint $table) {
            foreach ([
                'keterangan',
                'buka_kelulusan',
                'buka_kenaikan',
                'buka_penerimaan',
                'tanggal_selesai',
                'tanggal_mulai',
                'tahun_selesai',
                'tahun_mulai',
            ] as $col) {
                if (Schema::hasColumn('tahun_ajarans', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
