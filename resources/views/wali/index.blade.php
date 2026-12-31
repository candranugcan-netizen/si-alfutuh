@extends('layouts.app')

@section('title', 'Portal Orang Tua')

@push('css')
<style>
    .wali-portal {
        color: #334155;
    }
    .wali-hero {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-left: 5px solid #15803d;
        border-radius: 14px;
        padding: 1.35rem 1.5rem;
    }
    .wali-hero-title {
        color: #0f172a;
        font-weight: 800;
        font-size: 1.4rem;
        line-height: 1.25;
        margin-bottom: 0.2rem;
    }
    .wali-filter-form .form-control,
    .wali-filter-form .btn {
        min-height: 40px;
        border-radius: 8px;
    }
    .child-tabs-wrap {
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 4px;
    }
    .child-tabs {
        flex-wrap: nowrap;
        gap: 10px;
    }
    .child-tab-link {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 0.65rem 1rem;
        color: #334155;
        display: inline-flex;
        align-items: center;
        white-space: nowrap;
        min-height: 48px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .child-tab-link:hover {
        border-color: #15803d;
        color: #0f172a;
        text-decoration: none;
    }
    .child-tab-link.active {
        background: #14532d;
        border-color: #14532d;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(20, 83, 45, 0.2);
    }
    .child-tab-link.active .child-tab-sub {
        color: #bbf7d0 !important;
    }
    .child-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        object-fit: cover;
        flex-shrink: 0;
        background: #ecfdf5;
        color: #15803d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        font-size: 0.85rem;
        margin-right: 10px;
    }
    .child-tab-link.active .child-avatar {
        background: rgba(255, 255, 255, 0.18);
        color: #ffffff;
    }
    .wali-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
    }
    .wali-card-header {
        background: #ffffff;
        border-bottom: 1px solid #f1f5f9;
        padding: 0.95rem 1.25rem;
    }
    .wali-stat-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem 1.15rem;
        height: 100%;
    }
    .wali-stat-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1rem;
    }
    .absen-pill-box {
        border-radius: 10px;
        padding: 0.75rem 0.5rem;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        text-align: center;
        height: 100%;
    }
    .spp-chip {
        display: inline-flex;
        align-items: center;
        background: #f0fdf4;
        color: #166534;
        border: 1px solid #bbf7d0;
        border-radius: 8px;
        padding: 0.35rem 0.65rem;
        font-size: 0.78rem;
        font-weight: 700;
        margin: 0 6px 6px 0;
    }
    .galeri-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        background: #ffffff;
        transition: border-color 0.15s ease;
    }
    .galeri-card:hover {
        border-color: #15803d;
    }
    .galeri-img-btn {
        display: block;
        width: 100%;
        padding: 0;
        border: 0;
        background: #f1f5f9;
        overflow: hidden;
        cursor: pointer;
    }
    .galeri-img {
        width: 100%;
        height: 185px;
        object-fit: cover;
        display: block;
    }
    .taud-accent-card {
        border: 1px solid #fed7aa;
        border-top: 4px solid #c2410c;
        border-radius: 14px;
        overflow: hidden;
        background: #ffffff;
    }
    @media (max-width: 575.98px) {
        .wali-hero {
            padding: 1rem 1.1rem;
        }
        .wali-hero-title {
            font-size: 1.2rem;
        }
        .wali-card-header {
            padding: 0.85rem 1rem;
        }
        .galeri-img {
            height: 160px;
        }
    }
</style>
@endpush

@section('content')
@php
    $namaBulanHeader = isset($bulan) ? \Carbon\Carbon::create()->month((int)$bulan)->translatedFormat('F') : date('F');
    $tahunHeader = $tahun ?? date('Y');
@endphp

