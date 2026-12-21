@extends('academy.admin.layout')

@section('title', 'Pengaturan Materi: ' . $materi->judul)
@section('page_title', $materi->judul)
@section('page_subtitle', ($materi->jenjang->nama_jenjang ?? 'Jenjang') . ' | Pengaturan materi utama')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-academy-outline btn-sm">
            <i class="bi-arrow-left" aria-hidden="true"></i>
            <span>Kembali ke Materi Utama</span>
        </a>
        <div class="d-flex flex-wrap gap-2">
            @if($materi->tipe_kelas === 'website')
                <a href="{{ route('academy.admin.bab.index', ['materi_id' => $materi->id]) }}" class="btn btn-academy-outline btn-sm">
                    <i class="bi-book" aria-hidden="true"></i>
                    <span>Kelola Bab Pelajaran ({{ $materi->bab->count() }})</span>
                </a>
            @endif
            <a href="{{ route('academy.admin.evaluasi.index', ['materi_id' => $materi->id]) }}" class="btn btn-academy-outline btn-sm">
                <i class="bi-patch-question" aria-hidden="true"></i>
                <span>Kelola Quiz &amp; Evaluasi</span>
            </a>
            <a href="{{ route('academy.belajar', $materi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy btn-sm">
                <i class="bi-play-circle" aria-hidden="true"></i>
                <span>Pratinjau</span>
            </a>
        </div>
    </div>

    <!-- Pengaturan Materi Utama (Terpisah dari Bab & Soal) -->
    <section class="academy-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h2 class="h5 fw-bold mb-0">Pengaturan Materi Utama</h2>
                <p class="small text-muted mb-0">
                    @if($materi->tipe_kelas === 'teleconference')
                        Mode <strong>Teleconference</strong> hanya menampilkan tautan rapat. Quiz evaluasi bersifat opsional di menu Quiz &amp; Evaluasi Akhir.
                    @elseif($materi->tipe_kelas === 'quiz')
                        Mode <strong>Hanya Quiz</strong> tidak menggunakan bab pelajaran. Peserta mengakses soal dengan token khusus.
                    @else
                        Pengelolaan bab pelajaran dan soal dipisahkan pada menu <strong>Bab Pelajaran</strong> dan <strong>Quiz &amp; Evaluasi Akhir</strong> di sidebar.
                    @endif
                </p>
            </div>
        </div>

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
                        <option value="quiz" {{ $materi->tipe_kelas === 'quiz' ? 'selected' : '' }}>Hanya Quiz (Token)</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2">{{ $materi->deskripsi }}</textarea>
                </div>

                <div class="col-md-6 edit-tele-field {{ $materi->tipe_kelas === 'teleconference' ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Link Teleconference (Zoom / Meet)</label>
                    <input type="url" name="link_teleconference" class="form-control" value="{{ $materi->link_teleconference }}" placeholder="https://meet.google.com/...">
                </div>
                <div class="col-md-6 edit-tele-field {{ $materi->tipe_kelas === 'teleconference' ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Jadwal Sesi Live Teleconference</label>
                    <input type="datetime-local" name="jadwal_teleconference" class="form-control" value="{{ $materi->jadwal_teleconference ? $materi->jadwal_teleconference->format('Y-m-d\TH:i') : '' }}">
                </div>

                <div class="col-md-6 edit-quiz-field {{ $materi->tipe_kelas === 'quiz' ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Token Akses Quiz</label>
                    <input type="text" name="token_akses" class="form-control text-uppercase" maxlength="32" value="{{ $materi->token_akses }}" placeholder="Kosongkan untuk acak otomatis">
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Jadwal Terbuka Publik</label>
                    <input type="datetime-local" name="jadwal_buka_at" class="form-control" value="{{ $materi->jadwal_buka_at ? $materi->jadwal_buka_at->format('Y-m-d\TH:i') : '' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Nilai Lulus Ujian / Quiz (0-100)</label>
                    <input type="number" name="passing_grade" class="form-control" value="{{ $materi->passing_grade }}" min="1" max="100">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Urutan</label>
                    <input type="number" name="urutan" class="form-control" value="{{ $materi->urutan }}" min="1">
                </div>

                <div class="col-md-4 d-flex align-items-center">
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_berbayar" value="1" id="editBerbayar" {{ $materi->is_berbayar ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editBerbayar">Materi Berbayar</label>
                    </div>
                </div>
                <div class="col-md-4 edit-price-field {{ $materi->is_berbayar ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Harga (Rp)</label>
                    <input type="number" name="harga" class="form-control" min="0" value="{{ (int) $materi->harga }}">
                </div>
                <div class="col-12 edit-price-field {{ $materi->is_berbayar ? '' : 'd-none' }}">
                    <label class="form-label small fw-semibold">Info Rekening Transfer Manual</label>
                    <textarea name="info_rekening" class="form-control" rows="2" placeholder="Bank, nomor rekening, dan atas nama...">{{ $materi->info_rekening }}</textarea>
                </div>

                <div class="col-12 d-flex flex-wrap align-items-center justify-content-between gap-2 pt-2 border-top">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_published" value="1" id="editPublish" {{ $materi->is_published ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold" for="editPublish">Publikasikan Materi</label>
                    </div>
                    <button type="submit" class="btn btn-academy px-4">Simpan Pengaturan</button>
                </div>
            </div>
        </form>

        @if($materi->tipe_kelas === 'quiz')
            <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2">
                <div class="small">
                    Token Quiz Aktif:
                    <code class="fs-6 fw-bold px-2 py-1 rounded bg-light border">{{ $materi->token_akses ?: 'Belum ada' }}</code>
                </div>
                <form action="{{ route('academy.admin.materi.regenerate-token', $materi->id) }}" method="POST" onsubmit="return confirm('Buat token acak baru? Token lama tidak akan berlaku lagi.')">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-academy-gold">
                        <i class="bi-arrow-repeat me-1" aria-hidden="true"></i> Acak Ulang Token
                    </button>
                </form>
            </div>
        @endif
    </section>

    <!-- Ringkasan Akses Menu Terpisah -->
    <div class="row g-3">
        @if($materi->tipe_kelas === 'website')
            <div class="col-md-6">
                <div class="academy-card p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h3 class="h6 fw-bold mb-1">Bab Pelajaran</h3>
                        <p class="small text-muted mb-3">Saat ini terdapat <strong>{{ $materi->bab->count() }}</strong> bab pelajaran pada materi ini.</p>
                    </div>
                    <a href="{{ route('academy.admin.bab.index', ['materi_id' => $materi->id]) }}" class="btn btn-academy-outline btn-sm align-self-start">
                        Buka Bab Pelajaran
                    </a>
                </div>
            </div>
        @endif
        <div class="{{ $materi->tipe_kelas === 'website' ? 'col-md-6' : 'col-12' }}">
            <div class="academy-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <h3 class="h6 fw-bold mb-1">Quiz &amp; Evaluasi Akhir</h3>
                    <p class="small text-muted mb-3">
                        @if($materi->tipe_kelas === 'teleconference')
                            Terdapat <strong>{{ $materi->soalUjianAkhir->count() }}</strong> soal quiz opsional untuk kelas teleconference ini.
                        @elseif($materi->tipe_kelas === 'quiz')
                            Terdapat <strong>{{ $materi->soalUjianAkhir->count() }}</strong> soal pada quiz ini.
                        @else
                            Terdapat <strong>{{ $materi->soalUjianAkhir->count() }}</strong> soal Ujian Akhir untuk materi ini.
                        @endif
                    </p>
                </div>
                <a href="{{ route('academy.admin.evaluasi.index', ['materi_id' => $materi->id]) }}" class="btn btn-academy-outline btn-sm align-self-start">
                    Buka Quiz &amp; Evaluasi Akhir
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var tipe = document.getElementById('editMateriTipe');
        var teleFields = document.querySelectorAll('.edit-tele-field');
        var quizFields = document.querySelectorAll('.edit-quiz-field');
        var berbayar = document.getElementById('editBerbayar');
        var priceFields = document.querySelectorAll('.edit-price-field');

        function syncTipe() {
            if (!tipe) return;
            teleFields.forEach(function (el) { el.classList.toggle('d-none', tipe.value !== 'teleconference'); });
            quizFields.forEach(function (el) { el.classList.toggle('d-none', tipe.value !== 'quiz'); });
        }
        function syncHarga() {
            if (!berbayar) return;
            priceFields.forEach(function (el) { el.classList.toggle('d-none', !berbayar.checked); });
        }
        if (tipe) tipe.addEventListener('change', syncTipe);
        if (berbayar) berbayar.addEventListener('change', syncHarga);
    });
</script>
@endpush
