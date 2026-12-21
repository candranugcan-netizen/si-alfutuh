@extends('academy.admin.layout')

@section('title', 'Sertifikat Kelulusan')
@section('page_title', 'Sertifikat Kelulusan')
@section('page_subtitle', 'Setujui pengajuan sertifikat setelah peserta menyimpan data nama lengkap')

@section('content')
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Menunggu Persetujuan</div>
                <div class="h3 fw-bold mb-0 mt-1" style="color: #8a5a08;">{{ $stats['menunggu'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Disetujui / Terbit</div>
                <div class="h3 fw-bold mb-0 mt-1" style="color: #14532d;">{{ $stats['disetujui'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Belum Ajukan Nama</div>
                <div class="h3 fw-bold mb-0 mt-1 text-secondary">{{ $stats['belum_ajukan'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Ditolak</div>
                <div class="h3 fw-bold mb-0 mt-1 text-danger">{{ $stats['ditolak'] ?? 0 }}</div>
            </div>
        </div>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.sertifikat.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 220px;" placeholder="Cari nama atau nomor sertifikat...">
                <select name="sertifikat_status" class="form-select form-select-sm" style="max-width: 190px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="menunggu" {{ request('sertifikat_status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                    <option value="disetujui" {{ request('sertifikat_status') === 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                    <option value="belum_ajukan" {{ request('sertifikat_status') === 'belum_ajukan' ? 'selected' : '' }}>Belum Ajukan</option>
                    <option value="ditolak" {{ request('sertifikat_status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <select name="academy_materi_id" class="form-select form-select-sm" style="max-width: 210px;" onchange="this.form.submit()">
                    <option value="">Semua Materi</option>
                    @foreach($materiList as $m)
                        <option value="{{ $m->id }}" {{ request('academy_materi_id') == $m->id ? 'selected' : '' }}>{{ $m->judul }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'sertifikat_status', 'academy_materi_id']))
                    <a href="{{ route('academy.admin.sertifikat.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <a href="{{ route('academy.admin.sertifikat.export', request()->query()) }}" class="btn btn-sm btn-academy-outline">
                <i class="bi-download me-1" aria-hidden="true"></i> Export CSV
            </a>
        </form>

        @if($sertifikatList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-award fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada data peserta lulus.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Nama di Sertifikat</th>
                            <th class="py-3 px-3">Materi &amp; Jenjang</th>
                            <th class="py-3 px-3 text-center">Skor</th>
                            <th class="py-3 px-3">Nomor Sertifikat</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($sertifikatList as $p)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold text-dark">{{ $p->nama_peserta }}</div>
                                    <div class="text-muted">{{ $p->peserta->email ?? ($p->user->email ?? 'Peserta') }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $p->materi->judul ?? '-' }}</div>
                                    <div class="text-muted">{{ $p->materi->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3 text-center fw-bold">{{ $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-' }}</td>
                                <td class="py-3 px-3">
                                    @if($p->nomor_sertifikat)
                                        <code>{{ $p->nomor_sertifikat }}</code>
                                    @else
                                        <span class="text-muted">Belum terbit</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($p->sertifikat_status === 'disetujui')
                                        <span class="badge badge-academy-green">Disetujui</span>
                                    @elseif($p->sertifikat_status === 'menunggu')
                                        <span class="badge badge-academy-gold">Menunggu</span>
                                    @elseif($p->sertifikat_status === 'ditolak')
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Ditolak</span>
                                    @else
                                        <span class="badge badge-academy-muted">Belum Ajukan</span>
                                    @endif
                                    @if($p->catatan_sertifikat)
                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">{{ $p->catatan_sertifikat }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        @if($p->sertifikat_status !== 'disetujui')
                                            <form action="{{ route('academy.admin.sertifikat.setujui', $p->id) }}" method="POST" onsubmit="return confirm('Setujui dan terbitkan sertifikat untuk {{ addslashes($p->nama_peserta) }}?')">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-action">
                                                    <i class="bi-check-lg" aria-hidden="true"></i>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>
                                        @else
                                            <a href="{{ route('academy.admin.sertifikat.cetak', $p->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-academy btn-action">
                                                <i class="bi-file-earmark-pdf" aria-hidden="true"></i>
                                                <span>Cetak PDF</span>
                                            </a>
                                        @endif

                                        @if($p->sertifikat_status === 'menunggu')
                                            <button type="button" class="btn btn-outline-danger btn-action" data-bs-toggle="modal" data-bs-target="#modalTolakSertifikat{{ $p->id }}">
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>

                            @if($p->sertifikat_status === 'menunggu')
                                <div class="modal fade" id="modalTolakSertifikat{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('academy.admin.sertifikat.tolak', $p->id) }}" method="POST" class="modal-content border-0 rounded-4">
                                            @csrf
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fw-bold">Tolak Pengajuan Sertifikat</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p class="small text-muted mb-2">Nama di sertifikat: <strong>{{ $p->nama_peserta }}</strong></p>
                                                <label class="form-label small fw-bold">Catatan untuk Peserta</label>
                                                <textarea name="catatan_sertifikat" class="form-control" rows="3" placeholder="Contoh: Mohon gunakan nama lengkap sesuai identitas."></textarea>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger btn-sm px-3">Tolak Pengajuan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($sertifikatList->hasPages())
                <div class="p-3 border-top">
                    {{ $sertifikatList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
