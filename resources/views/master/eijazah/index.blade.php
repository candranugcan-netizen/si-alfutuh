@extends('layouts.app')

@section('title', 'E-Ijazah')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">E-Ijazah</h1>
            <p class="text-muted mb-0">Arsip dan cetak ijazah siswa yang telah lulus.</p>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('eijazah.index') }}" method="GET" class="form-inline">
                <label for="searchAlumni" class="font-weight-bold mr-2">Cari alumni</label>
                <input id="searchAlumni" type="search" name="q" class="form-control mr-3 mb-2 mb-sm-0" value="{{ $search }}" placeholder="Nama atau NIS">
                <label for="filterTahunLulus" class="font-weight-bold mr-2">Tahun lulus</label>
                <select id="filterTahunLulus" name="tahun_lulus" class="form-control mr-2 mb-2 mb-sm-0">
                    <option value="">Semua tahun</option>
                    @foreach($tahunLulusOptions as $tahun)
                        <option value="{{ $tahun }}" {{ (string) $tahunLulusFilter === (string) $tahun ? 'selected' : '' }}>{{ $tahun }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-filter mr-1"></i> Terapkan</button>
                @if($search || $tahunLulusFilter)
                    <a href="{{ route('eijazah.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Siswa Lulus</h6>
            <span class="small text-muted">{{ $alumni->total() }} alumni</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th>Nama Alumni</th>
                            <th>NIS</th>
                            <th>Kelas Terakhir</th>
                            <th>Tahun Ajaran Lulus</th>
                            <th>Status Ijazah</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($alumni as $siswa)
                            @php($record = $siswa->eIjazah)
                            <tr>
                                <td class="font-weight-bold">{{ $siswa->nama_siswa }}</td>
                                <td>{{ $siswa->nis ?? '-' }}</td>
                                <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
                                <td>{{ $record->tahunAjaran->nama ?? $record->tahun_lulus ?? '-' }}</td>
                                <td>
                                    @if($record && $record->nomor_ijazah)
                                        <span class="badge badge-success">Terdata</span>
                                    @else
                                        <span class="badge badge-secondary">Belum terdata</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('eijazah.edit', $siswa) }}" class="btn btn-sm btn-outline-primary" title="Kelola e-Ijazah">
                                        <i class="fas fa-edit"></i> Kelola
                                    </a>
                                    @if($record && $record->nomor_ijazah && $record->tanggal_terbit)
                                        <a href="{{ route('eijazah.cetak', $record) }}" class="btn btn-sm btn-outline-success" target="_blank" title="Cetak PDF">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                    @endif
                                    @if($record && $record->scan_path)
                                        <a href="{{ route('eijazah.unduh-scan', $record) }}" class="btn btn-sm btn-outline-secondary" title="Unduh scan ijazah">
                                            <i class="fas fa-download"></i>
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada siswa berstatus lulus.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $alumni->links() }}</div>
        </div>
    </div>
</div>
@endsection