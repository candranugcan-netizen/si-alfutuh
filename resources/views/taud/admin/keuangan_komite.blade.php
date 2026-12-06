@extends('taud.admin.layout')

@section('title', 'Keuangan Komite TAUD')
@section('page_title', 'Keuangan Komite TAUD')
@section('page_subtitle', 'Pencatatan kas komite, infaq kegiatan, dan unggah bukti nota TAUD')

@section('content')
    @if(session('success'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
            <i class="bi-check-circle-fill fs-5" style="color: #1b6e42;"></i>
            <div class="small text-dark fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <ul class="mb-0 small text-danger ps-3">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #f2f8f4; color: #1b6e42; border: 1px solid #cce3d4;">
                <i class="bi-cash-coin fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Keuangan Komite</span>
                <h4 class="fw-bold mb-0">Keuangan Komite TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Transparansi kas komite beserta unggah bukti/nota transaksi.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-green d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahKomite">
                <i class="bi-plus-circle"></i>
                <span>Catat Transaksi Komite</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Keuangan Komite TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_keuangan_komite</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Ringkasan Saldo -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="taud-card p-3" style="border-left: 4px solid #1b6e42 !important;">
                    <div class="small text-muted">Total Pemasukan</div>
                    <div class="fs-4 fw-bold font-heading" style="color: #1b6e42;">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="taud-card p-3" style="border-left: 4px solid #d96b1f !important;">
                    <div class="small text-muted">Total Pengeluaran</div>
                    <div class="fs-4 fw-bold font-heading" style="color: #d96b1f;">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="taud-card p-3" style="border-left: 4px solid #0f172a !important;">
                    <div class="small text-muted">Saldo Komite TAUD</div>
                    <div class="fs-4 fw-bold font-heading text-dark">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="taud-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Tanggal</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Keterangan & Pencatat</th>
                            <th class="py-3 px-3">Bukti Nota</th>
                            <th class="py-3 px-3 text-end">Nominal</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($transaksi as $t)
                            <tr>
                                <td class="py-3 px-4 fw-bold text-dark">{{ $t->tanggal->translatedFormat('d M Y') }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $t->jenis_transaksi === 'pemasukan' ? 'badge-taud-green' : 'badge-taud-orange' }}">
                                        {{ ucfirst($t->jenis_transaksi) }} &bull; {{ $t->kategori }}
                                    </span>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="text-dark">{{ $t->keterangan ?: '-' }}</div>
                                    <small class="text-muted">Oleh: {{ $t->komite->nama_komite ?? ($t->user->name ?? 'Admin') }}</small>
                                </td>
                                <td class="py-3 px-3">
                                    @if($t->bukti_nota)
                                        <a href="{{ asset('storage/taud_bukti_komite/' . $t->bukti_nota) }}" target="_blank" class="btn btn-sm btn-light border">
                                            <i class="bi-image me-1"></i> Lihat Nota
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-end fw-bold {{ $t->jenis_transaksi === 'pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $t->jenis_transaksi === 'pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <form action="{{ route('taud.admin.keuangan-komite.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi komite ini?')">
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
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada catatan keuangan komite TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($transaksi->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $transaksi->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahKomite" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.keuangan-komite.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Catat Transaksi Komite TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Tanggal <span class="text-danger">*</span></label>
                                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jenis <span class="text-danger">*</span></label>
                                    <select name="jenis_transaksi" class="form-select" required>
                                        <option value="pemasukan">Pemasukan</option>
                                        <option value="pengeluaran">Pengeluaran</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Kategori <span class="text-danger">*</span></label>
                                    <input type="text" name="kategori" class="form-control" placeholder="Misal: Infaq / Konsumsi" required>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Nominal (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="nominal" class="form-control" min="0" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Keterangan</label>
                                <textarea name="keterangan" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">Unggah Bukti Nota (Opsional)</label>
                                <input type="file" name="bukti_nota" class="form-control form-control-sm" accept="image/*">
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection
