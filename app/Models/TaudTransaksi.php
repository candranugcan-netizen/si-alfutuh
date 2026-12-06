<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudTransaksi extends Model
{
    protected $table = 'taud_transaksi';

    protected $fillable = [
        'no_transaksi',
        'tanggal',
        'jenis',
        'taud_kategori_transaksi_id',
        'sumber_dana_id',
        'taud_siswa_id',
        'untuk_bulan',
        'user_id',
        'nominal',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'nominal' => 'decimal:2',
        ];
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(TaudKategoriTransaksi::class, 'taud_kategori_transaksi_id');
    }

    public function sumberDana(): BelongsTo
    {
        return $this->belongsTo(TaudKategoriTransaksi::class, 'sumber_dana_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(TaudSiswa::class, 'taud_siswa_id');
    }

    public function pencatat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
