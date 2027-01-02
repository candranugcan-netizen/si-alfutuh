<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratMasuk extends Model
{
    use HasFactory;

    protected $table = 'surat_masuk';

    protected $fillable = [
        'tahun_ajaran_id',
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tanggal_diterima',
        'pengirim',
        'perihal',
        'sifat',
        'disposisi',
        'keterangan',
        'file_lampiran',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
            'tanggal_diterima' => 'date',
        ];
    }

    public function tahunAjaran(): BelongsTo
    {
        return $this->belongsTo(TahunAjaran::class, 'tahun_ajaran_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getFileUrlAttribute(): ?string
    {
        if (!$this->file_lampiran) {
            return null;
        }
        return asset('storage/surat_masuk/' . $this->file_lampiran);
    }

    public function getIsPdfAttribute(): bool
    {
        if (!$this->file_lampiran) {
            return false;
        }
        return strtolower(pathinfo($this->file_lampiran, PATHINFO_EXTENSION)) === 'pdf';
    }
}
