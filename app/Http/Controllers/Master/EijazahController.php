<?php

namespace App\Http\Controllers\Master;

use App\Http\Controllers\Controller;
use App\Models\Eijazah;
use App\Models\RiwayatKelas;
use App\Models\Siswa;
use App\Models\TahunAjaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class EijazahController extends Controller
{
    public function index(Request $request)
    {
        $query = Siswa::with(['kelas', 'eIjazah'])
            ->where('status_siswa', 'Lulus');
        $search = trim((string) $request->query('q'));
        $tahunLulusFilter = filter_var($request->query('tahun_lulus'), FILTER_VALIDATE_INT);
        $tahunLulusFilter = $tahunLulusFilter === false ? null : $tahunLulusFilter;

        if ($search !== '') {
            $query->where(function ($studentQuery) use ($search) {
                $studentQuery->where('nama_siswa', 'like', '%' . $search . '%')
                    ->orWhere('nis', 'like', '%' . $search . '%');
            });
        }

        if ($tahunLulusFilter !== null) {
            $query->where(function ($studentQuery) use ($tahunLulusFilter) {
                $studentQuery->whereHas('eIjazah', function ($certificateQuery) use ($tahunLulusFilter) {
                    $certificateQuery->where('tahun_lulus', $tahunLulusFilter);
                })->orWhere(function ($withoutCertificateQuery) use ($tahunLulusFilter) {
                    $withoutCertificateQuery->whereDoesntHave('eIjazah')
                        ->whereHas('riwayatKelas', function ($historyQuery) use ($tahunLulusFilter) {
                            $historyQuery->where('keterangan', 'Lulus')
                                ->where(function ($yearQuery) use ($tahunLulusFilter) {
                                    $yearQuery->whereHas('tahunAjaran', function ($tahunAjaranQuery) use ($tahunLulusFilter) {
                                        $tahunAjaranQuery->whereYear('tanggal_selesai', $tahunLulusFilter);
                                    })->orWhere(function ($legacyQuery) use ($tahunLulusFilter) {
                                        $legacyQuery->whereNull('tahun_ajaran_id')
                                            ->whereYear('created_at', $tahunLulusFilter);
                                    });
                                });
                        });
                });
            });
        }

        $tahunLulusIjazah = Eijazah::with('tahunAjaran')
            ->get()
            ->map(fn ($ijazah) => $ijazah->tahunAjaran?->tanggal_selesai?->year ?? $ijazah->tahun_lulus);
        $tahunLulusRiwayat = RiwayatKelas::with('tahunAjaran')
            ->where('keterangan', 'Lulus')
            ->get()
            ->map(fn ($riwayat) => $riwayat->tahunAjaran?->tanggal_selesai?->year
                ?? ($riwayat->tahun_ajaran_id ? null : \Illuminate\Support\Carbon::parse($riwayat->created_at)->year));
        $tahunLulusOptions = $tahunLulusIjazah
            ->merge($tahunLulusRiwayat)
            ->unique()
            ->filter()
            ->sortDesc()
            ->values();

        $alumni = $query->orderBy('nama_siswa')->paginate(15)->withQueryString();

        return view('master.eijazah.index', compact('alumni', 'search', 'tahunLulusFilter', 'tahunLulusOptions'));
    }

    public function edit(Siswa $siswa)
    {
        abort_unless($siswa->status_siswa === 'Lulus', 404);

        $siswa->load('kelas');
        $record = $siswa->eIjazah()->firstOrNew();
        $riwayatLulus = $siswa->riwayatKelas()
            ->with('tahunAjaran')
            ->where('keterangan', 'Lulus')
            ->latest()
            ->first();
        $tahunAjarans = TahunAjaran::where('semester', 'Genap')->orderByDesc('tanggal_mulai')->get();
        $tahunAjaranDefault = $record->tahun_ajaran_id ?? $riwayatLulus?->tahun_ajaran_id;
        $tahunLulusDefault = $record->tahun_lulus
            ?? $riwayatLulus?->tahunAjaran?->tanggal_selesai?->year
            ?? $riwayatLulus?->created_at?->year
            ?? now()->year;

        return view('master.eijazah.edit', compact('siswa', 'record', 'tahunLulusDefault', 'tahunAjarans', 'tahunAjaranDefault'));
    }

    public function save(Request $request, Siswa $siswa)
    {
        abort_unless($siswa->status_siswa === 'Lulus', 404);

        $record = $siswa->eIjazah()->firstOrNew();
        $validated = $request->validate([
            'nomor_ijazah' => [
                'required',
                'string',
                'max:100',
                Rule::unique('e_ijazahs', 'nomor_ijazah')->ignore($record->id),
            ],
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'tahun_lulus' => 'required|integer|min:2000|max:' . (now()->year + 1),
            'tanggal_terbit' => 'required|date',
            'tempat_terbit' => 'required|string|max:100',
            'nama_kepala_ra' => 'required|string|max:150',
            'nip_kepala_ra' => 'nullable|string|max:50',
            'scan_ijazah' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:10240',
        ], [
            'nomor_ijazah.unique' => 'Nomor ijazah ini sudah digunakan.',
            'scan_ijazah.mimes' => 'Scan ijazah harus berupa PDF, JPG, atau PNG.',
            'scan_ijazah.max' => 'Ukuran scan ijazah maksimal 10 MB.',
        ]);

        $tahunAjaran = TahunAjaran::findOrFail($validated['tahun_ajaran_id']);
        if ($tahunAjaran->semester !== 'Genap') {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'tahun_ajaran_id' => 'Data ijazah harus menggunakan tahun ajaran semester Genap.',
            ]);
        }

        $oldScanPath = $record->scan_path;
        $record->fill(collect($validated)->except('scan_ijazah')->all());
        if ($tahunAjaran->tanggal_selesai) {
            $record->tahun_lulus = $tahunAjaran->tanggal_selesai->year;
        }

        if ($request->hasFile('scan_ijazah')) {
            $record->scan_path = $request->file('scan_ijazah')->store('e-ijazah', 'local');
        }

        $record->siswa()->associate($siswa);
        $record->save();

        if ($oldScanPath && $oldScanPath !== $record->scan_path) {
            Storage::disk('local')->delete($oldScanPath);
        }

        return redirect()->route('eijazah.index')->with('success', 'Data e-Ijazah berhasil disimpan.');
    }

    public function cetak(Eijazah $eijazah)
    {
        $eijazah->load('siswa.kelas');

        if (!$eijazah->nomor_ijazah || !$eijazah->tanggal_terbit) {
            return redirect()->route('eijazah.edit', $eijazah->siswa_id)
                ->with('error', 'Lengkapi nomor dan tanggal terbit sebelum mencetak ijazah.');
        }

        $logoPath = public_path('img/logo_ra.png');
        if (!is_file($logoPath)) {
            $logoPath = public_path('img/logo.png');
        }
        $logoBase64 = is_file($logoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($logoPath))
            : null;

        $pdf = Pdf::loadView('master.eijazah.pdf', compact('eijazah', 'logoBase64'))
            ->setPaper('a4', 'landscape')
            ->setOption(['isRemoteEnabled' => false, 'isHtml5ParserEnabled' => true]);

        $fileName = 'Ijazah_' . Str::slug($eijazah->siswa->nama_siswa) . '_' . $eijazah->tahun_lulus . '.pdf';

        return $pdf->stream($fileName);
    }

    public function unduhScan(Eijazah $eijazah)
    {
        abort_unless($eijazah->scan_path && Storage::disk('local')->exists($eijazah->scan_path), 404);

        $fileName = 'Scan_Ijazah_' . Str::slug($eijazah->siswa->nama_siswa) . '.'
            . pathinfo($eijazah->scan_path, PATHINFO_EXTENSION);

        return response()->download(Storage::disk('local')->path($eijazah->scan_path), $fileName);
    }
}