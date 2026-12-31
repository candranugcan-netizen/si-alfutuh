<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Bukti Pendaftaran PPDB - {{ $pendaftaran->no_pendaftaran }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.4cm 1.5cm;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 3px solid {{ $accentColor }};
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .header-table td {
            vertical-align: middle;
            padding-bottom: 10px;
        }
        .logo {
            width: 68px;
            height: 68px;
            border-radius: 50%;
        }
        .school-name {
            font-size: 16px;
            font-weight: bold;
            color: {{ $accentColor }};
            margin: 0 0 2px 0;
            text-transform: uppercase;
        }
        .school-sub {
            font-size: 11px;
            color: #475569;
            margin: 0;
        }
        .doc-title {
            text-align: center;
            margin: 12px 0 14px;
        }
        .doc-title h1 {
            font-size: 15px;
            text-transform: uppercase;
            margin: 0 0 3px;
            color: #0f172a;
            letter-spacing: 0.5px;
        }
        .doc-title p {
            margin: 0;
            font-size: 10.5px;
            color: #64748b;
        }
        .receipt-box {
            width: 100%;
            border-collapse: collapse;
            background-color: {{ $softBg }};
            border: 1px solid {{ $softBorder }};
            margin-bottom: 16px;
        }
        .receipt-box td {
            padding: 10px 14px;
            vertical-align: middle;
        }
        .label-sm {
            font-size: 9.5px;
            text-transform: uppercase;
            color: #64748b;
            font-weight: bold;
            letter-spacing: 0.4px;
            display: block;
            margin-bottom: 2px;
        }
        .reg-number {
            font-size: 16px;
            font-weight: bold;
            color: {{ $accentColor }};
        }
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            font-size: 10px;
            font-weight: bold;
            border-radius: 4px;
            color: #ffffff;
            background-color: {{ $pendaftaran->status === 'Diterima' ? '#15803d' : ($pendaftaran->status === 'Ditolak' ? '#dc2626' : '#d97706') }};
        }
        .section-heading {
            background-color: #f1f5f9;
            border-left: 4px solid {{ $accentColor }};
            padding: 5px 10px;
            font-size: 11px;
            font-weight: bold;
            color: #0f172a;
            margin: 14px 0 6px;
            text-transform: uppercase;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
        }
        .data-table td {
            padding: 5px 8px;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 10.5px;
        }
        .data-table td.field {
            width: 32%;
            color: #475569;
            font-weight: bold;
        }
        .data-table td.sep {
            width: 3%;
            text-align: center;
            color: #64748b;
        }
        .data-table td.val {
            width: 65%;
            color: #0f172a;
        }
        .info-box {
            margin-top: 16px;
            padding: 10px 14px;
            border: 1px dashed #94a3b8;
            background-color: #f8fafc;
            font-size: 10px;
            color: #334155;
        }
        .info-box ul {
            margin: 4px 0 0;
            padding-left: 16px;
        }
        .footer-table {
            width: 100%;
            margin-top: 24px;
            font-size: 10px;
            color: #475569;
        }
        .footer-table td {
            vertical-align: top;
        }
        .sign-space {
            height: 48px;
        }
    </style>
