<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyBab extends Model
{
    use HasFactory;

    protected $table = 'academy_bab';

    protected $fillable = [
        'academy_materi_id',
        'judul',
        'urutan',
        'video_youtube_url',
        'deskripsi',
        'file_pdf',
        'jadwal_buka_at',
        'is_published',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'jadwal_buka_at' => 'datetime',
    ];

    public function materi(): BelongsTo
    {
        return $this->belongsTo(AcademyMateri::class, 'academy_materi_id');
    }

    public function soalQuiz(): HasMany
    {
        return $this->hasMany(AcademySoal::class, 'academy_bab_id')
            ->where('jenis', 'quiz')
            ->orderBy('urutan')
            ->orderBy('id');
    }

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

    /**
     * Konversi link YouTube biasa/short/share menjadi URL embed aman
     */
    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $url = trim($this->video_youtube_url ?? '');
        if ($url === '') {
            return null;
        }

        if (preg_match('/(?:(?:m\.)?youtube\.com\/(?:watch\?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1] . '?rel=0&playsinline=1';
        }

        return null;
    }

    public function getPdfUrlAttribute(): ?string
    {
        if (!$this->file_pdf) {
            return null;
        }

        return asset('storage/academy_pdf/' . $this->file_pdf);
    }
}
