@extends('academy.admin.layout')

@section('title', 'Pendaftaran & Pembayaran Academy')
@section('page_title', 'Pendaftaran & Pembayaran')
@section('page_subtitle', 'Konfirmasi transfer manual peserta agar akses materi berbayar terbuka')

@section('content')
    <!-- Ringkasan KPI -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Menunggu Konfirmasi</div>
                <div class="h3 fw-bold mb-0 mt-1" style="color: #8a5a08;">{{ $stats['pending'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Akses Aktif</div>
                <div class="h3 fw-bold mb-0 mt-1" style="color: #14532d;">{{ $stats['aktif'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Ditolak</div>
                <div class="h3 fw-bold mb-0 mt-1 text-danger">{{ $stats['ditolak'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="academy-card p-3">
                <div class="small text-muted fw-semibold">Total Pembayaran Aktif</div>
                <div class="h4 fw-bold mb-0 mt-1" style="color: var(--academy-navy);">Rp {{ number_format($stats['total_nominal'], 0, ',', '.') }}</div>
            </div>
        </div>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.pendaftaran.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama, email, WA, bank...">
                <select name="status" class="form-select form-select-sm" style="max-width: 170px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Menunggu Konfirmasi</option>
                    <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <select name="academy_materi_id" class="form-select form-select-sm" style="max-width: 210px;" onchange="this.form.submit()">
                    <option value="">Semua Materi</option>
                    @foreach($materiList as $m)
                        <option value="{{ $m->id }}" {{ request('academy_materi_id') == $m->id ? 'selected' : '' }}>{{ $m->judul }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'status', 'academy_materi_id']))
                    <a href="{{ route('academy.admin.pendaftaran.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                Total: {{ $pendaftaranList->total() }} Data
            </span>
        </form>

        @if($pendaftaranList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-receipt fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada data pendaftaran atau pembayaran.</div>
                <div class="small">Pendaftaran peserta Academy akan muncul di sini.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Peserta</th>
                            <th class="py-3 px-3">Materi</th>
                            <th class="py-3 px-3">Pembayaran</th>
                            <th class="py-3 px-3">Bukti</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($pendaftaranList as $pd)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold text-dark">{{ $pd->peserta->nama_lengkap ?? '-' }}</div>
                                    <div class="text-muted">{{ $pd->peserta->email ?? '-' }}</div>
                                    @if(!empty($pd->peserta->no_wa))
                                        <div class="text-muted">{{ $pd->peserta->no_wa }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $pd->materi->judul ?? '-' }}</div>
                                    <div class="text-muted">{{ $pd->materi->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($pd->metode_pembayaran === 'gratis')
                                        <span class="badge badge-academy-green">Gratis</span>
                                    @else
                                        <div class="fw-bold text-dark">Rp {{ number_format((int) $pd->nominal, 0, ',', '.') }}</div>
                                        <div class="text-muted">{{ $pd->nama_pengirim ?? '-' }} ({{ $pd->bank_pengirim ?? '-' }})</div>
                                        @if($pd->catatan_peserta)
                                            <div class="text-muted fst-italic" style="font-size: 0.74rem;">"{{ $pd->catatan_peserta }}"</div>
                                        @endif
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($pd->bukti_url)
                                        <a href="{{ $pd->bukti_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary py-1 px-2">
                                            <i class="bi-file-earmark-image me-1" aria-hidden="true"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($pd->status === 'aktif')
                                        <span class="badge badge-academy-green">Aktif</span>
                                    @elseif($pd->status === 'pending')
                                        <span class="badge badge-academy-gold">Menunggu</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill px-2 py-1">Ditolak</span>
                                    @endif
                                    @if($pd->dikonfirmasi_at)
                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">{{ $pd->dikonfirmasi_at->translatedFormat('d M Y, H:i') }}</div>
                                    @endif
                                    @if($pd->catatan_admin)
                                        <div class="text-muted" style="font-size: 0.72rem;">Catatan: {{ $pd->catatan_admin }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        @if($pd->status !== 'aktif')
                                            <form action="{{ route('academy.admin.pendaftaran.setujui', $pd->id) }}" method="POST" onsubmit="return confirm('Setujui pembayaran dan aktifkan akses materi untuk peserta ini?')">
                                                @csrf
                                                <button type="submit" class="btn btn-success btn-action">
                                                    <i class="bi-check-lg" aria-hidden="true"></i>
                                                    <span>Setujui</span>
                                                </button>
                                            </form>
                                        @endif
                                        @if($pd->status === 'pending')
                                            <button type="button" class="btn btn-outline-danger btn-action"
                                                    data-bs-toggle="modal" data-bs-target="#modalTolak{{ $pd->id }}">
                                                Tolak
                                            </button>
                                        @endif
                                        <form action="{{ route('academy.admin.pendaftaran.destroy', $pd->id) }}" method="POST" onsubmit="return confirm('Hapus data pendaftaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus" aria-label="Hapus pendaftaran">
                                                <i class="bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            @if($pd->status === 'pending')
                                <div class="modal fade" id="modalTolak{{ $pd->id }}" tabindex="-1" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form action="{{ route('academy.admin.pendaftaran.tolak', $pd->id) }}" method="POST" class="modal-content border-0 rounded-4">
                                            @csrf
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title fw-bold">Tolak Pembayaran</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                            </div>
                                            <div class="modal-body text-start">
                                                <p class="small text-muted mb-2">Peserta: <strong>{{ $pd->peserta->nama_lengkap ?? '-' }}</strong></p>
                                                <label class="form-label small fw-bold">Alasan / Catatan untuk Peserta</label>
                                                <textarea name="catatan_admin" class="form-control" rows="3" placeholder="Contoh: Nominal tidak sesuai atau foto bukti transfer kurang jelas."></textarea>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger btn-sm px-3">Tolak Pembayaran</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pendaftaranList->hasPages())
                <div class="p-3 border-top">
                    {{ $pendaftaranList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
