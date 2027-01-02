@extends('layouts.app')

@section('title', $surat ? 'Edit Surat Keluar' : 'Buat Surat Keluar')

@section('content')
@php
    $activeMetode = old('metode', $metodeDefault);
@endphp

<div class="d-sm-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 font-weight-bold text-dark mb-1">{{ $surat ? 'Edit Surat Keluar' : 'Buat / Upload Surat Keluar' }}</h1>
        <p class="small text-muted mb-0">Kop resmi: <strong>RA Al Futuh</strong> &bull; Klepu, Rejosari, Semin, Gunungkidul, DIY</p>
    </div>
    <a href="{{ route('surat-keluar.index') }}" class="btn btn-sm btn-light border px-3 d-inline-flex align-items-center">
        <i class="fas fa-arrow-left mr-1" aria-hidden="true"></i> Kembali
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger border rounded mb-3" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; color: #991b1b;">
        <div class="font-weight-bold small mb-1">Periksa kembali input Anda:</div>
        <ul class="mb-0 small pl-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $surat ? route('surat-keluar.update', $surat->id) : route('surat-keluar.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    @if($surat)
        @method('PUT')
    @endif

    <div class="ra-card p-3 p-md-4 mb-4">
        <div class="mb-4">
            <label class="small font-weight-bold d-block mb-2">Pilih Metode Surat Keluar <span class="text-danger">*</span></label>
            <div class="form-row">
                <div class="col-12 col-sm-6 mb-2 mb-sm-0">
                    <label class="w-100 p-3 rounded border mb-0 d-flex align-items-start" id="cardMetodeGenerate" style="cursor: pointer; gap: 0.65rem;">
                        <input type="radio" name="metode" value="generate" {{ $activeMetode === 'generate' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <div class="font-weight-bold small text-dark"><i class="fas fa-file-signature mr-1" style="color: #1b6e42;" aria-hidden="true"></i> Generate Surat Resmi (PDF)</div>
                            <div class="small text-muted">Otomatis menggunakan kop logo &amp; alamat resmi RA Al Futuh.</div>
                        </div>
                    </label>
                </div>
                <div class="col-12 col-sm-6">
                    <label class="w-100 p-3 rounded border mb-0 d-flex align-items-start" id="cardMetodeUpload" style="cursor: pointer; gap: 0.65rem;">
                        <input type="radio" name="metode" value="upload" {{ $activeMetode === 'upload' ? 'checked' : '' }} class="mt-1">
                        <div>
                            <div class="font-weight-bold small text-dark"><i class="fas fa-upload mr-1" style="color: #d96b1f;" aria-hidden="true"></i> Upload Surat Manual</div>
                            <div class="small text-muted">Unggah scan PDF atau foto surat yang sudah jadi.</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-row">
            <div class="col-md-5 form-group">
                <label class="small font-weight-bold">Nomor Surat <span class="text-danger">*</span></label>
                <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat', $surat->nomor_surat ?? $nomorSuratDefault) }}" required>
            </div>
            <div class="col-md-4 form-group">
                <label class="small font-weight-bold">Nomor Agenda (Opsional)</label>
                <input type="text" name="nomor_agenda" class="form-control" value="{{ old('nomor_agenda', $surat->nomor_agenda ?? '') }}" placeholder="Otomatis jika kosong">
            </div>
            <div class="col-md-3 form-group">
                <label class="small font-weight-bold">Sifat Surat <span class="text-danger">*</span></label>
                <select name="sifat" class="form-control" required>
                    @foreach(['Biasa', 'Penting', 'Segera', 'Rahasia'] as $sf)
                        <option value="{{ $sf }}" {{ old('sifat', $surat->sifat ?? 'Biasa') === $sf ? 'selected' : '' }}>{{ $sf }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4 form-group">
                <label class="small font-weight-bold">Tanggal Surat <span class="text-danger">*</span></label>
                <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', ($surat && $surat->tanggal_surat) ? $surat->tanggal_surat->format('Y-m-d') : date('Y-m-d')) }}" required>
            </div>
            <div class="col-md-5 form-group">
                <label class="small font-weight-bold">Kepada / Tujuan <span class="text-danger">*</span></label>
                <input type="text" name="tujuan" class="form-control" value="{{ old('tujuan', $surat->tujuan ?? '') }}" placeholder="Contoh: Wali Murid Kelas A / Kepala Kemenag" required>
            </div>
            <div class="col-md-3 form-group">
                <label class="small font-weight-bold">Lampiran</label>
                <input type="text" name="lampiran" class="form-control" value="{{ old('lampiran', $surat->lampiran ?? '-') }}" placeholder="- / 1 Berkas">
            </div>
            <div class="col-12 form-group">
                <label class="small font-weight-bold">Perihal <span class="text-danger">*</span></label>
                <input type="text" name="perihal" class="form-control" value="{{ old('perihal', $surat->perihal ?? '') }}" placeholder="Contoh: Undangan Pertemuan Wali Murid" required>
            </div>
        </div>

        <!-- Bagian Khusus Generate Surat Resmi -->
        <div id="sectionGenerate" class="{{ $activeMetode === 'generate' ? '' : 'd-none' }} pt-3 mt-2 border-top">
            <h2 class="h6 font-weight-bold mb-3" style="color: #14532d;">Isi Surat Resmi (Kop RA Al Futuh)</h2>

            <div class="form-group">
                <label class="small font-weight-bold">Pembuka Surat (Opsional)</label>
                <textarea name="pembuka_surat" class="form-control" rows="3" placeholder="Contoh: Assalamu'alaikum warahmatullahi wabarakatuh.&#10;Puji syukur ke hadirat Allah SWT...">{{ old('pembuka_surat', $surat->pembuka_surat ?? '') }}</textarea>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Isi Surat <span class="text-danger">*</span></label>
                <textarea name="isi_surat" class="form-control" rows="6" placeholder="Tuliskan maksud/isi utama surat...">{{ old('isi_surat', $surat->isi_surat ?? '') }}</textarea>
                <small class="form-text text-muted">Setiap paragraf diratakan rapi ke kiri agar tidak renggang di hasil PDF.</small>
            </div>

            <div class="p-3 rounded border mb-3" style="background-color: #f8fafc;">
                <div class="small font-weight-bold text-dark mb-2">Rincian Waktu &amp; Tempat Kegiatan (Opsional)</div>
                <div class="form-row">
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Hari, Tanggal</label>
                        <input type="text" name="acara_hari_tanggal" class="form-control" value="{{ old('acara_hari_tanggal', $surat->acara_hari_tanggal ?? '') }}" placeholder="Contoh: Senin, 12 Januari 2027">
                    </div>
                    <div class="col-md-4 form-group mb-md-0">
                        <label class="small font-weight-bold">Waktu</label>
                        <input type="text" name="acara_waktu" class="form-control" value="{{ old('acara_waktu', $surat->acara_waktu ?? '') }}" placeholder="Contoh: 08.00 - 10.00 WIB">
                    </div>
                    <div class="col-md-4 form-group mb-0">
                        <label class="small font-weight-bold">Tempat</label>
                        <input type="text" name="acara_tempat" class="form-control" value="{{ old('acara_tempat', $surat->acara_tempat ?? '') }}" placeholder="Contoh: Aula RA Al Futuh Semin">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="small font-weight-bold">Penutup Surat (Opsional)</label>
                <textarea name="penutup_surat" class="form-control" rows="3" placeholder="Contoh: Demikian surat ini kami sampaikan, atas perhatian dan kehadirannya kami ucapkan terima kasih.&#10;Wassalamu'alaikum warahmatullahi wabarakatuh.">{{ old('penutup_surat', $surat->penutup_surat ?? '') }}</textarea>
            </div>

            <div class="form-row">
                <div class="col-md-4 form-group">
                    <label class="small font-weight-bold">Jabatan Penandatangan</label>
                    <input type="text" name="jabatan_penandatangan" class="form-control" value="{{ old('jabatan_penandatangan', $surat->jabatan_penandatangan ?? 'Kepala RA Al Futuh') }}">
                </div>
                <div class="col-md-4 form-group">
                    <label class="small font-weight-bold">Nama Penandatangan</label>
                    <input type="text" name="nama_penandatangan" class="form-control" value="{{ old('nama_penandatangan', $surat->nama_penandatangan ?? '') }}" placeholder="Contoh: Ustazah ...">
                </div>
                <div class="col-md-4 form-group">
                    <label class="small font-weight-bold">Tembusan (Opsional)</label>
                    <input type="text" name="tembusan" class="form-control" value="{{ old('tembusan', $surat->tembusan ?? '') }}" placeholder="Contoh: Arsip Yayasan">
                </div>
            </div>
        </div>

        <!-- Bagian Upload File (Wajib untuk Upload Manual, Opsional untuk Generate) -->
        <div class="pt-3 mt-2 border-top">
            <div class="form-group">
                <label class="small font-weight-bold d-block">
                    <span id="labelUploadTitle">{{ $activeMetode === 'upload' ? 'Upload File Surat Manual (PDF/Foto, maks. 10 MB) *' : 'Lampiran Scan / Arsip Tambahan (Opsional)' }}</span>
                </label>
                <label class="ra-file-upload" data-default-name="Belum ada file dipilih" data-default-hint="Format: JPG, PNG, WEBP, atau PDF (maks. 10 MB)">
                    <span class="ra-file-upload-btn"><i class="fas fa-upload" aria-hidden="true"></i> Pilih File</span>
                    <span class="ra-file-upload-meta">
                        <span class="ra-file-upload-name d-block">Belum ada file dipilih</span>
                        <span class="ra-file-upload-hint d-block">Format: JPG, PNG, WEBP, atau PDF (maks. 10 MB)</span>
                    </span>
                    <input type="file" name="file_lampiran" accept=".jpg,.jpeg,.png,.webp,.pdf">
                </label>
                @if($surat && $surat->file_lampiran)
                    <div class="mt-2 d-flex flex-wrap align-items-center" style="gap: 1rem;">
                        <a href="{{ $surat->file_url }}" target="_blank" rel="noopener noreferrer" class="small font-weight-bold" style="color: #1b6e42;">
                            <i class="fas fa-paperclip mr-1" aria-hidden="true"></i> Lihat file saat ini
                        </a>
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox" class="custom-control-input" name="hapus_file" value="1" id="hapusFileSk">
                            <label class="custom-control-label small text-danger" for="hapusFileSk">Hapus file saat ini</label>
                        </div>
                    </div>
                @endif
            </div>

            <div class="form-group mb-0">
                <label class="small font-weight-bold">Keterangan Internal (Opsional)</label>
                <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan', $surat->keterangan ?? '') }}</textarea>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end pt-4 mt-3 border-top" style="gap: 0.5rem;">
            <a href="{{ route('surat-keluar.index') }}" class="btn btn-light border px-4">Batal</a>
            <button type="submit" class="btn btn-ra-primary px-4">
                <i class="fas fa-save mr-1" aria-hidden="true"></i>
                {{ $surat ? 'Simpan Perubahan' : 'Simpan Surat Keluar' }}
            </button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var radios = document.querySelectorAll('input[name="metode"]');
        var secGen = document.getElementById('sectionGenerate');
        var cardGen = document.getElementById('cardMetodeGenerate');
        var cardUp = document.getElementById('cardMetodeUpload');
        var labelUp = document.getElementById('labelUploadTitle');

        function syncMetode() {
            var checked = document.querySelector('input[name="metode"]:checked');
            var isGen = !checked || checked.value === 'generate';
            secGen.classList.toggle('d-none', !isGen);
            cardGen.style.borderColor = isGen ? '#1b6e42' : '#e2e8f0';
            cardGen.style.backgroundColor = isGen ? '#eef7f1' : '#ffffff';
            cardUp.style.borderColor = !isGen ? '#d96b1f' : '#e2e8f0';
            cardUp.style.backgroundColor = !isGen ? '#fdf4ec' : '#ffffff';
            labelUp.textContent = isGen
                ? 'Lampiran Scan / Arsip Tambahan (Opsional)'
                : 'Upload File Surat Manual (PDF/Foto, maks. 10 MB) *';
        }

        radios.forEach(function (r) { r.addEventListener('change', syncMetode); });
        syncMetode();
    });
</script>
@endpush
