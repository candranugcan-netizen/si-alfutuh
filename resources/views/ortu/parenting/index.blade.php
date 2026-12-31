@extends('layouts.app')

@section('title', 'Ruang Edukasi Orang Tua')

@section('content')
<div class="container-fluid pb-4">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">Ruang Edukasi Orang Tua</h1>
            <p class="text-muted small mb-0">Kumpulan panduan PDF dan video parenting dari sekolah untuk mendukung tumbuh kembang ananda.</p>
        </div>
        <a href="{{ route('wali.dashboard') }}" class="btn btn-sm btn-outline-success font-weight-bold mt-2 mt-sm-0">
            <i class="fas fa-arrow-left mr-1"></i> Kembali ke Portal
        </a>
    </div>

    @if($materi->isNotEmpty())
        <div class="mb-3 d-flex flex-wrap align-items-center" style="gap: 6px;">
            <button type="button" class="btn btn-sm btn-success font-weight-bold btn-filter-parenting" data-filter="all">Semua ({{ $materi->count() }})</button>
            <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold btn-filter-parenting" data-filter="pdf">Dokumen PDF</button>
            <button type="button" class="btn btn-sm btn-outline-secondary font-weight-bold btn-filter-parenting" data-filter="video">Video</button>
        </div>
    @endif

    <div class="row" id="parentingGrid">
        @forelse($materi as $item)
            <div class="col-md-6 col-lg-4 mb-4 parenting-item" data-tipe="{{ $item->tipe }}">
                <div class="card h-100 shadow-sm border-0" style="border-radius: 14px; border: 1px solid #e2e8f0 !important;">
                    <div class="card-body d-flex flex-column p-4">
                        <div class="mb-3">
                            @if($item->tipe == 'pdf')
                                <span class="badge badge-danger px-2 py-1">
                                    <i class="fas fa-file-pdf mr-1"></i> Dokumen PDF
                                </span>
                            @else
                                <span class="badge badge-primary px-2 py-1">
                                    <i class="fab fa-youtube mr-1"></i> Video YouTube
                                </span>
                            @endif
                        </div>
                        <h5 class="font-weight-bold text-gray-900 mb-2">{{ $item->judul }}</h5>
                        <p class="text-muted small flex-grow-1 mb-3">
                            {{ $item->deskripsi ? Str::limit($item->deskripsi, 110) : 'Klik tombol di bawah untuk membuka materi edukasi ini.' }}
                        </p>
                        <a href="{{ route('ortu.parenting.show', $item->id) }}" class="btn btn-success btn-sm btn-block font-weight-bold py-2" style="border-radius: 8px;">
                            <i class="fas {{ $item->tipe == 'pdf' ? 'fa-book-open' : 'fa-play-circle' }} mr-1"></i>
                            {{ $item->tipe == 'pdf' ? 'Baca Dokumen' : 'Tonton Video' }}
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card shadow-sm border-0 p-5 text-center" style="border-radius: 14px;">
                    <i class="fas fa-book-open fa-3x text-gray-300 mb-3"></i>
                    <h6 class="font-weight-bold text-gray-800 mb-1">Belum Ada Materi Edukasi</h6>
                    <p class="text-muted small mb-0">Materi parenting dari sekolah akan tampil di sini setelah dipublikasikan.</p>
                </div>
            </div>
        @endforelse
    </div>

    <div id="parentingEmptyFilter" class="card shadow-sm border-0 p-4 text-center d-none" style="border-radius: 14px;">
        <p class="font-weight-bold text-gray-800 mb-1">Tidak ada materi pada kategori ini.</p>
        <div>
            <button type="button" class="btn btn-sm btn-outline-success" id="btnResetParentingFilter">Tampilkan Semua</button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btns = document.querySelectorAll('.btn-filter-parenting');
        var items = document.querySelectorAll('.parenting-item');
        var emptyBox = document.getElementById('parentingEmptyFilter');
        var resetBtn = document.getElementById('btnResetParentingFilter');

        function applyFilter(tipe) {
            var visible = 0;
            btns.forEach(function (b) {
                var active = b.getAttribute('data-filter') === tipe;
                b.classList.toggle('btn-success', active);
                b.classList.toggle('btn-outline-secondary', !active);
            });
            items.forEach(function (it) {
                var match = (tipe === 'all' || it.getAttribute('data-tipe') === tipe);
                it.classList.toggle('d-none', !match);
                if (match) visible++;
            });
            if (emptyBox) {
                emptyBox.classList.toggle('d-none', visible > 0);
            }
        }

        btns.forEach(function (b) {
            b.addEventListener('click', function () {
                applyFilter(this.getAttribute('data-filter'));
            });
        });
        if (resetBtn) {
            resetBtn.addEventListener('click', function () { applyFilter('all'); });
        }
    });
</script>
@endpush
