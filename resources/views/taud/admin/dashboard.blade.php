@extends('taud.admin.layout')

@section('title', 'Dashboard Admin TAUD')
@section('page_title', 'Dashboard TAUD Al Futuh')
@section('page_subtitle', 'Ringkasan akademik tahfidz, santri, keuangan, dan aktivitas harian')

@section('content')
    <!-- Welcome Banner -->
    <div class="taud-card p-4 mb-4 border-0 text-white position-relative overflow-hidden" style="background-color: #c25912;">
        <div class="row align-items-center g-3">
            <div class="col-lg-8">
                <span class="badge bg-white text-dark rounded-pill px-3 py-1 fw-bold mb-2" style="font-size: 0.75rem;">
                    <i class="bi-stars text-warning me-1"></i> Panel Admin TAUD Al Futuh
                </span>
                <h3 class="text-white fw-bold mb-1">Assalamu'alaikum, {{ Auth::user()->name ?? 'Administrator' }}!</h3>
                <p class="mb-0 text-white-50 small">
                    Kelola data santri, halaqah tahfidz, absensi, buku kas, e-rapor, hingga PPDB TAUD Al Futuh dalam satu dasbor terpadu.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                <div class="d-flex flex-wrap gap-2 justify-content-lg-end">
                    <a href="{{ route('taud.admin.siswa.index') }}" class="btn btn-light btn-sm rounded-pill px-3 fw-bold text-dark">
                        <i class="bi-person-plus me-1 text-success"></i> Data Santri
                    </a>
                    <a href="{{ route('taud.admin.module', 'erapor') }}" class="btn btn-dark btn-sm rounded-pill px-3 fw-bold bg-opacity-25 border-0">
                        <i class="bi-award me-1 text-warning"></i> E-Rapor
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Tahun Akademik Aktif (Data Krusial) -->
    @php($activeTA = \App\Models\TaudTahunAkademik::getActive())
    <div class="taud-card p-3 px-4 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-left: 4px solid {{ $activeTA ? '#1b6e42' : '#d96b1f' }} !important;">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px; background: {{ $activeTA ? '#f2f8f4' : '#fdf6ef' }}; color: {{ $activeTA ? '#1b6e42' : '#d96b1f' }};">
                <i class="bi-calendar2-range fs-5"></i>
            </div>
            <div class="small">
                @if($activeTA)
                    <div class="fw-bold text-dark">
                        Tahun Akademik Aktif: {{ $activeTA->tahun_ajaran }} &bull; Semester {{ $activeTA->semester }}
                        <span class="text-muted fw-normal">({{ $activeTA->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeTA->tanggal_selesai->translatedFormat('d M Y') }})</span>
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-1">
                        <span class="badge {{ $activeTA->buka_penerimaan ? 'badge-taud-green' : 'badge-taud-muted' }}">PPDB: {{ $activeTA->buka_penerimaan ? 'Dibuka' : 'Tutup' }}</span>
                        <span class="badge {{ $activeTA->buka_kenaikan ? 'badge-taud-orange' : 'badge-taud-muted' }}">Kenaikan: {{ $activeTA->buka_kenaikan ? 'Dibuka' : 'Tutup' }}</span>
                        <span class="badge {{ $activeTA->buka_kelulusan ? 'badge-taud-green' : 'badge-taud-muted' }}">Kelulusan: {{ $activeTA->buka_kelulusan ? 'Dibuka' : 'Tutup' }}</span>
                    </div>
                @else
                    <div class="fw-bold text-dark">Tahun Akademik TAUD Belum Ditetapkan</div>
                    <div class="text-muted">Atur tahun ajaran dan semester aktif agar kenaikan, kelulusan, dan penerimaan santri terikat periode resmi.</div>
                @endif
            </div>
        </div>
        <a href="{{ route('taud.admin.tahun-ajaran.index') }}" class="btn btn-sm {{ $activeTA ? 'btn-taud-green' : 'btn-taud-orange' }}">
            <i class="bi-sliders me-1"></i> Kelola Tahun Akademik
        </a>
    </div>

    <!-- KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="taud-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Total Santri Aktif</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fdf6ef; color: #d96b1f;">
                        <i class="bi-people-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $totalSiswa }} <span class="fs-6 fw-normal text-muted">Santri</span></div>
                <div class="small text-success fw-semibold mt-1"><i class="bi-arrow-up-right me-1"></i> {{ $totalKelas }} Kelas / Halaqah</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="taud-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Guru & Ustadzah Aktif</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f2f8f4; color: #1b6e42;">
                        <i class="bi-person-badge-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $totalGuru }} <span class="fs-6 fw-normal text-muted">Guru</span></div>
                <div class="small text-muted mt-1">Pendidik TAUD Al Futuh</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="taud-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Saldo Kas TAUD</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #fdf6ef; color: #d96b1f;">
                        <i class="bi-wallet-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">Rp {{ number_format($saldoKas ?? 0, 0, ',', '.') }}</div>
                <div class="small text-success fw-semibold mt-1"><i class="bi-shield-check me-1"></i> Buku Kas Terkelola</div>
            </div>
        </div>

        <div class="col-sm-6 col-xl-3">
            <div class="taud-card p-3 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Pendaftar PPDB Baru</span>
                    <span class="rounded-3 d-inline-flex align-items-center justify-content-center" style="width: 38px; height: 38px; background: #f2f8f4; color: #1b6e42;">
                        <i class="bi-person-plus-fill fs-5"></i>
                    </span>
                </div>
                <div class="fs-3 fw-bold font-heading text-dark">{{ $ppdbTotal ?? 0 }} <span class="fs-6 fw-normal text-muted">Calon</span></div>
                <div class="small fw-semibold mt-1" style="color: #d96b1f;">{{ $ppdbPending ?? 0 }} Menunggu Verifikasi</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Ringkasan Halaqah & Capaian Tahfidz -->
        <div class="col-lg-8">
            <div class="taud-card p-4 h-100">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h5 class="fw-bold mb-0">Progres Halaqah Tahfidz</h5>
                        <small class="text-muted">Ringkasan capaian hafalan santri per kelompok belajar</small>
                    </div>
                    <a href="{{ route('taud.admin.module', 'akademik') }}" class="btn btn-sm btn-taud-orange">
                        Lihat Akademik <i class="bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th>Halaqah</th>
                                <th>Ustadzah Pengampu</th>
                                <th>Santri</th>
                                <th>Rata-rata Capaian</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody class="small">
                            <tr>
                                <td class="fw-bold text-dark">Halaqah Abu Bakar</td>
                                <td>Ustadzah Aminah, S.Pd</td>
                                <td>15 Anak</td>
                                <td style="min-width: 150px;">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 7px;">
                                            <div class="progress-bar" style="width: 72%; background-color: #d96b1f;"></div>
                                        </div>
                                        <span class="fw-bold">72%</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-taud-green">Aktif</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-dark">Halaqah Umar bin Khattab</td>
                                <td>Ustadzah Fatimah</td>
                                <td>15 Anak</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 7px;">
                                            <div class="progress-bar bg-success" style="width: 85%;"></div>
                                        </div>
                                        <span class="fw-bold">85%</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-taud-green">Aktif</span></td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-dark">Halaqah Utsman bin Affan</td>
                                <td>Ustadzah Khadijah</td>
                                <td>15 Anak</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 7px;">
                                            <div class="progress-bar" style="width: 64%; background-color: #d96b1f;"></div>
                                        </div>
                                        <span class="fw-bold">64%</span>
                                    </div>
                                </td>
                                <td><span class="badge badge-taud-orange">Muraja'ah</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Akses Cepat Menu -->
        <div class="col-lg-4">
            <div class="taud-card p-4 h-100">
                <h5 class="fw-bold mb-1">Akses Cepat Modul</h5>
                <small class="text-muted d-block mb-3">Pintasan menuju menu operasional harian TAUD</small>

                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('taud.admin.absensi.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #f2f8f4; border-color: #cce3d4 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-calendar-check fs-4" style="color: #1b6e42;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Absensi Santri</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Catat kehadiran harian</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #1b6e42;"></i>
                    </a>

                    <a href="{{ route('taud.admin.keuangan.transaksi.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #fdf6ef; border-color: #edd7c3 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-wallet2 fs-4" style="color: #d96b1f;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Buku Kas & SPP</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Kelola pemasukan & pengeluaran</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #d96b1f;"></i>
                    </a>

                    <a href="{{ route('taud.admin.module', 'erapor') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #f2f8f4; border-color: #cce3d4 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-award fs-4" style="color: #1b6e42;"></i>
                            <div>
                                <div class="fw-bold text-dark small">E-Rapor TAUD</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Penilaian tahfidz & adab</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #1b6e42;"></i>
                    </a>

                    <a href="{{ route('taud.admin.ppdb.index') }}" class="d-flex align-items-center justify-content-between p-3 rounded-3 text-decoration-none border" style="background: #fdf6ef; border-color: #edd7c3 !important;">
                        <div class="d-flex align-items-center gap-3">
                            <i class="bi-person-plus fs-4" style="color: #d96b1f;"></i>
                            <div>
                                <div class="fw-bold text-dark small">Verifikasi PPDB</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Tinjau pendaftar online</div>
                            </div>
                        </div>
                        <i class="bi-chevron-right" style="color: #d96b1f;"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
