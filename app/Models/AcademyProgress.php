<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyProgress extends Model
{
    use HasFactory;

    protected $table = 'academy_progress';

    protected $fillable = [
        'user_id',
        'academy_peserta_id',
        'academy_materi_id',
        'session_token',
        'nama_peserta',
        'bab_selesai_ids',
        'skor_quiz',
        'quiz_attempts',
        'skor_ujian_akhir',
        'lulus_ujian',
        'nomor_sertifikat',
        'sertifikat_status',
        'sertifikat_diajukan_at',
        'sertifikat_disetujui_at',
        'sertifikat_disetujui_oleh',
        'catatan_sertifikat',
        'tanggal_lulus',
    ];

    protected $casts = [
        'bab_selesai_ids' => 'array',
        'skor_quiz' => 'array',
        'quiz_attempts' => 'array',
        'lulus_ujian' => 'boolean',
        'tanggal_lulus' => 'datetime',
        'sertifikat_diajukan_at' => 'datetime',
        'sertifikat_disetujui_at' => 'datetime',
    ];

    public function isSertifikatDisetujui(): bool
    {
        return $this->lulus_ujian && $this->sertifikat_status === 'disetujui';
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(AcademyMateri::class, 'academy_materi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(AcademyPeserta::class, 'academy_peserta_id');
    }
}
