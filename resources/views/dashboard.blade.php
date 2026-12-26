@extends('layouts.app')

@section('title', 'Dashboard')

@push('css')
<style>
    .ra-welcome-banner {
        background-color: #14532d;
        border-radius: 12px;
        border-top: 4px solid #d96b1f;
        padding: 1.5rem 1.75rem;
        color: #ffffff;
    }
    .ra-kpi-card {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.25rem;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.85rem;
        text-decoration: none;
        transition: border-color 0.15s ease;
    }
    a.ra-kpi-card:hover {
        border-color: #1b6e42;
        text-decoration: none;
    }
    .ra-kpi-label {
        font-size: 0.78rem;
        font-weight: 600;
        color: #475569;
        margin-bottom: 0.25rem;
    }
    .ra-kpi-value {
        font-family: 'Outfit', sans-serif;
        font-size: 1.65rem;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.15;
    }
    .ra-kpi-unit {
        font-size: 0.78rem;
        color: #64748b;
        margin-top: 0.15rem;
    }
    .ra-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .ra-kpi-icon-green {
        background-color: #eef7f1;
        color: #1b6e42;
        border: 1px solid #c6e1d0;
    }
    .ra-kpi-icon-orange {
        background-color: #fdf4ec;
        color: #9e4710;
        border: 1px solid #edd2ba;
    }
    .ra-kpi-icon-slate {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
    }
    .ra-panel-header {
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #e2e8f0;
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .ra-panel-title {
        font-family: 'Outfit', sans-serif;
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0;
    }
    .ra-quick-link {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.85rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background-color: #ffffff;
        color: #0f172a;
        text-decoration: none;
        min-height: 56px;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }
    .ra-quick-link:hover {
        border-color: #1b6e42;
        background-color: #eef7f1;
        color: #14532d;
        text-decoration: none;
    }
    .ra-quick-icon {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background-color: #f1f5f9;
        color: #1b6e42;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .ra-legend-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0.55rem 0;
        border-top: 1px solid #f1f5f9;
        font-size: 0.86rem;
    }
    .ra-legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 3px;
        display: inline-block;
        margin-right: 0.45rem;
        flex-shrink: 0;
    }
    @media (max-width: 575.98px) {
        .ra-welcome-banner {
            padding: 1.15rem;
            border-radius: 10px;
            margin-bottom: 1rem !important;
        }
        .ra-welcome-banner h1 {
            font-size: 1.2rem;
        }
        .ra-welcome-actions {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 0.5rem;
            width: 100%;
        }
        .ra-welcome-actions .btn {
            width: 100%;
            justify-content: center;
            min-height: 42px;
            padding: 0.45rem 0.65rem !important;
            font-size: 0.82rem;
        }
        .ra-welcome-actions .btn-update-span {
            grid-column: 1 / -1;
        }
        .ra-kpi-row {
            margin-left: -0.35rem;
            margin-right: -0.35rem;
            margin-bottom: 0.35rem !important;
        }
        .ra-kpi-row > [class*="col-"] {
            padding-left: 0.35rem;
            padding-right: 0.35rem;
            margin-bottom: 0.7rem !important;
        }
        .ra-kpi-card {
            padding: 0.9rem;
            flex-direction: column-reverse;
            align-items: flex-start;
            justify-content: flex-start;
            gap: 0.55rem;
        }
        .ra-kpi-icon {
            width: 36px;
            height: 36px;
            font-size: 0.95rem;
            border-radius: 8px;
        }
        .ra-kpi-label {
            font-size: 0.76rem;
            margin-bottom: 0.15rem;
        }
        .ra-kpi-value {
            font-size: 1.45rem;
        }
        .ra-kpi-unit {
            font-size: 0.74rem;
        }
        .ra-panel-header {
            padding: 0.85rem 1rem;
        }
        .ra-panel-title {
            font-size: 0.95rem;
        }
        .ra-chart-bar-wrap {
            height: 230px !important;
        }
        .ra-quick-link {
            padding: 0.75rem 0.85rem;
            min-height: 52px;
        }
        .ra-quick-col-last {
            margin-bottom: 0.75rem !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $persenSpp = $totalSiswa > 0 ? (int) round(($siswaSudahBayarSpp / $totalSiswa) * 100) : 0;
@endphp

<!-- Banner Utama -->
<section class="ra-welcome-banner mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between" style="gap: 1rem;">
        <div>
            <h1 class="h4 font-weight-bold text-white mb-1">Dashboard RA Al Futuh</h1>
            <p class="small mb-0" style="color: #d1fae5;">
                @if(!empty($tahunAktif))
                    Tahun Ajaran <strong>{{ $tahunAktif->nama }}</strong> (Semester {{ $tahunAktif->semester }})
                    @if($tahunAktif->tanggal_mulai && $tahunAktif->tanggal_selesai)
                        &bull; {{ $tahunAktif->tanggal_mulai->translatedFormat('d M Y') }} - {{ $tahunAktif->tanggal_selesai->translatedFormat('d M Y') }}
                    @endif
                @else
                    Belum ada Tahun Ajaran aktif.
                    <a href="{{ route('tahun-ajaran.index') }}" class="text-white font-weight-bold text-decoration-underline">Atur sekarang</a>
                @endif
            </p>
        </div>
        <div class="d-flex flex-wrap ra-welcome-actions" style="gap: 0.5rem;">
            <a href="{{ route('siswa.index') }}" class="btn btn-sm font-weight-bold px-3 d-inline-flex align-items-center" style="background-color: #ffffff; color: #14532d; border-radius: 8px; min-height: 40px;">
                <i class="fas fa-users mr-2" aria-hidden="true"></i> Data Siswa
            </a>
            <a href="{{ route('keuangan.transaksi.index') }}" class="btn btn-sm font-weight-bold px-3 d-inline-flex align-items-center" style="background-color: #d96b1f; color: #ffffff; border-radius: 8px; min-height: 40px;">
                <i class="fas fa-wallet mr-2" aria-hidden="true"></i> Buku Kas &amp; SPP
            </a>
            @hasanyrole('Super Admin|Admin')
            <button type="button" class="btn btn-sm font-weight-bold px-3 d-inline-flex align-items-center btn-update-span" data-toggle="modal" data-target="#modalUpdateAplikasi" style="background-color: rgba(255,255,255,0.14); color: #ffffff; border: 1px solid rgba(255,255,255,0.3); border-radius: 8px; min-height: 40px;">
                <i class="fas fa-bullhorn mr-2" aria-hidden="true"></i> Info Pembaruan
            </button>
            @endhasanyrole
        </div>
    </div>
</section>

<!-- Baris 1: 4 Kartu KPI -->
<div class="row mb-2 ra-kpi-row">
    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('siswa.index') }}" class="ra-kpi-card">
            <div class="min-w-0">
                <div class="ra-kpi-label">Siswa Aktif</div>
                <div class="ra-kpi-value">{{ $totalSiswa }}</div>
                <div class="ra-kpi-unit">Anak</div>
            </div>
            <span class="ra-kpi-icon ra-kpi-icon-green" aria-hidden="true">
                <i class="fas fa-users"></i>
            </span>
        </a>
    </div>

    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('guru.index') }}" class="ra-kpi-card">
            <div class="min-w-0">
                <div class="ra-kpi-label">Tenaga Pendidik</div>
                <div class="ra-kpi-value">{{ $totalGuru }}</div>
                <div class="ra-kpi-unit">Guru</div>
            </div>
            <span class="ra-kpi-icon ra-kpi-icon-orange" aria-hidden="true">
                <i class="fas fa-chalkboard-teacher"></i>
            </span>
        </a>
    </div>

    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('kelas.index') }}" class="ra-kpi-card">
            <div class="min-w-0">
                <div class="ra-kpi-label">Rombongan Belajar</div>
                <div class="ra-kpi-value">{{ $totalKelas }}</div>
                <div class="ra-kpi-unit">Kelas</div>
            </div>
            <span class="ra-kpi-icon ra-kpi-icon-slate" aria-hidden="true">
                <i class="fas fa-door-open"></i>
            </span>
        </a>
    </div>

    <div class="col-6 col-xl-3 mb-3">
        <a href="{{ route('master.alumni.index') }}" class="ra-kpi-card">
            <div class="min-w-0">
                <div class="ra-kpi-label">Total Alumni</div>
                <div class="ra-kpi-value">{{ $totalAlumni }}</div>
                <div class="ra-kpi-unit">Lulusan</div>
            </div>
            <span class="ra-kpi-icon ra-kpi-icon-green" aria-hidden="true">
                <i class="fas fa-user-graduate"></i>
            </span>
        </a>
    </div>
