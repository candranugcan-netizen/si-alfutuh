@extends('academy.admin.layout')

@section('title', 'Bank Soal Academy')
@section('page_title', 'Bank Soal (Quiz & Ujian Akhir)')
@section('page_subtitle', 'Kelola seluruh soal evaluasi pilihan ganda 4/5 opsi dari semua materi')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #eef5fa; color: #0f3b5c; border: 1px solid #cbdcf0;">
                <i class="bi-patch-question fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-navy mb-1" style="font-size: 0.72rem;">Soal &amp; Evaluasi</span>
                <h4 class="fw-bold mb-0">Bank Soal Academy</h4>
                <p class="text-muted small mb-0">Total {{ $stats['total'] }} soal ({{ $stats['quiz'] }} Quiz Bab &bull; {{ $stats['ujian_akhir'] }} Ujian Akhir).</p>
            </div>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('academy.admin.soal.template') }}" class="btn btn-academy-outline btn-sm">
                <i class="bi-file-earmark-excel" aria-hidden="true"></i>
                <span>Template Excel</span>
            </a>
            <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-academy btn-sm">
                <i class="bi-upload" aria-hidden="true"></i>
                <span>Tambah / Import via Materi</span>
            </a>
        </div>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.soal.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari teks pertanyaan...">
                <select name="academy_materi_id" class="form-select form-select-sm" style="max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Semua Materi</option>
                    @foreach($materiList as $m)
                        <option value="{{ $m->id }}" {{ request('academy_materi_id') == $m->id ? 'selected' : '' }}>{{ $m->judul }}</option>
                    @endforeach
                </select>
                <select name="jenis" class="form-select form-select-sm" style="max-width: 170px;" onchange="this.form.submit()">
                    <option value="">Semua Jenis</option>
                    <option value="quiz" {{ request('jenis') === 'quiz' ? 'selected' : '' }}>Quiz Bab</option>
                    <option value="ujian_akhir" {{ request('jenis') === 'ujian_akhir' ? 'selected' : '' }}>Ujian Akhir</option>
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'academy_materi_id', 'jenis']))
                    <a href="{{ route('academy.admin.soal.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
        </form>

        @if($soalList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-patch-question fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada soal ditemukan.</div>
                <div class="small">Buka salah satu <strong>Materi Utama</strong> untuk menambah soal manual atau import dari Excel.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Materi &amp; Target</th>
                            <th class="py-3 px-3">Pertanyaan &amp; Pilihan</th>
                            <th class="py-3 px-3 text-center" width="80">Kunci</th>
                            <th class="py-3 px-4 text-end" width="120">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($soalList as $s)
                            <tr>
                                <td class="py-3 px-4" style="min-width: 190px;">
                                    <div class="fw-bold text-dark">{{ $s->materi->judul ?? '-' }}</div>
                                    @if($s->jenis === 'quiz')
                                        <span class="badge badge-academy-navy mt-1">Quiz Bab {{ $s->bab->urutan ?? '' }}</span>
                                    @else
                                        <span class="badge badge-academy-gold mt-1">Ujian Akhir</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark mb-1">{{ $s->pertanyaan }}</div>
                                    <div class="text-muted">
                                        A. {{ $s->opsi_a }} | B. {{ $s->opsi_b }} | C. {{ $s->opsi_c }} | D. {{ $s->opsi_d }}
                                        @if($s->opsi_e) | E. {{ $s->opsi_e }} @endif
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="badge badge-academy-green">{{ $s->jawaban_benar }}</span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        <button type="button" class="btn btn-light border btn-action btn-action-icon"
                                                onclick='openEditSoal(@json($s))' title="Edit Soal" aria-label="Edit soal">
                                            <i class="bi-pencil-square text-dark" aria-hidden="true"></i>
                                        </button>
                                        <form action="{{ route('academy.admin.soal.destroy', $s->id) }}" method="POST" onsubmit="return confirm('Hapus soal ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus Soal" aria-label="Hapus soal">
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

            @if($soalList->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $soalList->links() }}
                </div>
            @endif
        @endif
    </div>

    <!-- Modal Edit Soal -->
    <div class="modal fade" id="modalEditSoal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form id="formEditSoal" method="POST" class="modal-content border-0 rounded-4 shadow">
                @csrf
                @method('PUT')
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Edit Soal Pilihan Ganda</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label small fw-bold">Pertanyaan <span class="text-danger">*</span></label>
                            <textarea name="pertanyaan" id="editSoalPertanyaan" class="form-control" rows="2" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilihan A <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_a" id="editSoalA" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilihan B <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_b" id="editSoalB" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilihan C <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_c" id="editSoalC" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Pilihan D <span class="text-danger">*</span></label>
                            <input type="text" name="opsi_d" id="editSoalD" class="form-control" required>
                        </div>
                        <div class="col-md-8">
                            <label class="form-label small fw-bold">Pilihan E (Opsional)</label>
                            <input type="text" name="opsi_e" id="editSoalE" class="form-control">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-bold">Jawaban Benar <span class="text-danger">*</span></label>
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
                    <button type="submit" class="btn btn-academy btn-sm px-4">Simpan Perubahan</button>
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
</script>
@endpush
