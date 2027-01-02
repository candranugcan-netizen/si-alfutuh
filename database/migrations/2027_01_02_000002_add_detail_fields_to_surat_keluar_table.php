<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('surat_keluar')) {
            return;
        }

        Schema::table('surat_keluar', function (Blueprint $table) {
            if (!Schema::hasColumn('surat_keluar', 'pembuka_surat')) {
                $table->text('pembuka_surat')->nullable()->after('metode');
            }
            if (!Schema::hasColumn('surat_keluar', 'acara_hari_tanggal')) {
                $table->string('acara_hari_tanggal', 150)->nullable()->after('isi_surat');
            }
            if (!Schema::hasColumn('surat_keluar', 'acara_waktu')) {
                $table->string('acara_waktu', 100)->nullable()->after('acara_hari_tanggal');
            }
            if (!Schema::hasColumn('surat_keluar', 'acara_tempat')) {
                $table->string('acara_tempat', 200)->nullable()->after('acara_waktu');
            }
            if (!Schema::hasColumn('surat_keluar', 'penutup_surat')) {
                $table->text('penutup_surat')->nullable()->after('acara_tempat');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('surat_keluar')) {
            return;
        }

        Schema::table('surat_keluar', function (Blueprint $table) {
            foreach ([
                'penutup_surat',
                'acara_tempat',
                'acara_waktu',
                'acara_hari_tanggal',
                'pembuka_surat',
            ] as $col) {
                if (Schema::hasColumn('surat_keluar', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
