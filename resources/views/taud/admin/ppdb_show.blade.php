@extends('taud.admin.layout')

@section('title', 'Detail PPDB TAUD')
@section('page_title', 'Detail Pendaftar PPDB TAUD')
@section('page_subtitle', $pendaftaran->no_pendaftaran . ' • ' . $pendaftaran->nama_lengkap)

@section('content')
    @if(session('error'))
        <div class="alert border-0 rounded-4 d-flex align-items-center gap-3 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <i class="bi-exclamation-triangle-fill fs-5 text-danger"></i>
            <div class="small text-dark fw-semibold">{{ session('error') }}</div>
        </div>
    @endif

    <div class="mb-3">
        <a href="{{ route('taud.admin.ppdb.index') }}" class="btn btn-sm btn-light border">
            <i class="bi-arrow-left me-1"></i> Kembali ke Daftar PPDB
        </a>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="taud-card p-4 mb-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <span class="badge badge-taud-orange mb-1">{{ $pendaftaran->no_pendaftaran }}</span>
                        <h4 class="fw-bold mb-0">{{ $pendaftaran->nama_lengkap }}</h4>
                        <small class="text-muted">Panggilan: {{ $pendaftaran->nama_panggilan ?: '-' }}</small>
                    </div>
                    <span class="badge {{ $pendaftaran->status === 'Diterima' ? 'badge-taud-green' : ($pendaftaran->status === 'Pending' ? 'badge-taud-orange' : 'badge-taud-muted') }}">
                        {{ $pendaftaran->status }}
                    </span>
                </div>

                <div class="row g-3 small">
                    <div class="col-md-6"><strong>NIK / No. Akta:</strong><br>{{ $pendaftaran->nik_atau_akta }}</div>
                    <div class="col-md-6"><strong>Jenis Kelamin:</strong><br>{{ $pendaftaran->jenis_kelamin }}</div>
                    <div class="col-md-6"><strong>Tempat, Tanggal Lahir:</strong><br>{{ $pendaftaran->tempat_lahir }}, {{ $pendaftaran->tanggal_lahir->translatedFormat('d F Y') }}</div>
                    <div class="col-md-6"><strong>Tahun Akademik:</strong><br>{{ $pendaftaran->tahunAkademik ? $pendaftaran->tahunAkademik->tahun_ajaran . ' (' . $pendaftaran->tahunAkademik->semester . ')' : '-' }}</div>
                    <div class="col-md-6"><strong>Nama Ayah:</strong><br>{{ $pendaftaran->nama_ayah }}</div>
                    <div class="col-md-6"><strong>Nama Ibu:</strong><br>{{ $pendaftaran->nama_ibu }}</div>
                    <div class="col-md-6"><strong>Email Akun Orang Tua:</strong><br><span class="text-success fw-semibold">{{ $pendaftaran->email_ortu }}</span></div>
                    <div class="col-md-6"><strong>No. HP / WA:</strong><br>{{ $pendaftaran->no_hp_ortu }}</div>
                    <div class="col-12"><strong>Alamat Domisili:</strong><br>{{ $pendaftaran->alamat_lengkap }}</div>
                </div>
            </div>

            <div class="taud-card p-4">
                <h6 class="fw-bold mb-3">Berkas Pendaftaran</h6>
                <div class="row g-3 small">
                    @php($folder = $pendaftaran->status === 'Diterima' ? 'storage/dokumen_siswa/' : 'storage/uploads/taud_ppdb/')
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <div class="fw-bold mb-2">Pas Foto</div>
                            @if($pendaftaran->file_foto)
                                <a href="{{ asset($folder . $pendaftaran->file_foto) }}" target="_blank" class="btn btn-sm btn-taud-orange">Lihat Berkas</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <div class="fw-bold mb-2">Kartu Keluarga</div>
                            @if($pendaftaran->file_kk)
                                <a href="{{ asset($folder . $pendaftaran->file_kk) }}" target="_blank" class="btn btn-sm btn-taud-green">Lihat Berkas</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 border rounded-3 text-center">
                            <div class="fw-bold mb-2">Akta Kelahiran</div>
                            @if($pendaftaran->file_akta)
                                <a href="{{ asset($folder . $pendaftaran->file_akta) }}" target="_blank" class="btn btn-sm btn-taud-orange">Lihat Berkas</a>
                            @else
                                <span class="text-muted">Tidak ada</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="taud-card p-4">
                <h6 class="fw-bold mb-2">Keputusan Penerimaan</h6>
                <p class="small text-muted mb-3">
                    Jika diterima, calon santri otomatis masuk ke Data Santri TAUD dan akun login Orang Tua (<code>{{ $pendaftaran->email_ortu }}</code>) akan dibuat/dihubungkan.
                </p>

                @if($pendaftaran->status === 'Pending')
                    <form action="{{ route('taud.admin.ppdb.terima', $pendaftaran->id) }}" method="POST" class="mb-2" id="formTerimaTaud">
                        @csrf
                        <div class="mb-3">
                            <label for="taud_kelas_id" class="form-label small fw-bold">Tempatkan ke Kelas / Halaqah</label>
                            <select name="taud_kelas_id" id="taud_kelas_id" class="form-select form-select-sm">
                                <option value="">-- Otomatis Kelas Pertama --</option>
                                @foreach($kelasList as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="button"
                            class="btn btn-taud-green w-100 btn-taud-ppdb-confirm"
                            data-confirm-type="terima"
                            data-confirm-title="Terima Santri TAUD?"
                            data-confirm-message="Calon santri akan masuk ke Data Santri TAUD dan akun login orang tua akan dibuat atau dihubungkan."
                            data-confirm-detail="{{ $pendaftaran->nama_lengkap }} ({{ $pendaftaran->no_pendaftaran }})"
                            data-kelas-select="taud_kelas_id"
                            data-confirm-btn="Ya, Terima Santri">
                            <i class="bi-check-circle me-1"></i> Terima Santri
                        </button>
                    </form>

                    <form action="{{ route('taud.admin.ppdb.tolak', $pendaftaran->id) }}" method="POST" id="formTolakTaud">
                        @csrf
                        <button type="button"
                            class="btn btn-outline-danger btn-sm w-100 btn-taud-ppdb-confirm"
                            data-confirm-type="tolak"
                            data-confirm-title="Tolak Pendaftaran TAUD?"
                            data-confirm-message="Status pendaftar ini akan diubah menjadi Ditolak."
                            data-confirm-detail="{{ $pendaftaran->nama_lengkap }} ({{ $pendaftaran->no_pendaftaran }})"
                            data-confirm-btn="Ya, Tolak">
                            <i class="bi-x-circle me-1"></i> Tolak Pendaftaran
                        </button>
                    </form>
                @else
                    <div class="alert alert-light border small mb-0">
                        Pendaftaran sudah berstatus <strong>{{ $pendaftaran->status }}</strong>.
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Konfirmasi PPDB TAUD (Bootstrap 5) --}}
    <div class="modal fade" id="modalKonfirmasiPpdbTaud" tabindex="-1" aria-labelledby="modalKonfirmasiPpdbTaudTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
            <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
                <div class="modal-body text-center px-4 pt-4 pb-3">
                    <div id="taudConfirmIconWrap" class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                         style="width: 60px; height: 60px; background: #f2f8f4; color: #1b6e42;">
                        <i id="taudConfirmIcon" class="bi-check-circle fs-3" aria-hidden="true"></i>
                    </div>
                    <h5 class="fw-bold mb-2" id="modalKonfirmasiPpdbTaudTitle">Konfirmasi</h5>
                    <p class="text-muted small mb-0" id="taudConfirmMessage">Apakah Anda yakin ingin melanjutkan?</p>
                    <div id="taudConfirmDetail" class="small fw-semibold text-dark mt-2 px-3 py-2 rounded-3 d-none" style="background: #f8fafc; border: 1px solid #e2e8f0;"></div>
                </div>
                <div class="modal-footer bg-white border-top px-4 py-3 d-flex gap-2">
                    <button type="button" class="btn btn-light border flex-fill fw-semibold" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-taud-green flex-fill fw-semibold" id="taudConfirmSubmitBtn">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var modalEl = document.getElementById('modalKonfirmasiPpdbTaud');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        var modal = new bootstrap.Modal(modalEl);
        var targetForm = null;
        var iconWrap = document.getElementById('taudConfirmIconWrap');
        var icon = document.getElementById('taudConfirmIcon');
        var title = document.getElementById('modalKonfirmasiPpdbTaudTitle');
        var message = document.getElementById('taudConfirmMessage');
        var detail = document.getElementById('taudConfirmDetail');
        var submitBtn = document.getElementById('taudConfirmSubmitBtn');

        var variants = {
            terima: {
                bg: '#f2f8f4',
                color: '#1b6e42',
                icon: 'bi-check-circle fs-3',
                btnClass: 'btn btn-taud-green flex-fill fw-semibold'
            },
            tolak: {
                bg: '#fef2f2',
                color: '#dc2626',
                icon: 'bi-x-circle fs-3',
                btnClass: 'btn btn-danger flex-fill fw-semibold'
            }
        };

        document.querySelectorAll('.btn-taud-ppdb-confirm').forEach(function (btn) {
            btn.addEventListener('click', function () {
                targetForm = btn.closest('form');
                var type = btn.getAttribute('data-confirm-type') || 'terima';
                var v = variants[type] || variants.terima;

                iconWrap.style.background = v.bg;
                iconWrap.style.color = v.color;
                icon.className = v.icon;
                title.textContent = btn.getAttribute('data-confirm-title') || 'Konfirmasi';
                message.textContent = btn.getAttribute('data-confirm-message') || '';
                submitBtn.className = v.btnClass;
                submitBtn.textContent = btn.getAttribute('data-confirm-btn') || 'Ya, Lanjutkan';

                var detailText = btn.getAttribute('data-confirm-detail') || '';
                var kelasSelectId = btn.getAttribute('data-kelas-select');
                if (kelasSelectId) {
                    var sel = document.getElementById(kelasSelectId);
                    if (sel && sel.options[sel.selectedIndex]) {
                        detailText = (detailText ? detailText + ' • ' : '') + 'Kelas: ' + sel.options[sel.selectedIndex].text;
                    }
                }

                if (detailText) {
                    detail.textContent = detailText;
                    detail.classList.remove('d-none');
                } else {
                    detail.textContent = '';
                    detail.classList.add('d-none');
                }

                modal.show();
            });
        });

        submitBtn.addEventListener('click', function () {
            if (targetForm) {
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span>Memproses...';
                targetForm.submit();
            }
        });

        modalEl.addEventListener('hidden.bs.modal', function () {
            targetForm = null;
            submitBtn.disabled = false;
        });
    });
</script>
@endpush
