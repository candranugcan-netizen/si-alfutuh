<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('academy_progress')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                if (!Schema::hasColumn('academy_progress', 'sertifikat_status')) {
                    // belum_ajukan | menunggu | disetujui | ditolak
                    $table->string('sertifikat_status', 30)->default('belum_ajukan')->after('nomor_sertifikat');
                }
                if (!Schema::hasColumn('academy_progress', 'sertifikat_diajukan_at')) {
                    $table->timestamp('sertifikat_diajukan_at')->nullable()->after('sertifikat_status');
                }
                if (!Schema::hasColumn('academy_progress', 'sertifikat_disetujui_at')) {
                    $table->timestamp('sertifikat_disetujui_at')->nullable()->after('sertifikat_diajukan_at');
                }
                if (!Schema::hasColumn('academy_progress', 'sertifikat_disetujui_oleh')) {
                    $table->unsignedBigInteger('sertifikat_disetujui_oleh')->nullable()->after('sertifikat_disetujui_at');
                }
                if (!Schema::hasColumn('academy_progress', 'catatan_sertifikat')) {
                    $table->text('catatan_sertifikat')->nullable()->after('sertifikat_disetujui_oleh');
                }
            });

            // Data lama yang sudah memiliki nomor_sertifikat & lulus_ujian otomatis dianggap sudah disetujui
            DB::table('academy_progress')
                ->where('lulus_ujian', true)
                ->whereNotNull('nomor_sertifikat')
                ->where('sertifikat_status', 'belum_ajukan')
                ->update([
                    'sertifikat_status' => 'disetujui',
                    'sertifikat_disetujui_at' => DB::raw('COALESCE(tanggal_lulus, updated_at)'),
                ]);
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('academy_progress')) {
            Schema::table('academy_progress', function (Blueprint $table) {
                foreach ([
                    'catatan_sertifikat',
                    'sertifikat_disetujui_oleh',
                    'sertifikat_disetujui_at',
                    'sertifikat_diajukan_at',
                    'sertifikat_status',
                ] as $col) {
                    if (Schema::hasColumn('academy_progress', $col)) {
                        $table->dropColumn($col);
                    }
                }
            });
        }
    }
};
