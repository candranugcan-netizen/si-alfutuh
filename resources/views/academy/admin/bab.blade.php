@extends('academy.admin.layout')

@section('title', 'Bab Pelajaran')
@section('page_title', 'Bab Pelajaran')
@section('page_subtitle', 'Kelola bab video, ringkasan teks, dan modul PDF khusus materi tipe Kelas Website')

@section('content')
    <div class="academy-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('academy.admin.bab.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-7 col-lg-6">
                <label for="pilihMateriBab" class="form-label small fw-bold mb-1">Pilih Materi Utama (Khusus Kelas Website)</label>
                <select id="pilihMateriBab" name="materi_id" class="form-select" onchange="this.form.submit()">
                    @forelse($materiList as $m)
                        <option value="{{ $m->id }}" {{ ($selectedMateri && $selectedMateri->id === $m->id) ? 'selected' : '' }}>
                            {{ $m->judul }} ({{ $m->jenjang->nama_jenjang ?? '-' }}) — {{ $m->bab_count }} Bab
                        </option>
                    @empty
                        <option value="">Belum ada materi tipe Kelas Website</option>
                    @endforelse
                </select>
            </div>
            <div class="col-12 col-md-5 col-lg-6 d-flex flex-wrap gap-2 justify-content-md-end">
                @if($selectedMateri)
                    <a href="{{ route('academy.admin.evaluasi.index', ['materi_id' => $selectedMateri->id]) }}" class="btn btn-academy-outline btn-sm">
                        <i class="bi-patch-question" aria-hidden="true"></i>
                        <span>Quiz &amp; Evaluasi</span>
                    </a>
                    <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBab">
                        <i class="bi-plus-circle" aria-hidden="true"></i>
                        <span>Tambah Bab</span>
                    </button>
                @endif
            </div>
        </form>
        <div class="small text-muted mt-2">
            Catatan: Materi tipe <strong>Teleconference</strong> dan <strong>Hanya Quiz</strong> tidak menggunakan Bab Pelajaran.
        </div>
    </div>

    @if(!$selectedMateri)
        <div class="academy-card p-5 text-center text-muted">
            <i class="bi-book fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
            <div class="fw-semibold text-dark mb-1">Belum ada Materi Kelas Website.</div>
            <p class="small mb-3">Buat materi utama dengan tipe Kelas Website terlebih dahulu untuk menambahkan Bab Pelajaran.</p>
            <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-academy btn-sm">Buka Materi Utama</a>
        </div>
    @else
        <div class="academy-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="h5 fw-bold mb-0">{{ $selectedMateri->judul }}</h2>
                    <div class="small text-muted">{{ $selectedMateri->jenjang->nama_jenjang ?? '-' }} &bull; Total {{ $selectedMateri->bab->count() }} Bab</div>
                </div>
                <a href="{{ route('academy.admin.materi.show', $selectedMateri->id) }}" class="btn btn-sm btn-light border">
                    <i class="bi-sliders me-1" aria-hidden="true"></i> Pengaturan Materi
                </a>
            </div>

            @if($selectedMateri->bab->isEmpty())
                <div class="p-5 text-center text-muted">
                    <p class="fw-semibold text-dark mb-1">Belum ada Bab Pelajaran pada materi ini.</p>
                    <p class="small mb-0">Klik tombol <strong>Tambah Bab</strong> di atas untuk mulai mengisi video, teks, dan modul PDF.</p>
                </div>
            @else
                <div class="list-group list-group-flush">
                    @foreach($selectedMateri->bab as $bab)
                        <div class="list-group-item p-3 p-md-4">
                            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                                <div>
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                        <span class="badge" style="background-color: var(--academy-navy); color: #fff;">Bab {{ $bab->urutan }}</span>
                                        <h3 class="h6 fw-bold mb-0">{{ $bab->judul }}</h3>
                                        @if(!$bab->is_published)
                                            <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                        @elseif($bab->jadwal_buka_at && $bab->jadwal_buka_at->isFuture())
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Buka: {{ $bab->jadwal_buka_at->translatedFormat('d M Y, H:i') }}</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success">Terbuka</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted d-flex flex-wrap gap-3 mt-1">
                                        <span><i class="bi-youtube text-danger me-1" aria-hidden="true"></i>{{ $bab->video_youtube_url ? 'Video tersedia' : 'Tanpa video' }}</span>
                                        <span>
                                            <i class="bi-file-earmark-pdf text-danger me-1" aria-hidden="true"></i>
                                            @if($bab->file_pdf)
                                                <a href="{{ $bab->pdf_url }}" target="_blank" rel="noopener noreferrer">Lihat PDF</a>
                                            @else
                                                Tanpa PDF
                                            @endif
                                        </span>
                                        <span><i class="bi-patch-question me-1" aria-hidden="true"></i>{{ $bab->soalQuiz->count() }} Soal Quiz</span>
                                    </div>
                                </div>
                                <div class="action-group">
                                    <button type="button" class="btn btn-light border btn-action" data-bs-toggle="modal" data-bs-target="#modalEditBab{{ $bab->id }}" title="Edit Bab">
                                        <i class="bi-pencil-square text-dark" aria-hidden="true"></i>
                                        <span>Edit</span>
                                    </button>
                                    <form action="{{ route('academy.admin.bab.destroy', $bab->id) }}" method="POST" onsubmit="return confirm('Hapus bab ini beserta soal quiz di dalamnya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus Bab" aria-label="Hapus Bab {{ $bab->urutan }}">
                                            <i class="bi-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Edit Bab -->
                        <div class="modal fade" id="modalEditBab{{ $bab->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <form action="{{ route('academy.admin.bab.update', $bab->id) }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 rounded-4">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header border-bottom">
                                        <h5 class="modal-title fw-bold">Edit Bab {{ $bab->urutan }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-9">
                                                <label class="form-label small fw-bold">Judul Bab <span class="text-danger">*</span></label>
                                                <input type="text" name="judul" class="form-control" value="{{ $bab->judul }}" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label small fw-bold">Urutan</label>
                                                <input type="number" name="urutan" class="form-control" value="{{ $bab->urutan }}" min="1">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Link Video YouTube (Opsional)</label>
                                                <input type="url" name="video_youtube_url" class="form-control" value="{{ $bab->video_youtube_url }}">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label small fw-bold">Ringkasan / Teks Materi</label>
                                                <textarea name="deskripsi" class="form-control" rows="4">{{ $bab->deskripsi }}</textarea>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Ganti File PDF (Maks. 10 MB)</label>
                                                <input type="file" name="file_pdf" class="form-control" accept="application/pdf">
                                                @if($bab->file_pdf)
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input" type="checkbox" name="hapus_pdf" value="1" id="hapusPdf{{ $bab->id }}">
                                                        <label class="form-check-label small text-danger" for="hapusPdf{{ $bab->id }}">Hapus PDF saat ini</label>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label small fw-bold">Jadwal Terbuka (Opsional)</label>
                                                <input type="datetime-local" name="jadwal_buka_at" class="form-control" value="{{ $bab->jadwal_buka_at ? $bab->jadwal_buka_at->format('Y-m-d\TH:i') : '' }}">
                                                <div class="form-check form-switch mt-2">
                                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubBab{{ $bab->id }}" {{ $bab->is_published ? 'checked' : '' }}>
                                                    <label class="form-check-label small fw-semibold" for="pubBab{{ $bab->id }}">Publikasikan Bab</label>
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
                </div>
            @endif
        </div>

        <!-- Modal Tambah Bab -->
        <div class="modal fade" id="modalTambahBab" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form action="{{ route('academy.admin.bab.store', $selectedMateri->id) }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 rounded-4">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Tambah Bab Pelajaran</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-9">
                                <label class="form-label small fw-bold">Judul Bab <span class="text-danger">*</span></label>
                                <input type="text" name="judul" class="form-control" placeholder="Contoh: Pengenalan Materi" required>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label small fw-bold">Urutan</label>
                                <input type="number" name="urutan" class="form-control" value="{{ $selectedMateri->bab->count() + 1 }}" min="1">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Link Video YouTube (Opsional)</label>
                                <input type="url" name="video_youtube_url" class="form-control" placeholder="https://www.youtube.com/watch?v=...">
                            </div>
                            <div class="col-12">
                                <label class="form-label small fw-bold">Ringkasan / Teks Materi</label>
                                <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan penjelasan materi bab ini..."></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Modul PDF (Opsional, maks. 10 MB)</label>
                                <input type="file" name="file_pdf" class="form-control" accept="application/pdf">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Jadwal Terbuka (Opsional)</label>
                                <input type="datetime-local" name="jadwal_buka_at" class="form-control">
                                <div class="form-check form-switch mt-2">
                                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pubBabBaru" checked>
                                    <label class="form-check-label small fw-semibold" for="pubBabBaru">Publikasikan Bab</label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Bab</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection
