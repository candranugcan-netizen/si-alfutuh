<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyMateri extends Model
{
    use HasFactory;

    protected $table = 'academy_materi';

    protected $fillable = [
        'academy_jenjang_id',
        'judul',
        'deskripsi',
        'tipe_kelas',
        'link_teleconference',
        'jadwal_teleconference',
        'jadwal_buka_at',
        'is_published',
        'passing_grade',
        'urutan',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'jadwal_buka_at' => 'datetime',
        'jadwal_teleconference' => 'datetime',
    ];

    public function jenjang(): BelongsTo
    {
        return $this->belongsTo(AcademyJenjang::class, 'academy_jenjang_id');
    }

    public function bab(): HasMany
    {
        return $this->hasMany(AcademyBab::class, 'academy_materi_id')->orderBy('urutan')->orderBy('id');
    }

    public function soal(): HasMany
    {
        return $this->hasMany(AcademySoal::class, 'academy_materi_id')->orderBy('urutan')->orderBy('id');
    }

    public function soalUjianAkhir(): HasMany
    {
        return $this->hasMany(AcademySoal::class, 'academy_materi_id')
            ->where('jenis', 'ujian_akhir')
            ->orderBy('urutan')
            ->orderBy('id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(AcademyProgress::class, 'academy_materi_id');
    }

    /**
     * Apakah materi sudah terbuka untuk publik berdasarkan jadwal admin
     */
    public function isTerbukaPublik(): bool
    {
        if (!$this->is_published) {
            return false;
        }
        if ($this->jadwal_buka_at && $this->jadwal_buka_at->isFuture()) {
            return false;
        }
        return true;
    }

    public function getStatusPublikAttribute(): string
    {
        if (!$this->is_published) {
            return 'Draft';
        }
        if ($this->jadwal_buka_at && $this->jadwal_buka_at->isFuture()) {
            return 'Terjadwal';
        }
        return 'Terbuka';
    }
}
