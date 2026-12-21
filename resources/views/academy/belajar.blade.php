<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>{{ $materi->judul }} - Al Futuh Online Academy</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --academy-navy: #0f3b5c;
            --academy-navy-deep: #0b2438;
            --academy-navy-soft: #eef5fa;
            --academy-gold: #c98a1c;
            --border-subtle: #e2e8f0;
        }
        html, body {
            min-height: 100%;
            margin: 0;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f7fa;
            color: #334155;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            -webkit-overflow-scrolling: touch;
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
            border-radius: 0.5rem;
            padding: 0.7rem 0.85rem;
            min-height: 44px;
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
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        .btn-academy:hover {
            background-color: var(--academy-navy-deep);
            color: #ffffff;
        }
        .btn-academy-outline {
            background-color: #ffffff;
            color: var(--academy-navy);
            border: 1.5px solid #cbdcf0;
            font-weight: 600;
            min-height: 44px;
            border-radius: 0.5rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        .btn-academy-outline:hover {
            background-color: var(--academy-navy-soft);
            border-color: var(--academy-navy);
            color: var(--academy-navy-deep);
        }
        .quiz-option-row {
            border: 1px solid var(--border-subtle);
            border-radius: 0.5rem;
            padding: 0.65rem 0.85rem;
            margin-bottom: 0.45rem;
            display: flex;
            align-items: flex-start;
            gap: 0.6rem;
            min-height: 44px;
            transition: border-color 0.15s ease, background-color 0.15s ease;
        }
        .quiz-option-row:hover {
            border-color: var(--academy-navy);
            background-color: var(--academy-navy-soft);
        }
        .academy-footer {
            background-color: #071928;
            color: #cbd5e1;
            padding: 1.35rem 0;
            font-size: 0.84rem;
            border-top: 3px solid var(--academy-gold);
            margin-top: auto;
        }
        .video-embed-wrap {
            position: relative;
            display: block;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%;
            background-color: #000000;
            border-radius: 0.75rem;
            overflow: hidden;
            border: 1px solid var(--border-subtle);
        }
        .video-embed-wrap iframe {
            position: absolute !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            bottom: 0 !important;
            width: 100% !important;
            height: 100% !important;
            max-width: none !important;
            max-height: none !important;
            border: 0 !important;
            display: block !important;
        }
        /* Mobile Bottom Bar */
        .mobile-bottom-bar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1030;
            background-color: #ffffff;
            border-top: 1px solid var(--border-subtle);
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            padding-top: 0.35rem;
            padding-bottom: max(0.35rem, env(safe-area-inset-bottom));
        }
        .mobile-bottom-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 0.15rem;
            min-height: 52px;
            font-size: 0.72rem;
            font-weight: 600;
            color: #64748b;
            text-decoration: none;
            background: transparent;
            border: none;
            width: 100%;
            padding: 0.2rem;
        }
        .mobile-bottom-item i { font-size: 1.2rem; line-height: 1; }
        .mobile-bottom-item.active { color: var(--academy-navy); font-weight: 700; }
        .mobile-bottom-item.item-danger { color: #b91c1c; }

        @media (max-width: 991.98px) {
            .materi-content-card {
                padding: 1.15rem !important;
            }
        }
        @media (max-width: 767.98px) {
            body {
                padding-bottom: calc(68px + env(safe-area-inset-bottom));
            }
            .academy-footer {
                padding: 1.25rem 0;
            }
        }
        @media (max-width: 575.98px) {
            .video-embed-wrap {
                border-radius: 0.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="bg-white border-bottom sticky-top">
        <div class="container px-3 px-md-4 py-2 d-flex align-items-center justify-content-between gap-2" style="max-width: 1160px;">
            <div class="d-flex align-items-center gap-2 min-w-0">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="38" height="38" class="rounded-circle border flex-shrink-0" style="object-fit: cover;">
                <div class="min-w-0">
                    <div class="font-heading fw-bold lh-sm text-truncate" style="color: var(--academy-navy-deep); font-size: 0.98rem;">{{ $materi->judul }}</div>
                    <small class="text-muted d-block lh-1 text-truncate" style="font-size: 0.72rem;">{{ $materi->jenjang->nama_jenjang ?? 'Online Academy' }}</small>
                </div>
            </div>
            <a href="{{ !empty($peserta) ? route('academy.kelas-saya') : route('academy.home') }}" class="btn btn-outline-secondary btn-sm fw-semibold flex-shrink-0" style="min-height: 40px; display: inline-flex; align-items: center; gap: 0.35rem;">
                <i class="bi-arrow-left" aria-hidden="true"></i>
                <span class="d-none d-sm-inline">Kembali</span>
            </a>
        </div>
    </header>

    <main class="container px-3 px-md-4 py-3 py-md-4 flex-grow-1" style="max-width: 1160px;">
        @if(session('success'))
            <div class="alert alert-success border-0 mb-3 small" role="alert">
                <i class="bi-check-circle-fill me-2" aria-hidden="true"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 mb-3 small" role="alert">
                <i class="bi-exclamation-triangle-fill me-2" aria-hidden="true"></i>{{ session('error') }}
            </div>
        @endif

        <div class="row g-3 g-lg-4 align-items-start">
            <!-- Sidebar Kurikulum (Collapsible di Mobile, selalu tampil di Desktop) -->
            <aside class="col-lg-4">
                <button type="button"
                        class="btn btn-academy-outline w-100 d-lg-none justify-content-between mb-2 px-3"
                        data-bs-toggle="collapse"
                        data-bs-target="#daftarMateriCollapse"
                        aria-expanded="false"
                        aria-controls="daftarMateriCollapse">
                    <span><i class="bi-list-ul me-2" aria-hidden="true"></i>Daftar Materi &amp; Progres</span>
                    <i class="bi-chevron-down" aria-hidden="true"></i>
                </button>

                <div class="collapse d-lg-block" id="daftarMateriCollapse">
                    <div class="bg-white border rounded-4 p-3">
                        @if(!empty($isQuizOnly))
                            <h2 class="h6 fw-bold text-uppercase text-muted px-2 mb-3">Mode Hanya Quiz</h2>
                            <div class="nav-bab-item active">
                                <span><i class="bi-patch-question me-1" aria-hidden="true"></i> Soal Quiz</span>
                            </div>
                        @elseif(!empty($isTeleconference))
                            <h2 class="h6 fw-bold text-uppercase text-muted px-2 mb-3">Kelas Teleconference</h2>
                            @if($materi->link_teleconference)
                                <a href="{{ $materi->link_teleconference }}" target="_blank" rel="noopener noreferrer"
                                   class="btn btn-warning w-100 mb-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px;">
                                    <i class="bi-camera-video" aria-hidden="true"></i>
                                    <span>Gabung Teleconference</span>
                                </a>
                            @endif
                            <div class="small text-muted px-2">
                                @if($materi->jadwal_teleconference)
                                    <div class="mb-1"><strong>Jadwal:</strong> {{ $materi->jadwal_teleconference->translatedFormat('d M Y, H:i') }} WIB</div>
                                @endif
                                <div>{{ $materi->soalUjianAkhir->isNotEmpty() ? 'Tersedia quiz evaluasi opsional.' : 'Tidak ada bab atau quiz tambahan.' }}</div>
                            </div>
                        @else
                            <h2 class="h6 fw-bold text-uppercase text-muted px-2 mb-2">Alur Materi</h2>

                            @if($babList->isEmpty())
                                <p class="small text-muted px-2 mb-0">Belum ada bab pelajaran yang dibuka.</p>
                            @else
                                @foreach($babList as $b)
                                    @php
                                        $isUnlocked = $babAccessMap[$b->id] ?? true;
                                        $babQuizPassed = $b->soalQuiz->isEmpty() || (isset($progress->skor_quiz[$b->id]) && (int) $progress->skor_quiz[$b->id] >= ($passingGrade ?? 70));
                                        $isDone = in_array($b->id, $babSelesaiIds) && $babQuizPassed;
                                        $isBabActive = ($mode === 'bab' && $activeBab && $activeBab->id === $b->id);
                                        $isQuizActive = ($mode === 'quiz' && $activeBab && $activeBab->id === $b->id);
                                    @endphp
                                    @if($isUnlocked)
                                        <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'bab' => $b->id]) }}"
                                           class="nav-bab-item {{ $isBabActive ? 'active' : '' }}">
                                            <span>Bab {{ $b->urutan }}: {{ $b->judul }}</span>
                                            @if($isDone)
                                                <i class="bi-check-circle-fill {{ $isBabActive ? 'text-warning' : 'text-success' }}" aria-label="Selesai"></i>
                                            @endif
                                        </a>
                                        @if($b->soalQuiz->isNotEmpty())
                                            <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'bab' => $b->id, 'mode' => 'quiz']) }}"
                                               class="nav-bab-item ms-3 py-2 {{ $isQuizActive ? 'active' : '' }}" style="font-size: 0.82rem; min-height: 40px;">
                                                <span><i class="bi-patch-question me-1" aria-hidden="true"></i> Quiz Bab {{ $b->urutan }}</span>
                                                @if(isset($progress->skor_quiz[$b->id]))
                                                    <span class="badge {{ $isQuizActive ? 'bg-light text-dark' : ((int) $progress->skor_quiz[$b->id] >= ($passingGrade ?? 70) ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis') }}">{{ $progress->skor_quiz[$b->id] }}</span>
                                                @endif
                                            </a>
                                        @endif
                                    @else
                                        <div class="nav-bab-item text-muted" style="background-color: #f8fafc; cursor: not-allowed; opacity: 0.78;" aria-disabled="true">
                                            <span><i class="bi-lock me-1" aria-hidden="true"></i> Bab {{ $b->urutan }}: {{ $b->judul }}</span>
                                        </div>
                                    @endif
                                @endforeach
                            @endif

                            @if(!empty($hasSertifikat))
                                <hr class="my-3">
                                @if($canAccessUjian)
                                    <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian']) }}"
                                       class="nav-bab-item {{ $mode === 'ujian' ? 'active' : '' }}">
                                        <span><i class="bi-award me-1" aria-hidden="true"></i> Ujian Akhir &amp; Sertifikat</span>
                                        @if($progress->isSertifikatDisetujui())
                                            <i class="bi-patch-check-fill text-warning" aria-label="Sertifikat terbit"></i>
                                        @endif
                                    </a>
                                @else
                                    <div class="nav-bab-item text-muted" style="background-color: #f8fafc; cursor: not-allowed;">
                                        <span><i class="bi-lock me-1" aria-hidden="true"></i> Ujian Akhir (Selesaikan semua bab)</span>
                                    </div>
                                @endif

                                @if($progress->isSertifikatDisetujui())
                                    <a href="{{ route('academy.sertifikat', $materi->id) }}" target="_blank" rel="noopener noreferrer"
                                       class="btn btn-success w-100 mt-3 fw-bold d-inline-flex align-items-center justify-content-center gap-2" style="min-height: 44px;">
                                        <i class="bi-file-earmark-pdf" aria-hidden="true"></i>
                                        <span>Unduh Sertifikat PDF</span>
                                    </a>
                                @elseif($progress->sertifikat_status === 'menunggu')
                                    <div class="small text-center mt-3 p-2 rounded-3" style="background-color: #fef8eb; border: 1px solid #f3dfb3; color: #8a5a08;">
                                        <i class="bi-clock-history me-1" aria-hidden="true"></i> Sertifikat menunggu persetujuan admin
                                    </div>
                                @endif
                            @endif
                        @endif
                    </div>
                </div>
            </aside>

            <!-- Konten Utama -->
            <section class="col-lg-8">
                @if(!empty($isTeleconference))
                    <div class="bg-white border rounded-4 p-4 materi-content-card mb-3" style="border-top: 4px solid var(--academy-gold) !important;">
                        <h1 class="h4 fw-bold mb-2">{{ $materi->judul }}</h1>
                        @if($materi->deskripsi)
                            <p class="small text-muted mb-3">{{ $materi->deskripsi }}</p>
                        @endif
                        <div class="p-3 rounded-3 mb-3 small" style="background-color: #fef8eb; border: 1px solid #f3dfb3;">
                            <strong>Jadwal Sesi Live:</strong> {{ $materi->jadwal_teleconference ? $materi->jadwal_teleconference->translatedFormat('d M Y, H:i') . ' WIB' : 'Jadwal menyusul' }}
                        </div>
                        @if($materi->link_teleconference)
                            <a href="{{ $materi->link_teleconference }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy w-100 w-sm-auto px-4">
                                <i class="bi-camera-video" aria-hidden="true"></i>
                                <span>Gabung Link Teleconference</span>
                            </a>
                        @else
                            <div class="alert alert-light border small mb-0">Tautan teleconference belum dicantumkan oleh admin.</div>
                        @endif
                    </div>
                @endif

                @if($mode === 'quiz' && $activeBab && $activeBab->soalQuiz->isNotEmpty())
                    <!-- HALAMAN QUIZ BAB TERSENDIRI -->
                    <div class="bg-white border rounded-4 p-4 materi-content-card mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" class="btn btn-sm btn-academy-outline px-3" style="min-height: 40px;">
                                <i class="bi-arrow-left" aria-hidden="true"></i>
                                <span>Kembali ke Materi Bab {{ $activeBab->urutan }}</span>
                            </a>
                            @if(isset($progress->skor_quiz[$activeBab->id]))
                                <span class="badge bg-info-subtle text-info-emphasis px-3 py-2">Skor Terakhir: {{ $progress->skor_quiz[$activeBab->id] }}</span>
                            @endif
                        </div>

                        <h1 class="h4 fw-bold mb-1">Quiz Bab {{ $activeBab->urutan }}: {{ $activeBab->judul }}</h1>
                        <p class="small text-muted mb-3">
                            Nilai minimal lulus: <strong>{{ $passingGrade ?? $materi->passing_grade }}</strong>
                            @if(!empty($quizState))
                                &bull; {{ $quizState['reason'] }}
                            @endif
                        </p>

                        @if(!empty($quizState))
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @if($quizState['best_score'] !== null)
                                    <span class="badge {{ $quizState['is_passed'] ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning-emphasis' }} px-3 py-2">
                                        Nilai Terbaik: {{ $quizState['best_score'] }}
                                    </span>
                                @endif
                                @if($quizState['is_perfect'])
                                    <span class="badge bg-success px-3 py-2">Nilai Sempurna (Terkunci)</span>
                                @elseif($quizState['is_passed'])
                                    <span class="badge bg-info-subtle text-info-emphasis px-3 py-2">
                                        Sisa Perbaikan: {{ $quizState['sisa_perbaikan'] }} / {{ $quizState['max_perbaikan'] }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary px-3 py-2">Remidi: Tanpa Batas</span>
                                @endif
                            </div>
                        @endif

                        @if(session('quiz_result'))
                            @php $qr = session('quiz_result'); @endphp
                            <div class="alert {{ !empty($qr['lulus']) ? 'alert-success' : 'alert-warning' }} mb-4">
                                <div class="fw-bold mb-1">
                                    Hasil Quiz: Skor {{ $qr['skor'] }} ({{ $qr['benar'] }} dari {{ $qr['total'] }} soal benar)
                                </div>
                                @if(!empty($qr['lulus']))
                                    <div class="small mb-2">Selamat, Anda lulus Quiz Bab {{ $activeBab->urutan }}. Bab berikutnya sudah dapat dibuka.</div>
                                    <form action="{{ route('academy.bab.selesai', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm fw-semibold px-3" style="min-height: 40px;">
                                            Lanjut ke Materi Berikutnya
                                        </button>
                                    </form>
                                @else
                                    <div class="small mb-0">Nilai belum mencapai batas minimal ({{ $qr['passing_grade'] }}). Anda dapat mengulang (remidi) tanpa batas sampai lulus.</div>
                                @endif
                            </div>
                        @endif

                        @if(empty($quizState) || $quizState['can_attempt'])
                            <form action="{{ route('academy.quiz.submit', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST">
                                @csrf
                                @foreach($activeBab->soalQuiz as $idx => $soal)
                                    <div class="border rounded-3 p-3 mb-3">
                                        <div class="fw-bold mb-2">{{ $idx + 1 }}. {{ $soal->pertanyaan }}</div>
                                        @foreach($soal->opsi_list as $huruf => $teksOpsi)
                                            <label class="quiz-option-row" for="q_{{ $soal->id }}_{{ $huruf }}">
                                                <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}" id="q_{{ $soal->id }}_{{ $huruf }}" required>
                                                <span class="small"><strong>{{ $huruf }}.</strong> {{ $teksOpsi }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach
                                <div class="d-grid d-sm-flex justify-content-sm-end gap-2">
                                    <button type="submit" class="btn btn-academy px-4">
                                        <i class="bi-send-check" aria-hidden="true"></i>
                                        <span>{{ (!empty($quizState) && $quizState['is_passed']) ? 'Kirim Perbaikan Nilai' : 'Kirim Jawaban Quiz' }}</span>
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="p-4 rounded-3 text-center" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                                <i class="bi-check-circle-fill text-success fs-2 d-block mb-2" aria-hidden="true"></i>
                                <div class="fw-bold text-dark mb-1">{{ $quizState['reason'] }}</div>
                                <p class="small text-muted mb-3">Nilai terbaik yang tercatat: <strong>{{ $quizState['best_score'] }}</strong></p>
                                <form action="{{ route('academy.bab.selesai', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success fw-semibold px-4" style="min-height: 44px;">
                                        Lanjut ke Materi Berikutnya
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                @elseif($mode === 'ujian' && $canAccessUjian && $materi->soalUjianAkhir->isNotEmpty())
                    <!-- HALAMAN UJIAN AKHIR / QUIZ TELECONFERENCE / HANYA QUIZ -->
                    <div class="bg-white border rounded-4 p-4 materi-content-card mb-3">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <h1 class="h4 fw-bold mb-1">
                                    @if(!empty($isQuizOnly))
                                        Quiz: {{ $materi->judul }}
                                    @elseif(!empty($isTeleconference))
                                        Quiz Evaluasi Teleconference
                                    @else
                                        Ujian Akhir: {{ $materi->judul }}
                                    @endif
                                </h1>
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
                                    Hasil: Skor {{ $res['skor'] }} ({{ $res['benar'] }} dari {{ $res['total'] }} soal benar)
                                </div>
                                @if($res['lulus'])
                                    <div class="small mt-1">
                                        @if(!empty($hasSertifikat))
                                            Alhamdulillah, Anda lulus! Silakan simpan data nama Anda di bawah untuk mengajukan sertifikat ke admin.
                                        @else
                                            Alhamdulillah, Anda telah lulus quiz dengan baik!
                                        @endif
                                    </div>
                                @else
                                    <div class="small mt-1">Nilai belum mencapai batas kelulusan ({{ $res['passing_grade'] }}). Silakan ulangi quiz.</div>
                                @endif
                            </div>
                        @endif

                        <!-- Blok Sertifikat: HANYA tampil jika tipe website & memiliki Ujian Akhir -->
                        @if(!empty($hasSertifikat))
                            @if($progress->isSertifikatDisetujui())
                                <div class="p-4 rounded-3 mb-4 text-center" style="background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                                    <h2 class="h5 fw-bold text-success mb-1">Sertifikat Telah Disetujui Admin</h2>
                                    <p class="small text-muted mb-3">Atas nama <strong>{{ $progress->nama_peserta }}</strong> &bull; Nomor: <code>{{ $progress->nomor_sertifikat }}</code></p>
                                    <a href="{{ route('academy.sertifikat', $materi->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-bold px-4" style="min-height: 44px;">
                                        <i class="bi-download me-2" aria-hidden="true"></i> Unduh Sertifikat PDF
                                    </a>
                                </div>
                            @elseif($progress->sertifikat_status === 'menunggu')
                                <div class="p-4 rounded-3 mb-4" style="background-color: #fef8eb; border: 1px solid #f3dfb3;">
                                    <h2 class="h6 fw-bold mb-1" style="color: #8a5a08;">Pengajuan Sertifikat Menunggu Persetujuan Admin</h2>
                                    <p class="small text-muted mb-0">Nama yang diajukan: <strong>{{ $progress->nama_peserta }}</strong>.</p>
                                </div>
                            @elseif($progress->lulus_ujian)
                                <div class="p-4 rounded-3 mb-4" style="background-color: #eef5fa; border: 1px solid #cbdcf0;">
                                    <h2 class="h6 fw-bold mb-1" style="color: var(--academy-navy-deep);">Ajukan Sertifikat</h2>
                                    @if($progress->sertifikat_status === 'ditolak')
                                        <div class="alert alert-danger small py-2 px-3 mb-3">
                                            Pengajuan sebelumnya ditolak. {{ $progress->catatan_sertifikat ? 'Catatan: ' . $progress->catatan_sertifikat : '' }}
                                        </div>
                                    @else
                                        <p class="small text-muted mb-3">Pastikan nama lengkap Anda benar sebelum dikirim untuk persetujuan admin.</p>
                                    @endif
                                    <form action="{{ route('academy.sertifikat.ajukan', $materi->id) }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="namaAjukan" class="form-label fw-bold small">Nama Lengkap Tercetak di Sertifikat <span class="text-danger">*</span></label>
                                            <input type="text" name="nama_peserta" id="namaAjukan" class="form-control" value="{{ old('nama_peserta', $progress->nama_peserta) }}" required style="min-height: 44px;">
                                        </div>
                                        <button type="submit" class="btn btn-academy w-100 w-sm-auto px-4">Simpan Nama &amp; Ajukan Sertifikat</button>
                                    </form>
                                </div>
                            @endif
                        @endif

                        @if(!$progress->lulus_ujian)
                            <form action="{{ route('academy.ujian.submit', $materi->id) }}" method="POST">
                                @csrf
                                <div class="mb-4">
                                    <label for="namaPeserta" class="form-label fw-bold small">Nama Lengkap Peserta <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_peserta" id="namaPeserta" class="form-control" value="{{ old('nama_peserta', $progress->nama_peserta) }}" required style="min-height: 44px;">
                                </div>

                                @foreach($materi->soalUjianAkhir as $idx => $soal)
                                    <div class="border rounded-3 p-3 mb-3">
                                        <div class="fw-bold mb-2">{{ $idx + 1 }}. {{ $soal->pertanyaan }}</div>
                                        @foreach($soal->opsi_list as $huruf => $teksOpsi)
                                            <label class="quiz-option-row" for="u_{{ $soal->id }}_{{ $huruf }}">
                                                <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="jawaban[{{ $soal->id }}]" value="{{ $huruf }}" id="u_{{ $soal->id }}_{{ $huruf }}" required>
                                                <span class="small"><strong>{{ $huruf }}.</strong> {{ $teksOpsi }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach

                                <div class="d-grid d-sm-flex justify-content-sm-end">
                                    <button type="submit" class="btn btn-academy px-4">
                                        <i class="bi-send-check" aria-hidden="true"></i>
                                        <span>Kirim Jawaban</span>
                                    </button>
                                </div>
                            </form>
                        @else
                            <div class="p-3 rounded-3 text-center small text-muted" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <i class="bi-lock me-1" aria-hidden="true"></i>
                                Anda sudah lulus (Skor: <strong>{{ $progress->skor_ujian_akhir ?? '-' }}</strong>). Ujian/quiz ini sudah terkunci dan tidak dapat dikerjakan ulang.
                            </div>
                        @endif
                    </div>
                @elseif($activeBab)
                    <!-- HALAMAN MATERI BAB (TANPA FORM QUIZ LANGSUNG) -->
                    <div class="bg-white border rounded-4 p-4 materi-content-card mb-3">
                        <span class="badge mb-2" style="background-color: var(--academy-navy-soft); color: var(--academy-navy);">
                            Bab {{ $activeBab->urutan }}
                        </span>
                        <h1 class="h4 fw-bold mb-3">{{ $activeBab->judul }}</h1>

                        @if($activeBab->youtube_embed_url)
                            <div class="video-embed-wrap mb-3 mb-md-4">
                                <iframe src="{{ $activeBab->youtube_embed_url }}"
                                        width="560"
                                        height="315"
                                        title="Video pembelajaran {{ $activeBab->judul }}"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                        referrerpolicy="strict-origin-when-cross-origin"
                                        allowfullscreen></iframe>
                            </div>
                        @endif

                        @if($activeBab->deskripsi)
                            <div class="mb-3 mb-md-4" style="line-height: 1.75; font-size: 0.96rem;">
                                {!! nl2br(e($activeBab->deskripsi)) !!}
                            </div>
                        @endif

                        @if($activeBab->file_pdf)
                            <div class="p-3 rounded-3 mb-3 mb-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div class="small fw-semibold">
                                    <i class="bi-file-earmark-pdf text-danger fs-5 me-2 align-middle" aria-hidden="true"></i>
                                    Modul PDF Bab {{ $activeBab->urutan }}
                                </div>
                                <a href="{{ $activeBab->pdf_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-academy-outline px-3">
                                    <i class="bi-download" aria-hidden="true"></i>
                                    <span>Buka / Unduh PDF</span>
                                </a>
                            </div>
                        @endif

                        <!-- Aksi Bawah Bab: Tombol ke Halaman Quiz tersendiri + Tandai Selesai -->
                        @php
                            $perluLulusQuiz = $activeBab->soalQuiz->isNotEmpty() && (empty($quizState) || !$quizState['is_passed']);
                        @endphp
                        <div class="pt-3 border-top d-flex flex-column flex-sm-row justify-content-between align-items-stretch align-items-sm-center gap-2">
                            @if($activeBab->soalQuiz->isNotEmpty())
                                <a href="{{ route('academy.belajar', ['materi' => $materi->id, 'bab' => $activeBab->id, 'mode' => 'quiz']) }}" class="btn {{ $perluLulusQuiz ? 'btn-academy' : 'btn-academy-outline' }} px-3">
                                    <i class="bi-patch-question" aria-hidden="true"></i>
                                    <span>
                                        Kerjakan Quiz Bab {{ $activeBab->urutan }}
                                        @if(isset($progress->skor_quiz[$activeBab->id]))
                                            ({{ $progress->skor_quiz[$activeBab->id] }})
                                        @endif
                                    </span>
                                </a>
                            @else
                                <span></span>
                            @endif

                            @if($perluLulusQuiz && empty($isAdminPreview))
                                <span class="small text-muted text-sm-end">
                                    <i class="bi-lock me-1" aria-hidden="true"></i>Lulus quiz (≥ {{ $passingGrade ?? $materi->passing_grade }}) untuk membuka bab berikutnya.
                                </span>
                            @else
                                <form action="{{ route('academy.bab.selesai', ['materi' => $materi->id, 'bab' => $activeBab->id]) }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="btn btn-success fw-semibold w-100 w-sm-auto px-4" style="min-height: 44px; border-radius: 0.5rem;">
                                        <i class="bi-check-circle me-1" aria-hidden="true"></i>
                                        <span>Tandai Selesai &amp; Lanjut</span>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @elseif(empty($isTeleconference))
                    <div class="bg-white border rounded-4 p-4 p-md-5 text-center">
                        <p class="fw-bold mb-1">Belum ada materi yang tersedia.</p>
                        <p class="text-muted small mb-0">Silakan kembali lagi sesuai jadwal yang ditetapkan admin.</p>
                    </div>
                @endif
            </section>
        </div>
    </main>

    <footer class="academy-footer">
        <div class="container px-3 px-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2" style="max-width: 1160px;">
            <div>
                <div class="fw-semibold text-white">Al Futuh Online Academy</div>
                <div class="small" style="color: #94a3b8;">&copy; {{ date('Y') }} Sekolah Islam Al Futuh, Semin, Gunungkidul.</div>
            </div>
            <div class="small" style="color: #94a3b8;">Ruang Belajar</div>
        </div>
    </footer>

    <!-- Bottom Navigation Khusus Mobile -->
    <nav class="mobile-bottom-bar d-md-none" aria-label="Navigasi bawah mobile">
        <a href="{{ route('academy.home') }}" class="mobile-bottom-item">
            <i class="bi-grid" aria-hidden="true"></i>
            <span>Katalog</span>
        </a>
        @if(!empty($peserta))
            <a href="{{ route('academy.kelas-saya') }}" class="mobile-bottom-item active">
                <i class="bi-journal-check" aria-hidden="true"></i>
                <span>Kelas Saya</span>
            </a>
            <a href="{{ route('academy.sertifikat-saya') }}" class="mobile-bottom-item">
                <i class="bi-award" aria-hidden="true"></i>
                <span>Sertifikat</span>
            </a>
        @else
            <a href="{{ route('academy.login') }}" class="mobile-bottom-item">
                <i class="bi-box-arrow-in-right" aria-hidden="true"></i>
                <span>Masuk</span>
            </a>
            <a href="{{ route('academy.register') }}" class="mobile-bottom-item">
                <i class="bi-person-plus" aria-hidden="true"></i>
                <span>Daftar</span>
            </a>
        @endif
        @if(!empty($babList) && $babList->isNotEmpty())
            <button type="button" class="mobile-bottom-item" id="btnBottomDaftarBab">
                <i class="bi-list-ul" aria-hidden="true"></i>
                <span>Daftar Bab</span>
            </button>
        @elseif(!empty($peserta))
            <form action="{{ route('academy.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="mobile-bottom-item item-danger">
                    <i class="bi-box-arrow-right" aria-hidden="true"></i>
                    <span>Keluar</span>
                </button>
            </form>
        @else
            <a href="{{ route('academy.home') }}" class="mobile-bottom-item">
                <i class="bi-arrow-left" aria-hidden="true"></i>
                <span>Kembali</span>
            </a>
        @endif
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var btnBab = document.getElementById('btnBottomDaftarBab');
            var collapseEl = document.getElementById('daftarMateriCollapse');
            if (btnBab && collapseEl) {
                btnBab.addEventListener('click', function () {
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                    if (window.bootstrap) {
                        bootstrap.Collapse.getOrCreateInstance(collapseEl).show();
                    } else {
                        collapseEl.classList.add('show');
                    }
                });
            }
        });
    </script>
</body>
</html>
