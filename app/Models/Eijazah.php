<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Eijazah extends Model
{
    protected $table = 'e_ijazahs';

    protected $fillable = [
        'siswa_id',
        'tahun_ajaran_id',
        'nomor_ijazah',
        'tahun_lulus',
        'tanggal_terbit',
        'tempat_terbit',
        'nama_kepala_ra',
        'nip_kepala_ra',
        'scan_path',
    ];

    protected $casts = [
        'tahun_lulus' => 'integer',
        'tanggal_terbit' => 'date',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }
}