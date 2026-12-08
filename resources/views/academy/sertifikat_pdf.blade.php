<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat - {{ $progress->nama_peserta }}</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 1cm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            margin: 0;
            padding: 0;
            color: #0b2438;
        }
        .cert-outer {
            border: 8px solid #0f3b5c;
            padding: 10px;
            height: 92%;
        }
        .cert-inner {
            border: 3px solid #c98a1c;
            padding: 28px 40px;
            text-align: center;
            height: 91%;
        }
        .logo {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            margin-bottom: 10px;
        }
        .org {
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #0f3b5c;
            text-transform: uppercase;
        }
        .title {
            font-size: 32px;
            font-weight: bold;
            color: #0b2438;
            margin: 10px 0 4px;
            letter-spacing: 3px;
        }
        .subtitle {
            font-size: 12px;
            color: #8a5a08;
            font-weight: bold;
            margin-bottom: 18px;
        }
        .given-to {
            font-size: 13px;
            color: #475569;
            margin-bottom: 6px;
        }
        .recipient {
            font-size: 28px;
            font-weight: bold;
            color: #0f3b5c;
            border-bottom: 2px solid #c98a1c;
            display: inline-block;
            padding: 4px 28px;
            margin-bottom: 16px;
        }
        .desc {
            font-size: 13px;
            line-height: 1.6;
            color: #334155;
            max-width: 680px;
            margin: 0 auto 24px;
        }
        .footer-table {
            width: 100%;
            margin-top: 20px;
            font-size: 12px;
        }
        .footer-table td {
            vertical-align: bottom;
            text-align: center;
        }
        .sign-space {
            height: 50px;
        }
    </style>
</head>
<body>
    <div class="cert-outer">
        <div class="cert-inner">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo" alt="Logo Al Futuh Online Academy">
            @endif
            <div class="org">Sekolah Islam Al Futuh &bull; Al Futuh Online Academy</div>
            <div class="title">SERTIFIKAT KELULUSAN</div>
            <div class="subtitle">Nomor: {{ $progress->nomor_sertifikat }}</div>

            <div class="given-to">Diberikan kepada:</div>
            <div class="recipient">{{ strtoupper($progress->nama_peserta) }}</div>

            <div class="desc">
                Telah menyelesaikan seluruh rangkaian pembelajaran, quiz, dan dinyatakan <strong>LULUS Ujian Akhir</strong> (Skor: {{ $progress->skor_ujian_akhir ?? 100 }}) pada program
                <strong>{{ $materi->judul }}</strong> ({{ $materi->jenjang->nama_jenjang ?? 'Online Academy' }})
                di Al Futuh Online Academy.
            </div>

            <table class="footer-table">
                <tr>
                    <td width="50%" style="text-align: left; color: #64748b;">
                        Diterbitkan di Semin, Gunungkidul<br>
                        Tanggal: {{ ($progress->tanggal_lulus ?? now())->translatedFormat('d F Y') }}
                    </td>
                    <td width="50%" style="text-align: right;">
                        Mengetahui,<br>
                        <strong>Pengelola Al Futuh Online Academy</strong>
                        <div class="sign-space"></div>
                        <strong>Sekolah Islam Al Futuh</strong>
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
