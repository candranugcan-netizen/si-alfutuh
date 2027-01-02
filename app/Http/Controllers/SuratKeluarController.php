<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SuratKeluarController extends Controller
{
    protected function generateNomorSuratDefault(): string
    {
        $next = (Schema::hasTable('surat_keluar') ? (SuratKeluar::max('id') ?? 0) : 0) + 1;
        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $bulanRomawi = $romanMonths[(int) now()->month] ?? 'I';
        return str_pad((string) $next, 3, '0', STR_PAD_LEFT) . '/RA-AF/' . $bulanRomawi . '/' . now()->year;
    }

    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('surat_keluar');
        $tahunAjaranList = Schema::hasTable('tahun_ajarans') ? TahunAjaran::orderByDesc('id')->get() : collect();
        $tahunAktif = TahunAjaran::getActive();

        if (!$tableReady) {
            $suratList = collect();
            $stats = ['total' => 0, 'generate' => 0, 'upload' => 0, 'bulan_ini' => 0];
            return view('surat.keluar.index', compact('tableReady', 'suratList', 'stats', 'tahunAjaranList', 'tahunAktif'));
        }

        $query = SuratKeluar::with('tahunAjaran');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('nomor_surat', 'like', "%{$s}%")
                  ->orWhere('nomor_agenda', 'like', "%{$s}%")
                  ->orWhere('tujuan', 'like', "%{$s}%")
                  ->orWhere('perihal', 'like', "%{$s}%");
            });
        }

        if ($request->filled('metode')) {
            $query->where('metode', $request->metode);
        }

        if ($request->filled('sifat')) {
            $query->where('sifat', $request->sifat);
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $suratList = $query->latest('tanggal_surat')->latest('id')->paginate(15)->withQueryString();

        $stats = [
            'total' => SuratKeluar::count(),
            'generate' => SuratKeluar::where('metode', 'generate')->count(),
            'upload' => SuratKeluar::where('metode', 'upload')->count(),
            'bulan_ini' => SuratKeluar::whereMonth('tanggal_surat', now()->month)
                ->whereYear('tanggal_surat', now()->year)
                ->count(),
        ];

        return view('surat.keluar.index', compact('tableReady', 'suratList', 'stats', 'tahunAjaranList', 'tahunAktif'));
    }

    public function create(Request $request)
    {
        $metodeDefault = $request->query('metode') === 'upload' ? 'upload' : 'generate';
        $nomorSuratDefault = $this->generateNomorSuratDefault();
        $surat = null;

        return view('surat.keluar.form', compact('surat', 'metodeDefault', 'nomorSuratDefault'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'metode' => ['required', Rule::in(['generate', 'upload'])],
            'nomor_agenda' => ['nullable', 'string', 'max:50'],
            'nomor_surat' => ['required', 'string', 'max:120'],
            'tanggal_surat' => ['required', 'date'],
            'tujuan' => ['required', 'string', 'max:180'],
            'perihal' => ['required', 'string', 'max:255'],
            'lampiran' => ['nullable', 'string', 'max:100'],
            'sifat' => ['required', Rule::in(['Biasa', 'Penting', 'Segera', 'Rahasia'])],
            'pembuka_surat' => ['nullable', 'string'],
            'isi_surat' => ['required_if:metode,generate', 'nullable', 'string'],
            'acara_hari_tanggal' => ['nullable', 'string', 'max:150'],
            'acara_waktu' => ['nullable', 'string', 'max:100'],
            'acara_tempat' => ['nullable', 'string', 'max:200'],
            'penutup_surat' => ['nullable', 'string'],
            'jabatan_penandatangan' => ['nullable', 'string', 'max:120'],
            'nama_penandatangan' => ['nullable', 'string', 'max:150'],
            'tembusan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'file_lampiran' => ['required_if:metode,upload', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ], [
            'isi_surat.required_if' => 'Isi surat wajib diisi untuk metode Generate Surat Resmi.',
            'file_lampiran.required_if' => 'File surat wajib diunggah untuk metode Upload Surat Manual.',
            'file_lampiran.mimes' => 'File surat harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'file_lampiran.max' => 'Ukuran file surat maksimal 10 MB.',
        ]);

        $tahunAktif = TahunAjaran::getActive();
        $data['tahun_ajaran_id'] = $tahunAktif ? $tahunAktif->id : null;
        $data['created_by'] = Auth::id();
        $data['lampiran'] = $data['lampiran'] ?: '-';
        $data['jabatan_penandatangan'] = $data['jabatan_penandatangan'] ?: 'Kepala RA Al Futuh';

        if (empty($data['nomor_agenda'])) {
            $next = (SuratKeluar::max('id') ?? 0) + 1;
            $data['nomor_agenda'] = 'SK-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }

        if ($request->hasFile('file_lampiran')) {
            $file = $request->file('file_lampiran');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'sk_' . time() . '_' . uniqid() . '.' . $ext;
            $file->storeAs('surat_keluar', $filename, 'public');
            $data['file_lampiran'] = $filename;
        }

        $surat = SuratKeluar::create($data);

        if ($surat->metode === 'generate') {
            return redirect()->route('surat-keluar.index')
                ->with('success', 'Surat keluar berhasil dibuat dan siap dicetak PDF.');
        }

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Surat keluar manual berhasil diunggah dan tercatat di register.');
    }

    public function edit(SuratKeluar $suratKeluar)
    {
        $surat = $suratKeluar;
        $metodeDefault = $surat->metode;
        $nomorSuratDefault = $surat->nomor_surat;

        return view('surat.keluar.form', compact('surat', 'metodeDefault', 'nomorSuratDefault'));
    }

    public function update(Request $request, SuratKeluar $suratKeluar)
    {
        $data = $request->validate([
            'metode' => ['required', Rule::in(['generate', 'upload'])],
            'nomor_agenda' => ['nullable', 'string', 'max:50'],
            'nomor_surat' => ['required', 'string', 'max:120'],
            'tanggal_surat' => ['required', 'date'],
            'tujuan' => ['required', 'string', 'max:180'],
            'perihal' => ['required', 'string', 'max:255'],
            'lampiran' => ['nullable', 'string', 'max:100'],
            'sifat' => ['required', Rule::in(['Biasa', 'Penting', 'Segera', 'Rahasia'])],
            'pembuka_surat' => ['nullable', 'string'],
            'isi_surat' => ['required_if:metode,generate', 'nullable', 'string'],
            'acara_hari_tanggal' => ['nullable', 'string', 'max:150'],
            'acara_waktu' => ['nullable', 'string', 'max:100'],
            'acara_tempat' => ['nullable', 'string', 'max:200'],
            'penutup_surat' => ['nullable', 'string'],
            'jabatan_penandatangan' => ['nullable', 'string', 'max:120'],
            'nama_penandatangan' => ['nullable', 'string', 'max:150'],
            'tembusan' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'file_lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ]);

        $data['lampiran'] = $data['lampiran'] ?: '-';
        $data['jabatan_penandatangan'] = $data['jabatan_penandatangan'] ?: 'Kepala RA Al Futuh';

        if ($request->boolean('hapus_file') && !$request->hasFile('file_lampiran')) {
            if ($suratKeluar->file_lampiran && Storage::disk('public')->exists('surat_keluar/' . $suratKeluar->file_lampiran)) {
                Storage::disk('public')->delete('surat_keluar/' . $suratKeluar->file_lampiran);
            }
            $data['file_lampiran'] = null;
        }

        if ($request->hasFile('file_lampiran')) {
            if ($suratKeluar->file_lampiran && Storage::disk('public')->exists('surat_keluar/' . $suratKeluar->file_lampiran)) {
                Storage::disk('public')->delete('surat_keluar/' . $suratKeluar->file_lampiran);
            }
            $file = $request->file('file_lampiran');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'sk_' . time() . '_' . uniqid() . '.' . $ext;
            $file->storeAs('surat_keluar', $filename, 'public');
            $data['file_lampiran'] = $filename;
        }

        $suratKeluar->update($data);

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil diperbarui.');
    }

    public function destroy(SuratKeluar $suratKeluar)
    {
        if ($suratKeluar->file_lampiran && Storage::disk('public')->exists('surat_keluar/' . $suratKeluar->file_lampiran)) {
            Storage::disk('public')->delete('surat_keluar/' . $suratKeluar->file_lampiran);
        }
        $suratKeluar->delete();

        return redirect()->route('surat-keluar.index')
            ->with('success', 'Data surat keluar berhasil dihapus.');
    }

    public function cetakPdf(SuratKeluar $suratKeluar)
    {
        $logoPath = public_path('img/logo_ra.png');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('surat.keluar.pdf', [
            'surat' => $suratKeluar,
            'logoBase64' => $logoBase64,
        ])
            ->setPaper('a4', 'portrait')
            ->setOption(['isHtml5ParserEnabled' => true]);

        $filename = 'Surat_Keluar_' . Str::slug($suratKeluar->nomor_surat) . '.pdf';

        return $pdf->stream($filename);
    }
}
