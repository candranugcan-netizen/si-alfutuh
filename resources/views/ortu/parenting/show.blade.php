@extends('layouts.app')

@section('title', $materi->judul . ' - Ruang Edukasi Orang Tua')

@push('css')
<style>
    .video-wrapper-absolute {
        position: relative;
        width: 100%;
        padding-bottom: 56.25%;
        height: 0;
        overflow: hidden;
        border-radius: 12px 12px 0 0;
    }
    .video-wrapper-absolute iframe {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        border: 0;
    }
    ._df_book {
        height: 620px !important;
        width: 100% !important;
        border-radius: 12px;
        background-color: #f8f9fa;
    }
    @media (max-width: 767.98px) {
        ._df_book {
            height: 440px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid pb-4">
    <div class="mb-3">
        <a href="{{ route('ortu.parenting.index') }}" class="btn btn-sm btn-outline-success font-weight-bold px-3">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Materi
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4" style="border-radius: 14px;">
        <div class="card-body p-3 p-md-4">
            <div class="mb-2">
                @if($materi->tipe == 'pdf')
                    <span class="badge badge-danger px-2 py-1"><i class="fas fa-file-pdf mr-1"></i> Dokumen PDF</span>
                @else
                    <span class="badge badge-primary px-2 py-1"><i class="fab fa-youtube mr-1"></i> Video YouTube</span>
                @endif
            </div>
            <h1 class="h4 font-weight-bold text-gray-900 mb-1">{{ $materi->judul }}</h1>
            @if($materi->deskripsi)
                <p class="text-muted small mb-0">{{ $materi->deskripsi }}</p>
            @endif
        </div>
    </div>

    @if($materi->tipe == 'video')
        <div style="max-width: 880px; margin: 0 auto; box-shadow: 0 10px 28px rgba(15, 23, 42, 0.14); border-radius: 12px; background: #000; overflow: hidden;">
            <div class="video-wrapper-absolute">
                <iframe
                    src="https://www.youtube.com/embed/{{ $materi->link_youtube }}?rel=0&modestbranding=1"
                    title="{{ $materi->judul }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen>
                </iframe>
            </div>
            <div class="p-3 d-flex justify-content-between align-items-center" style="background: #111827;">
                <small class="text-white-50"><i class="fas fa-info-circle mr-1"></i> Klik tombol putar untuk menonton video.</small>
                <span class="badge badge-danger"><i class="fab fa-youtube mr-1"></i> YouTube</span>
            </div>
        </div>
    @elseif($materi->tipe == 'pdf')
        <div class="card border-0 shadow-sm" style="border-radius: 14px; overflow: hidden;">
            <div class="card-body p-2 p-md-4 bg-light">
                <div id="loading-text" class="text-center py-5 text-muted">
                    <div class="spinner-border text-success mb-2" role="status"></div>
                    <p class="small mb-0">Menyiapkan buku digital...</p>
                </div>

                <div class="_df_book" source="{{ asset('storage/materi_parenting/' . $materi->file_pdf) }}" id="buku_digital"></div>
            </div>
            <div class="card-footer bg-white border-top p-3 d-flex flex-wrap justify-content-between align-items-center" style="gap: 8px;">
                <small class="text-muted">
                    <i class="fas fa-hand-pointer mr-1 text-success"></i> Klik atau geser ujung halaman untuk membaca.
                </small>
                <a href="{{ asset('storage/materi_parenting/' . $materi->file_pdf) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success font-weight-bold px-3">
                    <i class="fas fa-download mr-1"></i> Unduh / Buka PDF
                </a>
            </div>
        </div>
    @endif
</div>
@endsection

@if($materi->tipe == 'pdf')
    @push('scripts')
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/deepakghimire/dflip-free@v1.0.28/css/dflip.min.css">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/deepakghimire/dflip-free@v1.0.28/css/themify-icons.min.css">
        <script src="https://cdn.jsdelivr.net/gh/deepakghimire/dflip-free@v1.0.28/js/dflip.min.js"></script>
        <script>
            setTimeout(function() {
                var el = document.getElementById('loading-text');
                if (el) el.style.display = 'none';
            }, 1500);
        </script>
    @endpush
@endif
