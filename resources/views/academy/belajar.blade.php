<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>{{ $materi->judul }} - Al Futuh Online Academy</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --academy-navy: #0f3b5c;
            --academy-navy-deep: #0b2438;
            --academy-navy-soft: #eef5fa;
            --academy-gold: #c98a1c;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
            color: #334155;
        }
        h1, h2, h3, h4, .font-heading {
            font-family: 'Outfit', sans-serif;
            color: #0f172a;
        }
        a[href], button, input, label { cursor: pointer; }
        input[type="text"] { cursor: text; }
        a:focus-visible, button:focus-visible, input:focus-visible {
            outline: 3px solid var(--academy-gold);
            outline-offset: 2px;
        }
        .nav-bab-item {
            border-radius: 0.65rem;
            padding: 0.7rem 0.85rem;
            text-decoration: none;
            color: #334155;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.5rem;
            font-weight: 600;
            font-size: 0.88rem;
            margin-bottom: 0.35rem;
            border: 1px solid transparent;
        }
        .nav-bab-item:hover {
            background-color: var(--academy-navy-soft);
            color: var(--academy-navy);
        }
        .nav-bab-item.active {
            background-color: var(--academy-navy);
            color: #ffffff;
        }
        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 1px solid var(--academy-navy);
            font-weight: 600;
            min-height: 44px;
            border-radius: 0.65rem;
        }
        .btn-academy:hover {
            background-color: var(--academy-navy-deep);
            color: #ffffff;
        }
    </style>
