<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TaudKategoriTransaksi extends Model
{
    protected $table = 'taud_kategori_transaksi';

    protected $fillable = [
        'nama_kategori',
        'jenis',
        'deskripsi',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(TaudTransaksi::class, 'taud_kategori_transaksi_id');
    }
}
