<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_absensi_guru')) {
            Schema::create('taud_absensi_guru', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_tahun_akademik_id')
                    ->nullable()
                    ->constrained('taud_tahun_akademik')
                    ->nullOnDelete();
                $table->foreignId('taud_guru_id')
                    ->constrained('taud_guru')
                    ->cascadeOnDelete();
                $table->date('tanggal');
                $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpha'])->default('Hadir');
                $table->time('waktu_masuk')->nullable();
                $table->time('waktu_pulang')->nullable();
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();

                $table->unique(['taud_guru_id', 'tanggal'], 'taud_absensi_guru_tanggal_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_absensi_guru');
    }
};
