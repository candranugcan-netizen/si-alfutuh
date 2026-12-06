<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudAbsensiGuru extends Model
{
    protected $table = 'taud_absensi_guru';

    protected $fillable = [
        'taud_tahun_akademik_id',
        'taud_guru_id',
        'tanggal',
        'status',
        'waktu_masuk',
        'waktu_pulang',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function guru(): BelongsTo
    {
        return $this->belongsTo(TaudGuru::class, 'taud_guru_id');
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }
}
