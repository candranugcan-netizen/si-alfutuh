<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('absensi_guru')) {
            Schema::create('absensi_guru', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
                $table->date('tanggal');
                $table->enum('status', ['Hadir', 'Izin', 'Sakit', 'Alpa'])->default('Hadir');
                $table->time('waktu_masuk')->nullable();
                $table->time('waktu_pulang')->nullable();
                $table->string('keterangan', 255)->nullable();
                $table->timestamps();

                $table->unique(['user_id', 'tanggal'], 'absensi_guru_user_tanggal_unique');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('absensi_guru');
    }
};
