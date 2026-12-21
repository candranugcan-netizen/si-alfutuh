@extends('academy.admin.layout')

@section('title', 'Progres Peserta Academy')
@section('page_title', 'Progres & Nilai Peserta')
@section('page_subtitle', 'Pantau perkembangan belajar, skor quiz per bab, dan hasil ujian akhir peserta')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-4 d-flex align-items-center justify-content-center"
                 style="width: 52px; height: 52px; background: #eef5fa; color: #0f3b5c; border: 1px solid #cbdcf0;">
                <i class="bi-people fs-4" aria-hidden="true"></i>
            </div>
            <div>
                <span class="badge badge-academy-navy mb-1" style="font-size: 0.72rem;">Soal &amp; Evaluasi</span>
                <h4 class="fw-bold mb-0">Progres Peserta</h4>
                <p class="text-muted small mb-0">Total {{ $stats['total'] }} peserta ({{ $stats['lulus'] }} lulus &bull; {{ $stats['belajar'] }} sedang belajar).</p>
            </div>
        </div>

        <a href="{{ route('academy.admin.peserta.export', request()->query()) }}" class="btn btn-academy-outline btn-sm">
            <i class="bi-download" aria-hidden="true"></i>
            <span>Export CSV (Excel)</span>
        </a>
    </div>

    <div class="academy-card overflow-hidden">
        <form method="GET" action="{{ route('academy.admin.peserta.index') }}" class="p-3 p-md-4 border-bottom bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex flex-wrap gap-2 flex-grow-1">
                <input type="search" name="search" value="{{ request('search') }}" class="form-control form-control-sm" style="max-width: 240px;" placeholder="Cari nama atau no. sertifikat...">
                <select name="academy_materi_id" class="form-select form-select-sm" style="max-width: 220px;" onchange="this.form.submit()">
                    <option value="">Semua Materi</option>
                    @foreach($materiList as $m)
                        <option value="{{ $m->id }}" {{ request('academy_materi_id') == $m->id ? 'selected' : '' }}>{{ $m->judul }}</option>
                    @endforeach
                </select>
                <select name="status" class="form-select form-select-sm" style="max-width: 170px;" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <option value="lulus" {{ request('status') === 'lulus' ? 'selected' : '' }}>Lulus</option>
                    <option value="belajar" {{ request('status') === 'belajar' ? 'selected' : '' }}>Sedang Belajar</option>
                </select>
                <button type="submit" class="btn btn-sm btn-academy-gold px-3">Filter</button>
                @if(request()->hasAny(['search', 'academy_materi_id', 'status']))
                    <a href="{{ route('academy.admin.peserta.index') }}" class="btn btn-sm btn-light border">Reset</a>
                @endif
            </div>
        </form>

        @if($pesertaList->isEmpty())
            <div class="p-5 text-center text-muted">
                <i class="bi-people fs-2 d-block mb-2 opacity-50" aria-hidden="true"></i>
                <div class="fw-semibold text-dark mb-1">Belum ada data progres peserta.</div>
                <div class="small">Data akan muncul otomatis ketika peserta mulai membuka materi Academy.</div>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light small text-uppercase text-muted">
                        <tr>
                            <th class="py-3 px-4">Nama Peserta</th>
                            <th class="py-3 px-3">Materi</th>
                            <th class="py-3 px-3 text-center">Progres Bab</th>
                            <th class="py-3 px-3 text-center">Skor Ujian</th>
                            <th class="py-3 px-3 text-center">Status</th>
                            <th class="py-3 px-4 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="small">
                        @foreach($pesertaList as $p)
                            @php
                                $totalBab = $p->materi ? $p->materi->bab->count() : 0;
                                $selesaiBab = is_array($p->bab_selesai_ids) ? count($p->bab_selesai_ids) : 0;
                                $persen = $totalBab > 0 ? (int) round(($selesaiBab / $totalBab) * 100) : 0;
                            @endphp
                            <tr>
                                <td class="py-3 px-4">
                                    <div class="fw-bold text-dark">{{ $p->nama_peserta }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $p->user->email ?? 'Peserta Publik' }}</div>
                                </td>
                                <td class="py-3 px-3">
                                    <div class="fw-semibold text-dark">{{ $p->materi->judul ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">{{ $p->materi->jenjang->nama_jenjang ?? '-' }}</div>
                                </td>
                                <td class="py-3 px-3 text-center" style="min-width: 130px;">
                                    <div class="small fw-semibold mb-1">{{ $selesaiBab }} / {{ $totalBab }} Bab</div>
                                    <div class="progress mx-auto" style="height: 6px; max-width: 100px;">
                                        <div class="progress-bar" style="width: {{ $persen }}%; background-color: var(--academy-navy);"></div>
                                    </div>
                                </td>
                                <td class="py-3 px-3 text-center fw-bold">
                                    {{ $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-' }}
                                </td>
                                <td class="py-3 px-3 text-center">
                                    @if($p->lulus_ujian)
                                        <span class="badge badge-academy-green">Lulus</span>
                                    @else
                                        <span class="badge badge-academy-muted">Belajar</span>
                                    @endif
                                </td>
                                <td class="py-3 px-4 text-end">
                                    <div class="action-group">
                                        <button type="button" class="btn btn-light border btn-action btn-action-icon" data-bs-toggle="modal" data-bs-target="#modalDetailPeserta{{ $p->id }}" title="Detail Nilai" aria-label="Detail nilai {{ $p->nama_peserta }}">
                                            <i class="bi-eye text-dark" aria-hidden="true"></i>
                                        </button>
                                        @if($p->lulus_ujian)
                                            <a href="{{ route('academy.admin.sertifikat.cetak', $p->id) }}" target="_blank" class="btn btn-academy-gold btn-action btn-action-icon" title="Cetak Sertifikat" aria-label="Cetak sertifikat {{ $p->nama_peserta }}">
                                                <i class="bi-award" aria-hidden="true"></i>
                                            </a>
                                        @endif
                                        <form action="{{ route('academy.admin.peserta.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Hapus data progres peserta ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-light border btn-action btn-action-icon text-danger" title="Hapus" aria-label="Hapus progres {{ $p->nama_peserta }}">
                                                <i class="bi-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Detail Peserta -->
                            <div class="modal fade" id="modalDetailPeserta{{ $p->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 rounded-4 shadow">
                                        <div class="modal-header border-bottom">
                                            <h5 class="modal-title fw-bold">Detail Progres Peserta</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                                        </div>
                                        <div class="modal-body small">
                                            <div class="mb-3">
                                                <div class="fw-bold fs-6 text-dark">{{ $p->nama_peserta }}</div>
                                                <div class="text-muted">{{ $p->materi->judul ?? '-' }}</div>
                                            </div>
                                            <div class="p-3 rounded-3 bg-light border mb-3">
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted">Skor Ujian Akhir</span>
                                                    <strong class="text-dark">{{ $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-' }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span class="text-muted">Status</span>
                                                    <strong>{{ $p->lulus_ujian ? 'Lulus' : 'Sedang Belajar' }}</strong>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Nomor Sertifikat</span>
                                                    <code>{{ $p->nomor_sertifikat ?? '-' }}</code>
                                                </div>
                                            </div>

                                            <div class="fw-bold text-dark mb-2">Skor Quiz per Bab</div>
                                            @php $skorQuiz = is_array($p->skor_quiz) ? $p->skor_quiz : []; @endphp
                                            @if($p->materi && $p->materi->bab->isNotEmpty())
                                                <ul class="list-group list-group-flush border rounded-3">
                                                    @foreach($p->materi->bab as $bab)
                                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                                            <span>Bab {{ $bab->urutan }}: {{ $bab->judul }}</span>
                                                            @if(array_key_exists($bab->id, $skorQuiz))
                                                                <span class="badge badge-academy-navy">{{ $skorQuiz[$bab->id] }}</span>
                                                            @elseif(is_array($p->bab_selesai_ids) && in_array($bab->id, $p->bab_selesai_ids))
                                                                <span class="badge badge-academy-green">Selesai</span>
                                                            @else
                                                                <span class="badge badge-academy-muted">Belum</span>
                                                            @endif
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            @else
                                                <div class="text-muted">Belum ada bab pada materi ini.</div>
                                            @endif
                                        </div>
                                        <div class="modal-footer border-top">
                                            <button type="button" class="btn btn-light border btn-sm" data-bs-dismiss="modal">Tutup</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($pesertaList->hasPages())
                <div class="p-3 border-top bg-white">
                    {{ $pesertaList->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
