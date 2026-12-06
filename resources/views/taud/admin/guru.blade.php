@extends('taud.admin.layout')

@section('title', 'Data Guru TAUD')
@section('page_title', 'Data Guru & Ustadzah (GTK)')
@section('page_subtitle', 'Kelola data pendidik dan pengampu tahfidz TAUD Al Futuh')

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
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-person-badge fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Data Master</span>
                <h4 class="fw-bold mb-0">Data Guru & Ustadzah TAUD</h4>
                <p class="text-muted small mb-0">Daftar pengampu tahfidz dan tenaga kependidikan TAUD Al Futuh.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-orange d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahGuru">
                <i class="bi-plus-circle"></i>
                <span>Tambah Guru</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Guru TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_guru</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.guru.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="d-flex gap-2 flex-grow-1">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 280px;" placeholder="Cari nama, NIK, atau jabatan...">
                    <button type="submit" class="btn btn-sm btn-taud-green px-3">Cari</button>
                    @if(request('search'))
                        <a href="{{ route('taud.admin.guru.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    Total: {{ $gurus->count() }} Guru
                </span>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">No</th>
                            <th class="py-3 px-3">NIK / NIP</th>
                            <th class="py-3 px-3">Nama Guru / Ustadzah</th>
                            <th class="py-3 px-3">L/P</th>
                            <th class="py-3 px-3">Jabatan</th>
                            <th class="py-3 px-3">No. HP</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($gurus as $idx => $g)
                            <tr>
                                <td class="py-3 px-4">{{ $idx + 1 }}</td>
                                <td class="py-3 px-3 text-muted">{{ $g->nik ?: '-' }}</td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $g->nama_guru }}</td>
                                <td class="py-3 px-3">{{ $g->jenis_kelamin }}</td>
                                <td class="py-3 px-3">{{ $g->jabatan ?: '-' }}</td>
                                <td class="py-3 px-3">{{ $g->no_hp ?: '-' }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $g->status_aktif ? 'badge-taud-green' : 'badge-taud-muted' }}">
                                        {{ $g->status_aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2"
                                            onclick="openEditGuru({{ json_encode($g) }})" title="Edit">
                                        <i class="bi-pencil-square text-dark"></i>
                                    </button>
                                    <form action="{{ route('taud.admin.guru.destroy', $g->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data {{ $g->nama_guru }}?')">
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
                                <td colspan="8" class="text-center py-5 text-muted">Belum ada data guru TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahGuru" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.guru.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Guru / Ustadzah TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">NIK / NIP</label>
                                    <input type="text" name="nik" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="P" selected>Perempuan (P)</option>
                                        <option value="L">Laki-laki (L)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_guru" class="form-control" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jabatan</label>
                                    <input type="text" name="jabatan" class="form-control" placeholder="Contoh: Musyrifah Tahfidz">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">No. HP / WA</label>
                                    <input type="text" name="no_hp" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Alamat</label>
                                <textarea name="alamat" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status_aktif" value="1" id="addGuruAktif" checked>
                                <label class="form-check-label small fw-semibold" for="addGuruAktif">Status Aktif</label>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-orange btn-sm px-4">Simpan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEditGuru" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditGuru" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Guru / Ustadzah TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">NIK / NIP</label>
                                    <input type="text" name="nik" id="editGuruNik" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" id="editGuruJK" class="form-select" required>
                                        <option value="P">Perempuan (P)</option>
                                        <option value="L">Laki-laki (L)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama_guru" id="editGuruNama" class="form-control" required>
                            </div>
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Jabatan</label>
                                    <input type="text" name="jabatan" id="editGuruJabatan" class="form-control">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">No. HP / WA</label>
                                    <input type="text" name="no_hp" id="editGuruHp" class="form-control">
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Alamat</label>
                                <textarea name="alamat" id="editGuruAlamat" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="form-check form-switch">
                                <input class="form-check-input" type="checkbox" name="status_aktif" value="1" id="editGuruAktif">
                                <label class="form-check-label small fw-semibold" for="editGuruAktif">Status Aktif</label>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@push('scripts')
<script>
    function openEditGuru(g) {
        document.getElementById('formEditGuru').action = "{{ url('taud-admin/guru') }}/" + g.id;
        document.getElementById('editGuruNik').value = g.nik || '';
        document.getElementById('editGuruJK').value = g.jenis_kelamin || 'P';
        document.getElementById('editGuruNama').value = g.nama_guru || '';
        document.getElementById('editGuruJabatan').value = g.jabatan || '';
        document.getElementById('editGuruHp').value = g.no_hp || '';
        document.getElementById('editGuruAlamat').value = g.alamat || '';
        document.getElementById('editGuruAktif').checked = !!g.status_aktif;
        new bootstrap.Modal(document.getElementById('modalEditGuru')).show();
    }
</script>
@endpush
