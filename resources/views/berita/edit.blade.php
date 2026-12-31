@extends('layouts.app')

@section('title', 'Edit Berita')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Edit Berita</h1>
            <small class="text-muted">Perbarui informasi berita publik RA Al Futuh.</small>
        </div>
        <a href="{{ route('berita.index') }}" class="btn btn-sm btn-secondary shadow-sm mt-2 mt-sm-0">
            <i class="fas fa-arrow-left mr-1"></i> Kembali
        </a>
    </div>

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-edit mr-1"></i> Form Edit Berita
            </h6>
        </div>
        <div class="card-body">
            @if ($errors->any())
                <div class="alert alert-danger shadow-sm">
                    <strong>Gagal Memperbarui!</strong> Silakan periksa masalah berikut:
                    <ul class="mb-0 mt-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('berita.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="form-group mb-3">
                    <label for="judul" class="font-weight-bold small text-gray-700">Judul Berita <span class="text-danger">*</span></label>
                    <input type="text" id="judul" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
                </div>

                <div class="form-group mb-3">
                    <label for="gambar" class="font-weight-bold small text-gray-700">Gambar Utama (Opsional)</label>
                    @if($berita->gambar)
                        <div class="mb-2">
                            <img src="{{ asset('storage/berita/' . $berita->gambar) }}"
                                 alt="Gambar {{ $berita->judul }}"
                                 class="rounded border shadow-sm"
                                 style="max-width: 240px; max-height: 150px; object-fit: cover;">
                            <small class="d-block text-muted mt-1">Gambar saat ini. Kosongkan jika tidak ingin mengganti.</small>
                        </div>
                    @endif
                    <div class="custom-file">
                        <input type="file" id="gambar" name="gambar" class="custom-file-input" accept="image/jpeg,image/png,image/jpg">
                        <label class="custom-file-label text-truncate" for="gambar" data-browse="Pilih File">Pilih gambar baru...</label>
                    </div>
                    <small class="form-text text-muted">Format: JPG, JPEG, atau PNG (maksimal 2MB).</small>
                </div>

                <div class="form-group mb-3">
                    <label for="konten" class="font-weight-bold small text-gray-700">Isi Konten / Pengumuman <span class="text-danger">*</span></label>
                    <textarea id="konten" name="konten" class="form-control" rows="6" required>{{ old('konten', $berita->konten) }}</textarea>
                </div>

                <div class="form-group mb-4">
                    <label for="status" class="font-weight-bold small text-gray-700">Status Publikasi <span class="text-danger">*</span></label>
                    <select id="status" name="status" class="form-control" required>
                        <option value="Publish" {{ old('status', $berita->status) == 'Publish' ? 'selected' : '' }}>Publish (Tampilkan)</option>
                        <option value="Draft" {{ old('status', $berita->status) == 'Draft' ? 'selected' : '' }}>Draft (Simpan Sementara)</option>
                    </select>
                </div>

                <div class="d-flex align-items-center" style="gap: 8px;">
                    <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('berita.index') }}" class="btn btn-outline-secondary px-3">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var fileInput = document.getElementById('gambar');
        if (fileInput) {
            fileInput.addEventListener('change', function () {
                var label = this.nextElementSibling;
                if (label) {
                    label.textContent = (this.files && this.files.length > 0)
                        ? this.files[0].name
                        : 'Pilih gambar baru...';
                }
            });
        }
    });
</script>
@endpush
