<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudRiwayatKelas extends Model
{
    protected $table = 'taud_riwayat_kelas';

    protected $fillable = [
        'taud_siswa_id',
        'taud_kelas_id',
        'taud_tahun_akademik_id',
        'keterangan',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(TaudSiswa::class, 'taud_siswa_id');
    }

    public function kelas(): BelongsTo
    {
        return $this->belongsTo(TaudKelas::class, 'taud_kelas_id');
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }
}
