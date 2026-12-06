<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaudMateriParenting extends Model
{
    protected $table = 'taud_materi_parenting';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tipe',
        'file_pdf',
        'link_youtube',
    ];
}
