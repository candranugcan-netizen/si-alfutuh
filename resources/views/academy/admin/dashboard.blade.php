@extends('academy.admin.layout')

@section('title', 'Dashboard Admin Academy')
@section('page_title', 'Dashboard Al Futuh Online Academy')
@section('page_subtitle', 'Alur Pengelolaan: Jenjang Kelas -> Materi Utama -> Bab -> Quiz -> Ujian Akhir -> Sertifikat PDF')

@section('content')
    <!-- Ringkasan Data Nyata -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3 h-100">
                <div class="small text-muted fw-semibold">Jenjang Kelas</div>
                <div class="fs-3 fw-bold font-heading" style="color: var(--academy-navy);">{{ $stats['jenjang'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3 h-100">
                <div class="small text-muted fw-semibold">Materi Utama</div>
                <div class="fs-3 fw-bold font-heading" style="color: var(--academy-navy);">{{ $stats['materi'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3 h-100">
                <div class="small text-muted fw-semibold">Total Bab &amp; Soal</div>
                <div class="fs-3 fw-bold font-heading" style="color: var(--academy-gold-text);">{{ $stats['bab'] }} Bab / {{ $stats['soal'] }} Soal</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3 h-100">
                <div class="small text-muted fw-semibold">Peserta Lulus</div>
                <div class="fs-3 fw-bold font-heading text-success">{{ $stats['lulus'] }}</div>
            </div>
        </div>
    </div>

    <!-- Langkah 1: Jenjang Kelas -->
    <section class="academy-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">1. Jenjang Kelas Academy</h2>
                <p class="text-muted small mb-0">Buat jenjang kelas terlebih dahulu sebelum menambahkan materi utama.</p>
            </div>
            <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahJenjang">
                <i class="bi-plus-circle" aria-hidden="true"></i>
                <span>Tambah Jenjang Kelas</span>
            </button>
        </div>

        @if($jenjangList->isEmpty())
            <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                <p class="fw-semibold text-dark mb-1">Belum ada Jenjang Kelas.</p>
                <p class="text-muted small mb-0">Klik tombol "Tambah Jenjang Kelas" di atas untuk memulai, misalnya "Kelas Dasar Pemula" atau "Kelas Parenting".</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th width="70">Urutan</th>
                            <th>Nama Jenjang Kelas</th>
                            <th>Deskripsi</th>
                            <th class="text-center">Materi</th>
                            <th class="text-center">Status</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($jenjangList as $j)
                            <tr>
                                <td class="fw-bold">{{ $j->urutan }}</td>
                                <td class="fw-bold text-dark">{{ $j->nama_jenjang }}</td>
                                <td class="text-muted">{{ Str::limit($j->deskripsi ?: '-', 70) }}</td>
                                <td class="text-center">
                                    <span class="badge" style="background-color: var(--academy-navy-soft); color: var(--academy-navy);">{{ $j->materi_count }} Materi</span>
                                </td>
                                <td class="text-center">
                                    @if($j->is_active)
                                        <span class="badge bg-success-subtle text-success">Aktif</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditJenjang{{ $j->id }}" aria-label="Edit {{ $j->nama_jenjang }}">
                                        <i class="bi-pencil" aria-hidden="true"></i>
                                    </button>
                                    <form action="{{ route('academy.admin.jenjang.destroy', $j->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus jenjang ini beserta seluruh materi di dalamnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $j->nama_jenjang }}">
                                            <i class="bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <!-- Modal Edit Jenjang -->
                            <div class="modal fade" id="modalEditJenjang{{ $j->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form action="{{ route('academy.admin.jenjang.update', $j->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header">
                                            <h3 class="h6 modal-title fw-bold">Edit Jenjang Kelas</h3>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Nama Jenjang Kelas</label>
                                                <input type="text" name="nama_jenjang" class="form-control" value="{{ $j->nama_jenjang }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Deskripsi</label>
                                                <textarea name="deskripsi" class="form-control" rows="2">{{ $j->deskripsi }}</textarea>
                                            </div>
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label small fw-semibold">Urutan</label>
                                                    <input type="number" name="urutan" class="form-control" value="{{ $j->urutan }}" min="1">
                                                </div>
                                                <div class="col-6 d-flex align-items-end">
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="aktifJ{{ $j->id }}" {{ $j->is_active ? 'checked' : '' }}>
                                                        <label class="form-check-label small fw-semibold" for="aktifJ{{ $j->id }}">Aktif di Publik</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-academy btn-sm">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- Langkah 2: Materi Utama -->
    <section class="academy-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">2. Materi Utama (Kelas Website &amp; Teleconference)</h2>
                <p class="text-muted small mb-0">Atur jadwal pembukaan publik, tipe kelas, lalu klik Kelola Bab &amp; Quiz untuk mengisi kurikulum.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <input type="search" id="searchMateri" class="form-control form-control-sm" placeholder="Cari materi atau jenjang..." style="min-width: 210px; min-height: 44px;">
                <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahMateri" {{ $jenjangList->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi-plus-circle" aria-hidden="true"></i>
                    <span>Buat Materi Utama</span>
                </button>
            </div>
        </div>

        @if($materiList->isEmpty())
            <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                <p class="fw-semibold text-dark mb-1">Belum ada Materi Utama.</p>
                <p class="text-muted small mb-0">Tambahkan Materi Utama seperti "Aqidah Islam", "Tahsin Al-Qur'an", atau "Kelas Teleconference" setelah Jenjang Kelas dibuat.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="materiTable">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th>Materi Utama &amp; Jenjang</th>
                            <th>Tipe Kelas</th>
                            <th>Jadwal Terbuka Publik</th>
                            <th class="text-center">Isi Kurikulum</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($materiList as $m)
                            <tr class="materi-row" data-search="{{ strtolower($m->judul . ' ' . ($m->jenjang->nama_jenjang ?? '') . ' ' . $m->tipe_kelas) }}">
                                <td>
                                    <div class="fw-bold text-dark">{{ $m->judul }}</div>
                                    <div class="text-muted">{{ $m->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($m->tipe_kelas === 'teleconference')
                                        <span class="badge" style="background-color: var(--academy-gold-soft); color: var(--academy-gold-text);">
                                            <i class="bi-camera-video me-1" aria-hidden="true"></i> Teleconference
                                        </span>
                                        @if($m->jadwal_teleconference)
                                            <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                                Live: {{ $m->jadwal_teleconference->translatedFormat('d M Y, H:i') }}
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge" style="background-color: var(--academy-navy-soft); color: var(--academy-navy);">
                                            <i class="bi-laptop me-1" aria-hidden="true"></i> Kelas Website
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    @if($m->status_publik === 'Terbuka')
                                        <span class="badge bg-success-subtle text-success">Terbuka Publik</span>
                                    @elseif($m->status_publik === 'Terjadwal')
                                        <span class="badge bg-warning-subtle text-warning-emphasis">Terjadwal</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                    @endif
                                    <div class="text-muted mt-1" style="font-size: 0.75rem;">
                                        {{ $m->jadwal_buka_at ? $m->jadwal_buka_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Langsung terbuka saat aktif' }}
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $m->bab_count }} Bab</span>
                                    <span class="badge bg-light text-dark border">{{ $m->soal_count }} Soal</span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('academy.admin.materi.show', $m->id) }}" class="btn btn-sm btn-academy">
                                        <i class="bi-layers" aria-hidden="true"></i>
                                        <span>Kelola Bab &amp; Quiz</span>
                                    </a>
                                    <form action="{{ route('academy.admin.materi.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus materi utama ini beserta semua bab dan soal?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $m->judul }}">
                                            <i class="bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div id="materiEmptySearch" class="text-center py-4 d-none" role="status">
                <p class="fw-semibold mb-1">Materi tidak ditemukan.</p>
                <button type="button" class="btn btn-sm btn-academy-outline" id="btnResetMateriSearch">Reset Pencarian</button>
            </div>
        @endif
    </section>

    <!-- Progres & Sertifikat Peserta Terbaru -->
    <section class="academy-card p-4">
        <h2 class="h5 fw-bold mb-1">Progres &amp; Kelulusan Peserta Terbaru</h2>
        <p class="text-muted small mb-3">Peserta yang mengerjakan materi, ujian akhir, dan memperoleh sertifikat PDF.</p>

        @if($progressTerbaru->isEmpty())
            <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                <p class="fw-semibold text-dark mb-1">Belum ada aktivitas peserta.</p>
                <p class="text-muted small mb-0">Data progres belajar dan nomor sertifikat peserta akan tampil otomatis di sini setelah materi diakses.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th>Nama Peserta</th>
                            <th>Materi</th>
                            <th class="text-center">Skor Ujian Akhir</th>
                            <th class="text-center">Status</th>
                            <th>Nomor Sertifikat</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($progressTerbaru as $p)
                            <tr>
                                <td class="fw-semibold text-dark">{{ $p->nama_peserta }}</td>
                                <td>{{ $p->materi->judul ?? '-' }}</td>
                                <td class="text-center">{{ $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-' }}</td>
                                <td class="text-center">
                                    @if($p->lulus_ujian)
                                        <span class="badge bg-success-subtle text-success">Lulus</span>
                                    @else
                                        <span class="badge bg-light text-dark border">Belajar</span>
                                    @endif
                                </td>
                                <td><code>{{ $p->nomor_sertifikat ?? '-' }}</code></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <!-- Modal Tambah Jenjang -->
    <div class="modal fade" id="modalTambahJenjang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('academy.admin.jenjang.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="h6 modal-title fw-bold">Tambah Jenjang Kelas Academy</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="jenjangNama" class="form-label small fw-semibold">Nama Jenjang Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_jenjang" id="jenjangNama" class="form-control" placeholder="Contoh: Kelas Dasar Pemula" required>
                    </div>
                    <div class="mb-3">
                        <label for="jenjangDesk" class="form-label small fw-semibold">Deskripsi Singkat</label>
                        <textarea name="deskripsi" id="jenjangDesk" class="form-control" rows="2" placeholder="Penjelasan ringkas sasaran jenjang kelas ini..."></textarea>
                    </div>
                    <div class="row g-2">
                        <div class="col-6">
                            <label for="jenjangUrut" class="form-label small fw-semibold">Urutan Tampil</label>
                            <input type="number" name="urutan" id="jenjangUrut" class="form-control" value="{{ ($jenjangList->max('urutan') ?? 0) + 1 }}" min="1">
                        </div>
                        <div class="col-6 d-flex align-items-end">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="jenjangAktif" checked>
                                <label class="form-check-label small fw-semibold" for="jenjangAktif">Aktif di Publik</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan Jenjang</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Materi Utama -->
    <div class="modal fade" id="modalTambahMateri" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('academy.admin.materi.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="h6 modal-title fw-bold">Buat Materi Utama Baru</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="materiJenjang" class="form-label small fw-semibold">Jenjang Kelas <span class="text-danger">*</span></label>
                            <select name="academy_jenjang_id" id="materiJenjang" class="form-select" required>
                                @foreach($jenjangList as $j)
                                    <option value="{{ $j->id }}">{{ $j->nama_jenjang }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label for="materiTipe" class="form-label small fw-semibold">Tipe Kelas <span class="text-danger">*</span></label>
                            <select name="tipe_kelas" id="materiTipe" class="form-select" required>
                                <option value="website">Kelas Online via Website (Bab, Video, PDF, Quiz, Sertifikat)</option>
                                <option value="teleconference">Kelas Online Teleconference (Live Zoom / Meet)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label for="materiJudul" class="form-label small fw-semibold">Judul Materi Utama <span class="text-danger">*</span></label>
                            <input type="text" name="judul" id="materiJudul" class="form-control" placeholder="Contoh: Aqidah Islam Dasar" required>
                        </div>
                        <div class="col-12">
                            <label for="materiDesk" class="form-label small fw-semibold">Deskripsi Materi</label>
                            <textarea name="deskripsi" id="materiDesk" class="form-control" rows="2" placeholder="Ringkasan capaian pembelajaran materi ini..."></textarea>
                        </div>

                        <div class="col-md-7 tele-field d-none">
                            <label for="materiLinkTele" class="form-label small fw-semibold">Link Teleconference (Zoom / Google Meet)</label>
                            <input type="url" name="link_teleconference" id="materiLinkTele" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <div class="col-md-5 tele-field d-none">
                            <label for="materiJadwalTele" class="form-label small fw-semibold">Jadwal Sesi Live</label>
                            <input type="datetime-local" name="jadwal_teleconference" id="materiJadwalTele" class="form-control">
                        </div>

                        <div class="col-md-6">
                            <label for="materiJadwalBuka" class="form-label small fw-semibold">Jadwal Terbuka untuk Publik (Opsional)</label>
                            <input type="datetime-local" name="jadwal_buka_at" id="materiJadwalBuka" class="form-control">
                            <div class="form-text">Kosongkan jika langsung terbuka untuk publik saat dipublikasikan.</div>
                        </div>
                        <div class="col-md-3">
                            <label for="materiPassing" class="form-label small fw-semibold">Nilai Lulus Ujian</label>
                            <input type="number" name="passing_grade" id="materiPassing" class="form-control" value="70" min="1" max="100">
                        </div>
                        <div class="col-md-3 d-flex align-items-center">
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="materiPublish" checked>
                                <label class="form-check-label small fw-semibold" for="materiPublish">Publikasikan</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan &amp; Lanjut Tambah Bab</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tipeSelect = document.getElementById('materiTipe');
        var teleFields = document.querySelectorAll('.tele-field');

        function toggleTeleFields() {
            if (!tipeSelect) return;
            var isTele = tipeSelect.value === 'teleconference';
            teleFields.forEach(function (el) {
                el.classList.toggle('d-none', !isTele);
            });
        }
        if (tipeSelect) {
            tipeSelect.addEventListener('change', toggleTeleFields);
            toggleTeleFields();
        }

        var searchInput = document.getElementById('searchMateri');
        var rows = document.querySelectorAll('.materi-row');
        var tableEl = document.getElementById('materiTable');
        var emptyBox = document.getElementById('materiEmptySearch');
        var resetBtn = document.getElementById('btnResetMateriSearch');

        function filterMateri() {
            if (!searchInput) return;
            var q = (searchInput.value || '').trim().toLowerCase();
            var visible = 0;
            rows.forEach(function (row) {
                var hay = row.getAttribute('data-search') || '';
                var match = !q || hay.indexOf(q) !== -1;
                row.classList.toggle('d-none', !match);
                if (match) visible++;
            });
            if (tableEl && emptyBox) {
                tableEl.classList.toggle('d-none', visible === 0);
                emptyBox.classList.toggle('d-none', visible > 0);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filterMateri);
        }
        if (resetBtn && searchInput) {
            resetBtn.addEventListener('click', function () {
                searchInput.value = '';
                filterMateri();
                searchInput.focus();
            });
        }
    });
</script>
@endpush
