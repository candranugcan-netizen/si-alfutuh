@extends('academy.admin.layout')

@section('title', 'Kelola Materi: ' . $materi->judul)
@section('page_title', $materi->judul)
@section('page_subtitle', ($materi->jenjang->nama_jenjang ?? 'Jenjang') . ' | Alur: Bab -> Quiz -> Ujian Akhir -> Sertifikat PDF')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-academy-outline btn-sm">
            <i class="bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Daftar Materi</span>
        </a>
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('academy.belajar', $materi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy btn-sm">
                <i class="bi-play-circle" aria-hidden="true"></i>
                <span>Pratinjau Halaman Belajar</span>
            </a>
        </div>
    </div>

    <!-- Pengaturan Materi Utama & Jadwal Buka Publik -->
    <section class="academy-card p-4 mb-4">
        <h2 class="h5 fw-bold mb-3">Pengaturan Materi Utama &amp; Jadwal Publikasi</h2>
        <form action="{{ route('academy.admin.materi.update', $materi->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jenjang Kelas</label>
                    <select name="academy_jenjang_id" class="form-select" required>
                        @foreach($jenjangList as $j)
                            <option value="{{ $j->id }}" {{ $materi->academy_jenjang_id == $j->id ? 'selected' : '' }}>{{ $j->nama_jenjang }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Judul Materi Utama</label>
                    <input type="text" name="judul" class="form-control" value="{{ $materi->judul }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Tipe Kelas</label>
                    <select name="tipe_kelas" id="editMateriTipe" class="form-select" required>
                        <option value="website" {{ $materi->tipe_kelas === 'website' ? 'selected' : '' }}>Kelas Online Website</option>
                        <option value="teleconference" {{ $materi->tipe_kelas === 'teleconference' ? 'selected' : '' }}>Kelas Online Teleconference</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ $materi->deskripsi }}</textarea>
                </div>
                <div class="col-md-6 edit-tele-field {{ $materi->tipe_kelas === 'teleconference' ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Link Teleconference (Zoom / Meet)</label>
                    <input type="url" name="link_teleconference" class="form-control" value="{{ $materi->link_teleconference }}">
                </div>
                <div class="col-md-6 edit-tele-field {{ $materi->tipe_kelas === 'teleconference' ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Jadwal Sesi Live Teleconference</label>
                    <input type="datetime-local" name="jadwal_teleconference" class="form-control" value="{{ $materi->jadwal_teleconference ? $materi->jadwal_teleconference->format('Y-m-d\TH:i') : '' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jadwal Terbuka Publik</label>
                    <input type="datetime-local" name="jadwal_buka_at" class="form-control" value="{{ $materi->jadwal_buka_at ? $materi->jadwal_buka_at->format('Y-m-d\TH:i') : '' }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Nilai Lulus Ujian (0-100)</label>
                    <input type="number" name="passing_grade" class="form-control" value="{{ $materi->passing_grade }}" min="1" max="100">
                </div>
                <div class="col-md-2">
                    <label class="form-label small fw-semibold">Urutan</label>
                    <input type="number" name="urutan" class="form-control" value="{{ $materi->urutan }}" min="1">
                </div>
                <div class="col-md-3 d-flex align-items-end justify-content-between">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="editPublish" {{ $materi->is_published ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editPublish">Publikasikan</label>
                    </div>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan</button>
                </div>
            </div>
        </form>
    </section>

    <!-- Langkah 3: Bab-Bab Materi (Video YouTube, Teks Deskripsi, PDF) -->
    <section class="academy-card p-4 mb-4" id="section-bab">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">3. Bab-Bab Materi Utama</h2>
                <p class="text-muted small mb-0">Setiap bab dapat berisi video YouTube, teks deskripsi pelajaran, dan file PDF materi.</p>
            </div>
            <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahBab">
                <i class="bi-plus-circle" aria-hidden="true"></i>
                <span>Tambah Bab Pelajaran</span>
            </button>
        </div>

        @if($materi->bab->isEmpty())
            <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                <p class="fw-semibold text-dark mb-1">Belum ada Bab Pelajaran.</p>
                <p class="text-muted small mb-0">Tambahkan Bab 1, Bab 2, dan seterusnya dengan video YouTube, deskripsi teks, atau file PDF.</p>
            </div>
        @else
            <div class="list-group list-group-flush">
                @foreach($materi->bab as $bab)
                    <div class="list-group-item px-0 py-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="badge" style="background-color: var(--academy-navy); color: #ffffff;">Bab {{ $bab->urutan }}</span>
                                    <h3 class="h6 fw-bold mb-0">{{ $bab->judul }}</h3>
                                    @if(!$bab->is_published)
                                        <span class="badge bg-secondary-subtle text-secondary">Draft</span>
                                    @elseif($bab->jadwal_buka_at && $bab->jadwal_buka_at->isFuture())
                                        <span class="badge bg-warning-subtle text-warning-emphasis">Buka: {{ $bab->jadwal_buka_at->translatedFormat('d M Y H:i') }}</span>
                                    @endif
                                </div>
                                <div class="small text-muted d-flex flex-wrap gap-3 mt-1">
                                    <span><i class="bi-youtube text-danger me-1" aria-hidden="true"></i> {{ $bab->video_youtube_url ? 'Video YouTube tersedia' : 'Tanpa video' }}</span>
                                    <span><i class="bi-file-earmark-pdf text-danger me-1" aria-hidden="true"></i>
                                        @if($bab->file_pdf)
                                            <a href="{{ $bab->pdf_url }}" target="_blank" rel="noopener noreferrer">Lihat PDF</a>
                                        @else
                                            Tanpa PDF
                                        @endif
                                    </span>
                                    <span><i class="bi-patch-question text-primary me-1" aria-hidden="true"></i> {{ $bab->soalQuiz->count() }} Soal Quiz</span>
                                </div>
                            </div>

                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#modalEditBab{{ $bab->id }}">
                                    <i class="bi-pencil me-1" aria-hidden="true"></i> Edit Bab
                                </button>
                                <form action="{{ route('academy.admin.bab.destroy', $bab->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus bab ini beserta soal quiz-nya?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" aria-label="Hapus {{ $bab->judul }}">
                                        <i class="bi-trash" aria-hidden="true"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Edit Bab -->
                    <div class="modal fade" id="modalEditBab{{ $bab->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-centered">
                            <form action="{{ route('academy.admin.bab.update', $bab->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                                @csrf
                                @method('PUT')
                                <div class="modal-header">
                                    <h3 class="h6 modal-title fw-bold">Edit Bab {{ $bab->urutan }}</h3>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row g-3">
                                        <div class="col-md-9">
                                            <label class="form-label small fw-semibold">Judul Bab</label>
                                            <input type="text" name="judul" class="form-control" value="{{ $bab->judul }}" required>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label small fw-semibold">Urutan</label>
                                            <input type="number" name="urutan" class="form-control" value="{{ $bab->urutan }}" min="1">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Link Video YouTube (Opsional)</label>
                                            <input type="text" name="video_youtube_url" class="form-control" value="{{ $bab->video_youtube_url }}" placeholder="https://www.youtube.com/watch?v=...">
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label small fw-semibold">Teks Deskripsi / Ringkasan Materi</label>
                                            <textarea name="deskripsi" class="form-control" rows="4">{{ $bab->deskripsi }}</textarea>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Ganti File PDF Materi (Opsional, Maks 10MB)</label>
                                            <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                                            @if($bab->file_pdf)
                                                <div class="form-check mt-1">
                                                    <input class="form-check-input" type="checkbox" name="hapus_pdf" value="1" id="hapusPdf{{ $bab->id }}">
                                                    <label class="form-check-label small text-danger" for="hapusPdf{{ $bab->id }}">Hapus file PDF saat ini</label>
                                                </div>
                                            @endif
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label small fw-semibold">Jadwal Buka Bab (Opsional)</label>
                                            <input type="datetime-local" name="jadwal_buka_at" class="form-control" value="{{ $bab->jadwal_buka_at ? $bab->jadwal_buka_at->format('Y-m-d\TH:i') : '' }}">
                                        </div>
                                        <div class="col-12">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="babPub{{ $bab->id }}" {{ $bab->is_published ? 'checked' : '' }}>
                                                <label class="form-check-label small fw-semibold" for="babPub{{ $bab->id }}">Publikasikan Bab ini</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-academy btn-sm">Simpan Perubahan Bab</button>
                                </div>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    <!-- Langkah 4 & 5: Quiz per Bab & Ujian Akhir (4/5 Pilihan + Import Excel) -->
    <section class="academy-card p-4 mb-4" id="section-soal">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-1">4 &amp; 5. Bank Soal Quiz Bab &amp; Ujian Akhir</h2>
                <p class="text-muted small mb-0">Mendukung 4 pilihan (A-D) atau 5 pilihan (A-E opsional), input manual maupun import Excel.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('academy.admin.soal.template') }}" class="btn btn-academy-outline btn-sm">
                    <i class="bi-file-earmark-excel" aria-hidden="true"></i>
                    <span>Download Template Excel</span>
                </a>
                <button type="button" class="btn btn-academy-outline btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportSoal">
                    <i class="bi-upload" aria-hidden="true"></i>
                    <span>Import Soal Excel</span>
                </button>
                <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
                    <i class="bi-plus-circle" aria-hidden="true"></i>
                    <span>Tambah Soal Manual</span>
                </button>
            </div>
        </div>

        <!-- Tab Daftar Soal: Quiz vs Ujian Akhir -->
        <ul class="nav nav-tabs mb-3" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tabQuizBab" type="button" role="tab">
                    Quiz per Bab ({{ $materi->bab->sum(fn($b) => $b->soalQuiz->count()) }} Soal)
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tabUjianAkhir" type="button" role="tab">
                    Ujian Akhir Setelah Bab Terakhir ({{ $materi->soalUjianAkhir->count() }} Soal)
                </button>
            </li>
        </ul>

        <div class="tab-content">
            <!-- Tab Quiz per Bab -->
            <div class="tab-pane fade show active" id="tabQuizBab" role="tabpanel">
                @php $totalQuiz = $materi->bab->sum(fn($b) => $b->soalQuiz->count()); @endphp
                @if($totalQuiz === 0)
                    <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                        <p class="fw-semibold text-dark mb-1">Belum ada soal Quiz untuk bab-bab materi ini.</p>
                        <p class="text-muted small mb-0">Gunakan tombol "Tambah Soal Manual" atau "Import Soal Excel" dan pilih target Quiz Bab.</p>
                    </div>
                @else
                    @foreach($materi->bab as $bab)
                        @if($bab->soalQuiz->isNotEmpty())
                            <h3 class="h6 fw-bold mt-3 mb-2" style="color: var(--academy-navy);">Quiz Bab {{ $bab->urutan }}: {{ $bab->judul }}</h3>
                            <div class="table-responsive mb-3">
                                <table class="table table-sm table-bordered align-middle mb-0 small">
                                    <thead class="table-light">
                                        <tr>
                                            <th width="45">No</th>
                                            <th>Pertanyaan &amp; Pilihan</th>
                                            <th width="80" class="text-center">Kunci</th>
                                            <th width="105" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bab->soalQuiz as $idx => $s)
                                            <tr>
                                                <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                                                <td>
                                                    <div class="fw-semibold text-dark mb-1">{{ $s->pertanyaan }}</div>
                                                    <div class="text-muted">
                                                        A. {{ $s->opsi_a }} | B. {{ $s->opsi_b }} | C. {{ $s->opsi_c }} | D. {{ $s->opsi_d }}
                                                        @if($s->opsi_e) | E. {{ $s->opsi_e }} @endif
                                                    </div>
                                                </td>
                                                <td class="text-center"><span class="badge bg-success">{{ $s->jawaban_benar }}</span></td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditSoal({{ json_encode($s) }})' aria-label="Edit soal"><i class="bi-pencil" aria-hidden="true"></i></button>
                                                    <form action="{{ route('academy.admin.soal.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" aria-label="Hapus soal"><i class="bi-trash" aria-hidden="true"></i></button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    @endforeach
                @endif
            </div>

            <!-- Tab Ujian Akhir -->
            <div class="tab-pane fade" id="tabUjianAkhir" role="tabpanel">
                @if($materi->soalUjianAkhir->isEmpty())
                    <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                        <p class="fw-semibold text-dark mb-1">Belum ada soal Ujian Akhir.</p>
                        <p class="text-muted small mb-0">Tambahkan soal Ujian Akhir (manual atau Import Excel) yang dikerjakan peserta setelah bab terakhir untuk mendapatkan Sertifikat PDF.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered align-middle mb-0 small">
                            <thead class="table-light">
                                <tr>
                                    <th width="45">No</th>
                                    <th>Pertanyaan &amp; Pilihan</th>
                                    <th width="80" class="text-center">Kunci</th>
                                    <th width="105" class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($materi->soalUjianAkhir as $idx => $s)
                                    <tr>
                                        <td class="text-center fw-bold">{{ $idx + 1 }}</td>
                                        <td>
                                            <div class="fw-semibold text-dark mb-1">{{ $s->pertanyaan }}</div>
                                            <div class="text-muted">
                                                A. {{ $s->opsi_a }} | B. {{ $s->opsi_b }} | C. {{ $s->opsi_c }} | D. {{ $s->opsi_d }}
                                                @if($s->opsi_e) | E. {{ $s->opsi_e }} @endif
                                            </div>
                                        </td>
                                        <td class="text-center"><span class="badge bg-success">{{ $s->jawaban_benar }}</span></td>
                                        <td class="text-center">
                                            <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" onclick='openEditSoal({{ json_encode($s) }})' aria-label="Edit soal"><i class="bi-pencil" aria-hidden="true"></i></button>
                                            <form action="{{ route('academy.admin.soal.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus soal ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" aria-label="Hapus soal"><i class="bi-trash" aria-hidden="true"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- Modal Tambah Bab -->
    <div class="modal fade" id="modalTambahBab" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('academy.admin.bab.store', $materi->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="h6 modal-title fw-bold">Tambah Bab Pelajaran Baru</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label small fw-semibold">Judul Bab <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Bab 1 - Mengenal Rukun Iman" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-semibold">Urutan Bab</label>
                            <input type="number" name="urutan" class="form-control" value="{{ ($materi->bab->max('urutan') ?? 0) + 1 }}" min="1">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Link Video YouTube (Opsional)</label>
                            <input type="text" name="video_youtube_url" class="form-control" placeholder="https://www.youtube.com/watch?v=... atau https://youtu.be/...">
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Teks Deskripsi Materi</label>
                            <textarea name="deskripsi" class="form-control" rows="4" placeholder="Tuliskan penjelasan materi pelajaran pada bab ini..."></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Upload File PDF Materi (Opsional, Maks 10MB)</label>
                            <input type="file" name="file_pdf" class="form-control" accept=".pdf">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jadwal Terbuka Bab (Opsional)</label>
                            <input type="datetime-local" name="jadwal_buka_at" class="form-control">
                        </div>
                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="babBaruPub" checked>
                                <label class="form-check-label small fw-semibold" for="babBaruPub">Publikasikan Bab ini</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan Bab</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Tambah Soal Manual (4 atau 5 Opsi) -->
    <div class="modal fade" id="modalTambahSoal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('academy.admin.soal.store', $materi->id) }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="h6 modal-title fw-bold">Tambah Soal Pilihan Ganda (4 atau 5 Pilihan)</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Jenis Evaluasi</label>
                            <select name="jenis" id="soalJenis" class="form-select" required>
                                <option value="quiz">Quiz (Per Bab)</option>
                                <option value="ujian_akhir">Ujian Akhir (Setelah Bab Terakhir)</option>
                            </select>
                        </div>
                        <div class="col-md-6" id="wrapSoalBab">
                            <label class="form-label small fw-semibold">Pilih Bab</label>
                            <select name="academy_bab_id" class="form-select">
                                <option value="">-- Pilih Bab --</option>
                                @foreach($materi->bab as $b)
                                    <option value="{{ $b->id }}">Bab {{ $b->urutan }}: {{ $b->judul }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="pertanyaan" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_a" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_b" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan C <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_c" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan D <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_d" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Pilihan E (Opsional, kosongkan jika hanya 4 pilihan)</label>
                            <input type="text" name="opsi_e" class="form-control" placeholder="Isi jika menggunakan 5 pilihan (A-E)">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="jawaban_benar" class="form-select" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan Soal</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Import Soal Excel -->
    <div class="modal fade" id="modalImportSoal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('academy.admin.soal.import', $materi->id) }}" method="POST" enctype="multipart/form-data" class="modal-content">
                @csrf
                <div class="modal-header">
                    <h3 class="h6 modal-title fw-bold">Import Soal Quiz / Ujian Akhir (Excel)</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Jenis Evaluasi</label>
                        <select name="jenis" id="importJenis" class="form-select" required>
                            <option value="quiz">Quiz (Per Bab)</option>
                            <option value="ujian_akhir">Ujian Akhir</option>
                        </select>
                    </div>
                    <div class="mb-3" id="wrapImportBab">
                        <label class="form-label small fw-semibold">Pilih Bab Tujuan</label>
                        <select name="academy_bab_id" class="form-select">
                            <option value="">-- Pilih Bab --</option>
                            @foreach($materi->bab as $b)
                                <option value="{{ $b->id }}">Bab {{ $b->urutan }}: {{ $b->judul }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Pilih File Excel (.xlsx / .xls / .csv)</label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="p-3 rounded-3 small" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                        Kolom wajib baris pertama:<br>
                        <code>pertanyaan | opsi_a | opsi_b | opsi_c | opsi_d | opsi_e | jawaban_benar</code><br>
                        <span class="text-muted">Kosongkan kolom <code>opsi_e</code> jika soal hanya 4 pilihan.</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Proses Import</button>
                </div>
            </form>
        </div>
    </div>
    <!-- Modal Edit Soal -->
    <div class="modal fade" id="modalEditSoal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form id="formEditSoal" method="POST" class="modal-content border-0 rounded-4 shadow">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h3 class="h6 modal-title fw-bold">Edit Soal Pilihan Ganda</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-semibold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="pertanyaan" id="editSoalPertanyaan" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_a" id="editSoalA" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_b" id="editSoalB" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan C <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_c" id="editSoalC" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Pilihan D <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_d" id="editSoalD" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-semibold">Pilihan E (Opsional)</label>
                            <input type="text" name="opsi_e" id="editSoalE" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Jawaban Benar <span class="text-danger">*</span></label>
                            <select name="jawaban_benar" id="editSoalJawaban" class="form-select" required>
                                <option value="A">A</option>
                                <option value="B">B</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openEditSoal(s) {
        document.getElementById('formEditSoal').action = "{{ url('academy-admin/soal') }}/" + s.id;
        document.getElementById('editSoalPertanyaan').value = s.pertanyaan || '';
        document.getElementById('editSoalA').value = s.opsi_a || '';
        document.getElementById('editSoalB').value = s.opsi_b || '';
        document.getElementById('editSoalC').value = s.opsi_c || '';
        document.getElementById('editSoalD').value = s.opsi_d || '';
        document.getElementById('editSoalE').value = s.opsi_e || '';
        document.getElementById('editSoalJawaban').value = s.jawaban_benar || 'A';
        new bootstrap.Modal(document.getElementById('modalEditSoal')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        var editTipe = document.getElementById('editMateriTipe');
        var editTeleFields = document.querySelectorAll('.edit-tele-field');
        if (editTipe) {
            editTipe.addEventListener('change', function () {
                var isTele = editTipe.value === 'teleconference';
                editTeleFields.forEach(function (el) { el.classList.toggle('d-none', !isTele); });
            });
        }

        function bindBabToggle(selectId, wrapId) {
            var sel = document.getElementById(selectId);
            var wrap = document.getElementById(wrapId);
            if (!sel || !wrap) return;
            function sync() {
                wrap.classList.toggle('d-none', sel.value !== 'quiz');
            }
            sel.addEventListener('change', sync);
            sync();
        }
        bindBabToggle('soalJenis', 'wrapSoalBab');
        bindBabToggle('importJenis', 'wrapImportBab');
    });
</script>
@endpush
