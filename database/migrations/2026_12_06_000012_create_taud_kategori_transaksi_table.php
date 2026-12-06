<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_kategori_transaksi')) {
            Schema::create('taud_kategori_transaksi', function (Blueprint $table) {
                $table->id();
                $table->string('nama_kategori', 100);
                $table->enum('jenis', ['Pemasukan', 'Pengeluaran']);
                $table->text('deskripsi')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_kategori_transaksi');
    }
};
