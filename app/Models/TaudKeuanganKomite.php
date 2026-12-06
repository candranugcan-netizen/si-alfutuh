<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudKeuanganKomite extends Model
{
    protected $table = 'taud_keuangan_komite';

    protected $fillable = [
        'komite_id',
        'user_id',
        'tanggal',
        'jenis_transaksi',
        'kategori',
        'nominal',
        'keterangan',
        'bukti_nota',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function komite(): BelongsTo
    {
        return $this->belongsTo(Komite::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
