<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_kelas')) {
            Schema::create('taud_kelas', function (Blueprint $table) {
                $table->id();
                $table->foreignId('taud_tahun_akademik_id')
                    ->nullable()
                    ->constrained('taud_tahun_akademik')
                    ->nullOnDelete();
                $table->string('nama_kelas', 100);
                $table->string('kelompok', 50)->nullable();
                $table->unsignedInteger('kapasitas')->default(15);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_kelas');
    }
};
