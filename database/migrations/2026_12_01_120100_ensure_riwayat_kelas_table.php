<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('riwayat_kelas')) {
            Schema::create('riwayat_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('siswa_id')->constrained('siswa')->cascadeOnDelete();
                $table->foreignId('kelas_id')->constrained('kelas')->restrictOnDelete();
                $table->foreignId('tahun_ajaran_id')->constrained('tahun_ajarans')->restrictOnDelete();
                $table->enum('keterangan', ['Masuk Awal', 'Naik Kelas', 'Tinggal Kelas', 'Lulus'])->default('Masuk Awal');
                $table->timestamps();
            });

            return;
        }

        if (!Schema::hasColumn('riwayat_kelas', 'tahun_ajaran_id')) {
            Schema::table('riwayat_kelas', function (Blueprint $table) {
                $table->foreignId('tahun_ajaran_id')->nullable();
            });
        }

        $hasTahunAjaranForeignKey = collect(Schema::getForeignKeys('riwayat_kelas'))
            ->contains(fn (array $foreignKey) => in_array('tahun_ajaran_id', $foreignKey['columns'], true));

        if (!$hasTahunAjaranForeignKey) {
            Schema::table('riwayat_kelas', function (Blueprint $table) {
                $table->foreign('tahun_ajaran_id')
                    ->references('id')
                    ->on('tahun_ajarans')
                    ->restrictOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Keep this legacy table and its history intact on rollback.
    }
};