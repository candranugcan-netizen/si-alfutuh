<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_guru')) {
            Schema::create('taud_guru', function (Blueprint $table) {
                $table->id();
                $table->string('nik', 50)->nullable();
                $table->string('nama_guru', 150);
                $table->enum('jenis_kelamin', ['L', 'P'])->default('P');
                $table->string('jabatan', 100)->nullable();
                $table->string('no_hp', 30)->nullable();
                $table->text('alamat')->nullable();
                $table->boolean('status_aktif')->default(true);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_guru');
    }
};
