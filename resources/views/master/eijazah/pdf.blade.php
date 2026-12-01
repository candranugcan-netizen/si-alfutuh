<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Ijazah - {{ $eijazah->siswa->nama_siswa }}</title>
    <style>
        @page { size: A4 landscape; margin: 18mm; }
        body { font-family: DejaVu Sans, sans-serif; color: #17231d; font-size: 13px; }
        .frame { border: 5px double #245b43; min-height: 155mm; padding: 18px 34px; position: relative; }
        .header { text-align: center; border-bottom: 1px solid #9aab9e; padding-bottom: 12px; }
        .logo { width: 68px; height: 68px; object-fit: contain; margin-bottom: 6px; }
        .school { font-size: 19px; font-weight: bold; color: #174b35; text-transform: uppercase; }
        .school-subtitle { font-size: 11px; margin-top: 3px; }
        .document-title { text-align: center; margin: 20px 0 4px; font-size: 25px; letter-spacing: 2px; font-weight: bold; color: #174b35; }
        .number { text-align: center; font-size: 12px; margin-bottom: 18px; }
        .intro { text-align: center; margin: 0 0 10px; }
        .student-name { text-align: center; text-transform: uppercase; font-size: 22px; font-weight: bold; color: #174b35; margin: 8px 0; }
        .student-data { width: 65%; margin: 12px auto; border-collapse: collapse; }
        .student-data td { padding: 3px 4px; vertical-align: top; }
        .statement { text-align: center; margin: 14px 0; line-height: 1.7; }
        .signature { width: 100%; margin-top: 18px; }
        .signature td { width: 50%; text-align: center; vertical-align: top; }
        .signature-space { height: 52px; }
        .signer { font-weight: bold; text-decoration: underline; }
        .footer { position: absolute; bottom: 8px; right: 18px; font-size: 9px; color: #65756b; }
    </style>
</head>
<body>
    <div class="frame">
        <div class="header">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" class="logo" alt="Logo RA Al Futuh">
            @endif
            <div class="school">Madrasah RA Al Futuh</div>
            <div class="school-subtitle">Klepu, Rejosari, Semin, Gunungkidul</div>
        </div>

        <div class="document-title">IJAZAH</div>
        <div class="number">Nomor: {{ $eijazah->nomor_ijazah }}</div>

        <p class="intro">Dengan ini menerangkan bahwa:</p>
        <div class="student-name">{{ $eijazah->siswa->nama_siswa }}</div>

        <table class="student-data">
            <tr><td width="34%">Nomor Induk Siswa</td><td width="3%">:</td><td>{{ $eijazah->siswa->nis ?? '-' }}</td></tr>
            <tr><td>Tempat, tanggal lahir</td><td>:</td><td>{{ $eijazah->siswa->tempat_lahir ?? '-' }}{{ $eijazah->siswa->tanggal_lahir ? ', ' . \Carbon\Carbon::parse($eijazah->siswa->tanggal_lahir)->translatedFormat('d F Y') : '' }}</td></tr>
            <tr><td>Jenis kelamin</td><td>:</td><td>{{ $eijazah->siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td></tr>
            <tr><td>Tahun kelulusan</td><td>:</td><td>{{ $eijazah->tahun_lulus }}</td></tr>
        </table>

        <p class="statement">Telah menyelesaikan pendidikan pada Madrasah RA Al Futuh.<br>Ijazah ini diberikan sebagai tanda telah menyelesaikan pendidikan tersebut.</p>

        <table class="signature">
            <tr>
                <td></td>
                <td>{{ $eijazah->tempat_terbit }}, {{ $eijazah->tanggal_terbit->translatedFormat('d F Y') }}<br>Kepala RA</td>
            </tr>
            <tr>
                <td></td>
                <td class="signature-space"></td>
            </tr>
            <tr>
                <td></td>
                <td><span class="signer">{{ $eijazah->nama_kepala_ra }}</span><br>NIP. {{ $eijazah->nip_kepala_ra ?: '-' }}</td>
            </tr>
        </table>
        <div class="footer">Tahun kelulusan {{ $eijazah->tahun_lulus }}</div>
    </div>
</body>
</html>