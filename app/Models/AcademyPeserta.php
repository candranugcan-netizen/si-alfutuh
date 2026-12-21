<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyPeserta extends Model
{
    use HasFactory;

    protected $table = 'academy_peserta';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'no_wa',
        'password',
        'remember_token',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function pendaftaran(): HasMany
    {
        return $this->hasMany(AcademyPendaftaran::class, 'academy_peserta_id');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(AcademyProgress::class, 'academy_peserta_id');
    }
}
