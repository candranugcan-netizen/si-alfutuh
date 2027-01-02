<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SuratKeluar extends Model
{
    use HasFactory;

    protected $table = 'surat_keluar';

    protected $fillable = [
        'tahun_ajaran_id',
        'nomor_agenda',
        'nomor_surat',
        'tanggal_surat',
        'tujuan',
        'perihal',
        'lampiran',
        'sifat',
        'metode',
        'pembuka_surat',
        'isi_surat',
        'acara_hari_tanggal',
        'acara_waktu',
        'acara_tempat',
        'penutup_surat',
        'jabatan_penandatangan',
        'nama_penandatangan',
        'tembusan',
        'file_lampiran',
        'keterangan',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'date',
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
        return asset('storage/surat_keluar/' . $this->file_lampiran);
    }

    public function getIsPdfAttribute(): bool
    {
        if (!$this->file_lampiran) {
            return false;
        }
        return strtolower(pathinfo($this->file_lampiran, PATHINFO_EXTENSION)) === 'pdf';
    }

    public function getTanggalSuratIndoAttribute(): string
    {
        if (!$this->tanggal_surat) {
            return '-';
        }
        $bulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $d = $this->tanggal_surat;
        return $d->day . ' ' . ($bulan[(int) $d->month] ?? $d->format('F')) . ' ' . $d->year;
    }

    public function getTanggalSuratSingkatIndoAttribute(): string
    {
        if (!$this->tanggal_surat) {
            return '-';
        }
        $bulan = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        $d = $this->tanggal_surat;
        return $d->day . ' ' . ($bulan[(int) $d->month] ?? $d->format('M')) . ' ' . $d->year;
    }
}
