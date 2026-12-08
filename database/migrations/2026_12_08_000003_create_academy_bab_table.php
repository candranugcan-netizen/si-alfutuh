<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_bab', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academy_materi_id')->constrained('academy_materi')->cascadeOnDelete();
            $table->string('judul');
            $table->unsignedInteger('urutan')->default(1);
            $table->string('video_youtube_url')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('file_pdf')->nullable();
            $table->dateTime('jadwal_buka_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_bab');
    }
};
