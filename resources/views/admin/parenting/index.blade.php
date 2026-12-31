@extends('layouts.app')

@section('title', 'Kelola Ruang Edukasi Orang Tua')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Ruang Edukasi Orang Tua</h1>
            <small class="text-muted">Kelola materi parenting berupa dokumen PDF atau video YouTube untuk wali murid.</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm mb-4" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4" role="alert">
            <div class="font-weight-bold mb-1">Periksa kembali data materi:</div>
            <ul class="mb-0 pl-3 small">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="row">
        {{-- Form Tambah Materi --}}
        <div class="col-lg-4 mb-4">
            <div class="card shadow border-left-primary h-100">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-plus-circle mr-1"></i> Tambah Materi Parenting
                    </h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.parenting.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group">
                            <label for="judul_parenting" class="small font-weight-bold text-gray-700">Judul Materi <span class="text-danger">*</span></label>
                            <input type="text" id="judul_parenting" name="judul" class="form-control" placeholder="Contoh: Tips Mendidik Anak Usia Dini" value="{{ old('judul') }}" required>
                        </div>

                        <div class="form-group">
                            <label for="deskripsi_parenting" class="small font-weight-bold text-gray-700">Deskripsi Singkat</label>
                            <textarea id="deskripsi_parenting" name="deskripsi" class="form-control" rows="3" placeholder="Ringkasan isi materi parenting...">{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label for="tipeMateri" class="small font-weight-bold text-gray-700">Tipe Materi <span class="text-danger">*</span></label>
                            <select name="tipe" id="tipeMateri" class="form-control" required>
                                <option value="pdf" {{ old('tipe', 'pdf') == 'pdf' ? 'selected' : '' }}>Dokumen (PDF)</option>
                                <option value="video" {{ old('tipe') == 'video' ? 'selected' : '' }}>Video (YouTube Link)</option>
                            </select>
                        </div>

                        <div class="form-group" id="inputPdf">
                            <label for="file_pdf_parenting" class="small font-weight-bold text-gray-700">File PDF (Maks 20MB)</label>
                            <div class="custom-file">
                                <input type="file" name="file_pdf" id="file_pdf_parenting" class="custom-file-input" accept=".pdf">
                                <label class="custom-file-label text-truncate" for="file_pdf_parenting" data-browse="Pilih File">Pilih file PDF...</label>
                            </div>
                        </div>

                        <div class="form-group d-none" id="inputVideo">
                            <label for="link_youtube_parenting" class="small font-weight-bold text-gray-700">Link Video YouTube</label>
                            <input type="url" id="link_youtube_parenting" name="link_youtube" class="form-control" placeholder="https://www.youtube.com/watch?v=..." value="{{ old('link_youtube') }}">
                        </div>

                        <button type="submit" class="btn btn-primary btn-block font-weight-bold shadow-sm mt-3">
                            <i class="fas fa-save mr-1"></i> Simpan Materi
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Tabel Daftar Materi --}}
        <div class="col-lg-8 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-book-reader mr-1"></i> Daftar Materi Parenting
                    </h6>
                    <span class="badge badge-light border text-muted px-2 py-1">Total: {{ count($materi) }} Materi</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="min-width: 520px;">
                            <thead class="thead-light">
                                <tr>
                                    <th class="text-center align-middle" style="width: 50px;">No</th>
                                    <th class="align-middle">Judul &amp; Deskripsi</th>
                                    <th class="text-center align-middle" style="width: 100px;">Tipe</th>
                                    <th class="text-center align-middle" style="width: 160px;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($materi as $index => $item)
                                <tr>
                                    <td class="text-center align-middle text-muted font-weight-bold">{{ $index + 1 }}</td>
                                    <td class="align-middle">
                                        <div class="font-weight-bold text-gray-900">{{ $item->judul }}</div>
                                        @if($item->deskripsi)
                                            <small class="text-muted d-block">{{ Str::limit($item->deskripsi, 75) }}</small>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        @if($item->tipe == 'pdf')
                                            <span class="badge badge-danger px-2 py-1">
                                                <i class="fas fa-file-pdf mr-1"></i> PDF
                                            </span>
                                        @else
                                            <span class="badge badge-primary px-2 py-1">
                                                <i class="fab fa-youtube mr-1"></i> Video
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center align-middle">
                                        <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                            @if($item->tipe == 'pdf' && $item->file_pdf)
                                                <a href="{{ asset('storage/materi_parenting/' . $item->file_pdf) }}" target="_blank" class="btn btn-sm btn-outline-info" title="Buka PDF">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                            @elseif($item->tipe == 'video' && $item->link_youtube)
                                                <a href="{{ $item->link_youtube }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info" title="Tonton Video">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                            @endif
                                            <form action="{{ route('admin.parenting.destroy', $item->id) }}" method="POST" class="d-inline"
                                                  onsubmit="return confirm('Hapus materi ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold" title="Hapus Materi">
                                                    <i class="fas fa-trash mr-1"></i> Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="fas fa-book-open fa-3x mb-3 d-block text-gray-300"></i>
                                        <strong>Belum ada materi parenting.</strong>
                                        <div class="small mt-1">Tambahkan dokumen PDF atau link video YouTube melalui formulir di samping.</div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tipeSelect = document.getElementById('tipeMateri');
        var inputPdf = document.getElementById('inputPdf');
        var inputVideo = document.getElementById('inputVideo');

        function toggleTipe() {
            if (!tipeSelect) return;
            if (tipeSelect.value === 'pdf') {
                inputPdf.classList.remove('d-none');
                inputVideo.classList.add('d-none');
            } else {
                inputPdf.classList.add('d-none');
                inputVideo.classList.remove('d-none');
            }
        }

        if (tipeSelect) {
            tipeSelect.addEventListener('change', toggleTipe);
            toggleTipe();
        }

        var pdfInput = document.getElementById('file_pdf_parenting');
        if (pdfInput) {
            pdfInput.addEventListener('change', function () {
                var label = this.nextElementSibling;
                if (label) {
                    label.textContent = (this.files && this.files.length > 0)
                        ? this.files[0].name
                        : 'Pilih file PDF...';
                }
            });
        }
    });
</script>
@endpush
