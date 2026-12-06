@extends('taud.admin.layout')

@section('title', 'Ruang Edukasi Ortu TAUD')
@section('page_title', 'Ruang Edukasi Orang Tua')
@section('page_subtitle', 'Materi parenting dan panduan muraja\'ah di rumah untuk wali santri TAUD')

@section('content')
    @if(session('success'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
            <i class="bi-check-circle-fill fs-5" style="color: #1b6e42;"></i>
            <div class="small text-dark fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <ul class="mb-0 small text-danger ps-3">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #f2f8f4; color: #1b6e42; border: 1px solid #cce3d4;">
                <i class="bi-journal-richtext fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Kelola Konten</span>
                <h4 class="fw-bold mb-0">Ruang Edukasi Orang Tua TAUD</h4>
                <p class="text-muted small mb-0">Unggah dokumen PDF atau tautan video YouTube edukasi wali santri.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-green d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahParenting">
                <i class="bi-plus-circle"></i>
                <span>Tambah Materi</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Materi Parenting TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_materi_parenting</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">Judul & Deskripsi</th>
                            <th class="py-3 px-3">Tipe</th>
                            <th class="py-3 px-3">Tautan / Berkas</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($materi as $idx => $m)
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-dark">{{ $m->judul }}</div>
                                    <div class="text-muted">{{ Str::limit($m->deskripsi, 80) ?: '-' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $m->tipe === 'pdf' ? 'badge-taud-orange' : 'badge-taud-green' }}">
                                        {{ strtoupper($m->tipe) }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    @if($m->tipe === 'pdf' && $m->file_pdf)
                                        <a href="{{ asset('storage/taud_materi_parenting/' . $m->file_pdf) }}" target="_blank" class="btn btn-sm btn-light border">
                                            <i class="bi-file-earmark-pdf text-danger me-1"></i> Buka PDF
                                        </a>
                                    @elseif($m->tipe === 'video' && $m->link_youtube)
                                        <a href="https://www.youtube.com/watch?v={{ $m->link_youtube }}" target="_blank" class="btn btn-sm btn-light border">
                                            <i class="bi-youtube text-danger me-1"></i> Tonton Video
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <form action="{{ route('taud.admin.parenting.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus materi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Hapus">
                                            <i class="bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada materi parenting TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahParenting" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.parenting.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Materi Parenting TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Materi <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Deskripsi Singkat</label>
                                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tipe Materi <span class="text-danger">*</span></label>
                                <select name="tipe" id="tipeParenting" class="form-select" required onchange="toggleTipeParenting()">
                                    <option value="pdf">Dokumen PDF</option>
                                    <option value="video">Video YouTube</option>
                                </select>
                            </div>
                            <div class="mb-0" id="groupPdf">
                                <label class="form-label small fw-bold">Unggah File PDF (Maks 20MB)</label>
                                <input type="file" name="file_pdf" class="form-control form-control-sm" accept=".pdf">
                            </div>
                            <div class="mb-0" id="groupVideo" style="display: none;">
                                <label class="form-label small fw-bold">Tautan YouTube</label>
                                <input type="url" name="link_youtube" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">Simpan Materi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function toggleTipeParenting() {
        const tipe = document.getElementById('tipeParenting').value;
        document.getElementById('groupPdf').style.display = tipe === 'pdf' ? 'block' : 'none';
        document.getElementById('groupVideo').style.display = tipe === 'video' ? 'block' : 'none';
    }
</script>
@endpush
