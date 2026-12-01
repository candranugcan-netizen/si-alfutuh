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

    public function test_semester_and_active_status_follow_the_date_range(): void
    {
        $tahunAjaran = TahunAjaran::make([
            'nama' => '2026/2027',
            'tanggal_mulai' => '2026-07-01',
            'tanggal_selesai' => '2027-06-30',
        ]);

        Carbon::setTestNow('2026-12-31');
        $this->assertSame('Ganjil', $tahunAjaran->semester);
        $this->assertTrue($tahunAjaran->is_active);

        Carbon::setTestNow('2027-01-01');
        $this->assertSame('Genap', $tahunAjaran->semester);
        $this->assertTrue($tahunAjaran->is_active);

        Carbon::setTestNow('2027-07-01');
        $this->assertFalse($tahunAjaran->is_active);
    }
}