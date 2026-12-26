@extends('layouts.app')

@section('title', 'Tahun Ajaran & Semester')

@section('content')
@if(session('success'))
    <div class="alert alert-success border rounded mb-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #eef7f1; border-color: #c6e1d0 !important; color: #14532d;">
        <span class="small font-weight-bold"><i class="fas fa-check-circle mr-2" aria-hidden="true"></i>{{ session('success') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger border rounded mb-3 d-flex align-items-center justify-content-between" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; color: #991b1b;">
        <span class="small font-weight-bold"><i class="fas fa-exclamation-triangle mr-2" aria-hidden="true"></i>{{ session('error') }}</span>
        <button type="button" class="close" data-dismiss="alert" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger border rounded mb-3" role="alert" style="background-color: #fef2f2; border-color: #fecaca !important; color: #991b1b;">
        <div class="font-weight-bold small mb-1">Validasi gagal:</div>
        <ul class="mb-0 small pl-3">
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4" style="gap: 0.75rem;">
    <div>
        <h1 class="h4 font-weight-bold text-dark mb-1">Tahun Ajaran &amp; Semester RA</h1>
        <p class="small text-muted mb-0">Ganjil: 1 Juli - 31 Desember &bull; Genap: 1 Januari - 30 Juni (terkunci otomatis).</p>
    </div>
    @if($hasEnhancedCols)
        <button type="button" class="btn btn-ra-primary btn-sm px-3" data-toggle="modal" data-target="#modalTambahTA">
            <i class="fas fa-plus mr-1" aria-hidden="true"></i> Tambah Tahun Ajaran
        </button>
    @endif
</div>

@if(!$hasEnhancedCols)
    <div class="ra-card p-4 mb-4" style="background-color: #fdf4ec; border-color: #edd2ba;">
        <h2 class="h6 font-weight-bold mb-2" style="color: #9e4710;">
            <i class="fas fa-database mr-1" aria-hidden="true"></i> Migrasi Kolom Tahun Ajaran Belum Dijalankan
        </h2>
        <p class="small text-dark mb-3">
            Kolom rentang semester terkunci, status PPDB, kenaikan kelas, dan kelulusan pada tabel <code>tahun_ajarans</code> belum dimigrasi. Jalankan migrasi terlebih dahulu (aman, tidak menimpa data lama).
        </p>
        <a href="{{ route('ops.database.migrate') }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm font-weight-bold px-3" style="background-color: #d96b1f; color: #ffffff; border-radius: 8px;">
            Jalankan Migrasi Database
        </a>
    </div>
@endif

<!-- Kartu Periode Aktif -->
<div class="ra-card p-4 mb-4" style="border-top: 4px solid #1b6e42;">
    <div class="row align-items-center">
        <div class="col-lg-6 mb-3 mb-lg-0">
            <div class="d-flex flex-wrap align-items-center mb-2" style="gap: 0.5rem;">
                <span class="badge px-2 py-1" style="background-color: #eef7f1; color: #14532d; border: 1px solid #c6e1d0;">Periode Aktif</span>
                @if($active && $active->tanggal_mulai && $active->tanggal_selesai)
                    <span class="small text-muted">
                        <i class="fas fa-lock mr-1" aria-hidden="true"></i>
                        {{ $active->tanggal_mulai->translatedFormat('d F Y') }} - {{ $active->tanggal_selesai->translatedFormat('d F Y') }}
                    </span>
                @endif
            </div>
            @if($active)
                <h2 class="h4 font-weight-bold mb-1" style="color: #14532d;">
                    {{ $active->nama }} &bull; Semester {{ $active->semester }}
                </h2>
                <p class="small text-muted mb-0">
                    {{ $active->keterangan ?: 'Menjadi patokan utama untuk Dashboard, PPDB, Kenaikan Kelas, Kelulusan, dan laporan RA Al Futuh.' }}
                </p>
            @else
                <h2 class="h5 font-weight-bold text-dark mb-1">Belum Ada Tahun Ajaran Aktif</h2>
                <p class="small text-muted mb-0">Tambahkan dan aktifkan satu periode tahun ajaran untuk mulai digunakan seluruh fitur RA.</p>
            @endif
        </div>
        <div class="col-lg-6">
            <div class="row">
                <div class="col-4">
                    <div class="p-3 rounded border text-center" style="background-color: {{ ($active && $active->buka_penerimaan) ? '#eef7f1' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_penerimaan) ? '#c6e1d0' : '#e2e8f0' }} !important;">
                        <div class="small text-muted mb-1">PPDB</div>
                        <span class="badge" style="background-color: {{ ($active && $active->buka_penerimaan) ? '#1b6e42' : '#94a3b8' }}; color: #ffffff;">
                            {{ ($active && $active->buka_penerimaan) ? 'Dibuka' : 'Tutup' }}
                        </span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded border text-center" style="background-color: {{ ($active && $active->buka_kenaikan) ? '#fdf4ec' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_kenaikan) ? '#edd2ba' : '#e2e8f0' }} !important;">
                        <div class="small text-muted mb-1">Kenaikan</div>
                        <span class="badge" style="background-color: {{ ($active && $active->buka_kenaikan) ? '#d96b1f' : '#94a3b8' }}; color: #ffffff;">
                            {{ ($active && $active->buka_kenaikan) ? 'Dibuka' : 'Tutup' }}
                        </span>
                    </div>
                </div>
                <div class="col-4">
                    <div class="p-3 rounded border text-center" style="background-color: {{ ($active && $active->buka_kelulusan) ? '#eef7f1' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_kelulusan) ? '#c6e1d0' : '#e2e8f0' }} !important;">
                        <div class="small text-muted mb-1">Kelulusan</div>
                        <span class="badge" style="background-color: {{ ($active && $active->buka_kelulusan) ? '#1b6e42' : '#94a3b8' }}; color: #ffffff;">
                            {{ ($active && $active->buka_kelulusan) ? 'Dibuka' : 'Tutup' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Daftar Tahun Ajaran -->
<div class="ra-card overflow-hidden">
    <div class="p-3 px-md-4 border-bottom d-flex flex-wrap justify-content-between align-items-center" style="gap: 0.5rem;">
        <div>
            <h3 class="h6 font-weight-bold mb-0">Daftar Periode Tahun Ajaran</h3>
            <small class="text-muted">Rentang tanggal semester dikunci otomatis sesuai aturan kalender pendidikan.</small>
        </div>
        <span class="badge badge-light border px-3 py-2 text-muted">Total: {{ $tahunAjarans->count() }} Periode</span>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="thead-light small text-uppercase text-muted">
                <tr>
                    <th class="py-3 px-4">Tahun Ajaran</th>
                    <th class="py-3 px-3">Semester</th>
                    <th class="py-3 px-3">Rentang Terkunci</th>
                    <th class="py-3 px-3">Keterikatan Proses</th>
                    <th class="py-3 px-3">Status</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="small">
                @forelse($tahunAjarans as $ta)
                    <tr>
                        <td class="py-3 px-4 font-weight-bold text-dark">{{ $ta->nama }}</td>
                        <td class="py-3 px-3">
                            <span class="badge px-2 py-1" style="background-color: {{ $ta->semester === 'Ganjil' ? '#fdf4ec' : '#eef7f1' }}; color: {{ $ta->semester === 'Ganjil' ? '#9e4710' : '#14532d' }}; border: 1px solid {{ $ta->semester === 'Ganjil' ? '#edd2ba' : '#c6e1d0' }};">
                                {{ $ta->semester }}
                            </span>
                        </td>
                        <td class="py-3 px-3 text-muted">
                            @if($ta->tanggal_mulai && $ta->tanggal_selesai)
                                <i class="fas fa-lock mr-1" aria-hidden="true"></i>
                                {{ $ta->tanggal_mulai->translatedFormat('d M Y') }} - {{ $ta->tanggal_selesai->translatedFormat('d M Y') }}
                            @else
                                -
                            @endif
                        </td>
                        <td class="py-3 px-3">
                            <div class="d-flex flex-wrap" style="gap: 0.25rem;">
                                @if($ta->buka_penerimaan)
                                    <span class="badge" style="background-color: #eef7f1; color: #14532d;">PPDB</span>
                                @endif
                                @if($ta->buka_kenaikan)
                                    <span class="badge" style="background-color: #fdf4ec; color: #9e4710;">Kenaikan</span>
                                @endif
                                @if($ta->buka_kelulusan)
                                    <span class="badge" style="background-color: #eef7f1; color: #14532d;">Kelulusan</span>
                                @endif
                                @if(!$ta->buka_penerimaan && !$ta->buka_kenaikan && !$ta->buka_kelulusan)
                                    <span class="text-muted">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="py-3 px-3">
                            @if($ta->is_active)
                                <span class="badge px-2 py-1" style="background-color: #1b6e42; color: #ffffff;">
                                    <i class="fas fa-check-circle mr-1" aria-hidden="true"></i>Aktif
                                </span>
                            @else
                                <span class="badge badge-light border text-muted px-2 py-1">Nonaktif</span>
                            @endif
                        </td>
                        <td class="py-3 px-4 text-right">
                            <div class="d-inline-flex align-items-center" style="gap: 0.35rem;">
                                @if(!$ta->is_active)
                                    <form action="{{ route('tahun-ajaran.activate', $ta->id) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-ra-primary py-1 px-2" style="min-height: 32px;" title="Aktifkan periode ini">
                                            Aktifkan
                                        </button>
                                    </form>
                                @endif

                                @if($hasEnhancedCols)
                                    @php
                                        $editPayload = [
                                            'id' => $ta->id,
                                            'tahun_mulai' => $ta->tahun_mulai ?: (int) date('Y'),
                                            'semester' => $ta->semester,
                                            'is_active' => (bool) $ta->is_active,
                                            'buka_penerimaan' => (bool) $ta->buka_penerimaan,
                                            'buka_kenaikan' => (bool) $ta->buka_kenaikan,
                                            'buka_kelulusan' => (bool) $ta->buka_kelulusan,
                                            'keterangan' => $ta->keterangan,
                                        ];
                                    @endphp
                                    <button type="button"
                                            class="btn btn-sm btn-light border py-1 px-2"
                                            style="min-height: 32px; min-width: 32px;"
                                            data-item="{{ json_encode($editPayload) }}"
                                            onclick="openEditModal(JSON.parse(this.getAttribute('data-item')))"
                                            title="Edit" aria-label="Edit {{ $ta->nama }}">
                                        <i class="fas fa-edit text-dark" aria-hidden="true"></i>
                                    </button>
                                @endif

                                @if(!$ta->is_active)
                                    <form action="{{ route('tahun-ajaran.destroy', $ta->id) }}" method="POST" class="m-0" onsubmit="return confirm('Hapus tahun ajaran {{ $ta->nama }} ({{ $ta->semester }})?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" style="min-height: 32px; min-width: 32px;" title="Hapus" aria-label="Hapus {{ $ta->nama }}">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            Belum ada data Tahun Ajaran RA. Klik <strong>Tambah Tahun Ajaran</strong> untuk memulai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@if($hasEnhancedCols)
    <!-- Modal Tambah Tahun Ajaran -->
    <div class="modal fade" id="modalTambahTA" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 12px;">
                <form action="{{ route('tahun-ajaran.store') }}" method="POST">
                    @csrf
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title font-weight-bold">Tambah Tahun Ajaran RA</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row mb-3">
                            <div class="col-6">
                                <label for="addTahunMulai" class="small font-weight-bold">Tahun Mulai</label>
                                <input type="number" name="tahun_mulai" id="addTahunMulai" class="form-control" min="2020" max="2100" value="{{ old('tahun_mulai', date('Y')) }}" required oninput="updateLockedPreview('add')">
                            </div>
                            <div class="col-6">
                                <label for="addSemester" class="small font-weight-bold">Semester</label>
                                <select name="semester" id="addSemester" class="form-control" required onchange="updateLockedPreview('add')">
                                    <option value="Ganjil" {{ old('semester', 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil (1 Jul - 31 Des)</option>
                                    <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>Genap (1 Jan - 30 Jun)</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 rounded mb-3 border" style="background-color: #eef7f1; border-color: #c6e1d0 !important;">
                            <div class="small font-weight-bold mb-1" style="color: #14532d;"><i class="fas fa-lock mr-1" aria-hidden="true"></i> Periode Terkunci Otomatis</div>
                            <div class="small text-dark">Tahun Ajaran: <strong id="addPreviewTA">-</strong></div>
                            <div class="small text-dark">Rentang Tanggal: <strong id="addPreviewRange">-</strong></div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="addKeterangan" class="small font-weight-bold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" id="addKeterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Contoh: Tahun ajaran aktif semester ganjil">
                        </div>

                        <div class="p-3 rounded bg-light border">
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="is_active" value="1" id="addIsActive" checked>
                                <label class="custom-control-label small font-weight-bold" for="addIsActive">Jadikan Tahun Ajaran Aktif</label>
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="buka_penerimaan" value="1" id="addBukaPPDB" checked>
                                <label class="custom-control-label small font-weight-bold" for="addBukaPPDB">Buka Penerimaan Siswa Baru (PPDB)</label>
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="buka_kenaikan" value="1" id="addBukaKenaikan">
                                <label class="custom-control-label small font-weight-bold" for="addBukaKenaikan">Buka Proses Kenaikan Kelas</label>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" name="buka_kelulusan" value="1" id="addBukaKelulusan">
                                <label class="custom-control-label small font-weight-bold" for="addBukaKelulusan">Buka Proses Kelulusan Siswa</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border btn-sm px-3" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-ra-primary btn-sm px-4">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Edit Tahun Ajaran -->
    <div class="modal fade" id="modalEditTA" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 12px;">
                <form id="formEditTA" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="modal-header border-bottom">
                        <h5 class="modal-title font-weight-bold">Edit Tahun Ajaran RA</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup"><span aria-hidden="true">&times;</span></button>
                    </div>
                    <div class="modal-body">
                        <div class="form-row mb-3">
                            <div class="col-6">
                                <label for="editTahunMulai" class="small font-weight-bold">Tahun Mulai</label>
                                <input type="number" name="tahun_mulai" id="editTahunMulai" class="form-control" min="2020" max="2100" required oninput="updateLockedPreview('edit')">
                            </div>
                            <div class="col-6">
                                <label for="editSemester" class="small font-weight-bold">Semester</label>
                                <select name="semester" id="editSemester" class="form-control" required onchange="updateLockedPreview('edit')">
                                    <option value="Ganjil">Ganjil (1 Jul - 31 Des)</option>
                                    <option value="Genap">Genap (1 Jan - 30 Jun)</option>
                                </select>
                            </div>
                        </div>

                        <div class="p-3 rounded mb-3 border" style="background-color: #eef7f1; border-color: #c6e1d0 !important;">
                            <div class="small font-weight-bold mb-1" style="color: #14532d;"><i class="fas fa-lock mr-1" aria-hidden="true"></i> Periode Terkunci Otomatis</div>
                            <div class="small text-dark">Tahun Ajaran: <strong id="editPreviewTA">-</strong></div>
                            <div class="small text-dark">Rentang Tanggal: <strong id="editPreviewRange">-</strong></div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="editKeterangan" class="small font-weight-bold">Keterangan (Opsional)</label>
                            <input type="text" name="keterangan" id="editKeterangan" class="form-control">
                        </div>

                        <div class="p-3 rounded bg-light border">
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="is_active" value="1" id="editIsActive">
                                <label class="custom-control-label small font-weight-bold" for="editIsActive">Jadikan Tahun Ajaran Aktif</label>
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="buka_penerimaan" value="1" id="editBukaPPDB">
                                <label class="custom-control-label small font-weight-bold" for="editBukaPPDB">Buka Penerimaan Siswa Baru (PPDB)</label>
                            </div>
                            <div class="custom-control custom-switch mb-2">
                                <input type="checkbox" class="custom-control-input" name="buka_kenaikan" value="1" id="editBukaKenaikan">
                                <label class="custom-control-label small font-weight-bold" for="editBukaKenaikan">Buka Proses Kenaikan Kelas</label>
                            </div>
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" name="buka_kelulusan" value="1" id="editBukaKelulusan">
                                <label class="custom-control-label small font-weight-bold" for="editBukaKelulusan">Buka Proses Kelulusan Siswa</label>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-top">
                        <button type="button" class="btn btn-light border btn-sm px-3" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-ra-primary btn-sm px-4">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
<script>
    function updateLockedPreview(prefix) {
        var tahunMulaiEl = document.getElementById(prefix + 'TahunMulai');
        var semesterEl = document.getElementById(prefix + 'Semester');
        var taEl = document.getElementById(prefix + 'PreviewTA');
        var rangeEl = document.getElementById(prefix + 'PreviewRange');
        if (!tahunMulaiEl || !semesterEl || !taEl || !rangeEl) return;

        var tahunMulai = parseInt(tahunMulaiEl.value, 10);
        var semester = semesterEl.value;
        if (!tahunMulai || isNaN(tahunMulai)) {
            taEl.textContent = '-';
            rangeEl.textContent = '-';
            return;
        }

        var tahunSelesai = tahunMulai + 1;
        taEl.textContent = tahunMulai + '/' + tahunSelesai;
        if (semester === 'Ganjil') {
            rangeEl.textContent = '1 Juli ' + tahunMulai + ' - 31 Desember ' + tahunMulai;
        } else {
            rangeEl.textContent = '1 Januari ' + tahunSelesai + ' - 30 Juni ' + tahunSelesai;
        }
    }

    function openEditModal(item) {
        document.getElementById('formEditTA').action = "{{ url('master/tahun-ajaran') }}/" + item.id;
        document.getElementById('editTahunMulai').value = item.tahun_mulai;
        document.getElementById('editSemester').value = item.semester;
        document.getElementById('editKeterangan').value = item.keterangan || '';
        document.getElementById('editIsActive').checked = !!item.is_active;
        document.getElementById('editBukaPPDB').checked = !!item.buka_penerimaan;
        document.getElementById('editBukaKenaikan').checked = !!item.buka_kenaikan;
        document.getElementById('editBukaKelulusan').checked = !!item.buka_kelulusan;
        updateLockedPreview('edit');
        $('#modalEditTA').modal('show');
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('addTahunMulai')) {
            updateLockedPreview('add');
        }
    });
</script>
@endpush
