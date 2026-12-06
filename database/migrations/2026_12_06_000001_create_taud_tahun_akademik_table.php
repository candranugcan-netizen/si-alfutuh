<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_tahun_akademik')) {
            Schema::create('taud_tahun_akademik', function (Blueprint $table) {
                $table->id();
                $table->string('tahun_ajaran', 20); // Contoh: 2026/2027
                $table->unsignedSmallInteger('tahun_mulai');
                $table->unsignedSmallInteger('tahun_selesai');
                $table->enum('semester', ['Ganjil', 'Genap']);
                $table->date('tanggal_mulai');   // Ganjil: 01 Jul, Genap: 01 Jan
                $table->date('tanggal_selesai'); // Ganjil: 31 Des, Genap: 30 Jun
                $table->boolean('is_active')->default(false);
                $table->boolean('buka_penerimaan')->default(false);
                $table->boolean('buka_kenaikan')->default(false);
                $table->boolean('buka_kelulusan')->default(false);
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();

                $table->unique(['tahun_ajaran', 'semester'], 'taud_ta_semester_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_tahun_akademik');
    }
};
