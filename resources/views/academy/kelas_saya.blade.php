<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Kelas Saya - Al Futuh Online Academy</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --academy-navy: #0f3b5c;
            --academy-navy-deep: #0b2438;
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
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; color: #0f172a; }
        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: none;
            border-radius: 0.5rem;
            min-height: 44px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
        }
        .btn-academy:hover { background-color: var(--academy-navy-deep); color: #ffffff; }

        .academy-footer {
            background-color: #071928;
            color: #cbd5e1;
            padding: 1.5rem 0;
            font-size: 0.85rem;
            border-top: 3px solid var(--academy-gold);
            margin-top: auto;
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

        @media (max-width: 767.98px) {
            body {
                padding-bottom: calc(68px + env(safe-area-inset-bottom));
            }
            .academy-footer {
                padding: 1.25rem 0;
            }
        }
    </style>
</head>
<body>
    <header class="bg-white border-bottom py-2 sticky-top">
        <div class="container px-3 px-md-4 d-flex align-items-center justify-content-between gap-2" style="max-width: 1120px;">
            <a href="{{ route('academy.home') }}" class="d-flex align-items-center gap-2 text-decoration-none min-w-0">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="38" height="38" class="rounded-circle border flex-shrink-0" style="object-fit: cover;">
                <div class="min-w-0">
                    <div class="font-heading fw-bold lh-1 text-truncate" style="color: var(--academy-navy-deep);">Al Futuh Academy</div>
                    <div class="small text-muted lh-1 text-truncate" style="font-size: 0.72rem;">{{ $peserta->nama_lengkap }}</div>
                </div>
            </a>
            <div class="d-none d-md-flex align-items-center gap-2">
                <a href="{{ route('academy.home') }}" class="btn btn-sm btn-outline-secondary" style="min-height: 40px; display: inline-flex; align-items: center;">Katalog Kelas</a>
                <a href="{{ route('academy.sertifikat-saya') }}" class="btn btn-sm btn-outline-primary" style="min-height: 40px; display: inline-flex; align-items: center;">Sertifikat</a>
                <form action="{{ route('academy.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" style="min-height: 40px;">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container px-3 px-md-4 py-3 py-md-5 flex-grow-1" style="max-width: 1120px;">
        @if(session('success'))
            <div class="alert alert-success small py-2 px-3 rounded-3 mb-3" role="alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger small py-2 px-3 rounded-3 mb-3" role="alert">{{ session('error') }}</div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3 mb-md-4">
            <h1 class="h3 fw-bold mb-0">Kelas Saya</h1>
        </div>

        @if($pendaftaranList->isEmpty())
            <div class="bg-white border rounded-4 p-4 p-md-5 text-center">
                <i class="bi-journal-bookmark fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-3">Belum Ada Kelas Terdaftar</h2>
                <a href="{{ route('academy.home') }}" class="btn btn-academy px-4">Lihat Katalog Kelas</a>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach($pendaftaranList as $pd)
                    @php
                        $m = $pd->materi;
                        $prog = $m ? ($progressMap[$m->id] ?? null) : null;
                        $bisaSertifikat = $m && $m->hasSertifikat();
                    @endphp
                    @if($m)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="bg-white border rounded-4 p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span class="small fw-semibold text-muted">{{ $m->jenjang->nama_jenjang ?? 'Academy' }}</span>
                                        @if($pd->status === 'aktif')
                                            <span class="badge bg-success-subtle text-success">Aktif</span>
                                        @elseif($pd->status === 'pending')
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu Konfirmasi</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                        @endif
                                    </div>
                                    <h2 class="h5 fw-bold mb-2">{{ $m->judul }}</h2>
                                    <div class="small text-muted mb-3">
                                        @if($m->tipe_kelas === 'quiz')
                                            <div><i class="bi-key me-1" aria-hidden="true"></i> Hanya Quiz (Token)</div>
                                        @elseif($m->tipe_kelas === 'teleconference')
                                            <div><i class="bi-camera-video me-1" aria-hidden="true"></i> Kelas Teleconference</div>
                                        @else
                                            <div><i class="bi-laptop me-1" aria-hidden="true"></i> Kelas Website ({{ $m->bab->count() }} Bab)</div>
                                        @endif
                                        @if($prog && $prog->lulus_ujian && $m->tipe_kelas !== 'teleconference')
                                            <div class="text-success fw-semibold mt-1"><i class="bi-award me-1" aria-hidden="true"></i> Lulus (Skor {{ $prog->skor_ujian_akhir }})</div>
                                        @endif
                                    </div>

                                    @if($pd->status === 'aktif')
                                        @php
                                            $showProgress = false;
                                            $persenProgres = 0;
                                            $labelProgres = 'Progres Belajar';
                                            $hasUjianCount = (int) ($m->soal_ujian_akhir_count ?? 0) > 0;

                                            if ($m->tipe_kelas === 'website') {
                                                $showProgress = true;
                                                $babIdsMateri = $m->bab->pluck('id')->all();
                                                $totalStep = count($babIdsMateri) + ($hasUjianCount ? 1 : 0);
                                                $selesaiIds = ($prog && is_array($prog->bab_selesai_ids)) ? $prog->bab_selesai_ids : [];
                                                $selesaiStep = count(array_intersect($babIdsMateri, $selesaiIds));
                                                if ($hasUjianCount && $prog && $prog->lulus_ujian) {
                                                    $selesaiStep++;
                                                }
                                                $persenProgres = $totalStep > 0 ? (int) round(($selesaiStep / $totalStep) * 100) : 0;
                                                $labelProgres = $selesaiStep . ' / ' . $totalStep . ' Tahap';
                                            } elseif ($m->tipe_kelas === 'quiz' || ($m->tipe_kelas === 'teleconference' && $hasUjianCount)) {
                                                $showProgress = true;
                                                $persenProgres = ($prog && $prog->lulus_ujian) ? 100 : 0;
                                                $labelProgres = ($prog && $prog->lulus_ujian) ? 'Selesai' : 'Belum Selesai';
                                            }
                                            $persenProgres = min(100, max(0, $persenProgres));
                                        @endphp

                                        @if($showProgress)
                                            <div class="mb-3">
                                                <div class="d-flex justify-content-between align-items-center small mb-1">
                                                    <span class="text-muted fw-semibold">{{ $labelProgres }}</span>
                                                    <span class="fw-bold" style="color: {{ $persenProgres === 100 ? '#15803d' : 'var(--academy-navy)' }};">{{ $persenProgres }}%</span>
                                                </div>
                                                <div class="progress" style="height: 8px; background-color: #e2e8f0; border-radius: 999px;" role="progressbar" aria-valuenow="{{ $persenProgres }}" aria-valuemin="0" aria-valuemax="100" aria-label="Progres {{ $m->judul }}">
                                                    <div class="progress-bar" style="width: {{ $persenProgres }}%; background-color: {{ $persenProgres === 100 ? '#15803d' : 'var(--academy-navy)' }}; border-radius: 999px;"></div>
                                                </div>
                                            </div>
                                        @endif
                                    @endif
                                </div>

                                <div class="d-grid gap-2">
                                    <a href="{{ route('academy.belajar', $m->id) }}" class="btn btn-academy">
                                        {{ $pd->status === 'aktif' ? ($m->tipe_kelas === 'quiz' ? 'Kerjakan Quiz' : 'Buka Materi') : 'Lihat Status Pembayaran' }}
                                    </a>
                                    @if($bisaSertifikat && $prog && $prog->isSertifikatDisetujui())
                                        <a href="{{ route('academy.sertifikat', $m->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success fw-semibold" style="min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;">
                                            <i class="bi-file-earmark-pdf" aria-hidden="true"></i> Unduh Sertifikat
                                        </a>
                                    @elseif($bisaSertifikat && $prog && $prog->sertifikat_status === 'menunggu')
                                        <span class="badge bg-warning-subtle text-warning-emphasis py-2">Sertifikat menunggu persetujuan admin</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
    </main>

    <footer class="academy-footer">
        <div class="container px-3 px-md-4 d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-2" style="max-width: 1120px;">
            <div>
                <div class="fw-semibold text-white">Al Futuh Online Academy</div>
                <div class="small" style="color: #94a3b8;">&copy; {{ date('Y') }} Sekolah Islam Al Futuh, Semin, Gunungkidul.</div>
            </div>
            <div class="small" style="color: #94a3b8;">Portal Peserta</div>
        </div>
    </footer>

    <!-- Bottom Navigation Khusus Mobile -->
    <nav class="mobile-bottom-bar d-md-none" aria-label="Navigasi bawah mobile">
        <a href="{{ route('academy.home') }}" class="mobile-bottom-item">
            <i class="bi-grid" aria-hidden="true"></i>
            <span>Katalog</span>
        </a>
        <a href="{{ route('academy.kelas-saya') }}" class="mobile-bottom-item active" aria-current="page">
            <i class="bi-journal-check" aria-hidden="true"></i>
            <span>Kelas Saya</span>
        </a>
        <a href="{{ route('academy.sertifikat-saya') }}" class="mobile-bottom-item">
            <i class="bi-award" aria-hidden="true"></i>
            <span>Sertifikat</span>
        </a>
        <form action="{{ route('academy.logout') }}" method="POST" class="m-0">
            @csrf
            <button type="submit" class="mobile-bottom-item item-danger">
                <i class="bi-box-arrow-right" aria-hidden="true"></i>
                <span>Keluar</span>
            </button>
        </form>
    </nav>
</body>
</html>
