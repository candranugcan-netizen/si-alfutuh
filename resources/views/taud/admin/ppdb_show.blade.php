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
                    <form action="{{ route('taud.admin.ppdb.terima', $pendaftaran->id) }}" method="POST" class="mb-2">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-bold">Tempatkan ke Kelas / Halaqah</label>
                            <select name="taud_kelas_id" class="form-select form-select-sm">
                                <option value="">-- Otomatis Kelas Pertama --</option>
                                @foreach($kelasList as $k)
                                    <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-taud-green w-100" onclick="return confirm('Terima santri dan aktifkan akun orang tua?')">
                            <i class="bi-check-circle me-1"></i> Terima Santri
                        </button>
                    </form>

                    <form action="{{ route('taud.admin.ppdb.tolak', $pendaftaran->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm w-100" onclick="return confirm('Tolak pendaftaran ini?')">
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
@endsection
