@extends('layouts.app')

@section('title', 'Kelola E-Ijazah')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <a href="{{ route('eijazah.index') }}" class="small text-success"><i class="fas fa-arrow-left mr-1"></i> Kembali ke E-Ijazah</a>
            <h1 class="h3 mt-2 mb-0 text-gray-800">Kelola E-Ijazah</h1>
        </div>
        @if($record->exists && $record->nomor_ijazah && $record->tanggal_terbit)
            <a href="{{ route('eijazah.cetak', $record) }}" target="_blank" class="btn btn-outline-success mt-3 mt-sm-0">
                <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
            </a>
        @endif
    </div>

    @if(session('error'))
        <div class="alert alert-warning">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Data belum dapat disimpan.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Identitas Alumni</h6></div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-5">Nama</dt><dd class="col-sm-7">{{ $siswa->nama_siswa }}</dd>
                        <dt class="col-sm-5">NIS</dt><dd class="col-sm-7">{{ $siswa->nis ?? '-' }}</dd>
                        <dt class="col-sm-5">Jenis Kelamin</dt><dd class="col-sm-7">{{ $siswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</dd>
                        <dt class="col-sm-5">Tempat, tanggal lahir</dt>
                        <dd class="col-sm-7">{{ $siswa->tempat_lahir ?? '-' }}{{ $siswa->tanggal_lahir ? ', ' . \Carbon\Carbon::parse($siswa->tanggal_lahir)->translatedFormat('d F Y') : '' }}</dd>
                        <dt class="col-sm-5">Kelas terakhir</dt><dd class="col-sm-7">{{ $siswa->kelas->nama_kelas ?? '-' }}</dd>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Data dan Arsip Ijazah</h6></div>
                <div class="card-body">
                    <form action="{{ route('eijazah.save', $siswa) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="nomorIjazah">Nomor Ijazah</label>
                            <input id="nomorIjazah" type="text" name="nomor_ijazah" class="form-control" value="{{ old('nomor_ijazah', $record->nomor_ijazah) }}" maxlength="100" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="tahunAjaranId">Tahun Ajaran Kelulusan</label>
                                <select id="tahunAjaranId" name="tahun_ajaran_id" class="form-control" required>
                                    <option value="">-- Pilih Tahun Ajaran --</option>
                                    @foreach($tahunAjarans as $tahunAjaran)
                                        <option value="{{ $tahunAjaran->id }}" {{ old('tahun_ajaran_id', $tahunAjaranDefault) == $tahunAjaran->id ? 'selected' : '' }}>
                                            {{ $tahunAjaran->nama }} ({{ $tahunAjaran->tanggal_mulai?->format('d/m/Y') }} - {{ $tahunAjaran->tanggal_selesai?->format('d/m/Y') }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="tahunLulus">Tahun Lulus</label>
                                <input id="tahunLulus" type="number" name="tahun_lulus" class="form-control" min="2000" max="{{ now()->year + 1 }}" value="{{ old('tahun_lulus', $tahunLulusDefault) }}" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6">
                                <label for="tanggalTerbit">Tanggal Terbit</label>
                                <input id="tanggalTerbit" type="date" name="tanggal_terbit" class="form-control" value="{{ old('tanggal_terbit', $record->tanggal_terbit?->format('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="tempatTerbit">Tempat Terbit</label>
                            <input id="tempatTerbit" type="text" name="tempat_terbit" class="form-control" value="{{ old('tempat_terbit', $record->tempat_terbit ?? 'Semin') }}" maxlength="100" required>
                        </div>
                        <hr>
                        <h6 class="font-weight-bold text-gray-800 mb-3">Pengesahan</h6>
                        <div class="form-row">
                            <div class="form-group col-md-8">
                                <label for="namaKepala">Nama Kepala RA</label>
                                <input id="namaKepala" type="text" name="nama_kepala_ra" class="form-control" value="{{ old('nama_kepala_ra', $record->nama_kepala_ra ?? 'Pradita Ovi Agustina, S.Pd') }}" maxlength="150" required>
                            </div>
                            <div class="form-group col-md-4">
                                <label for="nipKepala">NIP</label>
                                <input id="nipKepala" type="text" name="nip_kepala_ra" class="form-control" value="{{ old('nip_kepala_ra', $record->nip_kepala_ra ?? '-') }}" maxlength="50">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="scanIjazah">Scan Ijazah (PDF/JPG/PNG, maks. 10 MB)</label>
                            <input id="scanIjazah" type="file" name="scan_ijazah" class="form-control-file" accept=".pdf,.jpg,.jpeg,.png">
                            @if($record->scan_path)
                                <small class="form-text text-muted">Scan saat ini tersimpan. Unggah file baru jika ingin menggantinya.</small>
                            @endif
                        </div>
                        <div class="d-flex justify-content-end">
                            <a href="{{ route('eijazah.index') }}" class="btn btn-light mr-2">Batal</a>
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection