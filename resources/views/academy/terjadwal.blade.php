<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>Materi Terjadwal - Al Futuh Online Academy</title>
    <link rel="icon" type="image/jpeg" href="{{ asset('img/logo_academy.jpeg') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #334155; }
        h1, .font-heading { font-family: 'Outfit', sans-serif; color: #0b2438; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100 p-4">
    <main class="bg-white border rounded-4 p-4 p-md-5 text-center shadow-sm" style="max-width: 540px; width: 100%;">
        <img src="{{ asset('img/logo_academy.jpeg') }}" alt="Logo Al Futuh Online Academy" width="76" height="76" class="rounded-circle border mb-3" style="object-fit: cover;">
        <h1 class="h4 fw-bold mb-2">{{ $materi->judul }}</h1>
        @if(!$materi->is_published)
            <p class="text-muted mb-4">Materi ini belum dipublikasikan oleh admin.</p>
        @elseif($materi->jadwal_buka_at && $materi->jadwal_buka_at->isFuture())
            <p class="text-muted mb-3">Materi ini terjadwal dan akan terbuka untuk publik pada:</p>
            <div class="p-3 rounded-3 mb-4 fw-bold" style="background-color: #fef8eb; color: #8a5a08; border: 1px solid #fde68a;">
                <i class="bi-calendar-event me-1" aria-hidden="true"></i>
                {{ $materi->jadwal_buka_at->translatedFormat('d F Y, H:i') }} WIB
            </div>
        @endif
        <a href="{{ route('academy.home') }}" class="btn btn-primary fw-semibold px-4" style="background-color: #0f3b5c; border-color: #0f3b5c;">
            Kembali ke Al Futuh Online Academy
        </a>
    </main>
</body>
</html>
