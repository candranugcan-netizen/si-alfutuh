@extends('academy.admin.layout')

@section('title', 'Kelas Teleconference Academy')
@section('page_title', 'Kelas Live / Teleconference')
@section('page_subtitle', 'Kelola jadwal dan tautan sesi langsung (Zoom / Google Meet)')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #fef8eb; color: #c98a1c; border: 1px solid #f3dfb3;">
                <i class="bi-camera-video fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-gold mb-1" style="font-size: 0.72rem;">Kurikulum &amp; Kelas</span>
                <h4 class="fw-bold mb-0">Kelas Live / Teleconference</h4>
                <p class="text-muted small mb-0">Atur tautan Zoom / Google Meet dan jadwal pelaksanaan sesi live.</p>
            </div>
        </div>

        <button type="button" class="btn btn-academy-gold" data-bs-toggle="modal" data-bs-target="#modalTambahTele" {{ $jenjangList->isEmpty() ? 'disabled' : '' }}>
            <i class="bi-plus-circle" aria-hidden="true"></i>
            <span>Tambah Sesi Live</span>
        </button>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.teleconference.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 250px;" placeholder="Cari judul sesi live...">
                <select name="academy_jenjang_id" class="form-select form-select-sm" style="max-width: 200px;" onchange="this.form.submit()">
                    <option value="">Semua Jenjang</option>
                    @foreach($jenjangList as $j)
                        <option value="{{ $j->id }}" {{ request('academy_jenjang_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jenjang }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-academy px-3">Filter</button>
                @if(request()->hasAny(['search', 'academy_jenjang_id']))
                    <a href="{{ route('academy.admin.teleconference.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                Total: {{ $materiList->count() }} Sesi
            </span>
        </form>

        @if($materiList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-camera-video-off fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada Kelas Teleconference.</div>
                <div class="small">Klik <strong>Tambah Sesi Live</strong> untuk membuat jadwal pertemuan Zoom / Google Meet.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Judul Sesi &amp; Jenjang</th>
                            <th class="py-3 px-3">Jadwal Live</th>
                            <th class="py-3 px-3">Tautan Meeting</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($materiList as $m)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold text-dark">{{ $m->judul }}</div>
                                    <div class="text-muted">{{ $m->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($m->jadwal_teleconference)
                                        <div class="fw-semibold text-dark">{{ $m->jadwal_teleconference->translatedFormat('d M Y, H:i') }} WIB</div>
                                        @if($m->jadwal_teleconference->isFuture())
                                            <span class="badge badge-academy-gold mt-1">Akan Datang</span>
                                        @else
                                            <span class="badge badge-academy-muted mt-1">Selesai / Lewat</span>
                                        @endif
                                    @else
                                        <span class="text-muted">Belum dijadwalkan</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($m->link_teleconference)
                                        <a href="{{ $m->link_teleconference }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-academy-outline py-1 px-2">
                                            <i class="bi-box-arrow-up-right" aria-hidden="true"></i> Buka Link
                                        </a>
                                    @else
                                        <span class="text-muted">Belum ada link</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if($m->status_publik === 'Terbuka')
                                        <span class="badge badge-academy-green">Terbuka</span>
                                    @elseif($m->status_publik === 'Terjadwal')
                                        <span class="badge badge-academy-gold">Terjadwal</span>
                                    @else
                                        <span class="badge badge-academy-muted">Draft</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        <a href="{{ route('academy.admin.materi.show', $m->id) }}" class="btn btn-academy btn-action">
                                            <i class="bi-sliders" aria-hidden="true"></i>
                                            <span>Kelola</span>
                                        </a>
                                        <form action="{{ route('academy.admin.materi.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus sesi teleconference ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus" aria-label="Hapus {{ $m->judul }}">
                                                <i class="bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Modal Tambah Teleconference -->
    <div class="modal fade" id="modalTambahTele" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('academy.admin.materi.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
                @csrf
                <input type="hidden" name="tipe_kelas" value="teleconference">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Tambah Sesi Live Teleconference</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenjang Kelas <span class="text-danger">*</span></label>
                            <select name="academy_jenjang_id" class="form-select" required>
                                @foreach($jenjangList as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama_jenjang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jadwal Sesi Live</label>
                            <input type="datetime-local" name="jadwal_teleconference" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Judul Sesi <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Kajian Parenting Live - Pekan 1" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Link Zoom / Google Meet</label>
                            <input type="url" name="link_teleconference" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Deskripsi Sesi</label>
                            <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="telePublish" checked>
                                <label class="form-check-label small fw-semibold" for="telePublish">Publikasikan di halaman Academy</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy-gold btn-sm px-4">Simpan Sesi Live</button>
                </div>
            </form>
        </div>
    </div>
@endsection
