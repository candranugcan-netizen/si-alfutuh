<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::transaction(function () {
            $tanggalHariIni = Carbon::today()->toDateString();
            $tahunAjarans = DB::table('tahun_ajarans')->orderBy('id')->get();

            foreach ($tahunAjarans as $tahunAjaran) {
                if (!preg_match('/^(\d{4})\/(\d{4})$/', $tahunAjaran->nama, $tahun)
                    || (int) $tahun[2] !== (int) $tahun[1] + 1) {
                    continue;
                }

                $tahunMulai = (int) $tahun[1];
                $tahunSelesai = (int) $tahun[2];
                $ganjilMulai = sprintf('%04d-07-01', $tahunMulai);
                $ganjilSelesai = sprintf('%04d-12-31', $tahunMulai);
                $genapMulai = sprintf('%04d-01-01', $tahunSelesai);
                $genapSelesai = sprintf('%04d-06-30', $tahunSelesai);

                DB::table('tahun_ajarans')->where('id', $tahunAjaran->id)->update([
                    'semester' => 'Ganjil',
                    'tanggal_mulai' => $ganjilMulai,
                    'tanggal_selesai' => $ganjilSelesai,
                    'is_active' => $tanggalHariIni >= $ganjilMulai && $tanggalHariIni <= $ganjilSelesai,
                ]);

                $tahunGenap = DB::table('tahun_ajarans')
                    ->where('nama', $tahunAjaran->nama)
                    ->where('semester', 'Genap')
                    ->first();

                $tahunGenapId = $tahunGenap?->id ?? DB::table('tahun_ajarans')->insertGetId([
                    'nama' => $tahunAjaran->nama,
                    'semester' => 'Genap',
                    'tanggal_mulai' => $genapMulai,
                    'tanggal_selesai' => $genapSelesai,
                    'is_active' => $tanggalHariIni >= $genapMulai && $tanggalHariIni <= $genapSelesai,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                if ($tahunGenap) {
                    DB::table('tahun_ajarans')->where('id', $tahunGenapId)->update([
                        'tanggal_mulai' => $genapMulai,
                        'tanggal_selesai' => $genapSelesai,
                        'is_active' => $tanggalHariIni >= $genapMulai && $tanggalHariIni <= $genapSelesai,
                    ]);
                }

                if (Schema::hasTable('erapor') && Schema::hasColumn('erapor', 'semester')) {
                    DB::table('erapor')
                        ->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->whereIn('semester', ['II', '2', 'Genap'])
                        ->update(['tahun_ajaran_id' => $tahunGenapId]);
                }

                if (Schema::hasTable('aktivitas_kenangan') && Schema::hasColumn('aktivitas_kenangan', 'semester')) {
                    DB::table('aktivitas_kenangan')
                        ->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->where('semester', 'Genap')
                        ->update(['tahun_ajaran_id' => $tahunGenapId]);
                }

                if (Schema::hasTable('riwayat_kelas')) {
                    DB::table('riwayat_kelas')
                        ->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->where('keterangan', '!=', 'Masuk Awal')
                        ->update(['tahun_ajaran_id' => $tahunGenapId]);
                }

                if (Schema::hasTable('e_ijazahs')) {
                    DB::table('e_ijazahs')
                        ->where('tahun_ajaran_id', $tahunAjaran->id)
                        ->update(['tahun_ajaran_id' => $tahunGenapId]);
                }
            }
        });
    }

    public function down(): void
    {
        // Semester-specific links cannot be safely recombined after new records use them.
    }
};