</div>

<!-- Baris 2: Grafik Kepadatan Kelas & Status SPP -->
<div class="row">
    <div class="col-xl-7 mb-4">
        <div class="ra-card h-100">
            <div class="ra-panel-header">
                <h2 class="ra-panel-title">Jumlah Siswa Aktif per Kelas</h2>
                <a href="{{ route('kelas.index') }}" class="small font-weight-bold text-decoration-none" style="color: #1b6e42;">Kelola Kelas</a>
            </div>
            <div class="p-3 p-md-4">
                <div class="ra-chart-bar-wrap" style="height: 290px; position: relative;">
                    <canvas id="barKelas"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-5 mb-4" id="card-spp">
        <div class="ra-card h-100">
            <div class="ra-panel-header">
                <h2 class="ra-panel-title">Status SPP: {{ $periodeBulanIni }}</h2>
                <span class="small font-weight-bold px-2 py-1 rounded" style="background-color: #eef7f1; color: #14532d;">
                    {{ $persenSpp }}% Lunas
                </span>
            </div>
            <div class="p-3 p-md-4">
                <form method="GET" action="{{ route('dashboard') }}#card-spp" class="form-row mb-3">
                    <div class="col-7">
                        <label for="filterBulanSpp" class="sr-only">Pilih bulan SPP</label>
                        <select id="filterBulanSpp" name="bulan" class="form-control form-control-sm" onchange="this.form.submit()" style="min-height: 38px; border-radius: 8px;">
                            @foreach($daftarBulanIndo as $num => $namaBln)
                                <option value="{{ $num }}" {{ $num == $bulanDipilih ? 'selected' : '' }}>
                                    {{ $namaBln }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-5">
                        <label for="filterTahunSpp" class="sr-only">Pilih tahun SPP</label>
                        <select id="filterTahunSpp" name="tahun" class="form-control form-control-sm" onchange="this.form.submit()" style="min-height: 38px; border-radius: 8px;">
                            @foreach($daftarTahunPilihan as $thn)
                                <option value="{{ $thn }}" {{ $thn == $tahunDipilih ? 'selected' : '' }}>
                                    {{ $thn }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                <div style="height: 185px; position: relative;" class="mb-3">
                    <canvas id="pieSpp"></canvas>
                </div>

                <div class="ra-legend-row">
                    <span class="d-inline-flex align-items-center text-muted">
                        <span class="ra-legend-dot" style="background-color: #1b6e42;"></span>Sudah Lunas
                    </span>
                    <strong class="text-dark">{{ $siswaSudahBayarSpp }} Siswa</strong>
                </div>
                <div class="ra-legend-row">
                    <span class="d-inline-flex align-items-center text-muted">
                        <span class="ra-legend-dot" style="background-color: #d96b1f;"></span>Belum Lunas
                    </span>
                    <strong class="text-dark">{{ $siswaBelumBayarSpp }} Siswa</strong>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Baris 3: Rasio Jenis Kelamin & Akses Cepat -->
<div class="row">
    <div class="col-xl-5 mb-4">
        <div class="ra-card h-100">
            <div class="ra-panel-header">
                <h2 class="ra-panel-title">Rasio Jenis Kelamin Siswa Aktif</h2>
            </div>
            <div class="p-3 p-md-4">
                <div style="height: 200px; position: relative;" class="mb-3">
                    <canvas id="pieGender"></canvas>
                </div>
                <div class="ra-legend-row">
                    <span class="d-inline-flex align-items-center text-muted">
                        <span class="ra-legend-dot" style="background-color: #1b6e42;"></span>Laki-laki
                    </span>
                    <strong class="text-dark">{{ $siswaLaki }} Siswa</strong>
                </div>
                <div class="ra-legend-row">
                    <span class="d-inline-flex align-items-center text-muted">
                        <span class="ra-legend-dot" style="background-color: #d96b1f;"></span>Perempuan
                    </span>
                    <strong class="text-dark">{{ $siswaPerempuan }} Siswa</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-7 mb-4">
        <div class="ra-card h-100">
            <div class="ra-panel-header">
                <h2 class="ra-panel-title">Akses Cepat Modul</h2>
            </div>
            <div class="p-3 p-md-4">
                <div class="row">
                    <div class="col-12 col-sm-6 mb-3">
                        <a href="{{ route('erapor.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-award"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">E-Rapor</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Laporan perkembangan siswa</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <a href="{{ route('master.absensi.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-clipboard-check"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">Absensi Siswa</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Rekap kehadiran harian</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <a href="{{ route('absensi_guru.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-user-check"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">Absensi Guru</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Kehadiran pendidik (GTK)</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 mb-3">
                        <a href="{{ route('ppdb.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-user-plus"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">PPDB</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Pendaftaran siswa baru</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6 mb-3 mb-sm-0 ra-quick-col-last">
                        <a href="{{ route('keuangan-komite.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-hand-holding-usd"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">Keuangan Komite</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Kas &amp; bukti transaksi komite</div>
                            </div>
                        </a>
                    </div>
                    <div class="col-12 col-sm-6">
                        <a href="{{ route('inventaris.pencatatan.index') }}" class="ra-quick-link">
                            <span class="ra-quick-icon" aria-hidden="true"><i class="fas fa-boxes"></i></span>
                            <div class="min-w-0">
                                <div class="font-weight-bold small">Inventaris</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Pendataan sarana &amp; prasarana</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Info Pembaruan Aplikasi (Khusus Admin) --}}
@hasanyrole('Super Admin|Admin')
<div class="modal fade" id="modalUpdateAplikasi" tabindex="-1" role="dialog" aria-labelledby="modalUpdateTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden;">
            <div class="modal-header bg-white px-4 py-3 border-bottom d-flex align-items-center justify-content-between">
                <div>
                    <h5 class="modal-title font-weight-bold text-dark mb-0" id="modalUpdateTitle">
                        Ringkasan Pembaruan RA Al Futuh
                    </h5>
                    <small class="text-muted">Catatan fitur terbaru yang aktif pada sistem</small>
                </div>
                <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body px-4 py-3" style="background-color: #f8fafc; max-height: 65vh; overflow-y: auto;">
                <div class="list-group">
                    <div class="list-group-item border rounded mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small">01. Fitur E-Rapor</strong>
                            <span class="badge" style="background-color: #eef7f1; color: #14532d;">Baru</span>
                        </div>
                        <p class="text-muted small mb-0">Input laporan perkembangan murid, indikator nilai, narasi, dan cetak PDF terstruktur.</p>
                    </div>
                    <div class="list-group-item border rounded mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small">02. Pembayaran SPP Multi-Bulan</strong>
                            <span class="badge" style="background-color: #f1f5f9; color: #334155;">Peningkatan</span>
                        </div>
                        <p class="text-muted small mb-0">Mendukung pembayaran hingga beberapa tahun ke depan dengan proteksi anti duplikasi.</p>
                    </div>
                    <div class="list-group-item border rounded mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small">03. SPMB / PPDB &amp; Berkas</strong>
                            <span class="badge" style="background-color: #f1f5f9; color: #334155;">Data</span>
                        </div>
                        <p class="text-muted small mb-0">Peninjauan detail data calon siswa dan berkas dokumen pendaftaran secara langsung.</p>
                    </div>
                    <div class="list-group-item border rounded mb-2">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="text-dark small">04. Keuangan Komite</strong>
                            <span class="badge" style="background-color: #f1f5f9; color: #334155;">Nota</span>
                        </div>
                        <p class="text-muted small mb-0">Unggah bukti atau nota transaksi langsung pada pencatatan kas komite.</p>
                    </div>
                    <div class="list-group-item border rounded" style="background-color: #fdf4ec; border-color: #edd2ba !important;">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong class="small" style="color: #9e4710;">05. Sinkronisasi Data Induk Siswa</strong>
                            <span class="badge" style="background-color: #d96b1f; color: #ffffff;">Penting</span>
                        </div>
                        <p class="small mb-0" style="color: #7c2d12;">Pastikan alamat dan data wali siswa rapi karena tersinkron otomatis ke E-Rapor.</p>
                    </div>
                </div>
            </div>

            <div class="modal-footer bg-white px-4 py-3 d-flex justify-content-between align-items-center border-top">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" class="custom-control-input" id="chkJanganTampilkan">
                    <label class="custom-control-label small text-muted font-weight-bold" for="chkJanganTampilkan">
                        Jangan tampilkan lagi
                    </label>
                </div>
                <button type="button" class="btn btn-ra-primary btn-sm px-4" data-dismiss="modal" id="btnTutupUpdate">
                    Mengerti
                </button>
            </div>
        </div>
    </div>
</div>
@endhasanyrole
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.9.4/Chart.min.js" defer></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (typeof Chart === 'undefined') return;

        Chart.defaults.global.defaultFontFamily = "'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif";
        Chart.defaults.global.defaultFontColor = '#475569';

        var tooltipStyle = {
            backgroundColor: '#0f172a',
            titleFontColor: '#ffffff',
            bodyFontColor: '#f1f5f9',
            borderColor: '#1e293b',
            borderWidth: 1,
            xPadding: 12,
            yPadding: 10,
            displayColors: false,
            caretPadding: 8
        };

        var ctxBar = document.getElementById('barKelas');
        if (ctxBar) {
            new Chart(ctxBar, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($labelKelas) !!},
                    datasets: [{
                        label: 'Siswa Aktif',
                        backgroundColor: '#1b6e42',
                        hoverBackgroundColor: '#14532d',
                        borderWidth: 0,
                        data: {!! json_encode($dataSiswaPerKelas) !!},
                        maxBarThickness: 48
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    scales: {
                        xAxes: [{
                            gridLines: { display: false, drawBorder: false },
                            ticks: { maxTicksLimit: 12 }
                        }],
                        yAxes: [{
                            ticks: { min: 0, maxTicksLimit: 6, precision: 0, padding: 8 },
                            gridLines: { color: '#e2e8f0', zeroLineColor: '#cbd5e1', drawBorder: false }
                        }]
                    },
                    tooltips: tooltipStyle
                }
            });
        }

        var ctxSpp = document.getElementById('pieSpp');
        if (ctxSpp) {
            new Chart(ctxSpp, {
                type: 'doughnut',
                data: {
                    labels: ['Sudah Lunas', 'Belum Lunas'],
                    datasets: [{
                        data: [{{ $siswaSudahBayarSpp }}, {{ $siswaBelumBayarSpp }}],
                        backgroundColor: ['#1b6e42', '#d96b1f'],
                        hoverBackgroundColor: ['#14532d', '#9e4710'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    cutoutPercentage: 72,
                    tooltips: tooltipStyle
                }
            });
        }

        var ctxPie = document.getElementById('pieGender');
        if (ctxPie) {
            new Chart(ctxPie, {
                type: 'doughnut',
                data: {
                    labels: ['Laki-laki', 'Perempuan'],
                    datasets: [{
                        data: [{{ $siswaLaki }}, {{ $siswaPerempuan }}],
                        backgroundColor: ['#1b6e42', '#d96b1f'],
                        hoverBackgroundColor: ['#14532d', '#9e4710'],
                        borderWidth: 2,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    maintainAspectRatio: false,
                    legend: { display: false },
                    cutoutPercentage: 72,
                    tooltips: tooltipStyle
                }
            });
        }
    });
</script>

@hasanyrole('Super Admin|Admin')
<script>
    $(document).ready(function() {
        if (!localStorage.getItem('alfutuh_update_seen_nov2026')) {
            $('#modalUpdateAplikasi').modal('show');
        }
        $('#btnTutupUpdate').on('click', function() {
            if ($('#chkJanganTampilkan').is(':checked')) {
                localStorage.setItem('alfutuh_update_seen_nov2026', 'true');
            }
        });
        $('#chkJanganTampilkan').on('change', function() {
            if ($(this).is(':checked')) {
                localStorage.setItem('alfutuh_update_seen_nov2026', 'true');
            } else {
                localStorage.removeItem('alfutuh_update_seen_nov2026');
            }
        });
    });
</script>
@endhasanyrole
@endpush
