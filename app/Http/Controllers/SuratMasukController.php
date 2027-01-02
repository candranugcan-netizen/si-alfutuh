<?php

namespace App\Http\Controllers;

use App\Models\SuratMasuk;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SuratMasukController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('surat_masuk');
        $tahunAjaranList = Schema::hasTable('tahun_ajarans') ? TahunAjaran::orderByDesc('id')->get() : collect();
        $tahunAktif = TahunAjaran::getActive();

        if (!$tableReady) {
            $suratList = collect();
            $stats = ['total' => 0, 'bulan_ini' => 0, 'penting' => 0, 'dengan_file' => 0];
            return view('surat.masuk.index', compact('tableReady', 'suratList', 'stats', 'tahunAjaranList', 'tahunAktif'));
        }

        $query = SuratMasuk::with('tahunAjaran');

        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('nomor_surat', 'like', "%{$s}%")
                  ->orWhere('nomor_agenda', 'like', "%{$s}%")
                  ->orWhere('pengirim', 'like', "%{$s}%")
                  ->orWhere('perihal', 'like', "%{$s}%")
                  ->orWhere('disposisi', 'like', "%{$s}%");
            });
        }

        if ($request->filled('sifat')) {
            $query->where('sifat', $request->sifat);
        }

        if ($request->filled('tahun_ajaran_id')) {
            $query->where('tahun_ajaran_id', $request->tahun_ajaran_id);
        }

        $suratList = $query->latest('tanggal_diterima')->latest('id')->paginate(15)->withQueryString();

        $stats = [
            'total' => SuratMasuk::count(),
            'bulan_ini' => SuratMasuk::whereMonth('tanggal_diterima', now()->month)
                ->whereYear('tanggal_diterima', now()->year)
                ->count(),
            'penting' => SuratMasuk::whereIn('sifat', ['Penting', 'Segera'])->count(),
            'dengan_file' => SuratMasuk::whereNotNull('file_lampiran')->count(),
        ];

        return view('surat.masuk.index', compact('tableReady', 'suratList', 'stats', 'tahunAjaranList', 'tahunAktif'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nomor_agenda' => ['nullable', 'string', 'max:50'],
            'nomor_surat' => ['required', 'string', 'max:120'],
            'tanggal_surat' => ['required', 'date'],
            'tanggal_diterima' => ['required', 'date'],
            'pengirim' => ['required', 'string', 'max:180'],
            'perihal' => ['required', 'string', 'max:255'],
            'sifat' => ['required', Rule::in(['Biasa', 'Penting', 'Segera', 'Rahasia'])],
            'disposisi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'file_lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ], [
            'file_lampiran.mimes' => 'File lampiran harus berupa gambar (JPG, PNG, WEBP) atau PDF.',
            'file_lampiran.max' => 'Ukuran file lampiran maksimal 10 MB.',
        ]);

        $tahunAktif = TahunAjaran::getActive();
        $data['tahun_ajaran_id'] = $tahunAktif ? $tahunAktif->id : null;
        $data['created_by'] = Auth::id();

        if (empty($data['nomor_agenda'])) {
            $next = (SuratMasuk::max('id') ?? 0) + 1;
            $data['nomor_agenda'] = 'SM-' . date('Y') . '-' . str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        }

        if ($request->hasFile('file_lampiran')) {
            $file = $request->file('file_lampiran');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'sm_' . time() . '_' . uniqid() . '.' . $ext;
            $file->storeAs('surat_masuk', $filename, 'public');
            $data['file_lampiran'] = $filename;
        }

        SuratMasuk::create($data);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Surat masuk berhasil dicatat.');
    }

    public function update(Request $request, SuratMasuk $suratMasuk)
    {
        $data = $request->validate([
            'nomor_agenda' => ['nullable', 'string', 'max:50'],
            'nomor_surat' => ['required', 'string', 'max:120'],
            'tanggal_surat' => ['required', 'date'],
            'tanggal_diterima' => ['required', 'date'],
            'pengirim' => ['required', 'string', 'max:180'],
            'perihal' => ['required', 'string', 'max:255'],
            'sifat' => ['required', Rule::in(['Biasa', 'Penting', 'Segera', 'Rahasia'])],
            'disposisi' => ['nullable', 'string', 'max:255'],
            'keterangan' => ['nullable', 'string'],
            'file_lampiran' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ]);

        if ($request->boolean('hapus_file') && !$request->hasFile('file_lampiran')) {
            if ($suratMasuk->file_lampiran && Storage::disk('public')->exists('surat_masuk/' . $suratMasuk->file_lampiran)) {
                Storage::disk('public')->delete('surat_masuk/' . $suratMasuk->file_lampiran);
            }
            $data['file_lampiran'] = null;
        }

        if ($request->hasFile('file_lampiran')) {
            if ($suratMasuk->file_lampiran && Storage::disk('public')->exists('surat_masuk/' . $suratMasuk->file_lampiran)) {
                Storage::disk('public')->delete('surat_masuk/' . $suratMasuk->file_lampiran);
            }
            $file = $request->file('file_lampiran');
            $ext = strtolower($file->getClientOriginalExtension());
            $filename = 'sm_' . time() . '_' . uniqid() . '.' . $ext;
            $file->storeAs('surat_masuk', $filename, 'public');
            $data['file_lampiran'] = $filename;
        }

        $suratMasuk->update($data);

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil diperbarui.');
    }

    public function destroy(SuratMasuk $suratMasuk)
    {
        if ($suratMasuk->file_lampiran && Storage::disk('public')->exists('surat_masuk/' . $suratMasuk->file_lampiran)) {
            Storage::disk('public')->delete('surat_masuk/' . $suratMasuk->file_lampiran);
        }
        $suratMasuk->delete();

        return redirect()->route('surat-masuk.index')
            ->with('success', 'Data surat masuk berhasil dihapus.');
    }
}
