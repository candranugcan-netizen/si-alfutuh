@extends('taud.admin.layout')

@section('title', $config['title'])
@section('page_title', $config['title'])
@section('page_subtitle', $config['category'] . ' • TAUD Al Futuh')

@section('content')
    <!-- Header Bar -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center shadow-sm"
                 style="width: 52px; height: 52px; background: {{ $config['accent'] === 'orange' ? '#fdf6ef' : '#f2f8f4' }}; color: {{ $config['accent'] === 'orange' ? '#d96b1f' : '#1b6e42' }}; border: 1px solid {{ $config['accent'] === 'orange' ? '#edd7c3' : '#cce3d4' }};">
                <i class="{{ $config['icon'] }} fs-4"></i>
            </div>
            <div>
                <span class="badge {{ $config['accent'] === 'orange' ? 'badge-taud-orange' : 'badge-taud-green' }} mb-1" style="font-size: 0.72rem;">
                    {{ $config['category'] }}
                </span>
                <h4 class="fw-bold mb-0">{{ $config['title'] }}</h4>
                <p class="text-muted small mb-0">{{ $config['subtitle'] }}</p>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="button" class="btn {{ $config['accent'] === 'orange' ? 'btn-taud-orange' : 'btn-taud-green' }} d-inline-flex align-items-center gap-2 shadow-sm" data-bs-toggle="modal" data-bs-target="#previewActionModal">
                <i class="bi-plus-circle"></i>
                <span>{{ $config['action_label'] }}</span>
            </button>
        </div>
    </div>

    <!-- Info Banner -->
    <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
        <i class="bi-layers-half fs-5 text-success"></i>
        <div class="small text-dark">
            Halaman <strong>{{ $config['title'] }}</strong> sudah siap secara tampilan antarmuka. Integrasi CRUD & migrasi database khusus TAUD akan dihubungkan pada tahap berikutnya.
        </div>
    </div>

    <!-- Table Card -->
    <div class="taud-card overflow-hidden">
        <div class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="input-group" style="max-width: 320px;">
                <span class="input-group-text bg-light border-end-0"><i class="bi-search text-muted"></i></span>
                <input type="text" class="form-control bg-light border-start-0 small" placeholder="Cari data {{ strtolower($config['title']) }}...">
            </div>
            <div class="d-flex gap-2">
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    <i class="bi-database me-1"></i> Data Contoh UI ({{ count($config['rows']) }} baris)
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        @foreach($config['columns'] as $col)
                            <th class="py-3 px-4">{{ $col }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody class="small">
                    @foreach($config['rows'] as $row)
                        <tr>
                            @foreach($row as $idx => $cell)
                                <td class="py-3 px-4 {{ $idx === 1 ? 'fw-semibold text-dark' : '' }}">
                                    {!! $cell !!}
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal Info Preview -->
    <div class="modal fade" id="previewActionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold">{{ $config['action_label'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-muted small">
                    Fitur simpan data untuk modul <strong>{{ $config['title'] }}</strong> akan aktif setelah skema database TAUD dibuat pada tahap pengembangan berikutnya.
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-taud-orange btn-sm px-4" data-bs-dismiss="modal">Mengerti</button>
                </div>
            </div>
        </div>
    </div>
@endsection
