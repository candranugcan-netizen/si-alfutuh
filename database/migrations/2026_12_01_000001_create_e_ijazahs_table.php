<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('e_ijazahs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')->unique()->constrained('siswa')->restrictOnDelete();
            $table->string('nomor_ijazah', 100)->nullable()->unique();
            $table->unsignedSmallInteger('tahun_lulus')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->string('tempat_terbit', 100)->nullable();
            $table->string('nama_kepala_ra', 150)->nullable();
            $table->string('nip_kepala_ra', 50)->nullable();
            $table->string('scan_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('e_ijazahs');
    }
};