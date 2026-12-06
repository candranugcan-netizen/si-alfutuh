<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaudSiswa extends Model
{
    protected $table = 'taud_siswa';

    protected $fillable = [
        'taud_tahun_akademik_id',
        'taud_kelas_id',
        'orang_tua_id',
        'nis',
        'nama_siswa',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'alamat',
        'nama_wali',
        'no_hp_wali',
        'agama',
        'anak_ke',
        'nominal_spp',
        'status_siswa',
        'tahun_masuk',
        'foto_anak',
        'akta_kelahiran',
        'kartu_keluarga',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'nominal_spp' => 'integer',
        ];
    }

    public function orangTua(): BelongsTo
    {
        return $this->belongsTo(OrangTua::class, 'orang_tua_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(TaudKelas::class, 'taud_kelas_id');
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }

    public function absensi(): HasMany
    {
        return $this->hasMany(TaudAbsensi::class, 'taud_siswa_id')->latest('tanggal');
    }

    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(TaudRiwayatKelas::class, 'taud_siswa_id')->latest();
    }

    public function transaksi(): HasMany
    {
        return $this->hasMany(TaudTransaksi::class, 'taud_siswa_id')->latest('tanggal');
    }
}