<div class="container-fluid wali-portal pb-4">
    {{-- Header / Welcome Banner --}}
    <div class="wali-hero shadow-sm mb-4">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-3 mb-lg-0">
                <div class="text-xs font-weight-bold text-success text-uppercase mb-1" style="letter-spacing: 0.5px;">
                    Portal Wali Murid &bull; Sekolah Islam Al Futuh
                </div>
                <h1 class="wali-hero-title">Assalamu'alaikum, Bapak/Ibu {{ $orangTua->nama_wali }}</h1>
                <p class="small text-muted mb-2 mb-lg-0">
                    Pantau kehadiran, capaian belajar, e-Rapor, galeri kegiatan, dan riwayat pembayaran ananda periode <strong>{{ $namaBulanHeader }} {{ $tahunHeader }}</strong>.
                </p>
            </div>
            <div class="col-lg-6">
                <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center justify-content-lg-end" style="gap: 8px;">
                    <form action="{{ route('wali.dashboard') }}" method="GET" class="wali-filter-form d-flex flex-wrap flex-sm-nowrap align-items-center" style="gap: 6px;">
                        <select name="bulan" class="form-control form-control-sm" aria-label="Pilih Bulan">
                            @for($i = 1; $i <= 12; $i++)
                                @php $val = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                                <option value="{{ $val }}" {{ (isset($bulan) && $bulan == $val) ? 'selected' : '' }}>
                                    {{ \Carbon\Carbon::create()->month((int)$i)->translatedFormat('F') }}
                                </option>
                            @endfor
                        </select>
                        <select name="tahun" class="form-control form-control-sm" aria-label="Pilih Tahun" style="min-width: 82px;">
                            @for($t = date('Y'); $t >= 2023; $t--)
                                <option value="{{ $t }}" {{ (isset($tahun) && $tahun == $t) ? 'selected' : '' }}>{{ $t }}</option>
                            @endfor
                        </select>
                        <button type="submit" class="btn btn-sm btn-success font-weight-bold px-3 text-nowrap">
                            <i class="fas fa-filter mr-1"></i> Tampilkan
                        </button>
                    </form>
                    <a href="{{ route('ortu.parenting.index') }}" class="btn btn-sm btn-outline-success font-weight-bold d-inline-flex align-items-center justify-content-center text-nowrap" style="min-height: 40px; border-radius: 8px;">
                        <i class="fas fa-book-reader mr-1"></i> Edukasi Ortu
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Empty State jika belum ada anak terkait --}}
    @if($siswaList->isEmpty() && (!isset($taudSiswaList) || $taudSiswaList->isEmpty()))
        <div class="wali-card shadow-sm p-5 text-center">
            <div class="rounded-circle bg-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 68px; height: 68px;">
                <i class="fas fa-child fa-2x text-muted"></i>
            </div>
            <h5 class="font-weight-bold text-gray-800 mb-1">Belum Ada Data Anak Terhubung</h5>
            <p class="text-muted small mb-0">
                Akun Anda belum dikaitkan dengan data siswa RA maupun santri TAUD. Silakan hubungi Tata Usaha sekolah untuk penautan data.
            </p>
        </div>
    @endif

    {{-- Section Siswa RA Al Futuh --}}
    @if($siswaList->isNotEmpty())
        @if($siswaList->count() > 1)
            <div class="small font-weight-bold text-muted text-uppercase mb-2" style="letter-spacing: 0.4px;">
                Pilih Ananda ({{ $siswaList->count() }} Anak)
            </div>
        @endif

        <div class="child-tabs-wrap mb-4">
            <ul class="nav child-tabs" id="pills-tab" role="tablist">
                @foreach($siswaList as $index => $siswa)
                    @php
                        $isActiveTab = (request()->has('galeri_'.$siswa->id) || ($index == 0 && empty(request()->except(['bulan', 'tahun']))));
                        $inisial = strtoupper(mb_substr(trim($siswa->nama_siswa), 0, 1));
                    @endphp
                    <li class="nav-item" role="presentation">
                        <a class="child-tab-link {{ $isActiveTab ? 'active' : '' }}"
                           id="pills-siswa-{{ $siswa->id }}-tab"
                           data-toggle="pill"
                           href="#pills-siswa-{{ $siswa->id }}"
                           role="tab"
                           aria-selected="{{ $isActiveTab ? 'true' : 'false' }}">
                            @if($siswa->foto_url)
                                <img src="{{ $siswa->foto_url }}" alt="Foto {{ $siswa->nama_siswa }}" class="child-avatar" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-flex';">
                                <span class="child-avatar" style="display:none;">{{ $inisial }}</span>
                            @else
                                <span class="child-avatar">{{ $inisial }}</span>
                            @endif
                            <div class="text-left">
                                <div class="font-weight-bold small mb-0">
                                    {{ $siswa->nama_siswa }}
                                    @if($siswa->status_siswa == 'Lulus')
                                        <span class="badge badge-warning text-dark ml-1">Alumni</span>
                                    @endif
                                </div>
                                <div class="child-tab-sub text-muted" style="font-size: 0.72rem;">
                                    RA Al Futuh &bull; {{ $siswa->kelas->nama_kelas ?? 'Belum ada kelas' }}
                                </div>
                            </div>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="tab-content" id="pills-tabContent">
            @foreach($siswaList as $index => $siswa)
                @php
                    $isActivePane = (request()->has('galeri_'.$siswa->id) || ($index == 0 && empty(request()->except(['bulan', 'tahun']))));
                    $jmlHadir = isset($siswa->absensi) ? $siswa->absensi->where('status', 'Hadir')->count() : 0;
                    $jmlSakit = isset($siswa->absensi) ? $siswa->absensi->where('status', 'Sakit')->count() : 0;
                    $jmlIzin  = isset($siswa->absensi) ? $siswa->absensi->where('status', 'Izin')->count() : 0;
                    $jmlAlfa  = isset($siswa->absensi) ? $siswa->absensi->where('status', 'Alfa')->count() : 0;
                    $totalAbsen = $jmlHadir + $jmlSakit + $jmlIzin + $jmlAlfa;
                    $persenHadir = $totalAbsen > 0 ? round(($jmlHadir / $totalAbsen) * 100) : null;

                    $quranLatest = $siswa->perkembanganAlquran->first();
                    $aismaLatest = $siswa->perkembanganAisma->first();
                    $sppTerbayar = $siswa->transaksi->where('kategori_transaksi_id', 1);
                    $pembayaranLain = $siswa->transaksi->where('kategori_transaksi_id', '!=', 1);
                @endphp

                <div class="tab-pane fade {{ $isActivePane ? 'show active' : '' }}" id="pills-siswa-{{ $siswa->id }}" role="tabpanel">
                    {{-- Strip Ringkasan Cepat --}}
                    <div class="row mb-4">
                        <div class="col-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="wali-stat-card shadow-sm d-flex align-items-start justify-content-between">
                                <div class="pr-2">
                                    <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">Kehadiran {{ $namaBulanHeader }}</div>
                                    <div class="h5 font-weight-bold text-gray-900 mb-0">
                                        @if($persenHadir !== null)
                                            {{ $persenHadir }}%
                                        @else
                                            -
                                        @endif
                                    </div>
                                    <small class="text-muted">{{ $jmlHadir }} hadir dari {{ $totalAbsen }} hari</small>
                                </div>
                                <span class="wali-stat-icon" style="background: #dcfce7; color: #15803d;">
                                    <i class="fas fa-calendar-check"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3 mb-3 mb-xl-0">
                            <div class="wali-stat-card shadow-sm d-flex align-items-start justify-content-between">
                                <div class="pr-2" style="min-width: 0;">
                                    <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">Iqro / Al-Qur'an</div>
                                    @if($quranLatest)
                                        <div class="font-weight-bold text-gray-900 text-truncate" style="font-size: 0.98rem;">
                                            {{ $quranLatest->jilid }} - {{ $quranLatest->halaman }}
                                        </div>
                                        <small class="text-success font-weight-bold">{{ $quranLatest->status_kelancaran }}</small>
                                    @else
                                        <div class="font-weight-bold text-muted">-</div>
                                        <small class="text-muted">Belum ada catatan</small>
                                    @endif
                                </div>
                                <span class="wali-stat-icon" style="background: #e0f2fe; color: #0369a1;">
                                    <i class="fas fa-book-open"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="wali-stat-card shadow-sm d-flex align-items-start justify-content-between">
                                <div class="pr-2" style="min-width: 0;">
                                    <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">AISMA</div>
                                    @if($aismaLatest)
                                        <div class="font-weight-bold text-gray-900 text-truncate" style="font-size: 0.98rem;">
                                            {{ $aismaLatest->level_jilid }}
                                        </div>
                                        <small class="text-muted text-truncate d-block">{{ $aismaLatest->halaman_modul }}</small>
                                    @else
                                        <div class="font-weight-bold text-muted">-</div>
                                        <small class="text-muted">Belum ada catatan</small>
                                    @endif
                                </div>
                                <span class="wali-stat-icon" style="background: #fef3c7; color: #b45309;">
                                    <i class="fas fa-calculator"></i>
                                </span>
                            </div>
                        </div>

                        <div class="col-6 col-xl-3">
                            <div class="wali-stat-card shadow-sm d-flex align-items-start justify-content-between">
                                <div class="pr-2">
                                    <div class="text-xs font-weight-bold text-uppercase text-muted mb-1">SPP &amp; e-Rapor</div>
                                    <div class="font-weight-bold text-gray-900" style="font-size: 0.98rem;">
                                        {{ $sppTerbayar->count() }} Bulan Lunas
                                    </div>
                                    <small class="text-muted">{{ $siswa->erapor->count() }} e-Rapor terbit</small>
                                </div>
                                <span class="wali-stat-icon" style="background: #f1f5f9; color: #334155;">
                                    <i class="fas fa-award"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        {{-- Kolom Kiri (Utama) --}}
                        <div class="col-xl-8 col-lg-7">
                            {{-- Laporan Kehadiran --}}
                            <div class="wali-card shadow-sm mb-4">
                                <div class="wali-card-header d-flex flex-wrap align-items-center justify-content-between" style="gap: 8px;">
                                    <div>
                                        <h6 class="m-0 font-weight-bold text-gray-900">
                                            <i class="fas fa-clipboard-list text-success mr-2"></i>Laporan Kehadiran
                                        </h6>
                                        <small class="text-muted">Periode {{ $namaBulanHeader }} {{ $tahunHeader }}</small>
                                    </div>
                                    <span class="badge badge-light border text-muted px-2 py-1">{{ $totalAbsen }} Catatan</span>
                                </div>
                                <div class="p-3 p-md-4">
                                    <div class="row mb-3">
                                        <div class="col-3 px-1 px-sm-2">
                                            <div class="absen-pill-box">
                                                <div class="text-xs font-weight-bold text-success text-uppercase">Hadir</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-900">{{ $jmlHadir }}</div>
                                            </div>
                                        </div>
                                        <div class="col-3 px-1 px-sm-2">
                                            <div class="absen-pill-box">
                                                <div class="text-xs font-weight-bold text-info text-uppercase">Sakit</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-900">{{ $jmlSakit }}</div>
                                            </div>
                                        </div>
                                        <div class="col-3 px-1 px-sm-2">
                                            <div class="absen-pill-box">
                                                <div class="text-xs font-weight-bold text-warning text-uppercase">Izin</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-900">{{ $jmlIzin }}</div>
                                            </div>
                                        </div>
                                        <div class="col-3 px-1 px-sm-2">
                                            <div class="absen-pill-box">
                                                <div class="text-xs font-weight-bold text-danger text-uppercase">Alfa</div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-900">{{ $jmlAlfa }}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive" style="max-height: 260px; overflow-y: auto;">
                                        <table class="table table-sm table-hover mb-0 small">
                                            <thead class="thead-light" style="position: sticky; top: 0; z-index: 1;">
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th class="text-center">Status</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($siswa->absensi as $absen)
                                                    <tr>
                                                        <td class="font-weight-bold text-nowrap">
                                                            {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
                                                        </td>
                                                        <td class="text-center">
                                                            @if($absen->status == 'Hadir')
                                                                <span class="badge badge-success px-2 py-1">Hadir</span>
                                                            @elseif($absen->status == 'Sakit')
                                                                <span class="badge badge-info px-2 py-1">Sakit</span>
                                                            @elseif($absen->status == 'Izin')
                                                                <span class="badge badge-warning text-dark px-2 py-1">Izin</span>
                                                            @else
                                                                <span class="badge badge-danger px-2 py-1">Alfa</span>
                                                            @endif
                                                        </td>
                                                        <td class="text-muted">{{ $absen->keterangan ?: '-' }}</td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="3" class="text-center text-muted py-4">
                                                            <i class="far fa-calendar-times fa-lg d-block mb-1 text-gray-300"></i>
                                                            Belum ada catatan kehadiran pada bulan {{ $namaBulanHeader }} {{ $tahunHeader }}.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            {{-- e-Rapor & Laporan Perkembangan --}}
                            <div class="wali-card shadow-sm mb-4">
                                <div class="wali-card-header d-flex align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-gray-900">
                                        <i class="fas fa-file-invoice text-success mr-2"></i>e-Rapor &amp; Laporan Perkembangan
                                    </h6>
                                    <span class="badge badge-light border text-muted px-2 py-1">{{ $siswa->erapor->count() }} Rapor</span>
                                </div>
                                <div class="p-3 p-md-4">
                                    @if($siswa->erapor->isNotEmpty())
                                        <div class="table-responsive">
                                            <table class="table table-sm table-hover mb-0 small">
                                                <thead class="thead-light">
                                                    <tr>
                                                        <th>Tahun Ajaran</th>
                                                        <th>Semester</th>
                                                        <th class="text-center">Status</th>
                                                        <th class="text-right">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($siswa->erapor as $r)
                                                        <tr>
                                                            <td class="align-middle font-weight-bold">{{ $r->tahunAjaran->nama ?? '-' }}</td>
                                                            <td class="align-middle">Semester {{ $r->semester }}</td>
                                                            <td class="align-middle text-center">
                                                                <span class="badge badge-success px-2 py-1">Siap Cetak</span>
                                                            </td>
                                                            <td class="align-middle text-right">
                                                                <a href="{{ route('erapor.cetakLengkap', $r->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-success font-weight-bold">
                                                                    <i class="fas fa-file-pdf mr-1"></i> Unduh PDF
                                                                </a>
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    @else
                                        <div class="text-center text-muted small py-3">
                                            <i class="fas fa-info-circle mr-1 text-info"></i>
                                            Belum ada e-Rapor yang diterbitkan untuk ananda.
                                        </div>
                                    @endif
                                </div>
                            </div>

                            {{-- Galeri Aktivitas & Kenangan --}}
                            <div class="wali-card shadow-sm mb-4">
                                <div class="wali-card-header">
                                    <h6 class="m-0 font-weight-bold text-gray-900">
                                        <i class="fas fa-camera-retro text-success mr-2"></i>Galeri Aktivitas &amp; Kenangan
                                    </h6>
                                </div>
                                <div class="p-3 p-md-4">
                                    @php
                                        $galeriKenangan = $siswa->aktivitasKenangan()
                                                                ->with('tahunAjaran')
                                                                ->latest()
                                                                ->paginate(4, ['*'], 'galeri_'.$siswa->id);
                                    @endphp

                                    <div class="row">
                                        @forelse($galeriKenangan as $kenangan)
                                            @php
                                                $fotoAktivitasUrl = asset('storage/aktivitas_anak/' . $kenangan->foto_aktivitas);
                                            @endphp
                                            <div class="col-sm-6 mb-3">
                                                <div class="galeri-card">
                                                    <button type="button"
                                                        class="galeri-img-btn btn-preview-galeri"
                                                        data-img="{{ $fotoAktivitasUrl }}"
                                                        data-title="{{ $kenangan->judul_aktivitas }}"
                                                        data-desc="{{ $kenangan->narasi_perkembangan }}"
                                                        data-meta="{{ $kenangan->tahunAjaran->nama ?? '' }} - Smt {{ $kenangan->semester }}"
                                                        aria-label="Perbesar foto {{ $kenangan->judul_aktivitas }}">
                                                        <img src="{{ $fotoAktivitasUrl }}"
                                                             class="galeri-img"
                                                             alt="{{ $kenangan->judul_aktivitas }}"
                                                             loading="lazy">
                                                    </button>
                                                    <div class="p-3">
                                                        <h6 class="font-weight-bold text-gray-900 mb-1" style="font-size: 0.92rem;">
                                                            {{ $kenangan->judul_aktivitas }}
                                                        </h6>
                                                        <div class="text-xs text-muted mb-2">
                                                            {{ $kenangan->tahunAjaran->nama ?? '-' }} &bull; Semester {{ $kenangan->semester }}
                                                        </div>
                                                        <p class="small text-muted mb-0">{{ Str::limit($kenangan->narasi_perkembangan, 110) }}</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="col-12 text-center text-muted small py-4">
                                                <i class="far fa-images fa-2x d-block mb-2 text-gray-300"></i>
                                                Belum ada foto aktivitas yang diunggah guru.
                                            </div>
                                        @endforelse
                                    </div>

                                    @if($galeriKenangan->hasPages())
                                        <div class="d-flex justify-content-center mt-2">
                                            {{ $galeriKenangan->appends(request()->query())->links('pagination::bootstrap-4') }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Kolom Kanan (Pembayaran & Riwayat Mengaji/AISMA) --}}
                        <div class="col-xl-4 col-lg-5">
                            {{-- Informasi Pembayaran --}}
                            <div class="wali-card shadow-sm mb-4">
                                <div class="wali-card-header d-flex align-items-center justify-content-between">
                                    <h6 class="m-0 font-weight-bold text-gray-900">
                                        <i class="fas fa-wallet text-success mr-2"></i>Informasi Pembayaran
                                    </h6>
                                </div>
                                <div class="p-3 p-md-4">
                                    <div class="small font-weight-bold text-gray-700 text-uppercase mb-2" style="letter-spacing: 0.3px;">
                                        SPP yang Telah Lunas ({{ $sppTerbayar->count() }})
                                    </div>

                                    @if($sppTerbayar->isNotEmpty())
                                        <div class="d-flex flex-wrap mb-2">
                                            @foreach($sppTerbayar as $trxSpp)
                                                <span class="spp-chip">
                                                    <i class="fas fa-check-circle mr-1"></i>{{ $trxSpp->untuk_bulan }}
                                                </span>
                                            @endforeach
                                        </div>
                                        <p class="text-xs text-muted mb-3">Bulan yang belum tercantum di atas belum tercatat lunas pada sistem.</p>
                                    @else
                                        <div class="p-3 rounded text-muted small mb-3" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                                            Belum ada data pembayaran SPP tercatat.
                                        </div>
                                    @endif

                                    <hr class="my-3">

                                    <div class="small font-weight-bold text-gray-700 text-uppercase mb-2" style="letter-spacing: 0.3px;">
                                        Pembayaran Komponen Lain
                                    </div>

                                    @if($pembayaranLain->isNotEmpty())
                                        <ul class="list-group list-group-flush small">
                                            @foreach($pembayaranLain as $trxLain)
                                                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                                    <div class="pr-2">
                                                        <div class="font-weight-bold text-gray-800">{{ $trxLain->kategoriTransaksi->nama_kategori ?? 'Lainnya' }}</div>
                                                        <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($trxLain->tanggal)->translatedFormat('d M Y') }}</div>
                                                    </div>
                                                    <span class="text-success font-weight-bold text-nowrap">
                                                        Rp {{ number_format($trxLain->nominal, 0, ',', '.') }}
                                                    </span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <div class="text-muted small">Tidak ada transaksi pembayaran lainnya.</div>
                                    @endif
                                </div>
                            </div>

                            {{-- Riwayat Singkat Ngaji & AISMA --}}
                            <div class="wali-card shadow-sm mb-4">
                                <div class="wali-card-header">
                                    <h6 class="m-0 font-weight-bold text-gray-900">
                                        <i class="fas fa-chart-line text-success mr-2"></i>Catatan Belajar Terbaru
                                    </h6>
                                </div>
                                <div class="p-3 p-md-4">
                                    <div class="small font-weight-bold text-gray-700 mb-2">Iqro / Al-Qur'an</div>
                                    @if($siswa->perkembanganAlquran->isNotEmpty())
                                        <ul class="list-group list-group-flush small mb-3">
                                            @foreach($siswa->perkembanganAlquran->take(3) as $q)
                                                <li class="list-group-item px-0 py-2 d-flex justify-content-between align-items-center">
                                                    <div>
                                                        <div class="font-weight-bold text-gray-800">{{ $q->jilid }} &bull; {{ $q->halaman }}</div>
                                                        <div class="text-xs text-muted">{{ \Carbon\Carbon::parse($q->tanggal)->translatedFormat('d M Y') }}</div>
                                                    </div>
                                                    <span class="badge badge-light border text-success">{{ $q->status_kelancaran }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted small mb-3">Belum ada catatan Iqro/Al-Qur'an.</p>
                                    @endif

                                    <div class="small font-weight-bold text-gray-700 mb-2">AISMA</div>
                                    @if($siswa->perkembanganAisma->isNotEmpty())
                                        <ul class="list-group list-group-flush small">
                                            @foreach($siswa->perkembanganAisma->take(3) as $a)
                                                <li class="list-group-item px-0 py-2">
                                                    <div class="font-weight-bold text-gray-800">{{ $a->level_jilid }}</div>
                                                    <div class="text-xs text-muted">{{ $a->halaman_modul }} &bull; {{ \Carbon\Carbon::parse($a->tanggal)->translatedFormat('d M Y') }}</div>
                                                </li>
                                            @endforeach
                                        </ul>
                                    @else
                                        <p class="text-muted small mb-0">Belum ada catatan AISMA.</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Section Santri TAUD Al Futuh --}}
    @if(isset($taudSiswaList) && $taudSiswaList->isNotEmpty())
        <div class="mt-4">
            <div class="d-flex align-items-center mb-3">
                <h5 class="font-weight-bold mb-0" style="color: #9a3412;">
                    <i class="fas fa-book-open mr-2" style="color: #c2410c;"></i>Santri TAUD Al Futuh
                </h5>
            </div>

            <div class="row">
                @foreach($taudSiswaList as $taudSiswa)
                    @php
                        $taudHadir = $taudSiswa->absensi->where('status', 'Hadir')->count();
                        $taudSakit = $taudSiswa->absensi->where('status', 'Sakit')->count();
                        $taudIzin  = $taudSiswa->absensi->where('status', 'Izin')->count();
                        $taudAlfa  = $taudSiswa->absensi->where('status', 'Alfa')->count();
                        $taudSpp   = $taudSiswa->transaksi->filter(fn ($t) => $t->jenis === 'Pemasukan' && !empty($t->untuk_bulan));
                    @endphp
                    <div class="col-lg-6 mb-4">
                        <div class="taud-accent-card shadow-sm h-100">
                            <div class="wali-card-header d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="m-0 font-weight-bold text-gray-900">{{ $taudSiswa->nama_siswa }}</h6>
                                    <small class="text-muted">
                                        Kelas: {{ $taudSiswa->kelas->nama_kelas ?? '-' }}
                                        @if($taudSiswa->tahunAkademik)
                                            &bull; {{ $taudSiswa->tahunAkademik->tahun_ajaran }} ({{ $taudSiswa->tahunAkademik->semester }})
                                        @endif
                                    </small>
                                </div>
                                <span class="badge badge-success px-2 py-1">{{ $taudSiswa->status_siswa }}</span>
                            </div>

                            <div class="p-3 p-md-4">
                                <div class="row mb-3">
                                    <div class="col-3 px-1"><div class="absen-pill-box"><div class="text-xs font-weight-bold text-success">Hadir</div><div class="h6 mb-0 font-weight-bold">{{ $taudHadir }}</div></div></div>
                                    <div class="col-3 px-1"><div class="absen-pill-box"><div class="text-xs font-weight-bold text-info">Sakit</div><div class="h6 mb-0 font-weight-bold">{{ $taudSakit }}</div></div></div>
                                    <div class="col-3 px-1"><div class="absen-pill-box"><div class="text-xs font-weight-bold text-warning">Izin</div><div class="h6 mb-0 font-weight-bold">{{ $taudIzin }}</div></div></div>
                                    <div class="col-3 px-1"><div class="absen-pill-box"><div class="text-xs font-weight-bold text-danger">Alfa</div><div class="h6 mb-0 font-weight-bold">{{ $taudAlfa }}</div></div></div>
                                </div>

                                <div class="small font-weight-bold text-gray-700 text-uppercase mb-2">
                                    Kehadiran {{ $namaBulanHeader }} {{ $tahunHeader }}
                                </div>
                                @if($taudSiswa->absensi->isNotEmpty())
                                    <div class="table-responsive mb-3" style="max-height: 200px; overflow-y: auto;">
                                        <table class="table table-sm table-hover mb-0 small">
                                            <thead class="thead-light">
                                                <tr>
                                                    <th>Tanggal</th>
                                                    <th class="text-center">Status</th>
                                                    <th>Keterangan</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($taudSiswa->absensi->take(10) as $abs)
                                                    <tr>
                                                        <td class="font-weight-bold text-nowrap">{{ $abs->tanggal->translatedFormat('d M Y') }}</td>
                                                        <td class="text-center">
                                                            <span class="badge {{ $abs->status === 'Hadir' ? 'badge-success' : ($abs->status === 'Alfa' ? 'badge-danger' : 'badge-warning text-dark') }}">
                                                                {{ $abs->status }}
                                                            </span>
                                                        </td>
                                                        <td class="text-muted">{{ $abs->keterangan ?: '-' }}</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-muted small mb-3">Belum ada catatan kehadiran pada bulan ini.</p>
                                @endif

                                <hr class="my-3">
                                <div class="small font-weight-bold text-gray-700 text-uppercase mb-2">
                                    SPP yang Telah Lunas
                                </div>
                                @if($taudSpp->isNotEmpty())
                                    <div class="d-flex flex-wrap">
                                        @foreach($taudSpp as $trxSpp)
                                            <span class="spp-chip">
                                                <i class="fas fa-check-circle mr-1"></i>{{ $trxSpp->untuk_bulan }}
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted small mb-0">Belum ada pembayaran SPP tercatat.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

