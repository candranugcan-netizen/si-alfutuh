<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaudKelas extends Model
{
    protected $table = 'taud_kelas';

    protected $fillable = [
        'taud_tahun_akademik_id',
        'nama_kelas',
        'kelompok',
        'kapasitas',
    ];

    protected function casts(): array
    {
        return [
            'kapasitas' => 'integer',
        ];
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }

    public function siswa(): HasMany
    {
        return $this->hasMany(TaudSiswa::class, 'taud_kelas_id');
    }
}
