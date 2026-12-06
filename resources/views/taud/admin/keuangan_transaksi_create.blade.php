@extends('taud.admin.layout')

@section('title', 'Catat Transaksi TAUD')
@section('page_title', 'Catat Transaksi / SPP TAUD')
@section('page_subtitle', 'Mendukung pembayaran SPP satu bulan atau langsung beberapa bulan lintas tahun')

@section('content')
    <div class="mb-3">
        <a href="{{ route('taud.admin.keuangan.transaksi.index') }}" class="btn btn-sm btn-light border">
            <i class="bi-arrow-left me-1"></i> Kembali ke Buku Kas
        </a>
    </div>

    @if($errors->any())
        <div class="alert border-0 rounded-4 mb-4 shadow-sm" style="background-color: #fef2f2; border-left: 4px solid #dc2626 !important;">
            <ul class="mb-0 small text-danger ps-3">
                @foreach($errors->all() as $err) <li>{{ $err }}</li> @endforeach
            </ul>
        </div>
    @endif

    <div class="taud-card p-4">
        <form action="{{ route('taud.admin.keuangan.transaksi.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Tanggal Transaksi <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Jenis Transaksi <span class="text-danger">*</span></label>
                    <select name="jenis" id="jenisTrx" class="form-select" required onchange="updateFormVisibility()">
                        <option value="Pemasukan" {{ old('jenis', 'Pemasukan') === 'Pemasukan' ? 'selected' : '' }}>Pemasukan</option>
                        <option value="Pengeluaran" {{ old('jenis') === 'Pengeluaran' ? 'selected' : '' }}>Pengeluaran</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-bold">Kategori Transaksi <span class="text-danger">*</span></label>
                    <select name="taud_kategori_transaksi_id" id="kategoriTrx" class="form-select" required onchange="updateFormVisibility()">
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($kategori as $k)
                            <option value="{{ $k->id }}" data-jenis="{{ $k->jenis }}" data-nama="{{ strtoupper($k->nama_kategori) }}" {{ old('taud_kategori_transaksi_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kategori }} ({{ $k->jenis }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Khusus Pengeluaran: Sumber Dana -->
                <div class="col-md-6" id="groupSumberDana" style="display: none;">
                    <label class="form-label small fw-bold">Sumber Pos Dana (Opsional)</label>
                    <select name="sumber_dana_id" class="form-select">
                        <option value="">Kas Umum TAUD</option>
                        @foreach($kategoriPemasukan as $kp)
                            <option value="{{ $kp->id }}" {{ old('sumber_dana_id') == $kp->id ? 'selected' : '' }}>{{ $kp->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Khusus Pemasukan Santri / SPP -->
                <div class="col-md-6" id="groupSantri">
                    <label class="form-label small fw-bold">Pilih Santri (Untuk Pembayaran SPP / Santri)</label>
                    <select name="taud_siswa_id" id="selectSantri" class="form-select" onchange="loadSppSantri()">
                        <option value="">-- Umum / Bukan Pembayaran Santri --</option>
                        @foreach($siswa as $s)
                            <option value="{{ $s->id }}" {{ old('taud_siswa_id') == $s->id ? 'selected' : '' }}>
                                {{ $s->nama_siswa }} ({{ $s->kelas->nama_kelas ?? 'Tanpa Kelas' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Multi-Bulan SPP (Bebas Lintas Tahun) -->
                <div class="col-12" id="groupMultiBulan" style="display: none;">
                    <div class="p-3 rounded-4 border" style="background-color: #fdf6ef; border-color: #edd7c3 !important;">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                            <div>
                                <div class="fw-bold small" style="color: #9e4710;"><i class="bi-calendar-check me-1"></i> Pilih Bulan Pembayaran SPP (Tidak Terikat Tahun Akademik)</div>
                                <small class="text-muted">Centang satu atau beberapa bulan sekaligus. Bulan yang sudah lunas otomatis ditandai.</small>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <label class="small fw-bold mb-0">Tahun:</label>
                                <select id="tahunPickerSpp" class="form-select form-select-sm" style="width: 110px;" onchange="renderMonthCheckboxes()">
                                    @foreach($daftarTahun as $thn)
                                        <option value="{{ $thn }}" {{ $thn == date('Y') ? 'selected' : '' }}>{{ $thn }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row g-2" id="monthCheckboxesContainer"></div>
                        <div class="mt-2 small text-muted" id="sppInfoText"></div>
                    </div>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold">Nominal Total (Rp) <span class="text-danger">*</span></label>
                    <input type="number" name="nominal" id="inputNominal" class="form-control fw-bold" value="{{ old('nominal', 0) }}" min="0" required>
                </div>
                <div class="col-md-8">
                    <label class="form-label small fw-bold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control" value="{{ old('keterangan') }}" placeholder="Catatan tambahan transaksi...">
                </div>

                <div class="col-12 pt-2">
                    <button type="submit" class="btn btn-taud-green px-4">
                        <i class="bi-save me-1"></i> Simpan Transaksi
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    const daftarBulan = @json($daftarBulan);
    let currentPaidMonths = [];
    let currentNominalSpp = 0;

    function updateFormVisibility() {
        const jenis = document.getElementById('jenisTrx').value;
        const katSelect = document.getElementById('kategoriTrx');
        const selectedOpt = katSelect.options[katSelect.selectedIndex];
        const katNama = selectedOpt ? (selectedOpt.getAttribute('data-nama') || '') : '';
        const santriVal = document.getElementById('selectSantri').value;

        document.getElementById('groupSumberDana').style.display = jenis === 'Pengeluaran' ? 'block' : 'none';
        document.getElementById('groupSantri').style.display = jenis === 'Pemasukan' ? 'block' : 'none';

        const showMultiBulan = jenis === 'Pemasukan' && santriVal && katNama.includes('SPP');
        document.getElementById('groupMultiBulan').style.display = showMultiBulan ? 'block' : 'none';

        if (showMultiBulan) {
            renderMonthCheckboxes();
        }
    }

    function loadSppSantri() {
        const santriId = document.getElementById('selectSantri').value;
        currentPaidMonths = [];
        currentNominalSpp = 0;

        if (!santriId) {
            updateFormVisibility();
            return;
        }

        fetch("{{ url('taud-admin/keuangan/transaksi/get-spp') }}/" + santriId)
            .then(r => r.json())
            .then(data => {
                currentNominalSpp = parseInt(data.nominal_spp || 0, 10);
                currentPaidMonths = data.paid_months || [];
                updateFormVisibility();
            })
            .catch(() => updateFormVisibility());
    }

    function renderMonthCheckboxes() {
        const tahun = document.getElementById('tahunPickerSpp').value;
        const container = document.getElementById('monthCheckboxesContainer');
        const previouslyChecked = Array.from(document.querySelectorAll('input[name="bulan_dipilih[]"]:checked')).map(el => el.value);

        container.innerHTML = '';
        daftarBulan.forEach(bln => {
            const labelVal = bln + ' ' + tahun;
            const isPaid = currentPaidMonths.includes(labelVal);
            const isChecked = previouslyChecked.includes(labelVal);

            const col = document.createElement('div');
            col.className = 'col-6 col-sm-4 col-md-3';
            col.innerHTML = `
                <label class="d-flex align-items-center gap-2 p-2 rounded-3 border bg-white small ${isPaid ? 'opacity-50' : ''}" style="cursor: ${isPaid ? 'not-allowed' : 'pointer'};">
                    <input type="checkbox" name="bulan_dipilih[]" value="${labelVal}" ${isPaid ? 'disabled' : ''} ${isChecked ? 'checked' : ''} onchange="recalcSppTotal()">
                    <span class="${isPaid ? 'text-decoration-line-through text-muted' : 'fw-semibold text-dark'}">${bln} ${tahun}</span>
                    ${isPaid ? '<span class="badge bg-success-subtle text-success ms-auto" style="font-size: 0.65rem;">Lunas</span>' : ''}
                </label>
            `;
            container.appendChild(col);
        });

        // Pertahankan bulan dari tahun lain yang sudah dicentang
        previouslyChecked.forEach(val => {
            if (!val.endsWith(' ' + tahun)) {
                const hidden = document.createElement('input');
                hidden.type = 'hidden';
                hidden.name = 'bulan_dipilih[]';
                hidden.value = val;
                hidden.className = 'kept-other-year';
                container.appendChild(hidden);
            }
        });

        recalcSppTotal();
    }

    function recalcSppTotal() {
        const checkedCount = document.querySelectorAll('input[name="bulan_dipilih[]"]:checked, input.kept-other-year').length;
        const infoEl = document.getElementById('sppInfoText');

        if (currentNominalSpp > 0 && checkedCount > 0) {
            document.getElementById('inputNominal').value = currentNominalSpp * checkedCount;
        }

        infoEl.textContent = checkedCount > 0
            ? `Terpilih ${checkedCount} bulan (Nominal SPP santri: Rp ${currentNominalSpp.toLocaleString('id-ID')}/bulan).`
            : `Nominal SPP santri: Rp ${currentNominalSpp.toLocaleString('id-ID')}/bulan.`;
    }

    document.addEventListener('DOMContentLoaded', updateFormVisibility);
</script>
@endpush
