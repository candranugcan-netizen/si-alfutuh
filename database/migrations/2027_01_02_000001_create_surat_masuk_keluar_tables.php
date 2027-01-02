<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_masuk')) {
            Schema::create('surat_masuk', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tahun_ajaran_id')->nullable()->index();
                $table->string('nomor_agenda', 50)->nullable();
                $table->string('nomor_surat', 120);
                $table->date('tanggal_surat');
                $table->date('tanggal_diterima');
                $table->string('pengirim', 180);
                $table->string('perihal', 255);
                $table->string('sifat', 30)->default('Biasa'); // Biasa, Penting, Segera, Rahasia
                $table->string('disposisi', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->string('file_lampiran', 255)->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('surat_keluar')) {
            Schema::create('surat_keluar', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('tahun_ajaran_id')->nullable()->index();
                $table->string('nomor_agenda', 50)->nullable();
                $table->string('nomor_surat', 120);
                $table->date('tanggal_surat');
                $table->string('tujuan', 180);
                $table->string('perihal', 255);
                $table->string('lampiran', 100)->default('-');
                $table->string('sifat', 30)->default('Biasa'); // Biasa, Penting, Segera, Rahasia
                $table->string('metode', 20)->default('generate'); // generate | upload
                $table->longText('isi_surat')->nullable();
                $table->string('jabatan_penandatangan', 120)->default('Kepala RA Al Futuh');
                $table->string('nama_penandatangan', 150)->nullable();
                $table->string('tembusan', 255)->nullable();
                $table->string('file_lampiran', 255)->nullable();
                $table->text('keterangan')->nullable();
                $table->unsignedBigInteger('created_by')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keluar');
        Schema::dropIfExists('surat_masuk');
    }
};
