<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TaudBerita extends Model
{
    protected $table = 'taud_berita';

    protected $fillable = [
        'user_id',
        'judul',
        'slug',
        'konten',
        'gambar',
        'status',
    ];

    public function penulis(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
