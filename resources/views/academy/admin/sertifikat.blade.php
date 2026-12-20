@extends('academy.admin.layout')

@section('title', 'Sertifikat Kelulusan Academy')
@section('page_title', 'Sertifikat Kelulusan')
@section('page_subtitle', 'Daftar peserta yang lulus Ujian Akhir dan siap cetak sertifikat PDF')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #f2f8f4; color: #1b6e42; border: 1px solid #cce3d4;">
                <i class="bi-award fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-green mb-1" style="font-size: 0.72rem;">Soal &amp; Evaluasi</span>
                <h4 class="fw-bold mb-0">Sertifikat Kelulusan</h4>
                <p class="text-muted small mb-0">Cetak ulang sertifikat PDF resmi peserta yang telah dinyatakan lulus.</p>
            </div>
        </div>

        <a href="{{ route('academy.admin.sertifikat.export', request()->query()) }}" class="btn btn-academy-outline btn-sm">
            <i class="bi-download" aria-hidden="true"></i>
            <span>Export CSV (Excel)</span>
        </a>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.sertifikat.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama atau nomor sertifikat...">
                <select name="academy_materi_id" class="form-select form-select-sm" style="max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Semua Materi</option>
                    @foreach($materiList as $m)
                        <option value="{{ $m->id }}" {{ request('academy_materi_id') == $m->id ? 'selected' : '' }}>{{ $m->judul }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'academy_materi_id']))
                    <a href="{{ route('academy.admin.sertifikat.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
            <span class="badge badge-academy-green px-3 py-2">
                Total: {{ $sertifikatList->total() }} Sertifikat
            </span>
        </form>

        @if($sertifikatList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-award fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada sertifikat diterbitkan.</div>
                <div class="small">Sertifikat otomatis terbit ketika peserta lulus Ujian Akhir pada materi Academy.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Nomor Sertifikat</th>
                            <th class="py-3 px-3">Nama Peserta</th>
                            <th class="py-3 px-3">Materi &amp; Jenjang</th>
                            <th class="py-3 px-3 text-center">Nilai</th>
                            <th class="py-3 px-3">Tanggal Lulus</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($sertifikatList as $p)
                            <tr>
                                <td class="py-3 px-4"><code>{{ $p->nomor_sertifikat ?? '-' }}</code></td>
                                <td class="py-3 px-3 fw-bold text-dark">{{ $p->nama_peserta }}</td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $p->materi->judul ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $p->materi->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3 text-center">
                                    <span class="badge badge-academy-green">{{ $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-' }}</span>
                                </td>
                                <td class="py-3 px-3 text-muted">
                                    {{ $p->tanggal_lulus ? $p->tanggal_lulus->translatedFormat('d M Y') : '-' }}
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <a href="{{ route('academy.admin.sertifikat.cetak', $p->id) }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-academy-gold py-1 px-3">
                                        <i class="bi-file-earmark-pdf me-1" aria-hidden="true"></i> Cetak PDF
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($sertifikatList->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $sertifikatList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
