<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademyJenjang extends Model
{
    use HasFactory;

    protected $table = 'academy_jenjang';

    protected $fillable = [
        'nama_jenjang',
        'deskripsi',
        'urutan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function materi(): HasMany
    {
        return $this->hasMany(AcademyMateri::class, 'academy_jenjang_id')->orderBy('urutan')->orderBy('id');
    }
}
