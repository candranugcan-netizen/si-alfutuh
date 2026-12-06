<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudAbsensi extends Model
{
    protected $table = 'taud_absensi';

    protected $fillable = [
        'taud_tahun_akademik_id',
        'taud_siswa_id',
        'tanggal',
        'status',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(TaudSiswa::class, 'taud_siswa_id');
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }
}
