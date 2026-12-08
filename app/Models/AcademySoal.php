<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademySoal extends Model
{
    use HasFactory;

    protected $table = 'academy_soal';

    protected $fillable = [
        'academy_materi_id',
        'academy_bab_id',
        'jenis',
        'pertanyaan',
        'opsi_a',
        'opsi_b',
        'opsi_c',
        'opsi_d',
        'opsi_e',
        'jawaban_benar',
        'urutan',
    ];

    public function materi(): BelongsTo
    {
        return $this->belongsTo(AcademyMateri::class, 'academy_materi_id');
    }

    public function bab(): BelongsTo
    {
        return $this->belongsTo(AcademyBab::class, 'academy_bab_id');
    }

    /**
     * Daftar opsi jawaban (4 pilihan A-D, atau 5 pilihan A-E jika opsi_e diisi)
     */
    public function getOpsiListAttribute(): array
    {
        $opsi = [
            'A' => $this->opsi_a,
            'B' => $this->opsi_b,
            'C' => $this->opsi_c,
            'D' => $this->opsi_d,
        ];

        if (!empty(trim((string) $this->opsi_e))) {
            $opsi['E'] = $this->opsi_e;
        }

        return $opsi;
    }
}
