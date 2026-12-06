@extends('taud.admin.layout')

@section('title', 'Data Santri TAUD')
@section('page_title', 'Data Santri TAUD')
@section('page_subtitle', 'Basis data induk santri TAUD Al Futuh terikat Tahun Akademik')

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
                <i class="bi-people fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-green mb-1" style="font-size: 0.72rem;">Data Master</span>
                <h4 class="fw-bold mb-0">Data Santri TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Santri baru otomatis terikat ke Tahun Akademik TAUD aktif.</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-green d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahSiswa">
                <i class="bi-plus-circle"></i>
                <span>Tambah Santri</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Santri TAUD Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">Jalankan migrasi database terlebih dahulu untuk membuat tabel <code>taud_siswa</code>.</p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <div class="taud-card overflow-hidden">
            <form method="GET" action="{{ route('taud.admin.siswa.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex flex-wrap gap-2 flex-grow-1">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 210px;" placeholder="Cari nama, NIS, wali...">
                    <select name="taud_tahun_akademik_id" class="form-select form-select-sm" style="max-width: 190px;" onchange="this.form.submit()">
                        <option value="">Semua Tahun Akademik</option>
                        @foreach($tahunAkademikList as $ta)
                            <option value="{{ $ta->id }}" {{ request('taud_tahun_akademik_id') == $ta->id ? 'selected' : '' }}>
                                {{ $ta->tahun_ajaran }} ({{ $ta->semester }})
                            </option>
                        @endforeach
                    </select>
                    <select name="taud_kelas_id" class="form-select form-select-sm" style="max-width: 180px;" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ request('taud_kelas_id') == $k->id ? 'selected' : '' }}>{{ $k->nama_kelas }}</option>
                        @endforeach
                    </select>
                    <select name="status_siswa" class="form-select form-select-sm" style="max-width: 140px;" onchange="this.form.submit()">
                        <option value="">Semua Status</option>
                        <option value="Aktif" {{ request('status_siswa') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Lulus" {{ request('status_siswa') === 'Lulus' ? 'selected' : '' }}>Lulus</option>
                        <option value="Keluar" {{ request('status_siswa') === 'Keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                    <button type="submit" class="btn btn-sm btn-taud-orange px-3">Filter</button>
                    @if(request()->hasAny(['search', 'taud_tahun_akademik_id', 'taud_kelas_id', 'status_siswa']))
                        <a href="{{ route('taud.admin.siswa.index') }}" class="btn btn-sm btn-light border">Reset</a>
                    @endif
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">NIS</th>
                            <th class="py-3 px-3">Nama Santri</th>
                            <th class="py-3 px-3">Kelas / Halaqah</th>
                            <th class="py-3 px-3">Tahun Akademik</th>
                            <th class="py-3 px-3">Wali & HP</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($siswas as $s)
                            <tr>
                                <td class="py-3 px-4 text-muted">{{ $s->nis ?: '-' }}</td>
                                <td class="py-3 px-3">
                                    <div class="fw-bold text-dark">{{ $s->nama_siswa }}</div>
                                    <span class="text-muted">{{ $s->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                                </td>
                                <td class="py-3 px-3">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    @if($s->tahunAkademik)
                                        <span class="badge badge-taud-orange">{{ $s->tahunAkademik->tahun_ajaran }} ({{ $s->tahunAkademik->semester }})</span>
                                    @else
                                        <span class="text-muted">{{ $s->tahun_masuk ?: '-' }}</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $s->orangTua->nama_wali ?? ($s->nama_wali ?: '-') }}</div>
                                    <div class="text-muted">{{ $s->orangTua->no_hp ?? ($s->no_hp_wali ?: '-') }}</div>
                                    @if($s->orangTua && $s->orangTua->user)
                                        <span class="badge badge-taud-green mt-1" style="font-size: 0.7rem;">
                                            <i class="bi-person-check me-1"></i>{{ $s->orangTua->user->email }}
                                        </span>
                                    @else
                                        <span class="badge badge-taud-muted mt-1" style="font-size: 0.7rem;">Belum terhubung akun</span>
                                    @endif
                                </td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $s->status_siswa === 'Aktif' ? 'badge-taud-green' : ($s->status_siswa === 'Lulus' ? 'badge-taud-orange' : 'badge-taud-muted') }}">
                                        {{ $s->status_siswa }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <button type="button" class="btn btn-sm btn-light border py-1 px-2"
                                            onclick="openEditSiswa({{ json_encode([
                                                'id' => $s->id,
                                                'taud_tahun_akademik_id' => $s->taud_tahun_akademik_id,
                                                'taud_kelas_id' => $s->taud_kelas_id,
                                                'nis' => $s->nis,
                                                'nama_siswa' => $s->nama_siswa,
                                                'jenis_kelamin' => $s->jenis_kelamin,
                                                'tempat_lahir' => $s->tempat_lahir,
                                                'tanggal_lahir' => optional($s->tanggal_lahir)->format('Y-m-d'),
                                                'alamat' => $s->alamat,
                                                'nama_wali' => $s->orangTua->nama_wali ?? $s->nama_wali,
                                                'email_ortu' => $s->orangTua->user->email ?? '',
                                                'no_hp_wali' => $s->orangTua->no_hp ?? $s->no_hp_wali,
                                                'agama' => $s->agama,
                                                'anak_ke' => $s->anak_ke,
                                                'nominal_spp' => $s->nominal_spp,
                                                'status_siswa' => $s->status_siswa,
                                            ]) }})" title="Edit">
                                        <i class="bi-pencil-square text-dark"></i>
                                    </button>
                                    <form action="{{ route('taud.admin.siswa.destroy', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus santri {{ $s->nama_siswa }}?')">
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
                                <td colspan="7" class="text-center py-5 text-muted">Belum ada data santri TAUD.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($siswas->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $siswas->links() }}
                </div>
            @endif
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahSiswa" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.siswa.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Santri TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Tahun Akademik (Penerimaan)</label>
                                    <select name="taud_tahun_akademik_id" class="form-select">
                                        <option value="">-- Otomatis Tahun Akademik Aktif --</option>
                                        @foreach($tahunAkademikList as $ta)
                                            <option value="{{ $ta->id }}" {{ ($activeTA && $activeTA->id == $ta->id) ? 'selected' : '' }}>
                                                {{ $ta->tahun_ajaran }} ({{ $ta->semester }}) {{ $ta->is_active ? '• Aktif' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kelas / Halaqah</label>
                                    <select name="taud_kelas_id" class="form-select">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($kelasList as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">NIS</label>
                                    <input type="text" name="nis" class="form-control">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold">Nama Lengkap Santri <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_siswa" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" class="form-select" required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Anak ke-</label>
                                    <input type="text" name="anak_ke" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Status</label>
                                    <select name="status_siswa" class="form-select" required>
                                        <option value="Aktif" selected>Aktif</option>
                                        <option value="Lulus">Lulus</option>
                                        <option value="Keluar">Keluar</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Nama Wali <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_wali" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Email Login Orang Tua <span class="text-danger">*</span></label>
                                    <input type="email" name="email_ortu" class="form-control" placeholder="contoh@gmail.com" required>
                                    <small class="text-muted" style="font-size: 0.72rem;">Otomatis membuat akun (password default: <code>ortu123</code>)</small>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">No. HP / WA Wali</label>
                                    <input type="text" name="no_hp_wali" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Nominal SPP (Rp)</label>
                                    <input type="number" name="nominal_spp" class="form-control" value="0" min="0">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <input type="text" name="alamat" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Foto Anak</label>
                                    <input type="file" name="foto_anak" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Akta Kelahiran</label>
                                    <input type="file" name="akta_kelahiran" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Kartu Keluarga</label>
                                    <input type="file" name="kartu_keluarga" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-top">
                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-taud-green btn-sm px-4">Simpan Santri</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Modal Edit -->
        <div class="modal fade" id="modalEditSiswa" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditSiswa" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Santri TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Tahun Akademik</label>
                                    <select name="taud_tahun_akademik_id" id="editSiswaTA" class="form-select">
                                        <option value="">-- Pilih Tahun Akademik --</option>
                                        @foreach($tahunAkademikList as $ta)
                                            <option value="{{ $ta->id }}">{{ $ta->tahun_ajaran }} ({{ $ta->semester }})</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small fw-bold">Kelas / Halaqah</label>
                                    <select name="taud_kelas_id" id="editSiswaKelas" class="form-select">
                                        <option value="">-- Pilih Kelas --</option>
                                        @foreach($kelasList as $k)
                                            <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">NIS</label>
                                    <input type="text" name="nis" id="editSiswaNis" class="form-control">
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold">Nama Lengkap Santri <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_siswa" id="editSiswaNama" class="form-control" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label small fw-bold">Jenis Kelamin <span class="text-danger">*</span></label>
                                    <select name="jenis_kelamin" id="editSiswaJK" class="form-select" required>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Tempat Lahir</label>
                                    <input type="text" name="tempat_lahir" id="editSiswaTempat" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Tanggal Lahir</label>
                                    <input type="date" name="tanggal_lahir" id="editSiswaTgl" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Anak ke-</label>
                                    <input type="text" name="anak_ke" id="editSiswaAnakKe" class="form-control">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label small fw-bold">Status</label>
                                    <select name="status_siswa" id="editSiswaStatus" class="form-select" required>
                                        <option value="Aktif">Aktif</option>
                                        <option value="Lulus">Lulus</option>
                                        <option value="Keluar">Keluar</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Nama Wali <span class="text-danger">*</span></label>
                                    <input type="text" name="nama_wali" id="editSiswaWali" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Email Login Orang Tua <span class="text-danger">*</span></label>
                                    <input type="email" name="email_ortu" id="editSiswaEmailOrtu" class="form-control" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">No. HP / WA Wali</label>
                                    <input type="text" name="no_hp_wali" id="editSiswaHp" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Nominal SPP (Rp)</label>
                                    <input type="number" name="nominal_spp" id="editSiswaSpp" class="form-control" min="0">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label small fw-bold">Alamat</label>
                                    <input type="text" name="alamat" id="editSiswaAlamat" class="form-control">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Ganti Foto Anak</label>
                                    <input type="file" name="foto_anak" class="form-control form-control-sm" accept="image/*">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Ganti Akta</label>
                                    <input type="file" name="akta_kelahiran" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small fw-bold">Ganti KK</label>
                                    <input type="file" name="kartu_keluarga" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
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
    function openEditSiswa(s) {
        document.getElementById('formEditSiswa').action = "{{ url('taud-admin/siswa') }}/" + s.id;
        document.getElementById('editSiswaTA').value = s.taud_tahun_akademik_id || '';
        document.getElementById('editSiswaKelas').value = s.taud_kelas_id || '';
        document.getElementById('editSiswaNis').value = s.nis || '';
        document.getElementById('editSiswaNama').value = s.nama_siswa || '';
        document.getElementById('editSiswaJK').value = s.jenis_kelamin || 'L';
        document.getElementById('editSiswaTempat').value = s.tempat_lahir || '';
        document.getElementById('editSiswaTgl').value = s.tanggal_lahir || '';
        document.getElementById('editSiswaAnakKe').value = s.anak_ke || '';
        document.getElementById('editSiswaStatus').value = s.status_siswa || 'Aktif';
        document.getElementById('editSiswaWali').value = s.nama_wali || '';
        document.getElementById('editSiswaEmailOrtu').value = s.email_ortu || '';
        document.getElementById('editSiswaHp').value = s.no_hp_wali || '';
        document.getElementById('editSiswaSpp').value = s.nominal_spp || 0;
        document.getElementById('editSiswaAlamat').value = s.alamat || '';
        new bootstrap.Modal(document.getElementById('modalEditSiswa')).show();
    }
</script>
@endpush
