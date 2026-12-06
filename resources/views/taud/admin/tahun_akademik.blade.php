@extends('taud.admin.layout')

@section('title', 'Tahun Akademik TAUD')
@section('page_title', 'Tahun Akademik TAUD')
@section('page_subtitle', 'Data induk periode tahun ajaran, semester terkunci, penerimaan, kenaikan, dan kelulusan')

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

    @if($errors->any())
        <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <div class="fw-bold small text-danger mb-1">Validasi Gagal:</div>
            <ul class="mb-0 small text-dark ps-3">
                @foreach($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #fdf6ef; color: #d96b1f; border: 1px solid #edd7c3;">
                <i class="bi-calendar2-range fs-4"></i>
            </div>
            <div>
                <span class="badge badge-taud-orange mb-1" style="font-size: 0.72rem;">Data Krusial Utama</span>
                <h4 class="fw-bold mb-0">Tahun Akademik TAUD Al Futuh</h4>
                <p class="text-muted small mb-0">Ganjil: 1 Juli – 31 Desember &bull; Genap: 1 Januari – 30 Juni</p>
            </div>
        </div>

        @if($tableReady)
            <button type="button" class="btn btn-taud-orange d-inline-flex align-items-center gap-2" data-bs-toggle="modal" data-bs-target="#modalTambahTA">
                <i class="bi-plus-circle"></i>
                <span>Tambah Tahun Akademik</span>
            </button>
        @endif
    </div>

    @if(!$tableReady)
        <div class="taud-card p-4 border-0" style="background-color: #fdf6ef; border-left: 4px solid #d96b1f !important;">
            <h5 class="fw-bold mb-2" style="color: #9e4710;"><i class="bi-database-exclamation me-2"></i>Tabel Tahun Akademik Belum Dimigrasi</h5>
            <p class="small text-dark mb-3">
                Migrasi database untuk tabel <code>taud_tahun_akademik</code> belum dijalankan. Jalankan migrasi terlebih dahulu (aman, tidak menimpa data lama).
            </p>
            <a href="{{ route('ops.database.migrate') }}" target="_blank" class="btn btn-sm btn-taud-orange">
                <i class="bi-play-circle me-1"></i> Jalankan Migrasi Database
            </a>
        </div>
    @else
        <!-- Active Tahun Akademik Summary -->
        <div class="taud-card p-4 mb-4" style="border-left: 5px solid #1b6e42 !important;">
            <div class="row align-items-center g-3">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge badge-taud-green">Tahun Akademik Aktif</span>
                        @if($active)
                            <span class="small text-muted">
                                <i class="bi-lock-fill me-1"></i>
                                {{ $active->tanggal_mulai->translatedFormat('d F Y') }} – {{ $active->tanggal_selesai->translatedFormat('d F Y') }}
                            </span>
                        @endif
                    </div>
                    @if($active)
                        <h3 class="fw-bold mb-1" style="color: #14532d;">
                            {{ $active->tahun_ajaran }} &bull; Semester {{ $active->semester }}
                        </h3>
                        <p class="small text-muted mb-0">
                            {{ $active->keterangan ?: 'Seluruh pencatatan santri, absensi, SPP, e-rapor, penerimaan, kenaikan, dan kelulusan mengacu pada periode aktif ini.' }}
                        </p>
                    @else
                        <h4 class="fw-bold text-dark mb-1">Belum Ada Tahun Akademik Aktif</h4>
                        <p class="small text-muted mb-0">Silakan tambahkan dan aktifkan Tahun Akademik TAUD terlebih dahulu.</p>
                    @endif
                </div>
                <div class="col-lg-6">
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="p-3 rounded-3 border text-center" style="background: {{ ($active && $active->buka_penerimaan) ? '#f2f8f4' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_penerimaan) ? '#cce3d4' : '#e2e8f0' }} !important;">
                                <div class="small text-muted mb-1">Penerimaan (PPDB)</div>
                                <span class="badge {{ ($active && $active->buka_penerimaan) ? 'badge-taud-green' : 'badge-taud-muted' }}">
                                    {{ ($active && $active->buka_penerimaan) ? 'Dibuka' : 'Tutup' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 border text-center" style="background: {{ ($active && $active->buka_kenaikan) ? '#fdf6ef' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_kenaikan) ? '#edd7c3' : '#e2e8f0' }} !important;">
                                <div class="small text-muted mb-1">Kenaikan Kelas</div>
                                <span class="badge {{ ($active && $active->buka_kenaikan) ? 'badge-taud-orange' : 'badge-taud-muted' }}">
                                    {{ ($active && $active->buka_kenaikan) ? 'Dibuka' : 'Tutup' }}
                                </span>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="p-3 rounded-3 border text-center" style="background: {{ ($active && $active->buka_kelulusan) ? '#f2f8f4' : '#f8fafc' }}; border-color: {{ ($active && $active->buka_kelulusan) ? '#cce3d4' : '#e2e8f0' }} !important;">
                                <div class="small text-muted mb-1">Kelulusan</div>
                                <span class="badge {{ ($active && $active->buka_kelulusan) ? 'badge-taud-green' : 'badge-taud-muted' }}">
                                    {{ ($active && $active->buka_kelulusan) ? 'Dibuka' : 'Tutup' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="taud-card overflow-hidden">
            <div class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h6 class="fw-bold mb-0">Daftar Periode Tahun Akademik</h6>
                    <small class="text-muted">Rentang tanggal semester dikunci otomatis sesuai aturan kalender pendidikan.</small>
                </div>
                <span class="badge bg-light text-secondary border px-3 py-2 rounded-pill">
                    Total: {{ $items->count() }} Periode
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Tahun Ajaran</th>
                            <th class="py-3 px-3">Semester</th>
                            <th class="py-3 px-3">Rentang Terkunci</th>
                            <th class="py-3 px-3">Keterikatan Proses</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @forelse($items as $item)
                            <tr>
                                <td class="py-3 px-4 fw-bold text-dark">{{ $item->tahun_ajaran }}</td>
                                <td class="py-3 px-3">
                                    <span class="badge {{ $item->semester === 'Ganjil' ? 'badge-taud-orange' : 'badge-taud-green' }}">
                                        {{ $item->semester }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-muted">
                                    <i class="bi-lock me-1"></i>
                                    {{ $item->tanggal_mulai->translatedFormat('d M Y') }} – {{ $item->tanggal_selesai->translatedFormat('d M Y') }}
                                </td>
                                <td class="py-3 px-3">
                                    <div class="d-flex flex-wrap gap-1">
                                        @if($item->buka_penerimaan)
                                            <span class="badge badge-taud-green">PPDB</span>
                                        @endif
                                        @if($item->buka_kenaikan)
                                            <span class="badge badge-taud-orange">Kenaikan</span>
                                        @endif
                                        @if($item->buka_kelulusan)
                                            <span class="badge badge-taud-green">Kelulusan</span>
                                        @endif
                                        @if(!$item->buka_penerimaan && !$item->buka_kenaikan && !$item->buka_kelulusan)
                                            <span class="text-muted">-</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-3">
                                    @if($item->is_active)
                                        <span class="badge badge-taud-green"><i class="bi-check-circle-fill me-1"></i>Aktif</span>
                                    @else
                                        <span class="badge badge-taud-muted">Nonaktif</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="d-inline-flex gap-1">
                                        @if(!$item->is_active)
                                            <form action="{{ route('taud.admin.tahun-ajaran.activate', $item->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-taud-green py-1 px-2" title="Aktifkan periode ini">
                                                    <i class="bi-check2-circle"></i> Aktifkan
                                                </button>
                                            </form>
                                        @endif

                                        <button type="button"
                                                class="btn btn-sm btn-light border py-1 px-2"
                                                onclick="openEditModal({{ json_encode([
                                                    'id' => $item->id,
                                                    'tahun_mulai' => $item->tahun_mulai,
                                                    'semester' => $item->semester,
                                                    'is_active' => $item->is_active,
                                                    'buka_penerimaan' => $item->buka_penerimaan,
                                                    'buka_kenaikan' => $item->buka_kenaikan,
                                                    'buka_kelulusan' => $item->buka_kelulusan,
                                                    'keterangan' => $item->keterangan,
                                                ]) }})"
                                                title="Edit">
                                            <i class="bi-pencil-square text-dark"></i>
                                        </button>

                                        @if(!$item->is_active)
                                            <form action="{{ route('taud.admin.tahun-ajaran.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus tahun akademik {{ $item->tahun_ajaran }} ({{ $item->semester }})?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-light border py-1 px-2 text-danger" title="Hapus">
                                                    <i class="bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">
                                    <i class="bi-calendar-x fs-2 d-block mb-2 opacity-50"></i>
                                    Belum ada data Tahun Akademik TAUD. Klik <strong>Tambah Tahun Akademik</strong> untuk memulai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Modal Tambah -->
        <div class="modal fade" id="modalTambahTA" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form action="{{ route('taud.admin.tahun-ajaran.store') }}" method="POST">
                        @csrf
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Tambah Tahun Akademik TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Tahun Mulai</label>
                                    <input type="number" name="tahun_mulai" id="addTahunMulai" class="form-control" min="2020" max="2100" value="{{ old('tahun_mulai', date('Y')) }}" required oninput="updateLockedPreview('add')">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Semester</label>
                                    <select name="semester" id="addSemester" class="form-select" required onchange="updateLockedPreview('add')">
                                        <option value="Ganjil" {{ old('semester', 'Ganjil') === 'Ganjil' ? 'selected' : '' }}>Ganjil (1 Jul – 31 Des)</option>
                                        <option value="Genap" {{ old('semester') === 'Genap' ? 'selected' : '' }}>Genap (1 Jan – 30 Jun)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3 border" style="background-color: #fdf6ef; border-color: #edd7c3 !important;">
                                <div class="small fw-bold mb-1" style="color: #9e4710;"><i class="bi-lock-fill me-1"></i> Periode Terkunci Otomatis</div>
                                <div class="small text-dark">Tahun Ajaran: <strong id="addPreviewTA">-</strong></div>
                                <div class="small text-dark">Rentang Tanggal: <strong id="addPreviewRange">-</strong></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Keterangan (Opsional)</label>
                                <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Contoh: Tahun ajaran aktif semester ganjil">
                            </div>

                            <div class="d-flex flex-column gap-2 p-3 rounded-3 bg-light border">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="addIsActive" checked>
                                    <label class="form-check-label small fw-semibold" for="addIsActive">Jadikan Tahun Akademik Aktif</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_penerimaan" value="1" id="addBukaPPDB" checked>
                                    <label class="form-check-label small fw-semibold" for="addBukaPPDB">Buka Penerimaan Santri Baru (PPDB)</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_kenaikan" value="1" id="addBukaKenaikan">
                                    <label class="form-check-label small fw-semibold" for="addBukaKenaikan">Buka Proses Kenaikan Kelas / Tingkat</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_kelulusan" value="1" id="addBukaKelulusan">
                                    <label class="form-check-label small fw-semibold" for="addBukaKelulusan">Buka Proses Kelulusan Santri</label>
                                </div>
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
        <div class="modal fade" id="modalEditTA" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">
                    <form id="formEditTA" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header border-bottom">
                            <h5 class="modal-title fw-bold">Edit Tahun Akademik TAUD</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="row g-3 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Tahun Mulai</label>
                                    <input type="number" name="tahun_mulai" id="editTahunMulai" class="form-control" min="2020" max="2100" required oninput="updateLockedPreview('edit')">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-bold">Semester</label>
                                    <select name="semester" id="editSemester" class="form-select" required onchange="updateLockedPreview('edit')">
                                        <option value="Ganjil">Ganjil (1 Jul – 31 Des)</option>
                                        <option value="Genap">Genap (1 Jan – 30 Jun)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="p-3 rounded-3 mb-3 border" style="background-color: #fdf6ef; border-color: #edd7c3 !important;">
                                <div class="small fw-bold mb-1" style="color: #9e4710;"><i class="bi-lock-fill me-1"></i> Periode Terkunci Otomatis</div>
                                <div class="small text-dark">Tahun Ajaran: <strong id="editPreviewTA">-</strong></div>
                                <div class="small text-dark">Rentang Tanggal: <strong id="editPreviewRange">-</strong></div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-bold">Keterangan (Opsional)</label>
                                <input type="text" name="keterangan" id="editKeterangan" class="form-control">
                            </div>

                            <div class="d-flex flex-column gap-2 p-3 rounded-3 bg-light border">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="editIsActive">
                                    <label class="form-check-label small fw-semibold" for="editIsActive">Jadikan Tahun Akademik Aktif</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_penerimaan" value="1" id="editBukaPPDB">
                                    <label class="form-check-label small fw-semibold" for="editBukaPPDB">Buka Penerimaan Santri Baru (PPDB)</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_kenaikan" value="1" id="editBukaKenaikan">
                                    <label class="form-check-label small fw-semibold" for="editBukaKenaikan">Buka Proses Kenaikan Kelas / Tingkat</label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="buka_kelulusan" value="1" id="editBukaKelulusan">
                                    <label class="form-check-label small fw-semibold" for="editBukaKelulusan">Buka Proses Kelulusan Santri</label>
                                </div>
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
    function updateLockedPreview(prefix) {
        const tahunMulai = parseInt(document.getElementById(prefix + 'TahunMulai').value, 10);
        const semester = document.getElementById(prefix + 'Semester').value;
        const taEl = document.getElementById(prefix + 'PreviewTA');
        const rangeEl = document.getElementById(prefix + 'PreviewRange');

        if (!tahunMulai || isNaN(tahunMulai)) {
            taEl.textContent = '-';
            rangeEl.textContent = '-';
            return;
        }

        const tahunSelesai = tahunMulai + 1;
        taEl.textContent = tahunMulai + '/' + tahunSelesai;

        if (semester === 'Ganjil') {
            rangeEl.textContent = '1 Juli ' + tahunMulai + ' – 31 Desember ' + tahunMulai;
        } else {
            rangeEl.textContent = '1 Januari ' + tahunSelesai + ' – 30 Juni ' + tahunSelesai;
        }
    }

    function openEditModal(item) {
        document.getElementById('formEditTA').action = "{{ url('taud-admin/tahun-ajaran') }}/" + item.id;
        document.getElementById('editTahunMulai').value = item.tahun_mulai;
        document.getElementById('editSemester').value = item.semester;
        document.getElementById('editKeterangan').value = item.keterangan || '';
        document.getElementById('editIsActive').checked = !!item.is_active;
        document.getElementById('editBukaPPDB').checked = !!item.buka_penerimaan;
        document.getElementById('editBukaKenaikan').checked = !!item.buka_kenaikan;
        document.getElementById('editBukaKelulusan').checked = !!item.buka_kelulusan;
        updateLockedPreview('edit');
        new bootstrap.Modal(document.getElementById('modalEditTA')).show();
    }

    document.addEventListener('DOMContentLoaded', function () {
        if (document.getElementById('addTahunMulai')) {
            updateLockedPreview('add');
        }
    });
</script>
@endpush
