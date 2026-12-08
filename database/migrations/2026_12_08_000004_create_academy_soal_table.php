<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_soal', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academy_materi_id')->constrained('academy_materi')->cascadeOnDelete();
            $table->foreignId('academy_bab_id')->nullable()->constrained('academy_bab')->cascadeOnDelete();
            $table->enum('jenis', ['quiz', 'ujian_akhir'])->default('quiz');
            $table->text('pertanyaan');
            $table->text('opsi_a');
            $table->text('opsi_b');
            $table->text('opsi_c');
            $table->text('opsi_d');
            $table->text('opsi_e')->nullable();
            $table->enum('jawaban_benar', ['A', 'B', 'C', 'D', 'E']);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_soal');
    }
};
