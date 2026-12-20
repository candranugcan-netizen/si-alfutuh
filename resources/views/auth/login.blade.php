@extends('layouts.auth')

@section('content')
<div class="container py-3 py-md-4 px-3 px-sm-4 my-auto">
    <div class="row justify-content-center">
        <div class="col-xl-10 col-lg-11 col-md-12">
            <div class="card border rounded-4 overflow-hidden my-2 my-md-4" style="border-color: var(--border-light) !important;">
                <div class="row g-0">
                    <!-- Panel Branding Kiri (Desktop) -->
                    <div class="col-lg-5 d-none d-lg-flex flex-column justify-content-between p-4 p-xl-5 text-white" style="background-color: var(--brand-green-deep);">
                        <div>
                            <div class="d-flex align-items-center gap-3 mb-4">
                                <div class="bg-white rounded-circle p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                                    <img src="{{ asset('img/logo.png') }}" alt="Logo Sekolah Islam Al Futuh" width="42" height="42" style="object-fit: contain;">
                                </div>
                                <div>
                                    <div class="font-heading fw-bold text-white fs-5 lh-sm">Sekolah Islam Al Futuh</div>
                                    <div class="small" style="color: #bbf7d0;">TAUD, RA &amp; Online Academy</div>
                                </div>
                            </div>

                            <p class="small mb-4 lh-base" style="color: #e2e8f0;">
                                Satu akun untuk masuk ke dashboard admin, guru, komite, dan wali murid di seluruh unit Sekolah Islam Al Futuh.
                            </p>

                            <div class="d-flex flex-column gap-3 pt-1">
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi-check-circle-fill fs-6 flex-shrink-0 mt-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold text-white small">TAUD &amp; RA Al Futuh</div>
                                        <div style="color: #cbd5e1; font-size: 0.8rem;">Data santri dan siswa, absensi, e-Rapor, keuangan, dan PPDB.</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi-check-circle-fill fs-6 flex-shrink-0 mt-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold text-white small">Al Futuh Online Academy</div>
                                        <div style="color: #cbd5e1; font-size: 0.8rem;">Pengelolaan materi, kelas teleconference, bank soal, dan sertifikat.</div>
                                    </div>
                                </div>
                                <div class="d-flex align-items-start gap-2">
                                    <i class="bi-check-circle-fill fs-6 flex-shrink-0 mt-1" style="color: #fcd34d;" aria-hidden="true"></i>
                                    <div>
                                        <div class="fw-semibold text-white small">Akses Wali &amp; Komite</div>
                                        <div style="color: #cbd5e1; font-size: 0.8rem;">Pantauan perkembangan anak dan pencatatan kas komite.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="pt-4 mt-4 border-top border-white border-opacity-10">
                            <div class="small" style="color: #cbd5e1;">Semin, Gunungkidul, D.I. Yogyakarta</div>
                        </div>
                    </div>

                    <!-- Form Login Kanan -->
                    <div class="col-lg-7 bg-white p-4 p-md-5 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <a href="{{ route('home') }}" class="text-muted small text-decoration-none d-inline-flex align-items-center gap-1 hover-green" style="min-height: 44px;">
                                    <i class="bi-arrow-left" aria-hidden="true"></i>
                                    <span>Kembali ke Beranda</span>
                                </a>
                            </div>

                            <!-- Header Mobile -->
                            <div class="d-lg-none text-center mb-4 pb-3 border-bottom">
                                <img src="{{ asset('img/logo.png') }}" alt="Logo Sekolah Islam Al Futuh" width="56" height="56" fetchpriority="high" class="mb-2" style="object-fit: contain;">
                                <div class="font-heading fw-bold fs-5 text-dark lh-sm">Sekolah Islam Al Futuh</div>
                                <div class="small text-muted">TAUD, RA &amp; Online Academy</div>
                            </div>

                            <div class="mb-4">
                                <h1 class="h3 font-heading fw-bold text-dark mb-1">Masuk ke Akun</h1>
                                <p class="text-muted small mb-0">Gunakan email dan kata sandi akun Sekolah Islam Al Futuh Anda.</p>
                            </div>

                            @if (session('warning') || request()->query('expired'))
                                <div class="alert border d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-4" role="alert" style="background-color: #fefce8; border-color: #fde68a !important; color: #854d0e;">
                                    <i class="bi-clock-history fs-5 flex-shrink-0" aria-hidden="true"></i>
                                    <div class="small fw-semibold">
                                        {{ session('warning') ?? 'Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan masuk kembali.' }}
                                    </div>
                                </div>
                            @endif

                            @if (session('status'))
                                <div class="alert border d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-4" role="alert" style="background-color: #ecfdf5; border-color: #bbf7d0 !important; color: #166534;">
                                    <i class="bi-check-circle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
                                    <div class="small fw-semibold">
                                        {{ session('status') }}
                                    </div>
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert border d-flex align-items-center gap-2 py-2 px-3 rounded-3 mb-4" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; color: #991b1b;">
                                    <i class="bi-exclamation-triangle-fill fs-5 flex-shrink-0" aria-hidden="true"></i>
                                    <div class="small">
                                        @foreach ($errors->all() as $error)
                                            <div>{{ $error }}</div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login') }}">
                                @csrf
                                <div class="mb-3">
                                    <label class="form-label-custom" for="email">
                                        <i class="bi-envelope text-success" aria-hidden="true"></i> Alamat Email
                                    </label>
                                    <input type="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           id="email"
                                           name="email"
                                           value="{{ old('email') }}"
                                           placeholder="nama@email.com"
                                           autocomplete="email"
                                           style="min-height: 46px;"
                                           required
                                           autofocus>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label-custom" for="password">
                                        <i class="bi-lock text-success" aria-hidden="true"></i> Kata Sandi
                                    </label>
                                    <div class="input-group">
                                        <input type="password"
                                               class="form-control @error('password') is-invalid @enderror"
                                               id="password"
                                               name="password"
                                               placeholder="Masukkan kata sandi"
                                               autocomplete="current-password"
                                               style="min-height: 46px;"
                                               required>
                                        <button class="btn btn-outline-secondary border-start-0 bg-white"
                                                type="button"
                                                id="togglePassword"
                                                style="border-color: #d1d5db; border-top-right-radius: 0.75rem; border-bottom-right-radius: 0.75rem; min-width: 46px; min-height: 46px;"
                                                aria-label="Tampilkan atau sembunyikan kata sandi">
                                            <i class="bi-eye text-muted" id="toggleIcon" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
                                    <div class="form-check mb-0 d-flex align-items-center gap-2" style="min-height: 44px;">
                                        <input class="form-check-input mt-0" type="checkbox" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
                                        <label class="form-check-label small text-muted" for="remember">
                                            Ingat saya
                                        </label>
                                    </div>
                                    <a href="https://wa.me/6285864480331?text=Assalamu%27alaikum%20Admin%20Sekolah%20Islam%20Al%20Futuh%2C%20saya%20memerlukan%20bantuan%20login%20akun."
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-decoration-none small text-success fw-semibold d-inline-flex align-items-center gap-1 hover-green"
                                       style="min-height: 44px;">
                                        <i class="bi-whatsapp" aria-hidden="true"></i> Butuh Bantuan?
                                    </a>
                                </div>

                                <button type="submit" class="btn btn-brand-primary w-100 rounded-3 d-flex align-items-center justify-content-center gap-2" style="min-height: 48px;">
                                    <i class="bi-box-arrow-in-right fs-5" aria-hidden="true"></i>
                                    <span>Masuk</span>
                                </button>
                            </form>
                        </div>

                        <div class="mt-4 pt-3 border-top text-center text-muted small">
                            <div class="mb-2">
                                Belum punya akun atau ingin mendaftar?
                                <a href="{{ route('home') }}" class="text-success fw-bold text-decoration-none hover-green">
                                    Pilih Jenjang
                                </a>
                            </div>
                            <span class="text-secondary" style="font-size: 0.78rem;">
                                &copy; {{ date('Y') }} Sekolah Islam Al Futuh, Semin, Gunungkidul.
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (togglePassword && passwordInput && toggleIcon) {
            togglePassword.addEventListener('click', function () {
                const isPassword = passwordInput.getAttribute('type') === 'password';
                passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
                toggleIcon.classList.toggle('bi-eye', !isPassword);
                toggleIcon.classList.toggle('bi-eye-slash', isPassword);
            });
        }
    });
</script>
@endpush
