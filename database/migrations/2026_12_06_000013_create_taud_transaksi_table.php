<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_transaksi')) {
            Schema::create('taud_transaksi', function (Blueprint $table) {
                $table->id();
                $table->string('no_transaksi', 50)->unique();
                $table->date('tanggal');
                $table->enum('jenis', ['Pemasukan', 'Pengeluaran']);
                $table->foreignId('taud_kategori_transaksi_id')
                    ->constrained('taud_kategori_transaksi')
                    ->restrictOnDelete();
                $table->foreignId('sumber_dana_id')
                    ->nullable()
                    ->constrained('taud_kategori_transaksi')
                    ->nullOnDelete();
                // Pembayaran SPP tidak terikat tahun akademik agar bisa bayar multi-bulan lintas tahun
                $table->foreignId('taud_siswa_id')
                    ->nullable()
                    ->constrained('taud_siswa')
                    ->nullOnDelete();
                $table->string('untuk_bulan', 100)->nullable();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->decimal('nominal', 15, 2);
                $table->text('keterangan')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_transaksi');
    }
};
