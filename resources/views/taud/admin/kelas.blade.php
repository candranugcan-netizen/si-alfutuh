@extends('taud.admin.layout')

@section('title', 'Data Kelas TAUD')
@section('page_title', 'Data Kelas / Halaqah')
@section('page_subtitle', 'Kelola kelompok belajar dan kapasitas santri TAUD Al Futuh')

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
                <i class="bi-door-open fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Data Master</span>
                <h4 class="fw-bold mb-0">Data Kelas / Halaqah TAUD</h4>
                <p class="text-muted small mb-0">Terikat dengan Tahun Akademik TAUD untuk pengelompokan santri.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-green d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahKelas">
                <i class="bi-plus-circle"></i>
                <span>Tambah Kelas</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Kelas TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_kelas</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.kelas.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex flex-wrap gap-2 flex-grow-1">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama kelas/halaqah...">
                    <select name="taud_tahun_akademik_id" class="form-select form-select-sm" style="max-width: 220px;" onchange="this.form.submit()">
                        <option value="">-- Semua Tahun Akademik --</option>
                        @foreach($tahunAkademikList as $ta)
                            <option value="{{ $ta->id }}" {{ request('taud_tahun_akademik_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-taud-orange px-3">Filter</button>
                    @if(request()->hasAny(['search', 'taud_tahun_akademik_id']))
                        <a href="{{ route('taud.admin.kelas.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    Total: {{ $kelasList->count() }} Kelas
                </span>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">Nama Kelas / Halaqah</th>
                            <th class="py-3 px-3">Kelompok</th>
                            <th class="py-3 px-3">Tahun Akademik</th>
                            <th class="py-3 px-3">Santri / Kapasitas</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($kelasList as $idx => $k)
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $k->nama_kelas }}</td>
                                <td class="py-3 px-3">{{ $k->kelompok ?: '-' }}</td>
                                <td class="py-3 px-3">
                                    @if($k->tahunAkademik)
                                        <span class="badge badge-taud-orange">{{ $k->tahunAkademik->tahun_ajaran }} ({{ $k->tahunAkademik->semester }})</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge badge-taud-green">{{ $k->siswa_count }} / {{ $k->kapasitas }} Santri</span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2"
                                            onclick="openEditKelas({{ json_encode($k) }})" title="Edit">
                                        <i class="bi-pencil-square text-dark"></i>
                                    </button>
                                    <form action="{{ route('taud.admin.kelas.destroy', $k->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kelas {{ $k->nama_kelas }}?')">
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
                                <td colspan="6" class="text-center py-5 text-muted">Belum ada data kelas TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahKelas" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.kelas.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Kelas / Halaqah TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tahun Akademik</label>
                                <select name="taud_tahun_akademik_id" class="form-select">
                                    <option value="">-- Otomatis Tahun Akademik Aktif --</option>
                                    @foreach($tahunAkademikList as $ta)
                                        <option value="{{ $ta->id }}" {{ ($activeTA && $activeTA->id == $ta->id) ? 'selected' : '' }}>
                                            {{ $ta->tahun_ajaran }} ({{ $ta->semester }}) {{ $ta->is_active ? '• Aktif' : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Kelas / Halaqah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Halaqah Abu Bakar" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Kelompok / Usia</label>
                                    <input type="text" name="kelompok" class="form-control" placeholder="Contoh: 3-4 Tahun / A">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Kapasitas <span class="text-danger">*</span></label>
                                    <input type="number" name="kapasitas" class="form-control" value="15" min="1" max="100" required>
                                </div>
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
        <div class="modal fade" id="modalEditKelas" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditKelas" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Kelas / Halaqah TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Tahun Akademik</label>
                                <select name="taud_tahun_akademik_id" id="editKelasTA" class="form-select">
                                    <option value="">-- Tidak Terikat --</option>
                                    @foreach($tahunAkademikList as $ta)
                                        <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }} ({{ $ta->semester }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Kelas / Halaqah <span class="text-danger">*</span></label>
                                <input type="text" name="nama_kelas" id="editKelasNama" class="form-control" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Kelompok / Usia</label>
                                    <input type="text" name="kelompok" id="editKelasKelompok" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Kapasitas <span class="text-danger">*</span></label>
                                    <input type="number" name="kapasitas" id="editKelasKapasitas" class="form-control" min="1" max="100" required>
                                </div>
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
    function openEditKelas(k) {
        document.getElementById('formEditKelas').action = "{{ url('taud-admin/kelas') }}/" + k.id;
        document.getElementById('editKelasTA').value = k.taud_tahun_akademik_id || '';
        document.getElementById('editKelasNama').value = k.nama_kelas || '';
        document.getElementById('editKelasKelompok').value = k.kelompok || '';
        document.getElementById('editKelasKapasitas').value = k.kapasitas || 15;
        new bootstrap.Modal(document.getElementById('modalEditKelas')).show();
    }
</script>
@endpush