{{-- Modal Preview Foto Galeri --}}
<div class="modal fade" id="modalGaleriPreview" tabindex="-1" role="dialog" aria-labelledby="modalGaleriTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow" style="border-radius: 14px; overflow: hidden;">
            <div class="modal-header bg-white py-3 px-4">
                <div>
                    <h5 class="modal-title font-weight-bold text-gray-900 mb-0" id="modalGaleriTitle">Foto Aktivitas</h5>
                    <small class="text-muted" id="modalGaleriMeta"></small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-3 text-center" style="background: #f8fafc;">
                <img id="modalGaleriImg" src="" alt="" class="img-fluid rounded shadow-sm" style="max-height: 65vh; object-fit: contain;">
                <p id="modalGaleriDesc" class="text-muted small mt-3 mb-0 px-2"></p>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        $(document).on('click', '.btn-preview-galeri', function () {
            var btn = $(this);
            $('#modalGaleriImg').attr('src', btn.data('img')).attr('alt', btn.data('title') || 'Foto Aktivitas');
            $('#modalGaleriTitle').text(btn.data('title') || 'Foto Aktivitas');
            $('#modalGaleriMeta').text(btn.data('meta') || '');
            $('#modalGaleriDesc').text(btn.data('desc') || '');
            $('#modalGaleriPreview').modal('show');
        });
    });
</script>
@endpush
