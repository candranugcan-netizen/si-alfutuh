@extends('taud.admin.layout')

@section('title', 'Data Alumni TAUD')
@section('page_title', 'Data Alumni TAUD')
@section('page_subtitle', 'Arsip santri yang telah lulus dari TAUD Al Futuh')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-mortarboard fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Data Master</span>
                <h4 class="fw-bold mb-0">Data Alumni TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Daftar santri berstatus Lulus berdasarkan Tahun Akademik kelulusan.</p>
            </div>
        </div>
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Alumni / Riwayat Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk menyiapkan tabel <code>taud_siswa</code> dan <code>taud_riwayat_kelas</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.alumni.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2 flex-grow-1">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama alumni, NIS, wali...">
                    <select name="taud_tahun_akademik_id" class="form-select form-select-sm" style="max-width: 220px;" onchange="this.form.submit()">
                        <option value="">-- Semua Tahun Akademik --</option>
                        @foreach($tahunAkademikList as $ta)
                            <option value="{{ $ta->id }}" {{ request('taud_tahun_akademik_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-taud-green px-3">Filter</button>
                    @if(request()->hasAny(['search', 'taud_tahun_akademik_id']))
                        <a href="{{ route('taud.admin.alumni.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    Total Alumni: {{ $alumniList->count() }}
                </span>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">NIS</th>
                            <th class="py-3 px-3">Nama Alumni</th>
                            <th class="py-3 px-3">Kelas Terakhir</th>
                            <th class="py-3 px-3">Tahun Akademik Lulus</th>
                            <th class="py-3 px-3">Wali & Kontak</th>
                            <th class="py-3 px-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($alumniList as $idx => $a)
                            @php($lulusHistory = $a->riwayatKelas->firstWhere('keterangan', 'Lulus'))
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 text-muted">{{ $a->nis ?: '-' }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $a->nama_siswa }}</td>
                                <td class="py-3 px-3">{{ $a->kelas->nama_kelas ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    @if($lulusHistory && $lulusHistory->tahunAkademik)
                                        <span class="badge badge-taud-orange">{{ $lulusHistory->tahunAkademik->tahun_ajaran }} ({{ $lulusHistory->tahunAkademik->semester }})</span>
                                    @elseif($a->tahunAkademik)
                                        <span class="badge badge-taud-orange">{{ $a->tahunAkademik->tahun_ajaran }} ({{ $a->tahunAkademik->semester }})</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $a->nama_wali ?: '-' }}</div>
                                    <span class="text-muted">{{ $a->no_hp_wali ?: '-' }}</span>
                                </td>
                                <td class="py-3 px-4"><span class="badge badge-taud-green">Lulus</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data alumni TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
@endsection
