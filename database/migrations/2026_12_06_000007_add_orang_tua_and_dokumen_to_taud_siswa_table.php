<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('taud_siswa')) {
            Schema::table('taud_siswa', function (Blueprint $table) {
                if (!Schema::hasColumn('taud_siswa', 'orang_tua_id')) {
                    $table->foreignId('orang_tua_id')
                        ->nullable()
                        ->after('taud_kelas_id')
                        ->constrained('orang_tua')
                        ->nullOnDelete();
                }
                if (!Schema::hasColumn('taud_siswa', 'foto_anak')) {
                    $table->string('foto_anak')->nullable()->after('tahun_masuk');
                }
                if (!Schema::hasColumn('taud_siswa', 'akta_kelahiran')) {
                    $table->string('akta_kelahiran')->nullable()->after('foto_anak');
                }
                if (!Schema::hasColumn('taud_siswa', 'kartu_keluarga')) {
                    $table->string('kartu_keluarga')->nullable()->after('akta_kelahiran');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('taud_siswa')) {
            Schema::table('taud_siswa', function (Blueprint $table) {
                if (Schema::hasColumn('taud_siswa', 'orang_tua_id')) {
                    $table->dropForeign(['orang_tua_id']);
                    $table->dropColumn('orang_tua_id');
                }
                foreach (['foto_anak', 'akta_kelahiran', 'kartu_keluarga'] as $col) {
                    if (Schema::hasColumn('taud_siswa', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
