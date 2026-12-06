<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_riwayat_kelas')) {
            Schema::create('taud_riwayat_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_siswa_id')
                    ->constrained('taud_siswa')
                    ->cascadeOnDelete();
                $table->foreignId('taud_kelas_id')
                    ->nullable()
                    ->constrained('taud_kelas')
                    ->nullOnDelete();
                $table->foreignId('taud_tahun_akademik_id')
                    ->constrained('taud_tahun_akademik')
                    ->cascadeOnDelete();
                $table->enum('keterangan', ['Naik Kelas', 'Tinggal Kelas', 'Lulus']);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_riwayat_kelas');
    }
};
