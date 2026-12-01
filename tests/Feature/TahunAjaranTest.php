<?php

namespace Tests\Feature;

use App\Models\TahunAjaran;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TahunAjaranTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_semester_boundaries_follow_the_indonesian_school_calendar(): void
    {
        $ganjil = TahunAjaran::make([
            'nama' => '2026/2027',
            'semester' => 'Ganjil',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2026-12-31',
        ]);
        $genap = TahunAjaran::make([
            'nama' => '2026/2027',
            'semester' => 'Genap',
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-06-30',
        ]);

        Carbon::setTestNow('2026-12-31');
        $this->assertSame('Ganjil', $ganjil->semester);
        $this->assertTrue($ganjil->is_active);
        $this->assertFalse($genap->is_active);

        Carbon::setTestNow('2027-01-01');
        $this->assertSame('Genap', $genap->semester);
        $this->assertTrue($genap->is_active);
        $this->assertFalse($ganjil->is_active);

        Carbon::setTestNow('2027-06-30');
        $this->assertTrue($genap->is_active);

        Carbon::setTestNow('2027-07-01');
        $this->assertFalse($genap->is_active);
    }
}