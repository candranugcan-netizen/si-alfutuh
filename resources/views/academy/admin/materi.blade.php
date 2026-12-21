@extends('academy.admin.layout')

@section('title', 'Materi Utama Academy')
@section('page_title', 'Materi Utama Academy')
@section('page_subtitle', 'Kelola kelas online website dan teleconference, lalu atur bab, quiz, dan ujian akhir')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #eef5fa; color: #0f3b5c; border: 1px solid #cbdcf0;">
                <i class="bi-layers fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-navy mb-1" style="font-size: 0.72rem;">Kurikulum &amp; Kelas</span>
                <h4 class="fw-bold mb-0">Materi Utama</h4>
                <p class="text-muted small mb-0">Buat materi utama, atur jadwal publikasi, lalu klik Kelola Bab &amp; Quiz.</p>
            </div>
        </div>

        <button type="button" class="btn btn-academy" data-bs-toggle="modal" data-bs-target="#modalTambahMateri" {{ $jenjangList->isEmpty() ? 'disabled' : '' }}>
            <i class="bi-plus-circle" aria-hidden="true"></i>
            <span>Buat Materi Utama</span>
        </button>
    </div>

    @if($jenjangList->isEmpty())
        <div class="academy-card p-4 mb-4 border-0" style="background-color: #fef8eb; border-left: 4px solid #c98a1c !important;">
            <div class="small text-dark">
                <strong>Perhatian:</strong> Buat minimal satu <strong>Jenjang Kelas</strong> terlebih dahulu sebelum membuat Materi Utama.
                <a href="{{ route('academy.admin.jenjang.index') }}" class="fw-bold ms-1" style="color: #8a5a08;">Buka Jenjang Kelas &rarr;</a>
            </div>
        </div>
    @endif

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.materi.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 220px;" placeholder="Cari judul materi...">
                <select name="academy_jenjang_id" class="form-select form-select-sm" style="max-width: 190px;" onchange="this.form.submit()">
                    <option value="">Semua Jenjang</option>
                    @foreach($jenjangList as $j)
                        <option value="{{ $j->id }}" {{ request('academy_jenjang_id') == $j->id ? 'selected' : '' }}>{{ $j->nama_jenjang }}</option>
                    @endforeach
                </select>
                <select name="tipe_kelas" class="form-select form-select-sm" style="max-width: 165px;" onchange="this.form.submit()">
                    <option value="">Semua Tipe</option>
                    <option value="website" {{ request('tipe_kelas') === 'website' ? 'selected' : '' }}>Kelas Website</option>
                    <option value="teleconference" {{ request('tipe_kelas') === 'teleconference' ? 'selected' : '' }}>Teleconference</option>
                    <option value="quiz" {{ request('tipe_kelas') === 'quiz' ? 'selected' : '' }}>Hanya Quiz</option>
                </select>
                <select name="status" class="form-select form-select-sm" style="max-width: 150px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="Terbuka" {{ request('status') === 'Terbuka' ? 'selected' : '' }}>Terbuka</option>
                    <option value="Terjadwal" {{ request('status') === 'Terjadwal' ? 'selected' : '' }}>Terjadwal</option>
                    <option value="Draft" {{ request('status') === 'Draft' ? 'selected' : '' }}>Draft</option>
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'academy_jenjang_id', 'tipe_kelas', 'status']))
                    <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                Total: {{ $materiList->count() }} Materi
            </span>
        </form>

        @if($materiList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-layers fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada Materi Utama.</div>
                <div class="small">Tambahkan materi utama sesuai jenjang kelas yang tersedia.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Materi Utama &amp; Jenjang</th>
                            <th class="py-3 px-3">Tipe Kelas</th>
                            <th class="py-3 px-3">Jadwal Publikasi</th>
                            <th class="py-3 px-3 text-center">Isi Kurikulum</th>
                            <th class="py-3 px-3 text-center">Peserta</th>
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
                                    @if($m->tipe_kelas === 'teleconference')
                                        <span class="badge badge-academy-gold"><i class="bi-camera-video me-1"></i>Teleconference</span>
                                        @if($m->jadwal_teleconference)
                                            <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                                Live: {{ $m->jadwal_teleconference->translatedFormat('d M Y, H:i') }}
                                            </div>
                                        @endif
                                    @elseif($m->tipe_kelas === 'quiz')
                                        <span class="badge badge-academy-gold"><i class="bi-key me-1"></i>Hanya Quiz</span>
                                        @if($m->token_akses)
                                            <div class="mt-1" style="font-size: 0.74rem;">
                                                Token: <code class="fw-bold">{{ $m->token_akses }}</code>
                                            </div>
                                        @endif
                                    @else
                                        <span class="badge badge-academy-navy"><i class="bi-laptop me-1"></i>Kelas Website</span>
                                    @endif
                                    <div class="mt-1">
                                        @if($m->is_berbayar && (int) $m->harga > 0)
                                            <span class="badge bg-warning-subtle text-warning-emphasis border">{{ $m->harga_formatted }}</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border">Gratis</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($m->status_publik === 'Terbuka')
                                        <span class="badge badge-academy-green">Terbuka</span>
                                    @elseif($m->status_publik === 'Terjadwal')
                                        <span class="badge badge-academy-gold">Terjadwal</span>
                                    @else
                                        <span class="badge badge-academy-muted">Draft</span>
                                    @endif
                                    <div class="text-muted mt-1" style="font-size: 0.74rem;">
                                        {{ $m->jadwal_buka_at ? $m->jadwal_buka_at->translatedFormat('d M Y, H:i') . ' WIB' : 'Langsung terbuka' }}
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="badge bg-light text-dark border">{{ $m->bab_count }} Bab</span>
                                    <span class="badge bg-light text-dark border">{{ $m->soal_count }} Soal</span>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <div class="fw-semibold text-dark">{{ $m->peserta_count }}</div>
                                    <div class="text-success" style="font-size: 0.74rem;">{{ $m->lulus_count }} lulus</div>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        <a href="{{ route('academy.admin.materi.show', $m->id) }}" class="btn btn-academy btn-action">
                                            <i class="bi-sliders" aria-hidden="true"></i>
                                            <span>Kelola</span>
                                        </a>
                                        <form action="{{ route('academy.admin.materi.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus materi utama ini beserta semua bab dan soal?')">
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

    <!-- Modal Tambah Materi Utama -->
    <div class="modal fade" id="modalTambahMateri" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('academy.admin.materi.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold">Buat Materi Utama Baru</h5>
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
                            <label class="form-label small fw-bold">Tipe Kelas <span class="text-danger">*</span></label>
                            <select name="tipe_kelas" id="materiTipe" class="form-select" required>
                                <option value="website">Kelas Online via Website (Bab, Video, PDF, Quiz, Sertifikat)</option>
                                <option value="teleconference">Kelas Online Teleconference (Live Zoom / Meet)</option>
                                <option value="quiz">Hanya Quiz (Akses dengan Token Khusus)</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Judul Materi Utama <span class="text-danger">*</span></label>
                            <input type="text" name="judul" class="form-control" placeholder="Contoh: Aqidah Islam Dasar" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold">Deskripsi Materi</label>
                            <textarea name="deskripsi" class="form-control" rows="2" placeholder="Ringkasan capaian pembelajaran materi ini..."></textarea>
                        </div>

                        <div class="col-md-7 tele-field d-none">
                            <label class="form-label small fw-bold">Link Teleconference (Zoom / Google Meet)</label>
                            <input type="url" name="link_teleconference" class="form-control" placeholder="https://meet.google.com/...">
                        </div>
                        <div class="col-md-5 tele-field d-none">
                            <label class="form-label small fw-bold">Jadwal Sesi Live</label>
                            <input type="datetime-local" name="jadwal_teleconference" class="form-control">
                        </div>

                        <div class="col-12 quiz-field d-none">
                            <label class="form-label small fw-bold">Token Akses Quiz (Opsional)</label>
                            <input type="text" name="token_akses" class="form-control text-uppercase" maxlength="32" placeholder="Kosongkan agar dibuat acak otomatis">
                            <div class="form-text">Jika dikosongkan, sistem akan membuat token acak 8 karakter secara otomatis.</div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-check form-switch mt-2">
                                <input class="form-check-input" type="checkbox" name="is_berbayar" value="1" id="materiBerbayar">
                                <label class="form-check-label small fw-bold" for="materiBerbayar">Materi Berbayar</label>
                            </div>
                        </div>
                        <div class="col-md-8 price-field d-none">
                            <label class="form-label small fw-bold">Harga / Infaq Kelas (Rp)</label>
                            <input type="number" name="harga" class="form-control" min="0" value="0" placeholder="Contoh: 50000">
                        </div>
                        <div class="col-12 price-field d-none">
                            <label class="form-label small fw-bold">Informasi Rekening Transfer Manual</label>
                            <textarea name="info_rekening" class="form-control" rows="2" placeholder="Contoh: BSI 1234567890 a.n. Sekolah Islam Al Futuh"></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jadwal Terbuka untuk Publik (Opsional)</label>
                            <input type="datetime-local" name="jadwal_buka_at" class="form-control">
                            <div class="form-text">Kosongkan jika langsung terbuka saat dipublikasikan.</div>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label small fw-bold">Nilai Lulus Ujian</label>
                            <input type="number" name="passing_grade" class="form-control" value="70" min="1" max="100">
                        </div>
                        <div class="col-md-3 d-flex align-items-center">
                            <div class="form-check form-switch mt-3">
                                <input class="form-check-input" type="checkbox" name="is_published" value="1" id="materiPublish" checked>
                                <label class="form-check-label small fw-semibold" for="materiPublish">Publikasikan</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-academy btn-sm px-4">Simpan &amp; Lanjut Tambah Bab</button>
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
        var quizFields = document.querySelectorAll('.quiz-field');
        var berbayarCheck = document.getElementById('materiBerbayar');
        var priceFields = document.querySelectorAll('.price-field');

        function toggleTeleFields() {
            if (!tipeSelect) return;
            var isTele = tipeSelect.value === 'teleconference';
            var isQuiz = tipeSelect.value === 'quiz';
            teleFields.forEach(function (el) {
                el.classList.toggle('d-none', !isTele);
            });
            quizFields.forEach(function (el) {
                el.classList.toggle('d-none', !isQuiz);
            });
        }
        function togglePriceFields() {
            if (!berbayarCheck) return;
            priceFields.forEach(function (el) {
                el.classList.toggle('d-none', !berbayarCheck.checked);
            });
        }
        if (tipeSelect) {
            tipeSelect.addEventListener('change', toggleTeleFields);
            toggleTeleFields();
        }
        if (berbayarCheck) {
            berbayarCheck.addEventListener('change', togglePriceFields);
            togglePriceFields();
        }
    });
</script>
@endpush
