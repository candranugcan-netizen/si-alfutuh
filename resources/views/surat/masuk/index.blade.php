@extends('layouts.app')

@section('title', 'Register Surat Masuk')

@section('content')
@if(session('success'))
    <div class="alert alert-success border rounded mb-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #eef7f1; border-color: #c6e1d0 !important; color: #14532d;">
        <span class="small font-weight-bold"><i class="fas fa-check-circle mr-2" aria-hidden="true"></i>{{ session('success') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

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

<div class="d-sm-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h4 font-weight-bold text-dark mb-1">Register Surat Masuk</h1>
        <p class="small text-muted mb-0">
            Arsip surat masuk RA Al Futuh beserta unggahan foto atau dokumen PDF.
            @if(!empty($tahunAktif))
                &bull; TA Aktif: <strong>{{ $tahunAktif->nama }} ({{ $tahunAktif->semester }})</strong>
            @endif
        </p>
    </div>
    @if($tableReady)
        <button type="button" class="btn btn-ra-primary btn-sm px-3" data-toggle="modal" data-target="#modalTambahSuratMasuk">
            <i class="fas fa-plus mr-1" aria-hidden="true"></i> Catat Surat Masuk
        </button>
    @endif
</div>

@if(!$tableReady)
    <div class="ra-card p-4" style="background-color: #fdf4ec; border-color: #edd2ba;">
        <h2 class="h6 font-weight-bold mb-2" style="color: #9e4710;">Tabel Surat Masuk Belum Dimigrasi</h2>
        <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk mengaktifkan fitur Register Surat Masuk.</p>
        <a href="{{ route('ops.database.migrate') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm font-weight-bold px-3" style="background-color: #d96b1f; color: #ffffff;">
            Jalankan Migrasi Database
        </a>
    </div>
@else
    <!-- KPI Ringkas -->
    <div class="row mb-2">
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Total Surat Masuk</div>
                <div class="h4 font-weight-bold text-dark mb-0 mt-1">{{ $stats['total'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Diterima Bulan Ini</div>
                <div class="h4 font-weight-bold mb-0 mt-1" style="color: #1b6e42;">{{ $stats['bulan_ini'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Penting / Segera</div>
                <div class="h4 font-weight-bold mb-0 mt-1" style="color: #9e4710;">{{ $stats['penting'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3 mb-3">
            <div class="ra-card p-3 h-100">
                <div class="small text-muted font-weight-bold">Dengan Lampiran</div>
                <div class="h4 font-weight-bold text-dark mb-0 mt-1">{{ $stats['dengan_file'] }}</div>
            </div>
        </div>
    </div>

    <div class="ra-card overflow-hidden">
        <form method="GET" action="{{ route('surat-masuk.index') }}" class="p-3 p-md-4 border-bottom bg-white">
            <div class="form-row align-items-center">
                <div class="col-12 col-md-4 mb-2 mb-md-0">
                    <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Cari nomor surat, pengirim, perihal...">
                </div>
                <div class="col-6 col-md-2 mb-2 mb-md-0">
                    <select name="sifat" class="form-control form-control-sm" onchange="this.form.submit()">
                        <option value="">Semua Sifat</option>
                        @foreach(['Biasa', 'Penting', 'Segera', 'Rahasia'] as $sf)
                            <option value="{{ $sf }}" {{ request('sifat') === $sf ? 'selected' : '' }}>{{ $sf }}</option>
                        @endforeach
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
                    @if(request()->hasAny(['search', 'sifat', 'tahun_ajaran_id']))
                        <a href="{{ route('surat-masuk.index') }}" class="btn btn-sm btn-light border px-3" style="min-height: 36px; display: inline-flex; align-items: center;">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        @if($suratList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="fas fa-envelope-open fa-2x mb-2" style="opacity: 0.4;" aria-hidden="true"></i>
                <div class="font-weight-bold text-dark mb-1">Belum ada data surat masuk.</div>
                <div class="small">Klik <strong>Catat Surat Masuk</strong> untuk menambah arsip baru.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-3">Agenda &amp; Nomor</th>
                            <th class="px-3">Tanggal</th>
                            <th class="px-3">Pengirim &amp; Perihal</th>
                            <th class="px-3">Sifat</th>
                            <th class="px-3">File</th>
                            <th class="px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($suratList as $sm)
                            @php
                                $editPayload = [
                                    'id' => $sm->id,
                                    'nomor_agenda' => $sm->nomor_agenda,
                                    'nomor_surat' => $sm->nomor_surat,
                                    'tanggal_surat' => $sm->tanggal_surat ? $sm->tanggal_surat->format('Y-m-d') : '',
                                    'tanggal_diterima' => $sm->tanggal_diterima ? $sm->tanggal_diterima->format('Y-m-d') : '',
                                    'pengirim' => $sm->pengirim,
                                    'perihal' => $sm->perihal,
                                    'sifat' => $sm->sifat,
                                    'disposisi' => $sm->disposisi,
                                    'keterangan' => $sm->keterangan,
                                    'has_file' => (bool) $sm->file_lampiran,
                                ];
                            @endphp
                            <tr>
                                <td class="px-3">
                                    <div class="font-weight-bold text-dark">{{ $sm->nomor_surat }}</div>
                                    <div class="text-muted small">{{ $sm->nomor_agenda ?: '-' }}</div>
                                </td>
                                <td class="px-3">
                                    <div class="small"><strong>Terima:</strong> {{ $sm->tanggal_diterima ? $sm->tanggal_diterima->translatedFormat('d M Y') : '-' }}</div>
                                    <div class="small text-muted">Surat: {{ $sm->tanggal_surat ? $sm->tanggal_surat->translatedFormat('d M Y') : '-' }}</div>
                                </td>
                                <td class="px-3 text-wrap" style="min-width: 200px;">
                                    <div class="font-weight-bold text-dark">{{ $sm->pengirim }}</div>
                                    <div class="small text-muted">{{ $sm->perihal }}</div>
                                    @if($sm->disposisi)
                                        <div class="small mt-1" style="color: #14532d;">Disposisi: {{ $sm->disposisi }}</div>
                                    @endif
                                </td>
                                <td class="px-3">
                                    @if(in_array($sm->sifat, ['Penting', 'Segera']))
                                        <span class="badge" style="background-color: #fdf4ec; color: #9e4710; border: 1px solid #edd2ba;">{{ $sm->sifat }}</span>
                                    @elseif($sm->sifat === 'Rahasia')
                                        <span class="badge" style="background-color: #fef2f2; color: #991b1b; border: 1px solid #fecaca;">{{ $sm->sifat }}</span>
                                    @else
                                        <span class="badge" style="background-color: #eef7f1; color: #14532d; border: 1px solid #c6e1d0;">{{ $sm->sifat }}</span>
                                    @endif
                                </td>
                                <td class="px-3">
                                    @if($sm->file_url)
                                        <a href="{{ $sm->file_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-ra-outline py-1 px-2" style="min-height: 32px;">
                                            <i class="fas {{ $sm->is_pdf ? 'fa-file-pdf text-danger' : 'fa-file-image text-success' }} mr-1" aria-hidden="true"></i>
                                            {{ $sm->is_pdf ? 'PDF' : 'Foto' }}
                                        </a>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="px-3 text-right">
                                    <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                                        <button type="button"
                                                class="btn btn-sm btn-light border py-1 px-2"
                                                style="min-height: 32px; min-width: 32px;"
                                                data-item="{{ json_encode($editPayload) }}"
                                                onclick="openEditSuratMasuk(JSON.parse(this.getAttribute('data-item')))"
                                                title="Edit" aria-label="Edit surat masuk">
                                            <i class="fas fa-edit text-dark" aria-hidden="true"></i>
                                        </button>
                                        <form action="{{ route('surat-masuk.destroy', $sm->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus data surat masuk ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" style="min-height: 32px; min-width: 32px;" title="Hapus" aria-label="Hapus surat masuk">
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

    <!-- Modal Tambah Surat Masuk -->
    <div class="modal fade" id="modalTambahSuratMasuk" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form action="{{ route('surat-masuk.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Catat Surat Masuk Baru</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="col-md-5 form-group">
                            <label class="small font-weight-bold">Nomor Surat <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_surat" class="form-control" value="{{ old('nomor_surat') }}" placeholder="Contoh: 012/KP/I/2027" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold">Nomor Agenda (Opsional)</label>
                            <input type="text" name="nomor_agenda" class="form-control" value="{{ old('nomor_agenda') }}" placeholder="Otomatis jika kosong">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold">Sifat Surat <span class="text-danger">*</span></label>
                            <select name="sifat" class="form-control" required>
                                @foreach(['Biasa', 'Penting', 'Segera', 'Rahasia'] as $sf)
                                    <option value="{{ $sf }}" {{ old('sifat', 'Biasa') === $sf ? 'selected' : '' }}>{{ $sf }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Tanggal Surat <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_surat" class="form-control" value="{{ old('tanggal_surat', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Tanggal Diterima <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_diterima" class="form-control" value="{{ old('tanggal_diterima', date('Y-m-d')) }}" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Pengirim / Instansi <span class="text-danger">*</span></label>
                            <input type="text" name="pengirim" class="form-control" value="{{ old('pengirim') }}" placeholder="Contoh: Kemenag Gunungkidul" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Disposisi (Opsional)</label>
                            <input type="text" name="disposisi" class="form-control" value="{{ old('disposisi') }}" placeholder="Contoh: Kepala RA / Bendahara">
                        </div>
                        <div class="col-12 form-group">
                            <label class="small font-weight-bold">Perihal / Ringkasan Isi <span class="text-danger">*</span></label>
                            <input type="text" name="perihal" class="form-control" value="{{ old('perihal') }}" placeholder="Contoh: Undangan Rapat Koordinasi RA" required>
                        </div>
                        <div class="col-12 form-group">
                            <label class="small font-weight-bold d-block">Upload Foto / PDF Surat Masuk</label>
                            <label class="ra-file-upload" data-default-name="Belum ada file dipilih" data-default-hint="JPG, PNG, WEBP, atau PDF (maks. 10 MB)">
                                <span class="ra-file-upload-btn"><i class="fas fa-upload" aria-hidden="true"></i> Pilih File</span>
                                <span class="ra-file-upload-meta">
                                    <span class="ra-file-upload-name d-block">Belum ada file dipilih</span>
                                    <span class="ra-file-upload-hint d-block">JPG, PNG, WEBP, atau PDF (maks. 10 MB)</span>
                                </span>
                                <input type="file" name="file_lampiran" accept=".jpg,.jpeg,.png,.webp,.pdf">
                            </label>
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="small font-weight-bold">Keterangan Tambahan (Opsional)</label>
                            <textarea name="keterangan" class="form-control" rows="2">{{ old('keterangan') }}</textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ra-primary btn-sm px-4">Simpan Surat Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit Surat Masuk -->
    <div class="modal fade" id="modalEditSuratMasuk" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <form id="formEditSuratMasuk" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title font-weight-bold">Edit Surat Masuk</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="col-md-5 form-group">
                            <label class="small font-weight-bold">Nomor Surat <span class="text-danger">*</span></label>
                            <input type="text" name="nomor_surat" id="editSmNomor" class="form-control" required>
                        </div>
                        <div class="col-md-4 form-group">
                            <label class="small font-weight-bold">Nomor Agenda</label>
                            <input type="text" name="nomor_agenda" id="editSmAgenda" class="form-control">
                        </div>
                        <div class="col-md-3 form-group">
                            <label class="small font-weight-bold">Sifat Surat <span class="text-danger">*</span></label>
                            <select name="sifat" id="editSmSifat" class="form-control" required>
                                @foreach(['Biasa', 'Penting', 'Segera', 'Rahasia'] as $sf)
                                    <option value="{{ $sf }}">{{ $sf }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Tanggal Surat <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_surat" id="editSmTglSurat" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Tanggal Diterima <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_diterima" id="editSmTglTerima" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Pengirim / Instansi <span class="text-danger">*</span></label>
                            <input type="text" name="pengirim" id="editSmPengirim" class="form-control" required>
                        </div>
                        <div class="col-md-6 form-group">
                            <label class="small font-weight-bold">Disposisi</label>
                            <input type="text" name="disposisi" id="editSmDisposisi" class="form-control">
                        </div>
                        <div class="col-12 form-group">
                            <label class="small font-weight-bold">Perihal <span class="text-danger">*</span></label>
                            <input type="text" name="perihal" id="editSmPerihal" class="form-control" required>
                        </div>
                        <div class="col-12 form-group">
                            <label class="small font-weight-bold d-block">Ganti Foto / PDF Surat Masuk (Opsional)</label>
                            <label class="ra-file-upload" data-default-name="Belum ada file baru dipilih" data-default-hint="Kosongkan jika tidak mengganti file">
                                <span class="ra-file-upload-btn"><i class="fas fa-upload" aria-hidden="true"></i> Pilih File</span>
                                <span class="ra-file-upload-meta">
                                    <span class="ra-file-upload-name d-block">Belum ada file baru dipilih</span>
                                    <span class="ra-file-upload-hint d-block">Kosongkan jika tidak mengganti file</span>
                                </span>
                                <input type="file" name="file_lampiran" accept=".jpg,.jpeg,.png,.webp,.pdf">
                            </label>
                            <div class="custom-control custom-checkbox mt-2 d-none" id="editSmHapusFileWrap">
                                <input type="checkbox" class="custom-control-input" name="hapus_file" value="1" id="editSmHapusFile">
                                <label class="custom-control-label small text-danger" for="editSmHapusFile">Hapus file lampiran saat ini</label>
                            </div>
                        </div>
                        <div class="col-12 form-group mb-0">
                            <label class="small font-weight-bold">Keterangan</label>
                            <textarea name="keterangan" id="editSmKeterangan" class="form-control" rows="2"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light border btn-sm px-3" data-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-ra-primary btn-sm px-4">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function openEditSuratMasuk(item) {
        document.getElementById('formEditSuratMasuk').action = "{{ url('surat-masuk') }}/" + item.id;
        document.getElementById('editSmNomor').value = item.nomor_surat || '';
        document.getElementById('editSmAgenda').value = item.nomor_agenda || '';
        document.getElementById('editSmSifat').value = item.sifat || 'Biasa';
        document.getElementById('editSmSifat').dispatchEvent(new Event('change'));
        document.getElementById('editSmTglSurat').value = item.tanggal_surat || '';
        document.getElementById('editSmTglTerima').value = item.tanggal_diterima || '';
        document.getElementById('editSmPengirim').value = item.pengirim || '';
        document.getElementById('editSmDisposisi').value = item.disposisi || '';
        document.getElementById('editSmPerihal').value = item.perihal || '';
        document.getElementById('editSmKeterangan').value = item.keterangan || '';
        document.getElementById('editSmHapusFile').checked = false;
        document.getElementById('editSmHapusFileWrap').classList.toggle('d-none', !item.has_file);
        $('#modalEditSuratMasuk').modal('show');
    }
</script>
@endpush