</head>
<body>
    <table class="header-table">
        <tr>
            <td width="82">
                @if($logoBase64)
                    <img src="{{ $logoBase64 }}" class="logo" alt="Logo {{ $jenjangNama }}">
                @endif
            </td>
            <td>
                <p class="school-name">{{ $jenjangNama }}</p>
                <p class="school-sub">Sekolah Islam Al Futuh &bull; Semin, Gunungkidul, D.I. Yogyakarta</p>
                <p class="school-sub">WhatsApp Panitia PPDB: 0858-6448-0331</p>
            </td>
        </tr>
    </table>

    <div class="doc-title">
        <h1>Bukti Pendaftaran PPDB Online</h1>
        <p>Dokumen ini merupakan tanda bukti resmi pendaftaran peserta didik baru {{ $jenjangNama }}</p>
    </div>

    <table class="receipt-box">
        <tr>
            <td width="50%">
                <span class="label-sm">Nomor Pendaftaran</span>
                <span class="reg-number">{{ $pendaftaran->no_pendaftaran }}</span>
            </td>
            <td width="25%">
                <span class="label-sm">Status Saat Ini</span>
                <span class="status-badge">
                    {{ $pendaftaran->status === 'Pending' ? 'Pending (Verifikasi)' : $pendaftaran->status }}
                </span>
            </td>
            <td width="25%" style="text-align: right;">
                <span class="label-sm">Waktu Daftar</span>
                <strong>{{ $pendaftaran->created_at ? $pendaftaran->created_at->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}</strong>
            </td>
        </tr>
    </table>

    <div class="section-heading">Data Calon {{ $sebutanPeserta }}</div>
    <table class="data-table">
        <tr>
            <td class="field">Nama Lengkap</td>
            <td class="sep">:</td>
            <td class="val"><strong>{{ $pendaftaran->nama_lengkap }}</strong></td>
        </tr>
        <tr>
            <td class="field">Nama Panggilan</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->nama_panggilan ?: '-' }}</td>
        </tr>
        <tr>
            <td class="field">NIK / No. Akta Kelahiran</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->nik_atau_akta }}</td>
        </tr>
        <tr>
            <td class="field">Jenis Kelamin</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->jenis_kelamin }}</td>
        </tr>
        <tr>
            <td class="field">Tempat, Tanggal Lahir</td>
            <td class="sep">:</td>
            <td class="val">
                {{ $pendaftaran->tempat_lahir ?: '-' }},
                {{ $pendaftaran->tanggal_lahir ? \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') : '-' }}
            </td>
        </tr>
        @if(!empty($pendaftaran->agama))
        <tr>
            <td class="field">Agama</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->agama }}</td>
        </tr>
        @endif
    </table>

    <div class="section-heading">Data Orang Tua / Wali</div>
    <table class="data-table">
        <tr>
            <td class="field">Nama Ayah</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->nama_ayah ?: '-' }}</td>
        </tr>
        <tr>
            <td class="field">Nama Ibu</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->nama_ibu ?: '-' }}</td>
        </tr>
        <tr>
            <td class="field">No. HP / WhatsApp</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->no_hp_ortu ?: '-' }}</td>
        </tr>
        <tr>
            <td class="field">Email Orang Tua</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->email_ortu ?: '-' }}</td>
        </tr>
        <tr>
            <td class="field">Alamat Lengkap</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->alamat_lengkap ?: '-' }}</td>
        </tr>
    </table>

    <div class="section-heading">Kelengkapan Berkas Terunggah</div>
    <table class="data-table">
        <tr>
            <td class="field">Kartu Keluarga (KK)</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->file_kk ? 'Terunggah' : 'Belum ada' }}</td>
        </tr>
        <tr>
            <td class="field">Akta Kelahiran</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->file_akta ? 'Terunggah' : 'Belum ada' }}</td>
        </tr>
        <tr>
            <td class="field">Pas Foto Calon {{ $sebutanPeserta }}</td>
            <td class="sep">:</td>
            <td class="val">{{ $pendaftaran->file_foto ? 'Terunggah' : 'Belum ada' }}</td>
        </tr>
    </table>

    <div class="info-box">
        <strong>Catatan Penting:</strong>
        <ul>
            <li>Simpan file PDF bukti pendaftaran ini sebagai tanda pendaftaran resmi.</li>
            <li>Tim panitia PPDB {{ $jenjangNama }} akan memverifikasi data dan berkas yang telah diunggah.</li>
            <li>Untuk konfirmasi atau informasi jadwal selanjutnya, silakan hubungi WhatsApp Panitia di <strong>0858-6448-0331</strong> dengan menyebutkan Nomor Pendaftaran <strong>{{ $pendaftaran->no_pendaftaran }}</strong>.</li>
        </ul>
    </div>

    <table class="footer-table">
        <tr>
            <td width="55%">
                Dicetak pada: {{ now()->translatedFormat('d F Y, H:i') }} WIB<br>
                Sumber: Portal Resmi Sekolah Islam Al Futuh
            </td>
            <td width="45%" style="text-align: center;">
                Semin, {{ now()->translatedFormat('d F Y') }}<br>
                <strong>Panitia PPDB {{ $jenjangNama }}</strong>
                <div class="sign-space"></div>
                <span>( ________________________ )</span>
            </td>
        </tr>
    </table>
</body>
</html>
