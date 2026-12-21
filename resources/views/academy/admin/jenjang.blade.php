@extends('academy.admin.layout')

@section('title', 'Jenjang Kelas Academy')
@section('page_title', 'Jenjang Kelas Academy')
@section('page_subtitle', 'Kelola pengelompokan jenjang kelas sebelum menambahkan materi utama')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #eef5fa; color: #0f3b5c; border: 1px solid #cbdcf0;">
                <i class="bi-diagram-3 fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-navy mb-1" style="font-size: 0.72rem;">Kurikulum &amp; Kelas</span>
                <h4 class="fw-bold mb-0">Jenjang Kelas Academy</h4>
                <p class="text-muted small mb-0">Atur urutan tampil dan status publikasi jenjang kelas.</p>
            </div>
        </div>

        <button type="button" class="btn btn-academy" data-bs-toggle="modal" data-bs-target="#modalTambahJenjang">
            <i class="bi-plus-circle" aria-hidden="true"></i>
            <span>Tambah Jenjang Kelas</span>
        </button>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.jenjang.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 260px;" placeholder="Cari nama jenjang atau deskripsi...">
                <select name="status" class="form-select form-select-sm" style="max-width: 170px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'status']))
                    <a href="{{ route('academy.admin.jenjang.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                Total: {{ $jenjangList->count() }} Jenjang
            </span>
        </form>

        @if($jenjangList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-diagram-3 fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada Jenjang Kelas.</div>
                <div class="small">Klik tombol <strong>Tambah Jenjang Kelas</strong> untuk membuat jenjang baru.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4" width="80">Urutan</th>
                            <th class="py-3 px-3">Nama Jenjang Kelas</th>
                            <th class="py-3 px-3">Deskripsi</th>
                            <th class="py-3 px-3 text-center">Materi</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($jenjangList as $j)
                            <tr>
                                <td class="py-3 px-4 fw-bold">{{ $j->urutan }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $j->nama_jenjang }}</td>
                                <td class="py-3 px-3 text-muted">{{ Str::limit($j->deskripsi ?: '-', 80) }}</td>
                                <td class="py-3 px-3 text-center">
                                    <a href="{{ route('academy.admin.materi.index', ['academy_jenjang_id' => $j->id]) }}" class="badge badge-academy-navy text-decoration-none">
                                        {{ $j->materi_count }} Materi
                                    </a>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if($j->is_active)
                                        <span class="badge badge-academy-green">Aktif</span>
                                    @else
                                        <span class="badge badge-academy-muted">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        <button type="button" class="btn btn-light border btn-action btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditJenjang{{ $j->id }}" title="Edit" aria-label="Edit {{ $j->nama_jenjang }}">
                                            <i class="bi-pencil-square text-dark" aria-hidden="true"></i>
                                        </button>
                                        <form action="{{ route('academy.admin.jenjang.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Hapus jenjang ini beserta seluruh materi di dalamnya?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus" aria-label="Hapus {{ $j->nama_jenjang }}">
                                                <i class="bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Jenjang -->
                            <div class="modal fade" id="modalEditJenjang{{ $j->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('academy.admin.jenjang.update', $j->id) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fw-bold">Edit Jenjang Kelas</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Nama Jenjang Kelas <span class="text-danger">*</span></label>
                                                <input type="text" name="nama_jenjang" class="form-control" value="{{ $j->nama_jenjang }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-bold">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="2">{{ $j->deskripsi }}</textarea>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label small fw-bold">Urutan</label>
                                                    <input type="number" name="urutan" class="form-control" value="{{ $j->urutan }}" min="1">
                                                </div>
                                                <div class="col-6 d-flex align-items-end">
                                                    <div class="form-check form-switch mb-2">
                                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="aktifJ{{ $j->id }}" {{ $j->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label small fw-semibold" for="aktifJ{{ $j->id }}">Aktif di Publik</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top">
                                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal Tambah Jenjang -->
    <div class="modal fade" id="modalTambahJenjang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('academy.admin.jenjang.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Tambah Jenjang Kelas Academy</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nama Jenjang Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_jenjang" class="form-control" placeholder="Contoh: Kelas Dasar Pemula" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Penjelasan ringkas sasaran jenjang kelas ini..."></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small fw-bold">Urutan Tampil</label>
                            <input type="number" name="urutan" class="form-control" value="{{ $nextUrutan }}" min="1">
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="jenjangAktif" checked>
                                <label class="form-check-label small fw-semibold" for="jenjangAktif">Aktif di Publik</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Jenjang</button>
                </div>
            </form>
        </div>
    </div>
@endsection
