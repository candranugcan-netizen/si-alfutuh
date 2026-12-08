<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('academy_materi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academy_jenjang_id')->constrained('academy_jenjang')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->enum('tipe_kelas', ['website', 'teleconference'])->default('website');
            $table->string('link_teleconference')->nullable();
            $table->dateTime('jadwal_teleconference')->nullable();
            $table->dateTime('jadwal_buka_at')->nullable();
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('passing_grade')->default(70);
            $table->unsignedInteger('urutan')->default(1);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('academy_materi');
    }
};
