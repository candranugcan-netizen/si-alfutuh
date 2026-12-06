<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudPpdbPendaftaran extends Model
{
    protected $table = 'taud_ppdb_pendaftaran';

    protected $fillable = [
        'taud_tahun_akademik_id',
        'no_pendaftaran',
        'nama_lengkap',
        'nama_panggilan',
        'nik_atau_akta',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'nama_ayah',
        'nama_ibu',
        'pekerjaan_orang_tua',
        'email_ortu',
        'no_hp_ortu',
        'alamat_lengkap',
        'file_kk',
        'file_akta',
        'file_foto',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
        ];
    }

    public function tahunAkademik(): BelongsTo
    {
        return $this->belongsTo(TaudTahunAkademik::class, 'taud_tahun_akademik_id');
    }
}
