<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Daftar Sertifikat - Al Futuh Online Academy</title>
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
                <a href="{{ route('academy.kelas-saya') }}" class="btn btn-sm btn-outline-primary" style="min-height: 40px; display: inline-flex; align-items: center;">Kelas Saya</a>
                <form action="{{ route('academy.logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger" style="min-height: 40px;">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main class="container px-3 px-md-4 py-3 py-md-5 flex-grow-1" style="max-width: 1120px;">
        <h1 class="h3 fw-bold mb-3 mb-md-4">Daftar Sertifikat</h1>

        @if($sertifikatList->isEmpty())
            <div class="bg-white border rounded-4 p-4 p-md-5 text-center">
                <i class="bi-award fs-1 text-muted d-block mb-2" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-3">Belum Ada Sertifikat</h2>
                <a href="{{ route('academy.kelas-saya') }}" class="btn btn-academy px-4">Kembali ke Kelas Saya</a>
            </div>
        @else
            <div class="row g-3 g-md-4">
                @foreach($sertifikatList as $item)
                    @php $m = $item->materi; @endphp
                    @if($m)
                        <div class="col-12 col-md-6 col-lg-4">
                            <div class="bg-white border rounded-4 p-3 p-md-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-2">
                                        <span class="small fw-semibold text-muted">{{ $m->jenjang->nama_jenjang ?? 'Academy' }}</span>
                                        @if($item->sertifikat_status === 'disetujui')
                                            <span class="badge bg-success-subtle text-success">Terbit</span>
                                        @elseif($item->sertifikat_status === 'menunggu')
                                            <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu</span>
                                        @elseif($item->sertifikat_status === 'ditolak')
                                            <span class="badge bg-danger-subtle text-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">Belum Ajukan</span>
                                        @endif
                                    </div>
                                    <h2 class="h5 fw-bold mb-2">{{ $m->judul }}</h2>
                                    <div class="small text-muted mb-3">
                                        <div><strong>Nama:</strong> {{ $item->nama_peserta }}</div>
                                        @if($item->skor_ujian_akhir !== null)
                                            <div><strong>Skor:</strong> {{ $item->skor_ujian_akhir }}</div>
                                        @endif
                                        @if($item->nomor_sertifikat)
                                            <div><strong>Nomor:</strong> <code>{{ $item->nomor_sertifikat }}</code></div>
                                        @endif
                                        @if($item->sertifikat_status === 'ditolak' && $item->catatan_sertifikat)
                                            <div class="text-danger mt-1"><strong>Catatan:</strong> {{ $item->catatan_sertifikat }}</div>
                                        @endif
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    @if($item->isSertifikatDisetujui())
                                        <a href="{{ route('academy.sertifikat', $m->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-success fw-semibold" style="min-height: 44px; display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem;">
                                            <i class="bi-file-earmark-pdf" aria-hidden="true"></i> Unduh Sertifikat PDF
                                        </a>
                                    @elseif($item->sertifikat_status === 'menunggu')
                                        <button type="button" class="btn btn-light border text-muted" style="min-height: 44px;" disabled>Menunggu Persetujuan Admin</button>
                                    @else
                                        <a href="{{ route('academy.belajar', ['materi' => $m->id, 'mode' => 'ujian']) }}" class="btn btn-academy">
                                            {{ $item->sertifikat_status === 'ditolak' ? 'Perbaiki & Ajukan Ulang' : 'Simpan Nama & Ajukan' }}
                                        </a>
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
            <div class="small" style="color: #94a3b8;">Daftar Sertifikat</div>
        </div>
    </footer>

    <!-- Bottom Navigation Khusus Mobile -->
    <nav class="mobile-bottom-bar d-md-none" aria-label="Navigasi bawah mobile">
        <a href="{{ route('academy.home') }}" class="mobile-bottom-item">
            <i class="bi-grid" aria-hidden="true"></i>
            <span>Katalog</span>
        </a>
        <a href="{{ route('academy.kelas-saya') }}" class="mobile-bottom-item">
            <i class="bi-journal-check" aria-hidden="true"></i>
            <span>Kelas Saya</span>
        </a>
        <a href="{{ route('academy.sertifikat-saya') }}" class="mobile-bottom-item active" aria-current="page">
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
