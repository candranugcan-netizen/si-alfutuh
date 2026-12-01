<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->date('tanggal_mulai')->nullable()->after('nama');
            $table->date('tanggal_selesai')->nullable()->after('tanggal_mulai');
        });

        foreach (['ppdb_pendaftaran', 'siswa', 'e_ijazahs'] as $tableName) {
            if (!Schema::hasTable($tableName) || Schema::hasColumn($tableName, 'tahun_ajaran_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')
                    ->nullable()
                    ->constrained('tahun_ajarans')
                    ->nullOnDelete();
            });
        }

        if (Schema::hasTable('riwayat_kelas') && !Schema::hasColumn('riwayat_kelas', 'tahun_ajaran_id')) {
            Schema::table('riwayat_kelas', function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')
                    ->nullable()
                    ->constrained('tahun_ajarans')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        foreach (['ppdb_pendaftaran', 'siswa', 'e_ijazahs'] as $tableName) {
            if (!Schema::hasTable($tableName) || !Schema::hasColumn($tableName, 'tahun_ajaran_id')) {
                continue;
            }

            Schema::table($tableName, function (Blueprint $table) {
                $table->dropForeign(['tahun_ajaran_id']);
                $table->dropColumn('tahun_ajaran_id');
            });
        }

        Schema::table('tahun_ajarans', function (Blueprint $table) {
            $table->dropColumn(['tanggal_mulai', 'tanggal_selesai']);
        });
    }
};