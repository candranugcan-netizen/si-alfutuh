@extends('taud.admin.layout')

@section('title', 'Buku Kas TAUD')
@section('page_title', 'Buku Kas & SPP TAUD')
@section('page_subtitle', 'Pencatatan kas masuk, kas keluar, dan pembayaran SPP multi-bulan')

@section('content')
    @if(session('success'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #f2f8f4; border-left: 4px solid #1b6e42 !important;">
            <i class="bi-check-circle-fill fs-5" style="color: #1b6e42;"></i>
            <div class="small text-dark fw-semibold">{{ session('success') }}</div>
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-wallet2 fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Keuangan</span>
                <h4 class="fw-bold mb-0">Buku Kas & SPP TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Pembayaran SPP bebas lintas bulan dan tahun seperti di RA.</p>
            </div>
        </div>

        @if($tableReady)
            <a href="{{ route('taud.admin.keuangan.transaksi.create') }}" class="btn btn-taud-orange d-inline-flex align-items-center gap-2">
                <i class="bi-plus-circle"></i>
                <span>Catat Transaksi / SPP</span>
            </a>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Transaksi TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_transaksi</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Summary Cards -->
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
                    <div class="small text-muted">Saldo Akhir</div>
                    <div class="fs-4 fw-bold font-heading text-dark">Rp {{ number_format($saldoAkhir, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>

        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.keuangan.transaksi.index') }}" class="p-3 p-md-4 border-bottom bg-white">
                <div class="row g-2 align-items-end">
                    <div class="col-md-3">
                        <label class="form-label small text-muted mb-1">Cari</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control form-control-sm" placeholder="No. TRX, santri, bulan...">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted mb-1">Jenis</label>
                        <select name="jenis" class="form-select form-select-sm">
                            <option value="">Semua</option>
                            <option value="Pemasukan" {{ request('jenis') === 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                            <option value="Pengeluaran" {{ request('jenis') === 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted mb-1">Pos Kantong Dana</label>
                        <select name="pos_dana" class="form-select form-select-sm">
                            <option value="">Kas Umum</option>
                            @foreach($kategoriPemasukan as $kp)
                                <option value="{{ $kp->id }}" {{ request('pos_dana') == $kp->id ? 'selected' : '' }}>{{ $kp->nama_kategori }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted mb-1">Dari Tanggal</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-2">
                        <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}" class="form-control form-control-sm">
                    </div>
                    <div class="col-md-1 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-taud-green w-100">Filter</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Tanggal & No. TRX</th>
                            <th class="py-3 px-3">Kategori</th>
                            <th class="py-3 px-3">Santri / Periode SPP</th>
                            <th class="py-3 px-3">Keterangan</th>
                            <th class="py-3 px-3 text-end">Nominal</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($transaksi as $t)
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold text-dark">{{ $t->tanggal->translatedFormat('d M Y') }}</div>
                                    <span class="text-muted">{{ $t->no_transaksi }}</span>
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $t->jenis === 'Pemasukan' ? 'badge-taud-green' : 'badge-taud-orange' }}">
                                        {{ $t->kategori->nama_kategori ?? '-' }}
                                    </span>
                                    @if($t->sumberDana)
                                        <div class="text-muted mt-1" style="font-size: 0.72rem;">Sumber: {{ $t->sumberDana->nama_kategori }}</div>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    @if($t->siswa)
                                        <div class="fw-semibold text-dark">{{ $t->siswa->nama_siswa }}</div>
                                        @if($t->untuk_bulan)
                                            <span class="badge badge-taud-green mt-1">{{ $t->untuk_bulan }}</span>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3 text-muted">{{ $t->keterangan ?: '-' }}</td>
                                <td class="py-3 px-3 text-end fw-bold {{ $t->jenis === 'Pemasukan' ? 'text-success' : 'text-danger' }}">
                                    {{ $t->jenis === 'Pemasukan' ? '+' : '-' }} Rp {{ number_format($t->nominal, 0, ',', '.') }}
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <form action="{{ route('taud.admin.keuangan.transaksi.destroy', $t->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus transaksi {{ $t->no_transaksi }}?')">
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
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada transaksi tercatat.</td>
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
    @endif
@endsection
