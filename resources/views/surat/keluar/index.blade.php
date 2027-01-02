@extends('layouts.app')

@section('title', 'Register Surat Keluar')

@section('content')
@if(session('success'))
    <div class="alert alert-success border rounded mb-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #eef7f1; border-color: #c6e1d0 !important; color: #14532d;">
        <span class="small font-weight-bold"><i class="fas fa-check-circle mr-2" aria-hidden="true"></i>{{ session('success') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

<div class="d-sm-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 font-weight-bold text-dark mb-1">Register Surat Keluar</h1>
        <p class="small text-muted mb-0">
            Generate surat resmi berkop RA Al Futuh atau unggah arsip surat keluar manual.
            @if(!empty($tahunAktif))
                &bull; TA Aktif: <strong>{{ $tahunAktif->nama }} ({{ $tahunAktif->semester }})</strong>
            @endif
        </p>
    </div>
    @if($tableReady)
        <div class="d-flex flex-wrap" style="gap: 0.5rem;">
            <a href="{{ route('surat-keluar.create', ['metode' => 'generate']) }}" class="btn btn-ra-primary btn-sm px-3 d-inline-flex align-items-center">
                <i class="fas fa-file-signature mr-1" aria-hidden="true"></i> Generate Surat
            </a>
            <a href="{{ route('surat-keluar.create', ['metode' => 'upload']) }}" class="btn btn-ra-outline btn-sm px-3 d-inline-flex align-items-center">
                <i class="fas fa-upload mr-1" aria-hidden="true"></i> Upload Manual
            </a>
        </div>
    @endif
</div>

@if(!$tableReady)
    <div class="ra-card p-4" style="background-color: #fdf4ec; border-color: #edd2ba;">
        <h2 class="h6 font-weight-bold mb-2" style="color: #9e4710;">Tabel Surat Keluar Belum Dimigrasi</h2>
        <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk mengaktifkan fitur Surat Keluar.</p>
        <a href="{{ route('ops.database.migrate') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm font-weight-bold px-3" style="background-color: #d96b1f; color: #ffffff;">
            Jalankan Migrasi Database
        </a>
    </div>
@else
    <div class="row mb-2">
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Total Surat Keluar</div>
                <div class="h4 font-weight-bold text-dark mb-0 mt-1">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Generated (Kop RA)</div>
                <div class="h4 font-weight-bold mb-0 mt-1" style="color: #1b6e42;">{{ $stats['generate'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Upload Manual</div>
                <div class="h4 font-weight-bold mb-0 mt-1" style="color: #9e4710;">{{ $stats['upload'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Bulan Ini</div>
                <div class="h4 font-weight-bold text-dark mb-0 mt-1">{{ $stats['bulan_ini'] }}</div>
            </div>
        </div>
    </div>

    <div class="ra-card overflow-hidden">
        <form method="GET" action="{{ route('surat-keluar.index') }}" class="p-3 p-md-4 border-bottom bg-white">
            <div class="form-row align-items-center">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nomor surat, tujuan, perihal...">
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <select name="metode" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Metode</option>
                        <option value="generate" {{ request('metode') === 'generate' ? 'selected' : '' }}>Generate PDF</option>
                        <option value="upload" {{ request('metode') === 'upload' ? 'selected' : '' }}>Upload Manual</option>
                    </select>
                </div>
                <div class="col-6 col-md-3 mb-2 mb-md-0">
                    <select name="tahun_ajaran_id" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Tahun Ajaran</option>
                        @foreach($tahunAjaranList as $ta)
                            <option value="{{ $ta->id }}" {{ request('tahun_ajaran_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->nama }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-3 d-flex" style="gap: 0.4rem;">
                    <button type="submit" class="btn btn-sm btn-ra-primary px-3 flex-grow-1" style="min-height: 36px;">Filter</button>
                    @if(request()->hasAny(['search', 'metode', 'sifat', 'tahun_ajaran_id']))
                        <a href="{{ route('surat-keluar.index') }}" class="btn btn-sm btn-light border px-3" style="min-height: 36px; display: inline-flex; align-items: center;">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($suratList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="fas fa-paper-plane fa-2x mb-2" style="opacity: 0.4;" aria-hidden="true"></i>
                <div class="font-weight-bold text-dark mb-1">Belum ada data surat keluar.</div>
                <div class="small">Pilih <strong>Generate Surat</strong> atau <strong>Upload Manual</strong> di atas untuk memulai.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-3">Agenda &amp; Nomor</th>
                            <th class="px-3">Tanggal</th>
                            <th class="px-3">Tujuan &amp; Perihal</th>
                            <th class="px-3">Metode</th>
                            <th class="px-3">Dokumen</th>
                            <th class="px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suratList as $sk)
                            <tr>
                                <td class="px-3">
                                    <div class="font-weight-bold text-dark">{{ $sk->nomor_surat }}</div>
                                    <div class="text-muted small">{{ $sk->nomor_agenda ?: '-' }}</div>
                                </td>
                                <td class="px-3 small">
                                    {{ $sk->tanggal_surat_singkat_indo }}
                                </td>
                                <td class="px-3 text-wrap" style="min-width: 210px;">
                                    <div class="font-weight-bold text-dark">{{ $sk->tujuan }}</div>
                                    <div class="small text-muted">{{ $sk->perihal }}</div>
                                </td>
                                <td class="px-3">
                                    @if($sk->metode === 'generate')
                                        <span class="badge" style="background-color: #eef7f1; color: #14532d; border: 1px solid #c6e1d0;">Generate</span>
                                    @else
                                        <span class="badge" style="background-color: #fdf4ec; color: #9e4710; border: 1px solid #edd2ba;">Upload Manual</span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    <div class="d-inline-flex flex-wrap" style="gap: 0.35rem;">
                                        @if($sk->metode === 'generate')
                                            <a href="{{ route('surat-keluar.cetak', $sk->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-ra-primary py-1 px-2" style="min-height: 32px;">
                                                <i class="fas fa-file-pdf mr-1" aria-hidden="true"></i> Cetak PDF
                                            </a>
                                        @endif
                                        @if($sk->file_url)
                                            <a href="{{ $sk->file_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-ra-outline py-1 px-2" style="min-height: 32px;">
                                                <i class="fas {{ $sk->is_pdf ? 'fa-file-pdf text-danger' : 'fa-file-image text-success' }} mr-1" aria-hidden="true"></i> File
                                            </a>
                                        @endif
                                    </div>
                                </td>
                                <td class="px-3 text-right">
                                    <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                                        <a href="{{ route('surat-keluar.edit', $sk->id) }}" class="btn btn-sm btn-light border py-1 px-2" style="min-height: 32px; min-width: 32px;" title="Edit" aria-label="Edit surat keluar">
                                            <i class="fas fa-edit text-dark" aria-hidden="true"></i>
                                        </a>
                                        <form action="{{ route('surat-keluar.destroy', $sk->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus data surat keluar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" style="min-height: 32px; min-width: 32px;" title="Hapus" aria-label="Hapus surat keluar">
                                                <i class="fas fa-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($suratList->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $suratList->links() }}
                </div>
            @endif
        @endif
    </div>
@endif
@endsection
