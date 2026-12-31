@extends('layouts.app')

@section('title', 'Kelola Berita & Informasi')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-0 text-gray-800 font-weight-bold">Kelola Berita &amp; Informasi</h1>
            <small class="text-muted">Daftar kabar sekolah yang ditampilkan pada halaman publik RA Al Futuh.</small>
        </div>
        <a href="{{ route('berita.create') }}" class="btn btn-sm btn-primary font-weight-bold px-3 shadow-sm mt-2 mt-sm-0">
            <i class="fas fa-plus mr-1"></i> Tambah Berita
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow mb-4 border-left-primary">
        <div class="card-header py-3 bg-white d-flex align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-newspaper mr-1"></i> Daftar Berita Publik
            </h6>
            <span class="badge badge-light border text-muted px-2 py-1">Total: {{ count($berita) }} Berita</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="min-width: 640px;">
                    <thead class="thead-light">
                        <tr>
                            <th class="text-center align-middle" style="width: 55px;">No</th>
                            <th class="text-center align-middle" style="width: 120px;">Thumbnail</th>
                            <th class="align-middle">Judul &amp; Ringkasan Berita</th>
                            <th class="text-center align-middle" style="width: 110px;">Status</th>
                            <th class="text-center align-middle" style="width: 170px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($berita as $index => $item)
                        <tr>
                            <td class="text-center align-middle text-muted font-weight-bold">
                                {{ $index + 1 }}
                            </td>
                            <td class="text-center align-middle">
                                @if($item->gambar)
                                    <img src="{{ asset('storage/berita/' . $item->gambar) }}"
                                         alt="Thumbnail {{ $item->judul }}"
                                         class="rounded border shadow-sm"
                                         style="width: 92px; height: 60px; object-fit: cover;">
                                @else
                                    <div class="rounded bg-light border d-inline-flex align-items-center justify-content-center text-muted"
                                         style="width: 92px; height: 60px;">
                                        <i class="fas fa-image"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="align-middle">
                                <div class="font-weight-bold text-gray-900 mb-1">{{ $item->judul }}</div>
                                @if(!empty($item->konten))
                                    <div class="small text-muted mb-1">{{ Str::limit(strip_tags($item->konten), 90) }}</div>
                                @endif
                                <small class="text-muted">
                                    <i class="fas fa-calendar-alt mr-1"></i>
                                    {{ $item->created_at ? $item->created_at->translatedFormat('d M Y, H:i') : '-' }}
                                </small>
                            </td>
                            <td class="text-center align-middle">
                                @if($item->status == 'Publish')
                                    <span class="badge badge-success px-2 py-1">
                                        <i class="fas fa-check-circle mr-1"></i> Publish
                                    </span>
                                @else
                                    <span class="badge badge-secondary px-2 py-1">
                                        <i class="fas fa-file-alt mr-1"></i> {{ $item->status }}
                                    </span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <div class="d-inline-flex align-items-center" style="gap: 6px;">
                                    <a href="{{ route('berita.edit', $item->id) }}" class="btn btn-sm btn-outline-primary font-weight-bold" title="Edit Berita">
                                        <i class="fas fa-edit mr-1"></i> Edit
                                    </a>
                                    <form action="{{ route('berita.destroy', $item->id) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger font-weight-bold" title="Hapus Berita">
                                            <i class="fas fa-trash mr-1"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="fas fa-newspaper fa-3x mb-3 d-block text-gray-300"></i>
                                <strong>Belum ada berita publik.</strong>
                                <div class="small mt-1">Klik tombol "Tambah Berita" untuk mulai menulis kabar sekolah.</div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
