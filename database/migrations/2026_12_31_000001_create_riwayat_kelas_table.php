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
                $table->foreignId('siswa_id')
                    ->constrained('siswa')
                    ->cascadeOnDelete();
                $table->foreignId('kelas_id')
                    ->nullable()
                    ->constrained('kelas')
                    ->nullOnDelete();
                $table->foreignId('tahun_ajaran_id')
                    ->constrained('tahun_ajarans')
                    ->cascadeOnDelete();
                $table->enum('keterangan', ['Naik Kelas', 'Tinggal Kelas', 'Lulus']);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_kelas');
    }
};