</head>
<body>
    <header class="bg-white border-bottom sticky-top">
        <div class="container px-4 py-2 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-2">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="38" height="38" class="rounded-circle border" style="object-fit: cover;">
                <div>
                    <div class="font-heading fw-bold lh-1" style="color: var(--academy-navy-deep);">{{ $materi->judul }}</div>
                    <small class="text-muted">{{ $materi->jenjang->nama_jenjang ?? 'Online Academy' }}</small>
                </div>
            </div>
            <a href="{{ route('academy.home') }}" class="btn btn-outline-secondary btn-sm fw-semibold" style="min-height: 38px; display: inline-flex; align-items: center;">
                <i class="bi-arrow-left me-1" aria-hidden="true"></i> Kembali ke Daftar Kelas
            </a>
        </div>
    </header>

    <main class="container px-4 py-4">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4" role="alert">
                <i class="bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm mb-4" role="alert">
                <i class="bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
            </div>
        @endif

        <div class="row g-4 align-items-start">
            <!-- Sidebar Kurikulum: Bab-bab -> Ujian Akhir -> Sertifikat -->
            <aside class="col-lg-4">
                <div class="bg-white border rounded-4 p-3 shadow-sm">
                    <h2 class="h6 fw-bold text-uppercase text-muted px-2 mb-3">Alur Materi</h2>

                    @if($babList->isEmpty())
                        <p class="small text-muted px-2">Belum ada bab pelajaran yang dibuka.</p>
                    @else
                        @foreach($babList as $b)
                            @php $isDone = in_array($b->id, $babSelesaiIds); @endphp
                            <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'bab' => $b->id]) }}"
                               class="nav-bab-item {{ ($mode !== 'ujian' && $activeBab && $activeBab->id === $b->id) ? 'active' : '' }}">
                                <span>Bab {{ $b->urutan }}: {{ $b->judul }}</span>
                                @if($isDone)
                                    <i class="bi-check-circle-fill {{ ($mode !== 'ujian' && $activeBab && $activeBab->id === $b->id) ? 'text-warning' : 'text-success' }}" aria-label="Selesai"></i>
                                @endif
                            </a>
                        @endforeach
                    @endif

                    <hr class="my-3">

                    @if($canAccessUjian)
                        <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian']) }}"
                           class="nav-bab-item {{ $mode === 'ujian' ? 'active' : '' }}">
                            <span><i class="bi-award me-1" aria-hidden="true"></i> Ujian Akhir &amp; Sertifikat</span>
                            @if($progress->lulus_ujian)
                                <i class="bi-patch-check-fill text-warning" aria-label="Lulus"></i>
                            @endif
                        </a>
                    @else
                        <div class="nav-bab-item text-muted" style="background-color: #f8fafc; cursor: not-allowed;">
                            <span><i class="bi-lock me-1" aria-hidden="true"></i> Ujian Akhir (Selesaikan semua bab)</span>
                        </div>
                    @endif

                    @if($progress->lulus_ujian)
                        <a href="{{ route('academy.sertifikat', $materi->id) }}" target="_blank" rel="noopener noreferrer"
                           class="btn btn-success w-100 mt-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px;">
                            <i class="bi-file-earmark-pdf" aria-hidden="true"></i>
                            <span>Unduh Sertifikat PDF</span>
                        </a>
                    @endif
                </div>
            </aside>

            <!-- Konten Utama -->
            <section class="col-lg-8">
                @if($mode === 'ujian' && $canAccessUjian)
                    <div class="bg-white border rounded-4 p-4 shadow-sm">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h1 class="h4 fw-bold mb-1">Ujian Akhir: {{ $materi->judul }}</h1>
                                <p class="text-muted small mb-0">Nilai minimal kelulusan: <strong>{{ $materi->passing_grade }}</strong></p>
                            </div>
                            @if($progress->lulus_ujian)
                                <span class="badge bg-success px-3 py-2">Lulus (Skor: {{ $progress->skor_ujian_akhir }})</span>
                            @endif
                        </div>

                        @if(session('ujian_result'))
                            @php $res = session('ujian_result'); @endphp
                            <div class="alert {{ $res['lulus'] ? 'alert-success' : 'alert-warning' }} mb-4">
                                <div class="fw-bold">
                                    Hasil Ujian Akhir: Skor {{ $res['skor'] }} ({{ $res['benar'] }} dari {{ $res['total'] }} soal benar)
                                </div>
                                @if($res['lulus'])
                                    <div class="small mt-1">Alhamdulillah, Anda dinyatakan lulus! Silakan unduh Sertifikat PDF Anda di bawah ini.</div>
                                @else
                                    <div class="small mt-1">Nilai belum mencapai batas kelulusan ({{ $res['passing_grade'] }}). Silakan ulangi ujian akhir.</div>
                                @endif
                            </div>
                        @endif

                        @if($progress->lulus_ujian)
                            <div class="p-4 rounded-3 mb-4 text-center" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                                <h2 class="h5 fw-bold text-success mb-1">Sertifikat Kelulusan Siap Diunduh</h2>
                                <p class="small text-muted mb-3">Atas nama <strong>{{ $progress->nama_peserta }}</strong> &bull; Nomor: <code>{{ $progress->nomor_sertifikat }}</code></p>
                                <a href="{{ route('academy.sertifikat', $materi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold px-4" style="min-height: 44px;">
                                    <i class="bi-download me-2" aria-hidden="true"></i> Unduh Sertifikat PDF
                                </a>
                            </div>
                        @endif

                        <form action="{{ route('academy.ujian.submit', $materi->id) }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="namaPeserta" class="form-label fw-bold small">Nama Lengkap untuk Tercetak di Sertifikat <span class="text-danger">*</span></label>
                                <input type="text" name="nama_peserta" id="namaPeserta" class="form-control" value="{{ old('nama_peserta', $progress->nama_peserta) }}" required style="min-height: 44px;">
                            </div>

                            @if($materi->soalUjianAkhir->isEmpty())
                                <p class="text-muted small">Belum ada butir soal ujian akhir. Klik tombol di bawah untuk mengonfirmasi penyelesaian materi dan menerbitkan sertifikat.</p>
                            @else
                                @foreach($materi->soalUjianAkhir as $idx => $soal)
                                    <div class="border rounded-3 p-3 mb-3">
                                        <div class="fw-bold mb-2">{{ $idx + 1 }}. {{ $soal->pertanyaan }}</div>
                                        @foreach($soal->opsi_list as $huruf => $teksOpsi)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}" id="u_{{ $soal->id }}_{{ $huruf }}" required>
                                                <label class="form-check-label small" for="u_{{ $soal->id }}_{{ $huruf }}">
                                                    <strong>{{ $huruf }}.</strong> {{ $teksOpsi }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif

                            <button type="submit" class="btn btn-academy px-4">
                                <i class="bi-send-check me-1" aria-hidden="true"></i> Kirim Jawaban Ujian Akhir
                            </button>
                        </form>
                    </div>
                @elseif($activeBab)
                    <div class="bg-white border rounded-4 p-4 shadow-sm mb-4">
                        <span class="badge mb-2" style="background-color: var(--academy-navy-soft); color: var(--academy-navy);">
                            Bab {{ $activeBab->urutan }}
                        </span>
                        <h1 class="h4 fw-bold mb-3">{{ $activeBab->judul }}</h1>

                        @if($activeBab->youtube_embed_url)
                            <div class="ratio ratio-16x9 mb-4 rounded-3 overflow-hidden border">
                                <iframe src="{{ $activeBab->youtube_embed_url }}" title="Video pembelajaran {{ $activeBab->judul }}" allowfullscreen></iframe>
                            </div>
                        @endif

                        @if($activeBab->deskripsi)
                            <div class="mb-4" style="line-height: 1.75;">
                                {!! nl2br(e($activeBab->deskripsi)) !!}
                            </div>
                        @endif

                        @if($activeBab->file_pdf)
                            <div class="p-3 rounded-3 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="small fw-semibold">
                                    <i class="bi-file-earmark-pdf text-danger fs-5 me-2 align-middle" aria-hidden="true"></i>
                                    Modul PDF Bab {{ $activeBab->urutan }}
                                </div>
                                <a href="{{ $activeBab->pdf_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary fw-semibold">
                                    <i class="bi-download me-1" aria-hidden="true"></i> Buka / Unduh PDF
                                </a>
                            </div>
                        @endif

                        <!-- Quiz Bab jika ada -->
                        @if($activeBab->soalQuiz->isNotEmpty())
                            <hr class="my-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h2 class="h5 fw-bold mb-0">Quiz Bab {{ $activeBab->urutan }}</h2>
                                @if(isset($progress->skor_quiz[$activeBab->id]))
                                    <span class="badge bg-info-subtle text-info-emphasis">Skor Terakhir: {{ $progress->skor_quiz[$activeBab->id] }}</span>
                                @endif
                            </div>

                            @if(session('quiz_result'))
                                @php $qr = session('quiz_result'); @endphp
                                <div class="alert alert-info mb-3">
                                    <strong>Hasil Quiz:</strong> Skor {{ $qr['skor'] }} ({{ $qr['benar'] }} dari {{ $qr['total'] }} benar).
                                </div>
                            @endif

                            <form action="{{ route('academy.quiz.submit', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST" class="mb-3">
                                @csrf
                                @foreach($activeBab->soalQuiz as $idx => $soal)
                                    <div class="border rounded-3 p-3 mb-3">
                                        <div class="fw-bold mb-2">{{ $idx + 1 }}. {{ $soal->pertanyaan }}</div>
                                        @foreach($soal->opsi_list as $huruf => $teksOpsi)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input" type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}" id="q_{{ $soal->id }}_{{ $huruf }}" required>
                                                <label class="form-check-label small" for="q_{{ $soal->id }}_{{ $huruf }}">
                                                    <strong>{{ $huruf }}.</strong> {{ $teksOpsi }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                                <button type="submit" class="btn btn-academy">
                                    <i class="bi-check2-square me-1" aria-hidden="true"></i> Kirim Jawaban Quiz
                                </button>
                            </form>
                        @endif

                        <div class="pt-3 border-top d-flex justify-content-end">
                            <form action="{{ route('academy.bab.selesai', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-success fw-semibold px-4" style="min-height: 44px;">
                                    <i class="bi-check-circle me-1" aria-hidden="true"></i>
                                    <span>Tandai Selesai &amp; Lanjut</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="bg-white border rounded-4 p-5 text-center">
                        <p class="fw-bold mb-1">Belum ada bab pelajaran yang tersedia.</p>
                        <p class="text-muted small mb-0">Silakan kembali lagi sesuai jadwal yang ditetapkan admin.</p>
                    </div>
                @endif
            </section>
        </div>
    </main>
</body>
</html>
