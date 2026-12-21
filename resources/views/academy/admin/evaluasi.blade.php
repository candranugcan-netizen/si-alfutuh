@extends('academy.admin.layout')

@section('title', 'Quiz & Evaluasi Akhir')
@section('page_title', 'Quiz & Evaluasi Akhir')
@section('page_subtitle', 'Kelola soal quiz per bab (Website), evaluasi akhir, maupun soal khusus mode Hanya Quiz & Teleconference')

@section('content')
    <div class="academy-card p-3 p-md-4 mb-4">
        <form method="GET" action="{{ route('academy.admin.evaluasi.index') }}" class="row g-2 align-items-end">
            <div class="col-12 col-md-7 col-lg-6">
                <label for="pilihMateriEval" class="form-label small fw-bold mb-1">Pilih Materi</label>
                <select id="pilihMateriEval" name="materi_id" class="form-select" onchange="this.form.submit()">
                    @forelse($materiList as $m)
                        @php
                            $labelTipe = $m->tipe_kelas === 'quiz' ? 'Hanya Quiz' : ($m->tipe_kelas === 'teleconference' ? 'Teleconference' : 'Website');
                        @endphp
                        <option value="{{ $m->id }}" {{ ($selectedMateri && $selectedMateri->id === $m->id) ? 'selected' : '' }}>
                            [{{ $labelTipe }}] {{ $m->judul }} — {{ $m->soal_count }} Soal
                        </option>
                    @empty
                        <option value="">Belum ada materi</option>
                    @endforelse
                </select>
            </div>
            <div class="col-12 col-md-5 col-lg-6 d-flex flex-wrap gap-2 justify-content-md-end">
                <a href="{{ route('academy.admin.soal.template') }}" class="btn btn-light border btn-sm">
                    <i class="bi-file-earmark-excel text-success me-1" aria-hidden="true"></i> Template Excel
                </a>
                @if($selectedMateri)
                    <button type="button" class="btn btn-academy-outline btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportSoal">
                        <i class="bi-upload" aria-hidden="true"></i> Import Excel
                    </button>
                    <button type="button" class="btn btn-academy btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahSoal">
                        <i class="bi-plus-circle" aria-hidden="true"></i> Tambah Soal
                    </button>
                @endif
            </div>
        </form>
    </div>

    @if(!$selectedMateri)
        <div class="academy-card p-5 text-center text-muted">
            <div class="fw-semibold text-dark mb-1">Belum ada materi untuk dikelola.</div>
            <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-academy btn-sm mt-2">Buat Materi Utama</a>
        </div>
    @else
        <!-- Info Tipe Kelas -->
        <div class="academy-card p-3 px-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="small">
                <strong>{{ $selectedMateri->judul }}</strong>
                <span class="mx-2 text-muted">|</span>
                Tipe:
                @if($selectedMateri->tipe_kelas === 'quiz')
                    <span class="badge badge-academy-gold">Hanya Quiz</span>
                    @if($selectedMateri->token_akses)
                        <span class="ms-2">Token: <code class="fw-bold">{{ $selectedMateri->token_akses }}</code></span>
                    @endif
                @elseif($selectedMateri->tipe_kelas === 'teleconference')
                    <span class="badge badge-academy-gold">Teleconference</span>
                    <span class="text-muted ms-1">(Quiz bersifat opsional)</span>
                @else
                    <span class="badge badge-academy-navy">Kelas Website</span>
                @endif
            </div>
            <div class="small text-muted">
                Nilai Lulus: <strong>{{ $selectedMateri->passing_grade }}</strong>
            </div>
        </div>

        <!-- Quiz Per Bab (Hanya tampil untuk Kelas Website yang punya Bab) -->
        @if($selectedMateri->tipe_kelas === 'website')
            <div class="academy-card p-4 mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h2 class="h5 fw-bold mb-0">Quiz Per Bab</h2>
                        <div class="small text-muted">Soal latihan pilihan ganda di akhir setiap bab pelajaran.</div>
                    </div>
                    <a href="{{ route('academy.admin.bab.index', ['materi_id' => $selectedMateri->id]) }}" class="btn btn-sm btn-light border">Kelola Bab</a>
                </div>

                @if($selectedMateri->bab->isEmpty())
                    <p class="small text-muted mb-0">Belum ada bab pelajaran. Tambahkan bab terlebih dahulu di menu <strong>Bab Pelajaran</strong>.</p>
                @else
                    @foreach($selectedMateri->bab as $bab)
                        <div class="border rounded-3 p-3 mb-3">
                            <div class="fw-bold small mb-2">Bab {{ $bab->urutan }}: {{ $bab->judul }} ({{ $bab->soalQuiz->count() }} soal)</div>
                            @if($bab->soalQuiz->isEmpty())
                                <div class="small text-muted">Belum ada soal quiz pada bab ini.</div>
                            @else
                                @foreach($bab->soalQuiz as $idx => $s)
                                    <div class="d-flex justify-content-between align-items-start gap-2 py-2 border-top">
                                        <div class="small">
                                            <div class="fw-semibold text-dark">{{ $idx + 1 }}. {{ $s->pertanyaan }}</div>
                                            <div class="text-muted">Kunci: <strong class="text-success">{{ $s->jawaban_benar }}</strong></div>
                                        </div>
                                        <div class="action-group flex-shrink-0">
                                            <button type="button" class="btn btn-light border btn-action btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditSoal{{ $s->id }}" title="Edit Soal" aria-label="Edit soal"><i class="bi-pencil-square text-dark" aria-hidden="true"></i></button>
                                            <form action="{{ route('academy.admin.soal.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus Soal" aria-label="Hapus soal"><i class="bi-trash" aria-hidden="true"></i></button>
                                            </form>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    @endforeach
                @endif
            </div>
        @endif

        <!-- Soal Evaluasi Akhir / Quiz Utama -->
        <div class="academy-card p-4">
            <h2 class="h5 fw-bold mb-1">
                @if($selectedMateri->tipe_kelas === 'quiz')
                    Daftar Soal Quiz
                @elseif($selectedMateri->tipe_kelas === 'teleconference')
                    Soal Quiz Teleconference (Opsional)
                @else
                    Soal Ujian Akhir
                @endif
            </h2>
            <p class="small text-muted mb-3">
                @if($selectedMateri->tipe_kelas === 'teleconference')
                    Jika tidak menambahkan soal, peserta kelas teleconference dapat langsung mengajukan sertifikat setelah mengikuti sesi live.
                @else
                    Total {{ $selectedMateri->soalUjianAkhir->count() }} soal tersedia.
                @endif
            </p>

            @if($selectedMateri->soalUjianAkhir->isEmpty())
                <div class="p-4 rounded-3 text-center text-muted" style="background: #f8fafc; border: 1px dashed #cbd5e1;">
                    Belum ada soal. Klik <strong>Tambah Soal</strong> atau <strong>Import Excel</strong> di atas.
                </div>
            @else
                @foreach($selectedMateri->soalUjianAkhir as $idx => $s)
                    <div class="border rounded-3 p-3 mb-2 d-flex justify-content-between align-items-start gap-3">
                        <div class="small">
                            <div class="fw-bold text-dark mb-1">{{ $idx + 1 }}. {{ $s->pertanyaan }}</div>
                            <div class="text-muted">
                                A. {{ $s->opsi_a }} &bull; B. {{ $s->opsi_b }} &bull; C. {{ $s->opsi_c }} &bull; D. {{ $s->opsi_d }}
                                @if($s->opsi_e) &bull; E. {{ $s->opsi_e }} @endif
                            </div>
                            <div class="mt-1">Kunci Jawaban: <span class="badge bg-success-subtle text-success">{{ $s->jawaban_benar }}</span></div>
                        </div>
                        <div class="action-group flex-shrink-0">
                            <button type="button" class="btn btn-light border btn-action btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalEditSoal{{ $s->id }}" title="Edit Soal" aria-label="Edit soal"><i class="bi-pencil-square text-dark" aria-hidden="true"></i></button>
                            <form action="{{ route('academy.admin.soal.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus Soal" aria-label="Hapus soal"><i class="bi-trash" aria-hidden="true"></i></button>
                            </form>
                        </div>
                    </div>
                @endforeach
            @endif
        </div>

        <!-- Modal Edit untuk semua soal yang tampil -->
        @php
            $semuaSoalEdit = $selectedMateri->soalUjianAkhir->concat(
                $selectedMateri->bab->pluck('soalQuiz')->flatten()
            );
        @endphp
        @foreach($semuaSoalEdit as $s)
            <div class="modal fade" id="modalEditSoal{{ $s->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <form action="{{ route('academy.admin.soal.update', $s->id) }}" method="POST" class="modal-content border-0 rounded-4">
                        @csrf @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Soal</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Pertanyaan</label>
                                <textarea name="pertanyaan" class="form-control" rows="2" required>{{ $s->pertanyaan }}</textarea>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6"><label class="form-label small fw-bold">Opsi A</label><input type="text" name="opsi_a" class="form-control" value="{{ $s->opsi_a }}" required></div>
                                <div class="col-md-6"><label class="form-label small fw-bold">Opsi B</label><input type="text" name="opsi_b" class="form-control" value="{{ $s->opsi_b }}" required></div>
                                <div class="col-md-6"><label class="form-label small fw-bold">Opsi C</label><input type="text" name="opsi_c" class="form-control" value="{{ $s->opsi_c }}" required></div>
                                <div class="col-md-6"><label class="form-label small fw-bold">Opsi D</label><input type="text" name="opsi_d" class="form-control" value="{{ $s->opsi_d }}" required></div>
                                <div class="col-md-6"><label class="form-label small fw-bold">Opsi E (Opsional)</label><input type="text" name="opsi_e" class="form-control" value="{{ $s->opsi_e }}"></div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kunci Jawaban</label>
                                    <select name="jawaban_benar" class="form-select" required>
                                        @foreach(['A','B','C','D','E'] as $k)
                                            <option value="{{ $k }}" {{ $s->jawaban_benar === $k ? 'selected' : '' }}>{{ $k }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Soal</button>
                        </div>
                    </form>
                </div>
            </div>
        @endforeach

        <!-- Modal Tambah Soal -->
        <div class="modal fade" id="modalTambahSoal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <form action="{{ route('academy.admin.soal.store', $selectedMateri->id) }}" method="POST" class="modal-content border-0 rounded-4">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Tambah Soal Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            @if($selectedMateri->tipe_kelas === 'website')
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Jenis Soal</label>
                                    <select name="jenis" id="evalJenisSoal" class="form-select" required>
                                        <option value="ujian_akhir">Ujian Akhir / Evaluasi</option>
                                        <option value="quiz">Quiz Bab</option>
                                    </select>
                                </div>
                                <div class="col-md-6 d-none" id="evalBabWrap">
                                    <label class="form-label small fw-bold">Pilih Bab Tujuan</label>
                                    <select name="academy_bab_id" class="form-select">
                                        @foreach($selectedMateri->bab as $b)
                                            <option value="{{ $b->id }}">Bab {{ $b->urutan }}: {{ $b->judul }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @else
                                <input type="hidden" name="jenis" value="ujian_akhir">
                            @endif

                            <div class="col-12">
                                <label class="form-label small fw-bold">Pertanyaan <span class="text-danger">*</span></label>
                                <textarea name="pertanyaan" class="form-control" rows="2" required></textarea>
                            </div>
                            <div class="col-md-6"><label class="form-label small fw-bold">Opsi A *</label><input type="text" name="opsi_a" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label small fw-bold">Opsi B *</label><input type="text" name="opsi_b" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label small fw-bold">Opsi C *</label><input type="text" name="opsi_c" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label small fw-bold">Opsi D *</label><input type="text" name="opsi_d" class="form-control" required></div>
                            <div class="col-md-6"><label class="form-label small fw-bold">Opsi E (Opsional)</label><input type="text" name="opsi_e" class="form-control"></div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Kunci Jawaban *</label>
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
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Soal</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal Import Excel -->
        <div class="modal fade" id="modalImportSoal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('academy.admin.soal.import', $selectedMateri->id) }}" method="POST" enctype="multipart/form-data" class="modal-content border-0 rounded-4">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title fw-bold">Import Soal dari Excel</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>
                    <div class="modal-body">
                        @if($selectedMateri->tipe_kelas === 'website')
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Jenis Soal</label>
                                <select name="jenis" id="importJenisSoal" class="form-select" required>
                                    <option value="ujian_akhir">Ujian Akhir / Evaluasi</option>
                                    <option value="quiz">Quiz Bab</option>
                                </select>
                            </div>
                            <div class="mb-3 d-none" id="importBabWrap">
                                <label class="form-label small fw-bold">Pilih Bab Tujuan</label>
                                <select name="academy_bab_id" class="form-select">
                                    @foreach($selectedMateri->bab as $b)
                                        <option value="{{ $b->id }}">Bab {{ $b->urutan }}: {{ $b->judul }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @else
                            <input type="hidden" name="jenis" value="ujian_akhir">
                        @endif
                        <div class="mb-2">
                            <label class="form-label small fw-bold">File Excel / CSV</label>
                            <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-academy btn-sm px-4">Import Sekarang</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var j1 = document.getElementById('evalJenisSoal');
        var w1 = document.getElementById('evalBabWrap');
        if (j1 && w1) {
            j1.addEventListener('change', function () { w1.classList.toggle('d-none', j1.value !== 'quiz'); });
        }
        var j2 = document.getElementById('importJenisSoal');
        var w2 = document.getElementById('importBabWrap');
        if (j2 && w2) {
            j2.addEventListener('change', function () { w2.classList.toggle('d-none', j2.value !== 'quiz'); });
        }
    });
</script>
@endpush
