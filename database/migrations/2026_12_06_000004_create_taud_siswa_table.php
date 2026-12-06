<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_siswa')) {
            Schema::create('taud_siswa', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_tahun_akademik_id')
                    ->nullable()
                    ->constrained('taud_tahun_akademik')
                    ->nullOnDelete();
                $table->foreignId('taud_kelas_id')
                    ->nullable()
                    ->constrained('taud_kelas')
                    ->nullOnDelete();
                $table->string('nis', 50)->nullable()->unique();
                $table->string('nama_siswa', 150);
                $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
                $table->string('tempat_lahir', 100)->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->text('alamat')->nullable();
                $table->string('nama_wali', 150)->nullable();
                $table->string('no_hp_wali', 30)->nullable();
                $table->string('agama', 30)->default('Islam');
                $table->string('anak_ke', 20)->nullable();
                $table->unsignedInteger('nominal_spp')->default(0);
                $table->enum('status_siswa', ['Aktif', 'Lulus', 'Keluar'])->default('Aktif');
                $table->string('tahun_masuk', 30)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_siswa');
    }
};
