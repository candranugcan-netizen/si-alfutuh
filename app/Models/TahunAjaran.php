<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tanggal_mulai',
        'tanggal_selesai',
        'semester',
        'is_active'
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public static function aktif(): ?self
    {
        $tanggal = Carbon::today()->toDateString();

        return static::query()
            ->whereNotNull('tanggal_mulai')
            ->whereNotNull('tanggal_selesai')
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_selesai', '>=', $tanggal)
            ->orderByDesc('tanggal_mulai')
            ->first()
            ?? static::query()
                ->whereNull('tanggal_mulai')
                ->whereNull('tanggal_selesai')
                ->where('is_active', true)
                ->first();
    }

    public function semesterPada(?Carbon $tanggal = null): string
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return $this->attributes['semester'] ?? 'Ganjil';
        }

        $tanggal ??= Carbon::today();
        $awalSemesterGenap = $this->tanggal_mulai->copy()->addMonths(6);

        return $tanggal->lt($awalSemesterGenap) ? 'Ganjil' : 'Genap';
    }

    public function getSemesterAttribute(?string $value): string
    {
        return $this->semesterPada();
    }

    public function getIsActiveAttribute(mixed $value): bool
    {
        if ($this->tanggal_mulai && $this->tanggal_selesai) {
            return Carbon::today()->betweenIncluded($this->tanggal_mulai, $this->tanggal_selesai);
        }

        return (bool) $value;
    }

    public function siswaMasuk(): HasMany
    {
        return $this->hasMany(Siswa::class, 'tahun_ajaran_id');
    }

    public function pendaftaranPpdb(): HasMany
    {
        return $this->hasMany(PpdbPendaftaran::class, 'tahun_ajaran_id');
    }

    public function riwayatKelas(): HasMany
    {
        return $this->hasMany(RiwayatKelas::class, 'tahun_ajaran_id');
    }

    public function eIjazahs(): HasMany
    {
        return $this->hasMany(Eijazah::class, 'tahun_ajaran_id');
    }

    public function erapors(): HasMany
    {
        return $this->hasMany(Erapor::class, 'tahun_ajaran_id');
    }

    public function aktivitasKenangan(): HasMany
    {
        return $this->hasMany(AktivitasKenangan::class, 'tahun_ajaran_id');
    }
}
