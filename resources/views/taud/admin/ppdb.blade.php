@extends('taud.admin.layout')

@section('title', 'PPDB TAUD Al Futuh')
@section('page_title', 'PPDB TAUD Al Futuh')
@section('page_subtitle', 'Verifikasi pendaftaran santri baru TAUD dan pembuatan akun orang tua')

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
                <i class="bi-person-plus fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Penerimaan Santri</span>
                <h4 class="fw-bold mb-0">PPDB Online TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">
                    @if($activeTA)
                        Tahun Akademik Aktif: <strong>{{ $activeTA->tahun_ajaran }} ({{ $activeTA->semester }})</strong> &bull;
                        Status Penerimaan:
                        <span class="badge {{ $activeTA->buka_penerimaan ? 'badge-taud-green' : 'badge-taud-muted' }}">
                            {{ $activeTA->buka_penerimaan ? 'Dibuka' : 'Ditutup' }}
                        </span>
                    @else
                        Belum ada Tahun Akademik aktif.
                    @endif
                </p>
            </div>
        </div>
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel PPDB TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_ppdb_pendaftaran</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Statistik PPDB -->
        <div class="row g-3 mb-4">
            <div class="col-6 col-md-3">
                <div class="taud-card p-3">
                    <div class="small text-muted">Total Pendaftar</div>
                    <div class="fs-3 fw-bold font-heading text-dark">{{ $stats['total'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="taud-card p-3">
                    <div class="small text-muted">Menunggu (Pending)</div>
                    <div class="fs-3 fw-bold font-heading" style="color: #d96b1f;">{{ $stats['pending'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="taud-card p-3">
                    <div class="small text-muted">Diterima</div>
                    <div class="fs-3 fw-bold font-heading" style="color: #1b6e42;">{{ $stats['diterima'] }}</div>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="taud-card p-3">
                    <div class="small text-muted">Ditolak</div>
                    <div class="fs-3 fw-bold font-heading text-danger">{{ $stats['ditolak'] }}</div>
                </div>
            </div>
        </div>

        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.ppdb.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2 flex-grow-1">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 230px;" placeholder="Cari nama, no. daftar, email...">
                    <select name="taud_tahun_akademik_id" class="form-select form-select-sm" style="max-width: 200px;" onchange="this.form.submit()">
                        <option value="">Semua Tahun Akademik</option>
                        @foreach($tahunAkademikList as $ta)
                            <option value="{{ $ta->id }}" {{ request('taud_tahun_akademik_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                    <select name="status" class="form-select form-select-sm" style="max-width: 150px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Pending" {{ request('status') === 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="Diterima" {{ request('status') === 'Diterima' ? 'selected' : '' }}>Diterima</option>
                        <option value="Ditolak" {{ request('status') === 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-taud-orange px-3">Filter</button>
                    @if(request()->hasAny(['search', 'taud_tahun_akademik_id', 'status']))
                        <a href="{{ route('taud.admin.ppdb.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No. Daftar</th>
                            <th class="py-3 px-3">Calon Santri</th>
                            <th class="py-3 px-3">Orang Tua & Email Akun</th>
                            <th class="py-3 px-3">Tahun Akademik</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($pendaftar as $p)
                            <tr>
                                <td class="py-3 px-4 fw-bold text-dark">{{ $p->no_pendaftaran }}</td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-dark">{{ $p->nama_lengkap }}</div>
                                    <span class="text-muted">{{ $p->jenis_kelamin }} &bull; {{ $p->tempat_lahir }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $p->nama_ayah }} / {{ $p->nama_ibu }}</div>
                                    <div class="text-muted">{{ $p->email_ortu }} &bull; {{ $p->no_hp_ortu }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($p->tahunAkademik)
                                        <span class="badge badge-taud-orange">{{ $p->tahunAkademik->tahun_ajaran }} ({{ $p->tahunAkademik->semester }})</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $p->status === 'Diterima' ? 'badge-taud-green' : ($p->status === 'Pending' ? 'badge-taud-orange' : 'badge-taud-muted') }}">
                                        {{ $p->status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <a href="{{ route('taud.admin.ppdb.show', $p->id) }}" class="btn btn-sm btn-taud-green py-1 px-3">
                                        <i class="bi-eye me-1"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada pendaftar PPDB TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($pendaftar->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $pendaftar->links() }}
                </div>
            @endif
        </div>
    @endif
@endsection
