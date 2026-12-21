<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Akses Materi: {{ $materi->judul }} - Al Futuh Online Academy</title>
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
            --academy-navy-soft: #eef4f9;
            --academy-gold: #c98a1c;
            --academy-gold-soft: #fdf6e7;
            --academy-gold-text: #855606;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f5f7fa; color: #334155; }
        h1, h2, h3, .font-heading { font-family: 'Outfit', sans-serif; color: #0f172a; }
        .form-control { min-height: 44px; border-radius: 0.5rem; border-color: #cbd5e1; }
        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 1.5px solid var(--academy-navy);
            border-radius: 0.5rem;
            min-height: 46px;
            font-weight: 700;
        }
        .btn-academy:hover { background-color: var(--academy-navy-deep); border-color: var(--academy-navy-deep); color: #ffffff; }
        .method-card {
            border: 1.5px solid #cbd5e1;
            border-radius: 0.75rem;
            padding: 1rem;
            background: #ffffff;
        }
        .method-card.active {
            border-color: var(--academy-navy);
            background-color: var(--academy-navy-soft);
        }
        .method-card.disabled-qris {
            border-style: dashed;
            background-color: #f8fafc;
            opacity: 0.88;
        }
    </style>
</head>
<body>
    <header class="bg-white border-bottom py-2 sticky-top">
        <div class="container px-3 px-md-4 d-flex align-items-center justify-content-between gap-2" style="max-width: 920px;">
            <a href="{{ route('academy.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="38" height="38" class="rounded-circle border" style="object-fit: cover;">
                <span class="font-heading fw-bold" style="color: var(--academy-navy-deep);">Al Futuh Academy</span>
            </a>
            <a href="{{ route('academy.home') }}" class="btn btn-sm btn-outline-secondary" style="min-height: 40px; display: inline-flex; align-items: center;">
                <i class="bi-arrow-left me-1" aria-hidden="true"></i> Kembali
            </a>
        </div>
    </header>

    <main class="container px-3 px-md-4 py-4 py-md-5" style="max-width: 780px;">
        @if(session('success'))
            <div class="alert alert-success small py-2 px-3 rounded-3 mb-3" role="alert">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger small py-2 px-3 rounded-3 mb-3" role="alert">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger small py-2 px-3 rounded-3 mb-3" role="alert">
                @foreach($errors->all() as $err)
                    <div>{{ $err }}</div>
                @endforeach
            </div>
        @endif

        <!-- Ringkasan Materi -->
        <div class="bg-white border rounded-4 p-4 mb-4" style="border-top: 4px solid var(--academy-navy) !important;">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                <span class="small fw-semibold text-muted">{{ $materi->jenjang->nama_jenjang ?? 'Online Academy' }}</span>
                @if($materi->is_berbayar && (int) $materi->harga > 0)
                    <span class="badge px-3 py-2" style="background-color: var(--academy-gold-soft); color: var(--academy-gold-text); border: 1px solid #ebd19a;">
                        {{ $materi->harga_formatted }}
                    </span>
                @else
                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">Gratis</span>
                @endif
            </div>
            <h1 class="h4 fw-bold mb-2">{{ $materi->judul }}</h1>
            @if($materi->deskripsi)
                <p class="small text-muted mb-0">{{ $materi->deskripsi }}</p>
            @endif
        </div>

        @if(!$peserta)
            <!-- Belum Login sebagai Peserta Academy -->
            <div class="bg-white border rounded-4 p-4 text-center">
                <i class="bi-person-lock fs-2 d-block mb-2" style="color: var(--academy-navy);" aria-hidden="true"></i>
                <h2 class="h5 fw-bold mb-1">Daftar atau Masuk Terlebih Dahulu</h2>
                <p class="small text-muted mb-4 mx-auto" style="max-width: 440px;">
                    Untuk mengakses materi ini, Anda perlu memiliki akun peserta Al Futuh Online Academy.
                </p>
                <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
                    <a href="{{ route('academy.register', ['materi' => $materi->id]) }}" class="btn btn-academy px-4">
                        Daftar Akun Academy
                    </a>
                    <a href="{{ route('academy.login', ['materi' => $materi->id]) }}" class="btn btn-outline-secondary fw-semibold px-4" style="min-height: 46px; display: inline-flex; align-items: center; justify-content: center;">
                        Sudah Punya Akun? Masuk
                    </a>
                </div>
            </div>
        @elseif($pendaftaran && $pendaftaran->status === 'pending')
            <!-- Menunggu Konfirmasi Admin -->
            <div class="bg-white border rounded-4 p-4" style="border-left: 4px solid var(--academy-gold) !important;">
                <h2 class="h5 fw-bold mb-2" style="color: var(--academy-gold-text);">Pembayaran Sedang Diverifikasi</h2>
                <p class="small text-muted mb-3">
                    Terima kasih, <strong>{{ $peserta->nama_lengkap }}</strong>. Bukti transfer Anda telah diterima dan sedang menunggu konfirmasi dari Admin Academy.
                </p>
                <div class="p-3 rounded-3 small mb-3" style="background-color: #f8fafc; border: 1px solid #e2e8f0;">
                    <div><strong>Metode:</strong> Transfer Manual</div>
                    <div><strong>Nominal:</strong> Rp {{ number_format((int) $pendaftaran->nominal, 0, ',', '.') }}</div>
                    <div><strong>Pengirim:</strong> {{ $pendaftaran->nama_pengirim }} ({{ $pendaftaran->bank_pengirim }})</div>
                    <div><strong>Status:</strong> <span class="badge bg-warning-subtle text-warning-emphasis">Menunggu Konfirmasi</span></div>
                    @if($pendaftaran->bukti_url)
                        <div class="mt-2">
                            <a href="{{ $pendaftaran->bukti_url }}" target="_blank" rel="noopener noreferrer" class="fw-semibold text-decoration-none" style="color: var(--academy-navy);">
                                <i class="bi-file-earmark-image me-1" aria-hidden="true"></i> Lihat Bukti Transfer
                            </a>
                        </div>
                    @endif
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="{{ route('academy.kelas-saya') }}" class="btn btn-academy px-4">Lihat Kelas Saya</a>
                    <a href="https://wa.me/6285864480331?text={{ urlencode('Assalamu\'alaikum Admin Al Futuh Academy, saya ingin konfirmasi pembayaran materi: ' . $materi->judul . ' atas nama ' . $peserta->nama_lengkap) }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success fw-semibold" style="min-height: 46px; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <i class="bi-whatsapp" aria-hidden="true"></i> Konfirmasi via WhatsApp
                    </a>
                </div>
            </div>
        @elseif(!$materi->is_berbayar || (int) $materi->harga <= 0)
            <!-- Materi Gratis -->
            <div class="bg-white border rounded-4 p-4 text-center">
                <h2 class="h5 fw-bold mb-1">Materi Ini Gratis</h2>
                <p class="small text-muted mb-4">
                    Terdaftar sebagai <strong>{{ $peserta->nama_lengkap }}</strong>. Klik tombol di bawah untuk mulai mengakses materi.
                </p>
                <form action="{{ route('academy.materi.daftar', $materi->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-academy px-4">Daftar &amp; Mulai Akses Materi</button>
                </form>
            </div>
        @else
            <!-- Materi Berbayar: Pilihan Transfer Manual & QRIS (Belum Tersedia) -->
            <div class="bg-white border rounded-4 p-4">
                @if($pendaftaran && $pendaftaran->status === 'ditolak')
                    <div class="alert alert-danger small rounded-3 mb-4" role="alert">
                        <strong>Pembayaran sebelumnya ditolak.</strong>
                        @if($pendaftaran->catatan_admin)
                            <div>Catatan Admin: {{ $pendaftaran->catatan_admin }}</div>
                        @endif
                        <div>Silakan kirim ulang bukti transfer yang benar.</div>
                    </div>
                @endif

                <h2 class="h5 fw-bold mb-1">Pilih Metode Pembayaran</h2>
                <p class="small text-muted mb-3">Akses materi akan dibuka setelah admin mengonfirmasi pembayaran Anda.</p>

                <div class="row g-3 mb-4">
                    <div class="col-12 col-sm-6">
                        <div class="method-card active h-100">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-bold small" style="color: var(--academy-navy-deep);">
                                    <i class="bi-bank me-1" aria-hidden="true"></i> Transfer Manual
                                </span>
                                <span class="badge bg-success-subtle text-success">Tersedia</span>
                            </div>
                            <div class="small text-muted">Transfer ke rekening sekolah lalu unggah bukti transfer untuk verifikasi admin.</div>
                        </div>
                    </div>
                    <div class="col-12 col-sm-6">
                        <button type="button" class="method-card disabled-qris h-100 w-100 text-start" disabled aria-disabled="true" style="cursor: not-allowed;">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                <span class="fw-bold small text-secondary">
                                    <i class="bi-qr-code me-1" aria-hidden="true"></i> Transfer QRIS
                                </span>
                                <span class="badge bg-secondary-subtle text-secondary">QRIS belum tersedia</span>
                            </div>
                            <div class="small text-muted">Segera hadir untuk verifikasi pembayaran otomatis.</div>
                        </button>
                    </div>
                </div>

                <!-- Detail Rekening -->
                <div class="p-3 rounded-3 mb-4" style="background-color: var(--academy-navy-soft); border: 1px solid #c5d7e8;">
                    <div class="fw-bold small mb-1" style="color: var(--academy-navy-deep);">Informasi Rekening Transfer</div>
                    <div class="small mb-2" style="white-space: pre-line;">{{ $materi->info_rekening ?: "Silakan transfer sebesar {$materi->harga_formatted} ke rekening resmi Sekolah Islam Al Futuh.\nHubungi Admin WhatsApp (0858-6448-0331) bila membutuhkan nomor rekening." }}</div>
                    <div class="fw-bold" style="color: var(--academy-navy-deep);">Total Bayar: {{ $materi->harga_formatted }}</div>
                </div>

                <!-- Form Upload Bukti Transfer -->
                <form action="{{ route('academy.materi.daftar', $materi->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="metode_pembayaran" value="transfer_manual">

                    <div class="row g-3">
                        <div class="col-12 col-sm-6">
                            <label for="nama_pengirim" class="form-label small fw-bold">Nama Pemilik Rekening Pengirim <span class="text-danger">*</span></label>
                            <input type="text" id="nama_pengirim" name="nama_pengirim" value="{{ old('nama_pengirim', $peserta->nama_lengkap) }}" class="form-control" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="bank_pengirim" class="form-label small fw-bold">Bank / E-Wallet Pengirim <span class="text-danger">*</span></label>
                            <input type="text" id="bank_pengirim" name="bank_pengirim" value="{{ old('bank_pengirim') }}" class="form-control" placeholder="Contoh: BSI, BRI, Mandiri" required>
                        </div>
                        <div class="col-12">
                            <label for="bukti_transfer" class="form-label small fw-bold">Unggah Bukti Transfer (JPG/PNG/PDF, maks. 4 MB) <span class="text-danger">*</span></label>
                            <input type="file" id="bukti_transfer" name="bukti_transfer" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
                        </div>
                        <div class="col-12">
                            <label for="catatan_peserta" class="form-label small fw-bold">Catatan Tambahan (Opsional)</label>
                            <textarea id="catatan_peserta" name="catatan_peserta" class="form-control" rows="2" placeholder="Contoh: Transfer pukul 09.15 WIB">{{ old('catatan_peserta') }}</textarea>
                        </div>
                        <div class="col-12">
                            <button type="submit" class="btn btn-academy w-100">Kirim Bukti Transfer</button>
                        </div>
                    </div>
                </form>
            </div>
        @endif
    </main>
</body>
</html>
