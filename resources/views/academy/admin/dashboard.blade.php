@extends('academy.admin.layout')

@section('title', 'Dashboard Admin Academy')
@section('page_title', 'Dashboard Al Futuh Academy')
@section('page_subtitle', 'Ringkasan kurikulum, kelas online, bank soal, peserta, dan sertifikat')

@section('content')
    <!-- Welcome Banner (Flat Navy + Aksen Gold) -->
    <div class="academy-card p-4 mb-4 border-0 text-white" style="background-color: #0f3b5c;">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge rounded-pill px-3 py-1 fw-bold mb-2" style="background-color: #fef8eb; color: #8a5a08; font-size: 0.75rem;">
                    <i class="bi-mortarboard-fill me-1" style="color: #c98a1c;"></i> Panel Admin Al Futuh Academy
                </span>
                <h3 class="text-white fw-bold mb-1">Assalamu'alaikum, {{ Auth::user()->name ?? 'Administrator' }}!</h3>
                <p class="mb-0 small" style="color: #dbeafe;">
                    Kelola jenjang kelas, materi utama, sesi teleconference, bank soal quiz &amp; ujian akhir, progres peserta, hingga cetak sertifikat PDF dari menu sidebar.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-sm rounded-pill px-3 fw-bold" style="background-color: #ffffff; color: #0f3b5c;">
                        <i class="bi-layers me-1"></i> Materi Utama
                    </a>
                    <a href="{{ route('academy.admin.sertifikat.index') }}" class="btn btn-sm rounded-pill px-3 fw-bold" style="background-color: #c98a1c; color: #ffffff;">
                        <i class="bi-award me-1"></i> Sertifikat
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="academy-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Jenjang &amp; Materi</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #eef5fa; color: #0f3b5c;">
                        <i class="bi-layers-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $stats['materi'] }} <span class="fs-6 fw-normal text-muted">Materi</span></div>
                <div class="small fw-semibold mt-1" style="color: #0f3b5c;">{{ $stats['jenjang'] }} Jenjang Kelas</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="academy-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Kelas Live (Teleconf.)</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fef8eb; color: #c98a1c;">
                        <i class="bi-camera-video-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $stats['teleconference'] }} <span class="fs-6 fw-normal text-muted">Kelas</span></div>
                <div class="small text-muted mt-1">{{ $stats['terjadwal'] }} Materi Terjadwal</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="academy-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Bab &amp; Bank Soal</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #eef5fa; color: #0f3b5c;">
                        <i class="bi-patch-question-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $stats['soal'] }} <span class="fs-6 fw-normal text-muted">Soal</span></div>
                <div class="small fw-semibold mt-1" style="color: #8a5a08;">{{ $stats['bab'] }} Bab Pelajaran</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="academy-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Peserta &amp; Kelulusan</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f2f8f4; color: #1b6e42;">
                        <i class="bi-award-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $stats['lulus'] }} <span class="fs-6 fw-normal text-muted">Lulus</span></div>
                <div class="small text-muted mt-1">Dari {{ $stats['peserta'] }} Peserta Belajar</div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <!-- Ringkasan Materi Utama -->
        <div class="col-lg-8">
            <div class="academy-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">Daftar Materi Utama Terbaru</h5>
                        <small class="text-muted">Ringkasan kurikulum yang sedang dikelola</small>
                    </div>
                    <a href="{{ route('academy.admin.materi.index') }}" class="btn btn-sm btn-academy">
                        Kelola Semua <i class="bi-arrow-right ms-1"></i>
                    </a>
                </div>

                @if($materiTerbaru->isEmpty())
                    <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                        <p class="fw-semibold text-dark mb-1">Belum ada materi utama.</p>
                        <p class="text-muted small mb-3">Mulai dengan membuat Jenjang Kelas, lalu tambahkan Materi Utama.</p>
                        <a href="{{ route('academy.admin.jenjang.index') }}" class="btn btn-sm btn-academy-gold">
                            <i class="bi-plus-circle me-1"></i> Buat Jenjang Kelas
                        </a>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th>Materi &amp; Jenjang</th>
                                    <th>Tipe</th>
                                    <th>Status</th>
                                    <th class="text-center">Kurikulum</th>
                                    <th class="text-end">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach($materiTerbaru as $m)
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark">{{ $m->judul }}</div>
                                            <div class="text-muted">{{ $m->jenjang->nama_jenjang ?? '-' }}</div>
                                        </td>
                                        <td>
                                            @if($m->tipe_kelas === 'teleconference')
                                                <span class="badge badge-academy-gold">Live</span>
                                            @else
                                                <span class="badge badge-academy-navy">Website</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if($m->status_publik === 'Terbuka')
                                                <span class="badge badge-academy-green">Terbuka</span>
                                            @elseif($m->status_publik === 'Terjadwal')
                                                <span class="badge badge-academy-gold">Terjadwal</span>
                                            @else
                                                <span class="badge badge-academy-muted">Draft</span>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-light text-dark border">{{ $m->bab_count }} Bab</span>
                                            <span class="badge bg-light text-dark border">{{ $m->soal_count }} Soal</span>
                                        </td>
                                        <td class="text-end">
                                            <a href="{{ route('academy.admin.materi.show', $m->id) }}" class="btn btn-sm btn-academy-outline py-1 px-2">
                                                Kelola
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>

        <!-- Akses Cepat Modul (Serupa TAUD & RA) -->
        <div class="col-lg-4">
            <div class="academy-card p-4 h-100">
                <h5 class="fw-bold mb-1">Akses Cepat Modul</h5>
                <small class="text-muted d-block mb-3">Pintasan menuju pengelolaan utama Academy</small>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('academy.admin.jenjang.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #eef5fa; border-color: #cbdcf0 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-diagram-3 fs-4" style="color: #0f3b5c;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Jenjang Kelas</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Atur kategori &amp; urutan jenjang</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #0f3b5c;"></i>
                    </a>

                    <a href="{{ route('academy.admin.teleconference.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #fef8eb; border-color: #f3dfb3 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-camera-video fs-4" style="color: #c98a1c;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Kelas Teleconference</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Jadwal Zoom &amp; Google Meet</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #c98a1c;"></i>
                    </a>

                    <a href="{{ route('academy.admin.soal.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #eef5fa; border-color: #cbdcf0 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-patch-question fs-4" style="color: #0f3b5c;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Bank Soal &amp; Import</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Quiz per bab &amp; ujian akhir</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #0f3b5c;"></i>
                    </a>

                    <a href="{{ route('academy.admin.sertifikat.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #f2f8f4; border-color: #cce3d4 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-award fs-4" style="color: #1b6e42;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Sertifikat Kelulusan</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Cetak &amp; rekap peserta lulus</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #1b6e42;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Progres & Sertifikat Peserta Terbaru -->
    <div class="academy-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-0">Aktivitas &amp; Kelulusan Peserta Terbaru</h5>
                <small class="text-muted">Ringkasan peserta yang sedang belajar atau telah lulus ujian akhir</small>
            </div>
            <a href="{{ route('academy.admin.peserta.index') }}" class="btn btn-sm btn-academy-outline">
                Lihat Semua Peserta <i class="bi-arrow-right ms-1"></i>
            </a>
        </div>

        @if($progressTerbaru->isEmpty())
            <div class="p-4 rounded-3 text-center" style="background-color: #f8fafc; border: 1px dashed #cbd5e1;">
                <p class="fw-semibold text-dark mb-1">Belum ada aktivitas peserta.</p>
                <p class="text-muted small mb-0">Data progres belajar dan nomor sertifikat peserta akan tampil otomatis di sini.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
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
                                        <span class="badge badge-academy-green">Lulus</span>
                                    @else
                                        <span class="badge badge-academy-muted">Belajar</span>
                                    @endif
                                </td>
                                <td><code>{{ $p->nomor_sertifikat ?? '-' }}</code></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
