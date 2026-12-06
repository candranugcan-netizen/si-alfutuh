<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_absensi')) {
            Schema::create('taud_absensi', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_tahun_akademik_id')
                    ->nullable()
                    ->constrained('taud_tahun_akademik')
                    ->nullOnDelete();
                $table->foreignId('taud_siswa_id')
                    ->constrained('taud_siswa')
                    ->cascadeOnDelete();
                $table->date('tanggal');
                $table->enum('status', ['Hadir', 'Sakit', 'Izin', 'Alfa'])->default('Hadir');
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();

                $table->unique(['taud_siswa_id', 'tanggal'], 'taud_absensi_siswa_tanggal_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_absensi');
    }
};
