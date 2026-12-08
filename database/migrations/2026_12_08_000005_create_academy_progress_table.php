<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('academy_materi_id')->constrained('academy_materi')->cascadeOnDelete();
            $table->string('session_token')->nullable()->index();
            $table->string('nama_peserta');
            $table->json('bab_selesai_ids')->nullable();
            $table->json('skor_quiz')->nullable();
            $table->unsignedInteger('skor_ujian_akhir')->nullable();
            $table->boolean('lulus_ujian')->default(false);
            $table->string('nomor_sertifikat')->nullable()->unique();
            $table->dateTime('tanggal_lulus')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_progress');
    }
};
