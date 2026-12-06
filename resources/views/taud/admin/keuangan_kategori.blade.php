@extends('taud.admin.layout')

@section('title', 'Kategori Transaksi TAUD')
@section('page_title', 'Kategori Transaksi')
@section('page_subtitle', 'Pos pemasukan dan pengeluaran keuangan TAUD Al Futuh')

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
                <i class="bi-tags fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Keuangan</span>
                <h4 class="fw-bold mb-0">Kategori Transaksi TAUD</h4>
                <p class="text-muted small mb-0">Tambahkan kategori seperti <strong>SPP Bulanan</strong> (Pemasukan) dan pos pengeluaran operasional.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-green d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahKat">
                <i class="bi-plus-circle"></i>
                <span>Tambah Kategori</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Kategori Transaksi TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_kategori_transaksi</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">Nama Kategori</th>
                            <th class="py-3 px-3">Jenis</th>
                            <th class="py-3 px-3">Deskripsi</th>
                            <th class="py-3 px-3">Transaksi</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($kategori as $idx => $k)
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $k->nama_kategori }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $k->jenis === 'Pemasukan' ? 'badge-taud-green' : 'badge-taud-orange' }}">
                                        {{ $k->jenis }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-muted">{{ $k->deskripsi ?: '-' }}</td>
                                <td class="py-3 px-3">{{ $k->transaksi_count }}</td>
                                <td class="py-3 px-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2"
                                            onclick="openEditKat({{ json_encode($k) }})" title="Edit">
                                        <i class="bi-pencil-square text-dark"></i>
                                    </button>
                                    <form action="{{ route('taud.admin.keuangan.kategori.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kategori {{ $k->nama_kategori }}?')">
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
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada kategori transaksi TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahKat" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.keuangan.kategori.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Kategori Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kategori" class="form-control" placeholder="Contoh: SPP Bulanan / Infaq Kegiatan" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Jenis <span class="text-danger">*</span></label>
                                <select name="jenis" class="form-select" required>
                                    <option value="Pemasukan">Pemasukan</option>
                                    <option value="Pengeluaran">Pengeluaran</option>
                                </select>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" class="form-control" rows="2"></textarea>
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

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEditKat" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditKat" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Kategori Transaksi</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kategori" id="editKatNama" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Jenis <span class="text-danger">*</span></label>
                                <select name="jenis" id="editKatJenis" class="form-select" required>
                                    <option value="Pemasukan">Pemasukan</option>
                                    <option value="Pengeluaran">Pengeluaran</option>
                                </select>
                            </div>
                            <div class="mb-0">
                                <label class="form-label small fw-bold">Deskripsi</label>
                                <textarea name="deskripsi" id="editKatDesk" class="form-control" rows="2"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-orange btn-sm px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openEditKat(k) {
        document.getElementById('formEditKat').action = "{{ url('taud-admin/keuangan/kategori') }}/" + k.id;
        document.getElementById('editKatNama').value = k.nama_kategori || '';
        document.getElementById('editKatJenis').value = k.jenis || 'Pemasukan';
        document.getElementById('editKatDesk').value = k.deskripsi || '';
        new bootstrap.Modal(document.getElementById('modalEditKat')).show();
    }
</script>
@endpush
