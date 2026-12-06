@extends('taud.admin.layout')

@section('title', 'Absensi Santri TAUD')
@section('page_title', 'Absensi Santri')
@section('page_subtitle', 'Pencatatan kehadiran harian santri TAUD sesuai rentang semester aktif')

@section('content')
    @if(session('success'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
            <i class="bi-check-circle-fill fs-5" style="color: #1b6e42;"></i>
            <div class="small text-dark fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <i class="bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div class="small text-dark fw-semibold">{{ session('error') }}</div>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #f2f8f4; color: #1b6e42; border: 1px solid #cce3d4;">
                <i class="bi-calendar-check fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Akademik</span>
                <h4 class="fw-bold mb-0">Absensi Harian Santri TAUD</h4>
                <p class="text-muted small mb-0">
                    @if($activeTA)
                        Periode Aktif: <strong>{{ $activeTA->tahun_ajaran }} ({{ $activeTA->semester }})</strong> &bull;
                        {{ $activeTA->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeTA->tanggal_selesai->translatedFormat('d M Y') }}
                    @else
                        Belum ada Tahun Akademik aktif.
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Absensi TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_absensi</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Filter Kelas & Tanggal -->
        <div class="taud-card p-4 mb-4">
            <form method="GET" action="{{ route('taud.admin.absensi.index') }}" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label small fw-bold">Pilih Kelas / Halaqah</label>
                    <select name="taud_kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ $selectedKelas == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tanggal Absensi</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ $tanggal }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-taud-orange w-100">
                        <i class="bi-search me-1"></i> Tampilkan Santri
                    </button>
                </div>
            </form>
        </div>

        @if($tanggalDiLuarSemester && $activeTA)
            <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
                <div class="small text-dark">
                    <i class="bi-exclamation-circle-fill me-1" style="color: #d96b1f;"></i>
                    <strong>Perhatian:</strong> Tanggal <strong>{{ date('d/m/Y', strtotime($tanggal)) }}</strong> berada di luar rentang semester aktif
                    ({{ $activeTA->tanggal_mulai->translatedFormat('d M Y') }} – {{ $activeTA->tanggal_selesai->translatedFormat('d M Y') }}).
                </div>
            </div>
        @endif

        @if($selectedKelas)
            <div class="taud-card overflow-hidden">
                <form action="{{ route('taud.admin.absensi.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                    <div class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-bold mb-0">Daftar Kehadiran Santri</h6>
                            <small class="text-muted">Tanggal: {{ \Carbon\Carbon::parse($tanggal)->translatedFormat('l, d F Y') }}</small>
                        </div>
                        @if($siswas->isNotEmpty())
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">
                                <i class="bi-save me-1"></i> Simpan Absensi
                            </button>
                        @endif
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="py-3 px-4">No</th>
                                    <th class="py-3 px-3">NIS</th>
                                    <th class="py-3 px-3">Nama Santri</th>
                                    <th class="py-3 px-3">Status Kehadiran</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @forelse($siswas as $idx => $s)
                                    @php($abs = $s->absensi->first())
                                    @php($status = $abs->status ?? 'Hadir')
                                    <tr>
                                        <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                        <td class="py-3 px-3 text-muted">{{ $s->nis ?: '-' }}</td>
                                        <td class="py-3 px-3 fw-bold text-dark">{{ $s->nama_siswa }}</td>
                                        <td class="py-3 px-3">
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach(['Hadir', 'Sakit', 'Izin', 'Alfa'] as $opt)
                                                    <div class="form-check form-check-inline m-0">
                                                        <input class="form-check-input" type="radio"
                                                               name="kehadiran[{{ $s->id }}]"
                                                               id="abs_{{ $s->id }}_{{ $opt }}"
                                                               value="{{ $opt }}"
                                                               {{ $status === $opt ? 'checked' : '' }}>
                                                        <label class="form-check-label" for="abs_{{ $s->id }}_{{ $opt }}">{{ $opt }}</label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td class="py-3 px-4">
                                            <input type="text" name="keterangan[{{ $s->id }}]" value="{{ $abs->keterangan ?? '' }}" class="form-control form-control-sm" placeholder="Catatan opsional...">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">Tidak ada santri aktif pada kelas ini.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($siswas->isNotEmpty())
                        <div class="p-3 border-top bg-light text-end">
                            <button type="submit" class="btn btn-taud-green px-4">
                                <i class="bi-save me-1"></i> Simpan Absensi
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        @endif
    @endif
@endsection
