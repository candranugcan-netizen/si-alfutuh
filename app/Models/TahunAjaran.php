<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

class TahunAjaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'tahun_mulai',
        'tahun_selesai',
        'semester',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
        'buka_penerimaan',
        'buka_kenaikan',
        'buka_kelulusan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tahun_mulai' => 'integer',
            'tahun_selesai' => 'integer',
            'tanggal_mulai' => 'date',
            'tanggal_selesai' => 'date',
            'is_active' => 'boolean',
            'buka_penerimaan' => 'boolean',
            'buka_kenaikan' => 'boolean',
            'buka_kelulusan' => 'boolean',
        ];
    }

    /**
     * Hitung rentang tanggal terkunci sesuai aturan semester RA (sama seperti TAUD):
     * - Ganjil: 1 Juli - 31 Desember (tahun_mulai)
     * - Genap : 1 Januari - 30 Juni (tahun_selesai = tahun_mulai + 1)
     */
    public static function computeDateRange(int $tahunMulai, string $semester): array
    {
        $tahunSelesai = $tahunMulai + 1;

        if ($semester === 'Ganjil') {
            return [
                'tahun_selesai' => $tahunSelesai,
                'nama' => "{$tahunMulai}/{$tahunSelesai}",
                'tahun_ajaran' => "{$tahunMulai}/{$tahunSelesai}",
                'tanggal_mulai' => sprintf('%04d-07-01', $tahunMulai),
                'tanggal_selesai' => sprintf('%04d-12-31', $tahunMulai),
            ];
        }

        return [
            'tahun_selesai' => $tahunSelesai,
            'nama' => "{$tahunMulai}/{$tahunSelesai}",
            'tahun_ajaran' => "{$tahunMulai}/{$tahunSelesai}",
            'tanggal_mulai' => sprintf('%04d-01-01', $tahunSelesai),
            'tanggal_selesai' => sprintf('%04d-06-30', $tahunSelesai),
        ];
    }

    /**
     * Ambil tahun ajaran RA yang sedang aktif.
     */
    public static function getActive(): ?self
    {
        try {
            if (!Schema::hasTable('tahun_ajarans')) {
                return null;
            }
            return self::where('is_active', true)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function getTahunAjaranAttribute(): string
    {
        return (string) ($this->attributes['nama'] ?? '');
    }

    public function containsDate($date): bool
    {
        if (!$this->tanggal_mulai || !$this->tanggal_selesai) {
            return false;
        }

        $target = Carbon::parse($date)->startOfDay();
        return $target->betweenIncluded(
            Carbon::parse($this->tanggal_mulai)->startOfDay(),
            Carbon::parse($this->tanggal_selesai)->startOfDay()
        );
    }
}
