<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Masukkan Token Quiz - {{ $materi->judul }}</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root { --academy-navy: #0f3b5c; --academy-navy-deep: #0b2438; --academy-gold: #c98a1c; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f5f7fa; color: #334155; min-height: 100dvh; display: flex; flex-direction: column; }
        h1, .font-heading { font-family: 'Outfit', sans-serif; color: #0f172a; }
        .btn-academy { background-color: var(--academy-navy); color: #ffffff; border: none; border-radius: 0.5rem; min-height: 46px; font-weight: 700; }
        .btn-academy:hover { background-color: var(--academy-navy-deep); color: #ffffff; }
        .token-input {
            min-height: 52px;
            text-align: center;
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            border-radius: 0.5rem;
            border: 1.5px solid #cbd5e1;
        }
        .token-input:focus { border-color: var(--academy-navy); box-shadow: 0 0 0 3px rgba(15,59,92,0.12); }
    </style>
</head>
<body>
    <header class="bg-white border-bottom py-2">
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

    <main class="flex-grow-1 d-flex align-items-center py-4">
        <div class="container px-3" style="max-width: 480px;">
            <div class="bg-white border rounded-4 p-4 p-md-5 text-center" style="border-top: 4px solid var(--academy-gold) !important;">
                <i class="bi-key fs-1 d-block mb-2" style="color: var(--academy-gold);" aria-hidden="true"></i>
                <h1 class="h4 fw-bold mb-1">{{ $materi->judul }}</h1>
                <p class="small text-muted mb-4">Materi ini berupa <strong>Hanya Quiz</strong>. Masukkan token akses dari admin untuk mulai mengerjakan.</p>

                @if(session('error'))
                    <div class="alert alert-danger small py-2 px-3 rounded-3 text-start" role="alert">{{ session('error') }}</div>
                @endif

                <form action="{{ route('academy.token.verify', $materi->id) }}" method="POST">
                    @csrf
                    <label for="token_akses" class="visually-hidden">Token Akses Quiz</label>
                    <input type="text" id="token_akses" name="token_akses" class="form-control token-input mb-3" placeholder="TOKEN" maxlength="32" required autofocus>
                    <button type="submit" class="btn btn-academy w-100">Buka Quiz</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
