<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaudGuru extends Model
{
    protected $table = 'taud_guru';

    protected $fillable = [
        'nik',
        'nama_guru',
        'jenis_kelamin',
        'jabatan',
        'no_hp',
        'alamat',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'status_aktif' => 'boolean',
        ];
    }
}
