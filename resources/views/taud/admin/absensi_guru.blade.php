@extends('taud.admin.layout')

@section('title', 'Absensi Guru TAUD')
@section('page_title', 'Absensi Guru & Ustadzah')
@section('page_subtitle', 'Pencatatan kehadiran harian pendidik TAUD terikat Tahun Akademik')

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
                <i class="bi-person-check fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Kepegawaian</span>
                <h4 class="fw-bold mb-0">Absensi Guru TAUD Al Futuh</h4>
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

        <form method="GET" action="{{ route('taud.admin.absensi-guru.index') }}" class="d-flex gap-2 align-items-center">
            <input type="date" name="tanggal" value="{{ $tanggal }}" class="form-control form-control-sm">
            <button type="submit" class="btn btn-sm btn-taud-orange px-3">Lihat Tanggal</button>
        </form>
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Absensi Guru TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_absensi_guru</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        @if($tanggalDiLuarSemester && $activeTA)
            <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
                <div class="small text-dark">
                    <i class="bi-exclamation-circle-fill me-1" style="color: #d96b1f;"></i>
                    <strong>Perhatian:</strong> Tanggal <strong>{{ date('d/m/Y', strtotime($tanggal)) }}</strong> berada di luar rentang semester aktif.
                </div>
            </div>
        @endif

        <!-- Input Massal Guru Belum Absen -->
        @if($guruBelumAbsen->isNotEmpty())
            <div class="taud-card overflow-hidden mb-4">
                <form action="{{ route('taud.admin.absensi-guru.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">

                    <div class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h6 class="fw-bold mb-0">Input Absensi Guru ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }})</h6>
                            <small class="text-muted">{{ $guruBelumAbsen->count() }} guru aktif belum tercatat kehadirannya pada tanggal ini.</small>
                        </div>
                        <button type="submit" class="btn btn-taud-orange btn-sm px-4">
                            <i class="bi-save me-1"></i> Simpan Absensi Guru
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light small text-uppercase text-muted">
                                <tr>
                                    <th class="py-3 px-4">Nama Guru / Ustadzah</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3">Jam Masuk</th>
                                    <th class="py-3 px-3">Jam Pulang</th>
                                    <th class="py-3 px-4">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody class="small">
                                @foreach($guruBelumAbsen as $idx => $g)
                                    <tr>
                                        <td class="py-3 px-4 fw-bold text-dark">
                                            {{ $g->nama_guru }}
                                            <input type="hidden" name="absensi[{{ $idx }}][taud_guru_id]" value="{{ $g->id }}">
                                        </td>
                                        <td class="py-3 px-3">
                                            <select name="absensi[{{ $idx }}][status]" class="form-select form-select-sm">
                                                <option value="Hadir" selected>Hadir</option>
                                                <option value="Izin">Izin</option>
                                                <option value="Sakit">Sakit</option>
                                                <option value="Alpha">Alpha</option>
                                            </select>
                                        </td>
                                        <td class="py-3 px-3"><input type="time" name="absensi[{{ $idx }}][waktu_masuk]" value="07:00" class="form-control form-control-sm"></td>
                                        <td class="py-3 px-3"><input type="time" name="absensi[{{ $idx }}][waktu_pulang]" value="11:30" class="form-control form-control-sm"></td>
                                        <td class="py-3 px-4"><input type="text" name="absensi[{{ $idx }}][keterangan]" class="form-control form-control-sm" placeholder="Opsional..."></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </form>
            </div>
        @endif

        <!-- Daftar Absensi Tercatat -->
        <div class="taud-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom bg-white d-flex justify-content-between align-items-center">
                <h6 class="fw-bold mb-0">Kehadiran Tercatat ({{ \Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y') }})</h6>
                <span class="badge badge-taud-green">Total: {{ $absensi->count() }} Guru</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">Nama Guru / Ustadzah</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Waktu Masuk</th>
                            <th class="py-3 px-3">Waktu Pulang</th>
                            <th class="py-3 px-3">Keterangan</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($absensi as $idx => $a)
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $a->guru->nama_guru ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $a->status === 'Hadir' ? 'badge-taud-green' : ($a->status === 'Alpha' ? 'badge-taud-muted' : 'badge-taud-orange') }}">
                                        {{ $a->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">{{ $a->waktu_masuk ?: '-' }}</td>
                                <td class="py-3 px-3">{{ $a->waktu_pulang ?: '-' }}</td>
                                <td class="py-3 px-3 text-muted">{{ $a->keterangan ?: '-' }}</td>
                                <td class="py-3 px-4 text-end">
                                    <form action="{{ route('taud.admin.absensi-guru.destroy', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus catatan absensi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Hapus">
                                            <i class="bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada catatan absensi guru pada tanggal ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
