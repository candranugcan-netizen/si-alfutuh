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
        'academy_materi_id',
        'session_token',
        'nama_peserta',
        'bab_selesai_ids',
        'skor_quiz',
        'skor_ujian_akhir',
        'lulus_ujian',
        'nomor_sertifikat',
        'tanggal_lulus',
    ];

    protected $casts = [
        'bab_selesai_ids' => 'array',
        'skor_quiz' => 'array',
        'lulus_ujian' => 'boolean',
        'tanggal_lulus' => 'datetime',
    ];

    public function materi(): BelongsTo
    {
        return $this->belongsTo(AcademyMateri::class, 'academy_materi_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
