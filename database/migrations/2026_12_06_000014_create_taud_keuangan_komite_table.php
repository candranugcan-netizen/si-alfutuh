<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('taud_keuangan_komite')) {
            Schema::create('taud_keuangan_komite', function (Blueprint $table) {
                $table->id();
                $table->foreignId('komite_id')
                    ->nullable()
                    ->constrained('komites')
                    ->nullOnDelete();
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->date('tanggal');
                $table->enum('jenis_transaksi', ['pemasukan', 'pengeluaran']);
                $table->string('kategori', 50);
                $table->decimal('nominal', 15, 2);
                $table->text('keterangan')->nullable();
                $table->string('bukti_nota')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('taud_keuangan_komite');
    }
};
