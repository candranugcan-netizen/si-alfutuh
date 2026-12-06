<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_ppdb_pendaftaran')) {
            Schema::create('taud_ppdb_pendaftaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_tahun_akademik_id')
                    ->nullable()
                    ->constrained('taud_tahun_akademik')
                    ->nullOnDelete();
                $table->string('no_pendaftaran')->unique();
                $table->string('nama_lengkap');
                $table->string('nama_panggilan')->nullable();
                $table->string('nik_atau_akta')->unique();
                $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
                $table->string('tempat_lahir');
                $table->date('tanggal_lahir');
                $table->string('nama_ayah');
                $table->string('nama_ibu');
                $table->string('pekerjaan_orang_tua')->nullable();
                $table->string('email_ortu');
                $table->string('no_hp_ortu');
                $table->text('alamat_lengkap');
                $table->string('file_kk')->nullable();
                $table->string('file_akta')->nullable();
                $table->string('file_foto')->nullable();
                $table->enum('status', ['Pending', 'Diterima', 'Ditolak'])->default('Pending');
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_ppdb_pendaftaran');
    }
};
