@extends('taud.admin.layout')

@section('title', 'Kenaikan Kelas TAUD')
@section('page_title', 'Kenaikan Kelas & Kelulusan')
@section('page_subtitle', 'Mutasi kenaikan kelas atau kelulusan santri terikat Tahun Akademik TAUD')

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
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-graph-up-arrow fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Akademik</span>
                <h4 class="fw-bold mb-0">Kenaikan Kelas & Kelulusan TAUD</h4>
                <p class="text-muted small mb-0">Proses kenaikan/kelulusan hanya berjalan jika diizinkan pada Tahun Akademik tujuan.</p>
            </div>
        </div>
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Riwayat Kelas TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_riwayat_kelas</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Filter Kelas Asal -->
        <div class="taud-card p-4 mb-4">
            <form method="GET" action="{{ route('taud.admin.kenaikan-kelas.index') }}" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Pilih Kelas / Halaqah Asal</label>
                    <select name="taud_kelas_id" class="form-select" required>
                        <option value="">-- Pilih Kelas Asal --</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ $kelasId == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-taud-green w-100">
                        <i class="bi-people me-1"></i> Muat Daftar Santri
                    </button>
                </div>
            </form>
        </div>

        @if($kelasId)
            <form action="{{ route('taud.admin.kenaikan-kelas.process') }}" method="POST">
                @csrf
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="taud-card overflow-hidden">
                            <div class="p-3 p-md-4 border-bottom bg-white d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0">Pilih Santri yang Akan Diproses</h6>
                                <button type="button" class="btn btn-sm btn-light border" onclick="toggleAllSantri()">Pilih Semua</button>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="table-light small text-uppercase text-muted">
                                        <tr>
                                            <th class="py-3 px-4" width="50"><input type="checkbox" id="checkAllSantri" onclick="toggleAllSantri(this.checked)"></th>
                                            <th class="py-3 px-3">NIS</th>
                                            <th class="py-3 px-3">Nama Santri</th>
                                            <th class="py-3 px-4">Tahun Masuk</th>
                                        </tr>
                                    </thead>
                                    <tbody class="small">
                                        @forelse($siswaList as $s)
                                            <tr>
                                                <td class="py-3 px-4">
                                                    <input type="checkbox" name="siswa_ids[]" value="{{ $s->id }}" class="santri-check">
                                                </td>
                                                <td class="py-3 px-3 text-muted">{{ $s->nis ?: '-' }}</td>
                                                <td class="py-3 px-3 fw-bold text-dark">{{ $s->nama_siswa }}</td>
                                                <td class="py-3 px-4">{{ $s->tahun_masuk ?: '-' }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-5 text-muted">Tidak ada santri aktif pada kelas ini.</td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="taud-card p-4">
                            <h6 class="fw-bold mb-3">Pengaturan Mutasi / Kelulusan</h6>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tahun Akademik Tujuan <span class="text-danger">*</span></label>
                                <select name="taud_tahun_akademik_id" class="form-select" required>
                                    @foreach($tahunAkademikList as $ta)
                                        <option value="{{ $ta->id }}" {{ ($activeTA && $activeTA->id == $ta->id) ? 'selected' : '' }}>
                                            {{ $ta->tahun_ajaran }} ({{ $ta->semester }})
                                        </option>
                                    @endforeach
                                </select>
                                <small class="text-muted" style="font-size: 0.74rem;">Pastikan flag Kenaikan/Kelulusan dibuka di Tahun Akademik terpilih.</small>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Jenis Proses <span class="text-danger">*</span></label>
                                <select name="keterangan" id="jenisProses" class="form-select" required onchange="toggleKelasTujuan()">
                                    <option value="Naik Kelas">Naik Kelas</option>
                                    <option value="Tinggal Kelas">Tinggal Kelas</option>
                                    <option value="Lulus">Lulus (Menjadi Alumni)</option>
                                </select>
                            </div>

                            <div class="mb-4" id="groupKelasTujuan">
                                <label class="form-label small fw-bold">Kelas / Halaqah Tujuan</label>
                                <select name="kelas_tujuan_id" class="form-select">
                                    <option value="">-- Pilih Kelas Tujuan --</option>
                                    @foreach($kelasList as $k)
                                        <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-taud-orange w-100" {{ $siswaList->isEmpty() ? 'disabled' : '' }}>
                                <i class="bi-check2-all me-1"></i> Proses Sekarang
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        @endif
    @endif
@endsection

@push('scripts')
<script>
    function toggleAllSantri(forceState) {
        const checks = document.querySelectorAll('.santri-check');
        const master = document.getElementById('checkAllSantri');
        const target = typeof forceState === 'boolean' ? forceState : !master.checked;
        if (master) master.checked = target;
        checks.forEach(c => c.checked = target);
    }

    function toggleKelasTujuan() {
        const val = document.getElementById('jenisProses').value;
        document.getElementById('groupKelasTujuan').style.display = val === 'Lulus' ? 'none' : 'block';
    }
</script>
@endpush
