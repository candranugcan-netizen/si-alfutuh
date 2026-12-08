<?php

namespace App\Imports;

use App\Models\AcademySoal;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AcademySoalImport implements ToModel, WithHeadingRow
{
    protected int $materiId;
    protected ?int $babId;
    protected string $jenis;
    protected int $urutan;

    public function __construct(int $materiId, ?int $babId, string $jenis = 'quiz')
    {
        $this->materiId = $materiId;
        $this->babId = $babId;
        $this->jenis = $jenis;
        $this->urutan = (int) AcademySoal::where('academy_materi_id', $materiId)
            ->where('academy_bab_id', $babId)
            ->where('jenis', $jenis)
            ->max('urutan');
    }

    public function model(array $row)
    {
        $pertanyaan = trim((string) ($row['pertanyaan'] ?? ''));
        $opsiA = trim((string) ($row['opsi_a'] ?? ''));
        $opsiB = trim((string) ($row['opsi_b'] ?? ''));
        $opsiC = trim((string) ($row['opsi_c'] ?? ''));
        $opsiD = trim((string) ($row['opsi_d'] ?? ''));
        $opsiE = trim((string) ($row['opsi_e'] ?? ''));

        if ($pertanyaan === '' || $opsiA === '' || $opsiB === '' || $opsiC === '' || $opsiD === '') {
            return null;
        }

        $jawaban = strtoupper(trim((string) ($row['jawaban_benar'] ?? 'A')));
        if (!in_array($jawaban, ['A', 'B', 'C', 'D', 'E'], true)) {
            $jawaban = 'A';
        }
        if ($jawaban === 'E' && $opsiE === '') {
            $jawaban = 'A';
        }

        $this->urutan++;

        return new AcademySoal([
            'academy_materi_id' => $this->materiId,
            'academy_bab_id' => $this->jenis === 'quiz' ? $this->babId : null,
            'jenis' => $this->jenis,
            'pertanyaan' => $pertanyaan,
            'opsi_a' => $opsiA,
            'opsi_b' => $opsiB,
            'opsi_c' => $opsiC,
            'opsi_d' => $opsiD,
            'opsi_e' => $opsiE !== '' ? $opsiE : null,
            'jawaban_benar' => $jawaban,
            'urutan' => $this->urutan,
        ]);
    }
}
