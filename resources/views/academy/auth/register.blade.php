<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Daftar Akun Peserta - Al Futuh Online Academy</title>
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
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f5f7fa;
            color: #334155;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
        }
        h1, h2, .font-heading { font-family: 'Outfit', sans-serif; color: #0f172a; }
        .form-control { min-height: 46px; border-radius: 0.5rem; border-color: #cbd5e1; }
        .form-control:focus { border-color: var(--academy-navy); box-shadow: 0 0 0 3px rgba(15,59,92,0.12); }
        .btn-academy {
            background-color: var(--academy-navy);
            color: #ffffff;
            border: 1.5px solid var(--academy-navy);
            border-radius: 0.5rem;
            min-height: 46px;
            font-weight: 700;
        }
        .btn-academy:hover { background-color: var(--academy-navy-deep); border-color: var(--academy-navy-deep); color: #ffffff; }
    </style>
</head>
<body>
    <header class="bg-white border-bottom py-2">
        <div class="container px-3 px-md-4 d-flex align-items-center justify-content-between gap-2" style="max-width: 1100px;">
            <a href="{{ route('academy.home') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="38" height="38" class="rounded-circle border" style="object-fit: cover;">
                <div>
                    <div class="font-heading fw-bold lh-1" style="color: var(--academy-navy-deep); font-size: 1rem;">Al Futuh Academy</div>
                    <div class="small text-muted lh-1" style="font-size: 0.72rem;">Pendaftaran Peserta</div>
                </div>
            </a>
            <a href="{{ route('academy.home') }}" class="btn btn-sm btn-outline-secondary" style="min-height: 40px; display: inline-flex; align-items: center;">
                <i class="bi-arrow-left me-1" aria-hidden="true"></i> Katalog
            </a>
        </div>
    </header>

    <main class="flex-grow-1 d-flex align-items-center py-4 py-md-5">
        <div class="container px-3" style="max-width: 520px;">
            <div class="bg-white border rounded-4 p-4 p-md-5" style="border-top: 4px solid var(--academy-gold) !important;">
                <h1 class="h3 fw-bold mb-1">Daftar Akun Academy</h1>
                <p class="small text-muted mb-4">Buat akun peserta untuk mengakses materi kelas, mengikuti quiz, dan mengunduh sertifikat.</p>

                @if(session('error'))
                    <div class="alert alert-warning small py-2 px-3 rounded-3" role="alert">{{ session('error') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger small py-2 px-3 rounded-3" role="alert">
                        @foreach($errors->all() as $err)
                            <div>{{ $err }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('academy.register.submit') }}" method="POST">
                    @csrf
                    @if($intendedMateri)
                        <input type="hidden" name="intended_materi" value="{{ $intendedMateri }}">
                    @endif

                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="form-control" placeholder="Nama yang akan tercetak di sertifikat" autocomplete="name" required>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold">Alamat Email <span class="text-danger">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" class="form-control" placeholder="nama@email.com" autocomplete="email" required>
                    </div>

                    <div class="mb-3">
                        <label for="no_wa" class="form-label small fw-bold">Nomor WhatsApp <span class="text-danger">*</span></label>
                        <input type="tel" id="no_wa" name="no_wa" value="{{ old('no_wa') }}" class="form-control" placeholder="081234567890" autocomplete="tel" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label for="password" class="form-label small fw-bold">Kata Sandi <span class="text-danger">*</span></label>
                            <input type="password" id="password" name="password" class="form-control" placeholder="Min. 6 karakter" autocomplete="new-password" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label for="password_confirmation" class="form-label small fw-bold">Ulangi Sandi <span class="text-danger">*</span></label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi kata sandi" autocomplete="new-password" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-academy w-100">Daftar Sekarang</button>
                </form>

                <div class="text-center small text-muted mt-4 pt-3 border-top">
                    Sudah punya akun peserta Academy?
                    <a href="{{ route('academy.login', $intendedMateri ? ['materi' => $intendedMateri] : []) }}" class="fw-bold text-decoration-none" style="color: var(--academy-navy);">
                        Masuk di sini
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
