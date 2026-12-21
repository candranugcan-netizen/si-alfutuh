<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademyPendaftaran extends Model
{
    use HasFactory;

    protected $table = 'academy_pendaftaran';

    protected $fillable = [
        'academy_peserta_id',
        'academy_materi_id',
        'metode_pembayaran',
        'nominal',
        'nama_pengirim',
        'bank_pengirim',
        'bukti_transfer',
        'catatan_peserta',
        'status',
        'catatan_admin',
        'dikonfirmasi_at',
        'dikonfirmasi_oleh',
    ];

    protected $casts = [
        'nominal' => 'integer',
        'dikonfirmasi_at' => 'datetime',
    ];

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(AcademyPeserta::class, 'academy_peserta_id');
    }

    public function materi(): BelongsTo
    {
        return $this->belongsTo(AcademyMateri::class, 'academy_materi_id');
    }

    public function konfirmator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }

    public function getBuktiUrlAttribute(): ?string
    {
        if (!$this->bukti_transfer) {
            return null;
        }
        return asset('storage/academy_bukti/' . $this->bukti_transfer);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }
}
