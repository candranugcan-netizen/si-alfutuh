<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Perluas academy_materi: dukung gratis/berbayar, info rekening, token quiz, dan tipe_kelas = 'quiz'
        if (Schema::hasTable('academy_materi')) {
            Schema::table('academy_materi', function (Blueprint $table) {
                if (!Schema::hasColumn('academy_materi', 'is_berbayar')) {
                    $table->boolean('is_berbayar')->default(false)->after('tipe_kelas');
                }
                if (!Schema::hasColumn('academy_materi', 'harga')) {
                    $table->unsignedInteger('harga')->default(0)->after('is_berbayar');
                }
                if (!Schema::hasColumn('academy_materi', 'info_rekening')) {
                    $table->text('info_rekening')->nullable()->after('harga');
                }
                if (!Schema::hasColumn('academy_materi', 'token_akses')) {
                    $table->string('token_akses', 32)->nullable()->unique()->after('info_rekening');
                }
            });

            // Pastikan tipe_kelas dapat menampung nilai 'quiz' (ubah dari ENUM bila diperlukan)
            if (DB::getDriverName() === 'mysql') {
                DB::statement("ALTER TABLE academy_materi MODIFY COLUMN tipe_kelas VARCHAR(30) NOT NULL DEFAULT 'website'");
            }
        }

        // 2. Tabel akun peserta khusus Al Futuh Online Academy
        if (!Schema::hasTable('academy_peserta')) {
            Schema::create('academy_peserta', function (Blueprint $table) {
                $table->id();
                $table->string('nama_lengkap', 150);
                $table->string('email', 150)->unique();
                $table->string('no_wa', 30)->nullable();
                $table->string('password');
                $table->rememberToken();
                $table->timestamps();
            });
        }

        // 3. Tabel pendaftaran & konfirmasi pembayaran manual per materi
        if (!Schema::hasTable('academy_pendaftaran')) {
            Schema::create('academy_pendaftaran', function (Blueprint $table) {
                $table->id();
                $table->foreignId('academy_peserta_id')->constrained('academy_peserta')->cascadeOnDelete();
                $table->foreignId('academy_materi_id')->constrained('academy_materi')->cascadeOnDelete();
                $table->string('metode_pembayaran', 30)->default('gratis'); // gratis, transfer_manual, qris
                $table->unsignedInteger('nominal')->default(0);
                $table->string('nama_pengirim', 150)->nullable();
                $table->string('bank_pengirim', 100)->nullable();
                $table->string('bukti_transfer', 255)->nullable();
                $table->text('catatan_peserta')->nullable();
                $table->string('status', 30)->default('pending'); // aktif, pending, ditolak
                $table->text('catatan_admin')->nullable();
                $table->timestamp('dikonfirmasi_at')->nullable();
                $table->unsignedBigInteger('dikonfirmasi_oleh')->nullable();
                $table->timestamps();

                $table->unique(['academy_peserta_id', 'academy_materi_id'], 'academy_pendaftaran_peserta_materi_unique');
            });
        }

        // 4. Hubungkan academy_progress ke academy_peserta (non-destruktif)
        if (Schema::hasTable('academy_progress') && !Schema::hasColumn('academy_progress', 'academy_peserta_id')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                $table->unsignedBigInteger('academy_peserta_id')->nullable()->after('user_id')->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('academy_progress') && Schema::hasColumn('academy_progress', 'academy_peserta_id')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                $table->dropColumn('academy_peserta_id');
            });
        }

        Schema::dropIfExists('academy_pendaftaran');
        Schema::dropIfExists('academy_peserta');

        if (Schema::hasTable('academy_materi')) {
            Schema::table('academy_materi', function (Blueprint $table) {
                foreach (['token_akses', 'info_rekening', 'harga', 'is_berbayar'] as $col) {
                    if (Schema::hasColumn('academy_materi', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
