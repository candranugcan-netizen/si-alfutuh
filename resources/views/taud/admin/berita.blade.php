@extends('taud.admin.layout')

@section('title', 'Berita Publik TAUD')
@section('page_title', 'Berita Publik TAUD')
@section('page_subtitle', 'Kelola kabar dan pengumuman pada landing page TAUD Al Futuh')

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
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-newspaper fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Kelola Konten</span>
                <h4 class="fw-bold mb-0">Berita Publik TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Artikel berstatus Publish akan tampil di landing page TAUD.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-orange d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahBerita">
                <i class="bi-plus-circle"></i>
                <span>Tulis Berita Baru</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Berita TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_berita</code>.</p>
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
                            <th class="py-3 px-4">Gambar</th>
                            <th class="py-3 px-3">Judul & Ringkasan</th>
                            <th class="py-3 px-3">Penulis</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($berita as $b)
                            <tr>
                                <td class="py-3 px-4" width="110">
                                    @if($b->gambar)
                                        <img src="{{ asset('storage/taud_berita/' . $b->gambar) }}" class="rounded-3 border" style="width: 80px; height: 54px; object-fit: cover;" alt="Gambar">
                                    @else
                                        <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center text-muted" style="width: 80px; height: 54px;">
                                            <i class="bi-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-dark">{{ $b->judul }}</div>
                                    <div class="text-muted">{{ Str::limit(strip_tags($b->konten), 90) }}</div>
                                </td>
                                <td class="py-3 px-3 text-muted">
                                    {{ $b->penulis->name ?? 'Admin' }}<br>
                                    <small>{{ $b->created_at->translatedFormat('d M Y') }}</small>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $b->status === 'Publish' ? 'badge-taud-green' : 'badge-taud-muted' }}">
                                        {{ $b->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2"
                                            onclick="openEditBerita({{ json_encode([
                                                'id' => $b->id,
                                                'judul' => $b->judul,
                                                'konten' => $b->konten,
                                                'status' => $b->status,
                                            ]) }})" title="Edit">
                                        <i class="bi-pencil-square text-dark"></i>
                                    </button>
                                    <form action="{{ route('taud.admin.berita.destroy', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus berita ini?')">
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
                                <td colspan="5" class="text-center py-5 text-muted">Belum ada berita TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahBerita" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.berita.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tulis Berita TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Berita <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Gambar Sampul</label>
                                    <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Status Publikasi</label>
                                    <select name="status" class="form-select">
                                        <option value="Publish" selected>Publish</option>
                                        <option value="Draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">Isi Berita <span class="text-danger">*</span></label>
                                <textarea name="konten" class="form-control" rows="6" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-orange btn-sm px-4">Simpan Berita</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEditBerita" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditBerita" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Berita TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Judul Berita <span class="text-danger">*</span></label>
                                <input type="text" name="judul" id="editBeritaJudul" class="form-control" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Ganti Gambar (Opsional)</label>
                                    <input type="file" name="gambar" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Status Publikasi</label>
                                    <select name="status" id="editBeritaStatus" class="form-select">
                                        <option value="Publish">Publish</option>
                                        <option value="Draft">Draft</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">Isi Berita <span class="text-danger">*</span></label>
                                <textarea name="konten" id="editBeritaKonten" class="form-control" rows="6" required></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openEditBerita(b) {
        document.getElementById('formEditBerita').action = "{{ url('taud-admin/berita') }}/" + b.id;
        document.getElementById('editBeritaJudul').value = b.judul || '';
        document.getElementById('editBeritaKonten').value = b.konten || '';
        document.getElementById('editBeritaStatus').value = b.status || 'Publish';
        new bootstrap.Modal(document.getElementById('modalEditBerita')).show();
    }
</script>
@endpush
