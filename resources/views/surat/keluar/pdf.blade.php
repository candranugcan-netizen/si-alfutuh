<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Surat Keluar - {{ $surat->nomor_surat }}</title>
    <style>
        @page {
            size: A4 portrait;
            margin: 1.5cm 2cm 2cm 2cm;
        }
        body {
            font-family: "Times New Roman", Times, serif;
            font-size: 11.5pt;
            color: #111111;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .kop-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 6px;
        }
        .kop-logo-cell {
            width: 82px;
            vertical-align: middle;
            text-align: left;
            padding-right: 10px;
        }
        .kop-logo {
            width: 72px;
            height: 72px;
            object-fit: contain;
        }
        .kop-text-cell {
            vertical-align: middle;
            text-align: center;
            padding-right: 40px;
        }
        .kop-yayasan {
            font-size: 11pt;
            font-weight: bold;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin: 0;
            line-height: 1.2;
        }
        .kop-sekolah {
            font-size: 17pt;
            font-weight: bold;
            color: #14532d;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 2px 0;
            line-height: 1.15;
        }
        .kop-alamat {
            font-size: 9.5pt;
            margin: 1px 0 0 0;
            line-height: 1.3;
            color: #222222;
        }
        .kop-line-thick {
            border-top: 3px solid #14532d;
            margin-top: 6px;
        }
        .kop-line-thin {
            border-top: 1px solid #d96b1f;
            margin-top: 2px;
            margin-bottom: 18px;
        }
        .meta-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            font-size: 11.5pt;
        }
        .meta-table td {
            vertical-align: top;
            padding: 1.5px 0;
        }
        .meta-label {
            width: 84px;
        }
        .meta-sep {
            width: 12px;
            text-align: center;
        }
        .meta-date {
            text-align: right;
            width: 220px;
            white-space: nowrap;
        }
        .tujuan-block {
            margin-bottom: 16px;
            font-size: 11.5pt;
            line-height: 1.45;
            text-align: left;
        }
        .surat-paragraf {
            text-align: left;
            font-size: 11.5pt;
            line-height: 1.55;
            margin: 0 0 10px 0;
        }
        .detail-acara {
            width: 100%;
            border-collapse: collapse;
            margin: 10px 0 14px 28px;
            font-size: 11.5pt;
        }
        .detail-acara td {
            vertical-align: top;
            padding: 2px 0;
            text-align: left;
        }
        .detail-label {
            width: 118px;
        }
        .detail-sep {
            width: 14px;
            text-align: center;
        }
        .ttd-wrap {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
            page-break-inside: avoid;
        }
        .ttd-spacer {
            width: 55%;
        }
        .ttd-box {
            width: 45%;
            text-align: left;
            font-size: 11.5pt;
            vertical-align: top;
        }
        .ttd-space {
            height: 68px;
        }
        .ttd-nama {
            font-weight: bold;
            text-decoration: underline;
        }
        .tembusan-block {
            margin-top: 24px;
            font-size: 10pt;
            color: #222222;
            text-align: left;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <!-- KOP SURAT RESMI RA AL FUTUH -->
    <table class="kop-table">
        <tr>
            <td class="kop-logo-cell">
                @if(!empty($logoBase64))
                    <img src="{{ $logoBase64 }}" alt="Logo RA Al Futuh" class="kop-logo">
                @endif
            </td>
            <td class="kop-text-cell">
                <div class="kop-yayasan">Sekolah Islam Al Futuh</div>
                <div class="kop-sekolah">Raudhatul Athfal Al Futuh Semin</div>
                <div class="kop-alamat">
                    Klepu, Rejosari, Semin, Gunungkidul, D.I. Yogyakarta<br>
                    Kontak: 085864480331 &nbsp;|&nbsp; Email: admin@sekolahislamalfutuh.com &nbsp;|&nbsp; Website: www.sekolahislamalfutuh.com
                </div>
            </td>
        </tr>
    </table>
    <div class="kop-line-thick"></div>
    <div class="kop-line-thin"></div>

    <!-- METADATA SURAT -->
    <table class="meta-table">
        <tr>
            <td class="meta-label">Nomor</td>
            <td class="meta-sep">:</td>
            <td>{{ $surat->nomor_surat }}</td>
            <td class="meta-date">
                Semin, {{ $surat->tanggal_surat_indo }}
            </td>
        </tr>
        <tr>
            <td class="meta-label">Sifat</td>
            <td class="meta-sep">:</td>
            <td>{{ $surat->sifat }}</td>
            <td></td>
        </tr>
        <tr>
            <td class="meta-label">Lampiran</td>
            <td class="meta-sep">:</td>
            <td>{{ $surat->lampiran ?: '-' }}</td>
            <td></td>
        </tr>
        <tr>
            <td class="meta-label">Perihal</td>
            <td class="meta-sep">:</td>
            <td><strong>{{ $surat->perihal }}</strong></td>
            <td></td>
        </tr>
    </table>

    <!-- TUJUAN -->
    <div class="tujuan-block">
        Kepada Yth.<br>
        <strong>{{ $surat->tujuan }}</strong><br>
        di Tempat
    </div>

    <!-- PEMBUKA SURAT -->
    @if(!empty(trim((string) $surat->pembuka_surat)))
        <div class="surat-paragraf">{!! nl2br(e(trim($surat->pembuka_surat))) !!}</div>
    @endif

    <!-- ISI UTAMA SURAT -->
    @if(!empty(trim((string) $surat->isi_surat)))
        <div class="surat-paragraf">{!! nl2br(e(trim($surat->isi_surat))) !!}</div>
    @endif

    <!-- RINCIAN WAKTU & TEMPAT (OPSIONAL) -->
    @if(!empty($surat->acara_hari_tanggal) || !empty($surat->acara_waktu) || !empty($surat->acara_tempat))
        <table class="detail-acara">
            @if(!empty($surat->acara_hari_tanggal))
                <tr>
                    <td class="detail-label">Hari, Tanggal</td>
                    <td class="detail-sep">:</td>
                    <td>{{ $surat->acara_hari_tanggal }}</td>
                </tr>
            @endif
            @if(!empty($surat->acara_waktu))
                <tr>
                    <td class="detail-label">Waktu</td>
                    <td class="detail-sep">:</td>
                    <td>{{ $surat->acara_waktu }}</td>
                </tr>
            @endif
            @if(!empty($surat->acara_tempat))
                <tr>
                    <td class="detail-label">Tempat</td>
                    <td class="detail-sep">:</td>
                    <td>{{ $surat->acara_tempat }}</td>
                </tr>
            @endif
        </table>
    @endif

    <!-- PENUTUP SURAT -->
    @if(!empty(trim((string) $surat->penutup_surat)))
        <div class="surat-paragraf">{!! nl2br(e(trim($surat->penutup_surat))) !!}</div>
    @endif

    <!-- TANDA TANGAN -->
    <table class="ttd-wrap">
        <tr>
            <td class="ttd-spacer"></td>
            <td class="ttd-box">
                <div>{{ $surat->jabatan_penandatangan ?: 'Kepala RA Al Futuh' }},</div>
                <div class="ttd-space"></div>
                <div class="ttd-nama">{{ $surat->nama_penandatangan ?: '..........................................' }}</div>
            </td>
        </tr>
    </table>

    @if(!empty($surat->tembusan))
        <div class="tembusan-block">
            <strong>Tembusan:</strong><br>
            {!! nl2br(e($surat->tembusan)) !!}
        </div>
    @endif
</body>
</html>
