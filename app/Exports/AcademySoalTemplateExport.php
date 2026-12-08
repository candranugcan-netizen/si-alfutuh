<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class AcademySoalTemplateExport implements FromArray, WithHeadings
{
    public function headings(): array
    {
        return [
            'pertanyaan',
            'opsi_a',
            'opsi_b',
            'opsi_c',
            'opsi_d',
            'opsi_e',
            'jawaban_benar',
        ];
    }

    public function array(): array
    {
        return [
            [
                'Berapa jumlah rukun iman dalam Islam?',
                '4 perkara',
                '5 perkara',
                '6 perkara',
                '7 perkara',
                '',
                'C',
            ],
            [
                'Contoh soal dengan 5 pilihan: Rukun iman yang pertama adalah iman kepada...',
                'Malaikat',
                'Kitab-kitab',
                'Rasul-rasul',
                'Hari Akhir',
                'Allah Subhanahu wa Ta\'ala',
                'E',
            ],
        ];
    }
}
