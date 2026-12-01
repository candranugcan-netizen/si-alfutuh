@extends('layouts.app')
@section('title', 'Edit Tahun Ajaran')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-success">Ubah Data Tahun Ajaran</h6>
            </div>
            <div class="card-body">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form action="{{ route('tahun-ajaran.update', $tahunAjaran->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="nama">Tahun Ajaran</label>
                        <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $tahunAjaran->nama) }}" required>
                    </div>
                    <div class="form-group">
                        <label for="semester">Semester</label>
                        <select class="form-control" id="semester" name="semester" required>
                            <option value="Ganjil" {{ old('semester', $tahunAjaran->semester) == 'Ganjil' ? 'selected' : '' }}>Ganjil</option>
                            <option value="Genap" {{ old('semester', $tahunAjaran->semester) == 'Genap' ? 'selected' : '' }}>Genap</option>
                        </select>
                    </div>
                    <div class="form-row">
                        <div class="form-group col-md-6">
                            <label for="tanggal_mulai">Tanggal Mulai</label>
                            <input type="date" class="form-control" id="tanggal_mulai" value="{{ $tahunAjaran->tanggal_mulai?->format('Y-m-d') }}" readonly>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="tanggal_selesai">Tanggal Selesai</label>
                            <input type="date" class="form-control" id="tanggal_selesai" value="{{ $tahunAjaran->tanggal_selesai?->format('Y-m-d') }}" readonly>
                        </div>
                    </div>
                    <hr>
                    <a href="{{ route('tahun-ajaran.index') }}" class="btn btn-secondary">Kembali</a>
                    <button type="submit" class="btn btn-primary">Perbarui Data</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const nama = document.getElementById('nama');
        const semester = document.getElementById('semester');
        const tanggalMulai = document.getElementById('tanggal_mulai');
        const tanggalSelesai = document.getElementById('tanggal_selesai');

        const updateRentang = () => {
            const tahun = nama.value.match(/^(\d{4})\/(\d{4})$/);
            if (!tahun || !semester.value) {
                tanggalMulai.value = '';
                tanggalSelesai.value = '';
                return;
            }

            const ganjil = semester.value === 'Ganjil';
            const tahunMulai = ganjil ? tahun[1] : tahun[2];
            tanggalMulai.value = `${tahunMulai}-${ganjil ? '07-01' : '01-01'}`;
            tanggalSelesai.value = `${tahunMulai}-${ganjil ? '12-31' : '06-30'}`;
        };

        nama.addEventListener('input', updateRentang);
        semester.addEventListener('change', updateRentang);
        updateRentang();
    })();
</script>
@endpush
