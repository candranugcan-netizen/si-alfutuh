<?php

namespace App\Http\Controllers;

use App\Exports\AcademySoalTemplateExport;
use App\Imports\AcademySoalImport;
use App\Models\AcademyBab;
use App\Models\AcademyJenjang;
use App\Models\AcademyMateri;
use App\Models\AcademyPendaftaran;
use App\Models\AcademyProgress;
use App\Models\AcademySoal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class AcademyAdminController extends Controller
{
    public function dashboard()
    {
        $jenjangList = AcademyJenjang::withCount('materi')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $materiAll = AcademyMateri::with('jenjang')
            ->withCount([
                'bab',
                'soal',
                'progress as lulus_count' => function ($q) {
                    $q->where('lulus_ujian', true);
                },
            ])
            ->orderBy('academy_jenjang_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $materiTerbaru = $materiAll->take(5);

        $stats = [
            'jenjang' => $jenjangList->count(),
            'materi' => $materiAll->count(),
            'teleconference' => $materiAll->where('tipe_kelas', 'teleconference')->count(),
            'terjadwal' => $materiAll->filter(fn ($m) => $m->status_publik === 'Terjadwal')->count(),
            'bab' => AcademyBab::count(),
            'soal' => AcademySoal::count(),
            'peserta' => AcademyProgress::count(),
            'lulus' => AcademyProgress::where('lulus_ujian', true)->count(),
        ];

        $progressTerbaru = AcademyProgress::with('materi')
            ->latest('updated_at')
            ->take(6)
            ->get();

        return view('academy.admin.dashboard', compact(
            'jenjangList',
            'materiTerbaru',
            'stats',
            'progressTerbaru'
        ));
    }

    // --- 1. JENJANG KELAS ---

    public function jenjangIndex(Request $request)
    {
        $query = AcademyJenjang::withCount('materi');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_jenjang', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'aktif') {
                $query->where('is_active', true);
            } elseif ($request->status === 'nonaktif') {
                $query->where('is_active', false);
            }
        }

        $jenjangList = $query->orderBy('urutan')->orderBy('id')->get();
        $nextUrutan = ((int) AcademyJenjang::max('urutan')) + 1;

        return view('academy.admin.jenjang', compact('jenjangList', 'nextUrutan'));
    }

    public function storeJenjang(Request $request)
    {
        $data = $request->validate([
            'nama_jenjang' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $data['urutan'] = $data['urutan'] ?? ((int) AcademyJenjang::max('urutan') + 1);
        $data['is_active'] = $request->boolean('is_active', true);

        AcademyJenjang::create($data);

        return redirect()->back()->with('success', 'Jenjang kelas berhasil ditambahkan.');
    }

    public function updateJenjang(Request $request, AcademyJenjang $jenjang)
    {
        $data = $request->validate([
            'nama_jenjang' => 'required|string|max:150',
            'deskripsi' => 'nullable|string',
            'urutan' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $jenjang->update($data);

        return redirect()->back()->with('success', 'Jenjang kelas berhasil diperbarui.');
    }

    public function destroyJenjang(AcademyJenjang $jenjang)
    {
        $jenjang->delete();

        return redirect()->back()->with('success', 'Jenjang kelas berhasil dihapus.');
    }

    // --- 2. MATERI UTAMA & TELECONFERENCE ---

    public function materiIndex(Request $request)
    {
        $jenjangList = AcademyJenjang::orderBy('urutan')->orderBy('id')->get();

        $query = AcademyMateri::with('jenjang')
            ->withCount([
                'bab',
                'soal',
                'progress as peserta_count',
                'progress as lulus_count' => function ($q) {
                    $q->where('lulus_ujian', true);
                },
            ]);

        if ($request->filled('academy_jenjang_id')) {
            $query->where('academy_jenjang_id', $request->academy_jenjang_id);
        }

        if ($request->filled('tipe_kelas')) {
            $query->where('tipe_kelas', $request->tipe_kelas);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $materiList = $query->orderBy('academy_jenjang_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        if ($request->filled('status')) {
            $target = $request->status;
            $materiList = $materiList->filter(fn ($m) => strtolower($m->status_publik) === strtolower($target))->values();
        }

        return view('academy.admin.materi', compact('materiList', 'jenjangList'));
    }

    public function teleconferenceIndex(Request $request)
    {
        $jenjangList = AcademyJenjang::orderBy('urutan')->orderBy('id')->get();

        $query = AcademyMateri::with('jenjang')
            ->where('tipe_kelas', 'teleconference')
            ->withCount(['bab', 'soal', 'progress as peserta_count']);

        if ($request->filled('academy_jenjang_id')) {
            $query->where('academy_jenjang_id', $request->academy_jenjang_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        $materiList = $query->orderByRaw('CASE WHEN jadwal_teleconference IS NULL THEN 1 ELSE 0 END')
            ->orderBy('jadwal_teleconference')
            ->orderBy('urutan')
            ->get();

        return view('academy.admin.teleconference', compact('materiList', 'jenjangList'));
    }

    protected function generateUniqueToken(): string
    {
        do {
            $token = strtoupper(Str::random(8));
        } while (AcademyMateri::where('token_akses', $token)->exists());

        return $token;
    }

    public function storeMateri(Request $request)
    {
        $data = $request->validate([
            'academy_jenjang_id' => 'required|exists:academy_jenjang,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'tipe_kelas' => 'required|in:website,teleconference,quiz',
            'is_berbayar' => 'nullable|boolean',
            'harga' => 'nullable|integer|min:0',
            'info_rekening' => 'nullable|string',
            'token_akses' => 'nullable|string|max:32|unique:academy_materi,token_akses',
            'link_teleconference' => 'nullable|url|max:500',
            'jadwal_teleconference' => 'nullable|date',
            'jadwal_buka_at' => 'nullable|date',
            'passing_grade' => 'nullable|integer|min:1|max:100',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $data['is_berbayar'] = $request->boolean('is_berbayar');
        $data['harga'] = $data['is_berbayar'] ? (int) ($data['harga'] ?? 0) : 0;
        $data['info_rekening'] = $data['is_berbayar'] ? ($data['info_rekening'] ?? null) : null;

        if ($data['tipe_kelas'] === 'quiz') {
            $data['token_akses'] = !empty(trim((string) ($data['token_akses'] ?? '')))
                ? strtoupper(trim($data['token_akses']))
                : $this->generateUniqueToken();
        } else {
            $data['token_akses'] = !empty(trim((string) ($data['token_akses'] ?? '')))
                ? strtoupper(trim($data['token_akses']))
                : null;
        }

        $data['passing_grade'] = $data['passing_grade'] ?? 70;
        $data['urutan'] = $data['urutan'] ?? ((int) AcademyMateri::where('academy_jenjang_id', $data['academy_jenjang_id'])->max('urutan') + 1);
        $data['is_published'] = $request->boolean('is_published', true);

        $materi = AcademyMateri::create($data);

        if ($materi->tipe_kelas === 'quiz') {
            return redirect()->route('academy.admin.evaluasi.index', ['materi_id' => $materi->id])
                ->with('success', 'Materi Hanya Quiz berhasil dibuat dengan token: ' . $materi->token_akses . '. Silakan tambahkan soal quiz di halaman ini.');
        }

        if ($materi->tipe_kelas === 'teleconference') {
            return redirect()->route('academy.admin.materi.show', $materi->id)
                ->with('success', 'Kelas Teleconference berhasil dibuat. Link rapat sudah tersimpan; quiz evaluasi bersifat opsional.');
        }

        return redirect()->route('academy.admin.bab.index', ['materi_id' => $materi->id])
            ->with('success', 'Materi utama berhasil dibuat. Silakan tambahkan Bab Pelajaran di halaman ini.');
    }

    public function showMateri(AcademyMateri $materi)
    {
        $materi->load([
            'jenjang',
            'bab.soalQuiz',
            'soalUjianAkhir',
            'progress' => function ($q) {
                $q->latest('updated_at');
            },
        ]);
        $jenjangList = AcademyJenjang::orderBy('urutan')->get();

        return view('academy.admin.materi_show', compact('materi', 'jenjangList'));
    }

    public function updateMateri(Request $request, AcademyMateri $materi)
    {
        $data = $request->validate([
            'academy_jenjang_id' => 'required|exists:academy_jenjang,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'tipe_kelas' => 'required|in:website,teleconference,quiz',
            'is_berbayar' => 'nullable|boolean',
            'harga' => 'nullable|integer|min:0',
            'info_rekening' => 'nullable|string',
            'token_akses' => 'nullable|string|max:32|unique:academy_materi,token_akses,' . $materi->id,
            'link_teleconference' => 'nullable|url|max:500',
            'jadwal_teleconference' => 'nullable|date',
            'jadwal_buka_at' => 'nullable|date',
            'passing_grade' => 'nullable|integer|min:1|max:100',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $data['is_berbayar'] = $request->boolean('is_berbayar');
        $data['harga'] = $data['is_berbayar'] ? (int) ($data['harga'] ?? 0) : 0;
        $data['info_rekening'] = $data['is_berbayar'] ? ($data['info_rekening'] ?? null) : null;

        if ($data['tipe_kelas'] === 'quiz') {
            $data['token_akses'] = !empty(trim((string) ($data['token_akses'] ?? '')))
                ? strtoupper(trim($data['token_akses']))
                : ($materi->token_akses ?: $this->generateUniqueToken());
        } else {
            $data['token_akses'] = !empty(trim((string) ($data['token_akses'] ?? '')))
                ? strtoupper(trim($data['token_akses']))
                : null;
        }

        $data['passing_grade'] = $data['passing_grade'] ?? 70;
        $data['is_published'] = $request->boolean('is_published');

        $materi->update($data);

        return redirect()->back()
            ->with('success', 'Pengaturan materi utama berhasil diperbarui.');
    }

    public function regenerateToken(AcademyMateri $materi)
    {
        $token = $this->generateUniqueToken();
        $materi->update(['token_akses' => $token]);

        return redirect()->back()->with('success', 'Token quiz baru berhasil dibuat: ' . $token);
    }

    // --- 2b. PENDAFTARAN & KONFIRMASI PEMBAYARAN MANUAL ---

    public function pendaftaranIndex(Request $request)
    {
        $materiList = AcademyMateri::orderBy('judul')->get();

        $query = AcademyPendaftaran::with(['peserta', 'materi.jenjang', 'konfirmator']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_pengirim', 'like', "%{$search}%")
                  ->orWhere('bank_pengirim', 'like', "%{$search}%")
                  ->orWhereHas('peserta', function ($p) use ($search) {
                      $p->where('nama_lengkap', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('no_wa', 'like', "%{$search}%");
                  });
            });
        }

        $pendaftaranList = $query->latest('updated_at')->paginate(15)->withQueryString();

        $stats = [
            'pending' => AcademyPendaftaran::where('status', 'pending')->count(),
            'aktif' => AcademyPendaftaran::where('status', 'aktif')->count(),
            'ditolak' => AcademyPendaftaran::where('status', 'ditolak')->count(),
            'total_nominal' => (int) AcademyPendaftaran::where('status', 'aktif')->sum('nominal'),
        ];

        return view('academy.admin.pendaftaran', compact('pendaftaranList', 'materiList', 'stats'));
    }

    public function setujuiPendaftaran(Request $request, AcademyPendaftaran $pendaftaran)
    {
        $pendaftaran->update([
            'status' => 'aktif',
            'catatan_admin' => $request->input('catatan_admin'),
            'dikonfirmasi_at' => now(),
            'dikonfirmasi_oleh' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Pembayaran disetujui. Akses materi untuk peserta sudah aktif.');
    }

    public function tolakPendaftaran(Request $request, AcademyPendaftaran $pendaftaran)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:500',
        ]);

        $pendaftaran->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->input('catatan_admin'),
            'dikonfirmasi_at' => now(),
            'dikonfirmasi_oleh' => Auth::id(),
        ]);

        return redirect()->back()->with('success', 'Pendaftaran/pembayaran ditandai ditolak.');
    }

    public function destroyPendaftaran(AcademyPendaftaran $pendaftaran)
    {
        if ($pendaftaran->bukti_transfer && Storage::disk('public')->exists('academy_bukti/' . $pendaftaran->bukti_transfer)) {
            Storage::disk('public')->delete('academy_bukti/' . $pendaftaran->bukti_transfer);
        }
        $pendaftaran->delete();

        return redirect()->back()->with('success', 'Data pendaftaran berhasil dihapus.');
    }

    public function destroyMateri(AcademyMateri $materi)
    {
        foreach ($materi->bab as $bab) {
            if ($bab->file_pdf && Storage::disk('public')->exists('academy_pdf/' . $bab->file_pdf)) {
                Storage::disk('public')->delete('academy_pdf/' . $bab->file_pdf);
            }
        }
        $materi->delete();

        return redirect()->route('academy.admin.materi.index')->with('success', 'Materi utama berhasil dihapus.');
    }

    // --- 3. BAB MATERI (Halaman Terpisah Khusus Kelas Website) ---

    public function babIndex(Request $request)
    {
        $materiList = AcademyMateri::with('jenjang')
            ->where('tipe_kelas', 'website')
            ->withCount('bab')
            ->orderBy('academy_jenjang_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $selectedMateri = null;
        if ($request->filled('materi_id')) {
            $selectedMateri = AcademyMateri::with(['jenjang', 'bab.soalQuiz'])
                ->where('tipe_kelas', 'website')
                ->find($request->materi_id);
        } elseif ($materiList->isNotEmpty()) {
            $selectedMateri = AcademyMateri::with(['jenjang', 'bab.soalQuiz'])
                ->find($materiList->first()->id);
        }

        return view('academy.admin.bab', compact('materiList', 'selectedMateri'));
    }

    public function storeBab(Request $request, AcademyMateri $materi)
    {
        if ($materi->tipe_kelas !== 'website') {
            return redirect()->back()->with('error', 'Bab Pelajaran hanya tersedia untuk materi tipe Kelas Website.');
        }

        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'urutan' => 'nullable|integer|min:1',
            'video_youtube_url' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
            'jadwal_buka_at' => 'nullable|date',
        ]);

        $data['academy_materi_id'] = $materi->id;
        $data['urutan'] = $data['urutan'] ?? ((int) $materi->bab()->max('urutan') + 1);
        $data['is_published'] = $request->boolean('is_published', true);

        if ($request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $filename = 'bab_' . $materi->id . '_' . time() . '_' . uniqid() . '.pdf';
            $file->storeAs('academy_pdf', $filename, 'public');
            $data['file_pdf'] = $filename;
        }

        AcademyBab::create($data);

        return redirect()->back()->with('success', 'Bab pelajaran berhasil ditambahkan.');
    }

    public function updateBab(Request $request, AcademyBab $bab)
    {
        $data = $request->validate([
            'judul' => 'required|string|max:200',
            'urutan' => 'nullable|integer|min:1',
            'video_youtube_url' => 'nullable|string|max:500',
            'deskripsi' => 'nullable|string',
            'file_pdf' => 'nullable|mimes:pdf|max:10240',
            'jadwal_buka_at' => 'nullable|date',
        ]);

        $data['is_published'] = $request->boolean('is_published');

        if ($request->boolean('hapus_pdf') && !$request->hasFile('file_pdf')) {
            if ($bab->file_pdf && Storage::disk('public')->exists('academy_pdf/' . $bab->file_pdf)) {
                Storage::disk('public')->delete('academy_pdf/' . $bab->file_pdf);
            }
            $data['file_pdf'] = null;
        }

        if ($request->hasFile('file_pdf')) {
            if ($bab->file_pdf && Storage::disk('public')->exists('academy_pdf/' . $bab->file_pdf)) {
                Storage::disk('public')->delete('academy_pdf/' . $bab->file_pdf);
            }
            $file = $request->file('file_pdf');
            $filename = 'bab_' . $bab->academy_materi_id . '_' . time() . '_' . uniqid() . '.pdf';
            $file->storeAs('academy_pdf', $filename, 'public');
            $data['file_pdf'] = $filename;
        }

        $bab->update($data);

        return redirect()->back()->with('success', 'Bab pelajaran berhasil diperbarui.');
    }

    public function destroyBab(AcademyBab $bab)
    {
        if ($bab->file_pdf && Storage::disk('public')->exists('academy_pdf/' . $bab->file_pdf)) {
            Storage::disk('public')->delete('academy_pdf/' . $bab->file_pdf);
        }
        $bab->delete();

        return redirect()->back()->with('success', 'Bab pelajaran berhasil dihapus.');
    }

    // --- 4. QUIZ & EVALUASI AKHIR (Halaman Terpisah) + BANK SOAL + IMPORT EXCEL ---

    public function evaluasiIndex(Request $request)
    {
        $materiList = AcademyMateri::with('jenjang')
            ->withCount(['bab', 'soalUjianAkhir', 'soal'])
            ->orderBy('academy_jenjang_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $selectedMateri = null;
        if ($request->filled('materi_id')) {
            $selectedMateri = AcademyMateri::with(['jenjang', 'bab.soalQuiz', 'soalUjianAkhir'])
                ->find($request->materi_id);
        } elseif ($materiList->isNotEmpty()) {
            $selectedMateri = AcademyMateri::with(['jenjang', 'bab.soalQuiz', 'soalUjianAkhir'])
                ->find($materiList->first()->id);
        }

        return view('academy.admin.evaluasi', compact('materiList', 'selectedMateri'));
    }

    public function soalIndex(Request $request)
    {
        $materiList = AcademyMateri::with(['jenjang', 'bab'])->orderBy('judul')->get();

        $query = AcademySoal::with(['materi.jenjang', 'bab']);

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }

        if ($request->filled('jenis')) {
            $query->where('jenis', $request->jenis);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where('pertanyaan', 'like', "%{$search}%");
        }

        $soalList = $query->orderBy('academy_materi_id')
            ->orderBy('jenis')
            ->orderBy('academy_bab_id')
            ->orderBy('urutan')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'total' => AcademySoal::count(),
            'quiz' => AcademySoal::where('jenis', 'quiz')->count(),
            'ujian_akhir' => AcademySoal::where('jenis', 'ujian_akhir')->count(),
        ];

        return view('academy.admin.soal', compact('soalList', 'materiList', 'stats'));
    }

    public function storeSoal(Request $request, AcademyMateri $materi)
    {
        $data = $request->validate([
            'jenis' => 'required|in:quiz,ujian_akhir',
            'academy_bab_id' => 'nullable|exists:academy_bab,id',
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'opsi_e' => 'nullable|string',
            'jawaban_benar' => 'required|in:A,B,C,D,E',
        ]);

        if ($data['jenis'] === 'quiz' && empty($data['academy_bab_id'])) {
            return back()->with('error', 'Pilih Bab untuk soal Quiz.');
        }

        if ($data['jawaban_benar'] === 'E' && empty(trim((string) ($data['opsi_e'] ?? '')))) {
            return back()->with('error', 'Pilihan E harus diisi jika kunci jawaban adalah E.');
        }

        $babId = $data['jenis'] === 'quiz' ? (int) $data['academy_bab_id'] : null;
        $urutan = (int) AcademySoal::where('academy_materi_id', $materi->id)
            ->where('academy_bab_id', $babId)
            ->where('jenis', $data['jenis'])
            ->max('urutan') + 1;

        AcademySoal::create([
            'academy_materi_id' => $materi->id,
            'academy_bab_id' => $babId,
            'jenis' => $data['jenis'],
            'pertanyaan' => $data['pertanyaan'],
            'opsi_a' => $data['opsi_a'],
            'opsi_b' => $data['opsi_b'],
            'opsi_c' => $data['opsi_c'],
            'opsi_d' => $data['opsi_d'],
            'opsi_e' => !empty(trim((string) ($data['opsi_e'] ?? ''))) ? trim($data['opsi_e']) : null,
            'jawaban_benar' => $data['jawaban_benar'],
            'urutan' => $urutan,
        ]);

        return redirect()->back()
            ->with('success', 'Soal ' . ($data['jenis'] === 'quiz' ? 'Quiz' : 'Ujian Akhir') . ' berhasil ditambahkan.');
    }

    public function updateSoal(Request $request, AcademySoal $soal)
    {
        $data = $request->validate([
            'pertanyaan' => 'required|string',
            'opsi_a' => 'required|string',
            'opsi_b' => 'required|string',
            'opsi_c' => 'required|string',
            'opsi_d' => 'required|string',
            'opsi_e' => 'nullable|string',
            'jawaban_benar' => 'required|in:A,B,C,D,E',
        ]);

        if ($data['jawaban_benar'] === 'E' && empty(trim((string) ($data['opsi_e'] ?? '')))) {
            return back()->with('error', 'Pilihan E harus diisi jika kunci jawaban adalah E.');
        }

        $soal->update([
            'pertanyaan' => $data['pertanyaan'],
            'opsi_a' => $data['opsi_a'],
            'opsi_b' => $data['opsi_b'],
            'opsi_c' => $data['opsi_c'],
            'opsi_d' => $data['opsi_d'],
            'opsi_e' => !empty(trim((string) ($data['opsi_e'] ?? ''))) ? trim($data['opsi_e']) : null,
            'jawaban_benar' => $data['jawaban_benar'],
        ]);

        return redirect()->back()->with('success', 'Soal berhasil diperbarui.');
    }

    public function destroySoal(AcademySoal $soal)
    {
        $soal->delete();

        return redirect()->back()->with('success', 'Soal berhasil dihapus.');
    }

    public function importSoal(Request $request, AcademyMateri $materi)
    {
        $request->validate([
            'jenis' => 'required|in:quiz,ujian_akhir',
            'academy_bab_id' => 'nullable|exists:academy_bab,id',
            'file_excel' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        $jenis = $request->input('jenis');
        $babId = $jenis === 'quiz' ? (int) $request->input('academy_bab_id') : null;

        if ($jenis === 'quiz' && !$babId) {
            return back()->with('error', 'Pilih Bab tujuan sebelum mengimpor soal Quiz.');
        }

        Excel::import(new AcademySoalImport($materi->id, $babId, $jenis), $request->file('file_excel'));

        return redirect()->back()
            ->with('success', 'Soal ' . ($jenis === 'quiz' ? 'Quiz' : 'Ujian Akhir') . ' berhasil diimpor dari Excel.');
    }

    public function downloadTemplateSoal()
    {
        return Excel::download(new AcademySoalTemplateExport, 'template-soal-academy.xlsx');
    }

    // --- 5. PROGRES PESERTA & SERTIFIKAT ---

    public function pesertaIndex(Request $request)
    {
        $materiList = AcademyMateri::with('bab')->orderBy('judul')->get();
        $query = AcademyProgress::with(['materi.jenjang', 'materi.bab', 'user']);

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }

        if ($request->filled('status')) {
            if ($request->status === 'lulus') {
                $query->where('lulus_ujian', true);
            } elseif ($request->status === 'belajar') {
                $query->where('lulus_ujian', false);
            }
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'like', "%{$search}%")
                  ->orWhere('nomor_sertifikat', 'like', "%{$search}%");
            });
        }

        $pesertaList = $query->latest('updated_at')->paginate(15)->withQueryString();

        $stats = [
            'total' => AcademyProgress::count(),
            'lulus' => AcademyProgress::where('lulus_ujian', true)->count(),
            'belajar' => AcademyProgress::where('lulus_ujian', false)->count(),
        ];

        return view('academy.admin.peserta', compact('pesertaList', 'materiList', 'stats'));
    }

    public function destroyPeserta(AcademyProgress $progress)
    {
        $progress->delete();

        return redirect()->back()->with('success', 'Data progres peserta berhasil dihapus.');
    }

    public function exportPeserta(Request $request)
    {
        $query = AcademyProgress::with(['materi.jenjang', 'materi.bab', 'user']);

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }
        if ($request->filled('status')) {
            $query->where('lulus_ujian', $request->status === 'lulus');
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'like', "%{$search}%")
                  ->orWhere('nomor_sertifikat', 'like', "%{$search}%");
            });
        }

        $rows = $query->latest('updated_at')->get();
        $filename = 'progres-peserta-academy-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nama Peserta', 'Akun', 'Materi', 'Jenjang', 'Bab Selesai', 'Skor Ujian Akhir', 'Status', 'Nomor Sertifikat', 'Tanggal Lulus']);
            foreach ($rows as $i => $p) {
                $totalBab = $p->materi ? $p->materi->bab->count() : 0;
                $selesai = is_array($p->bab_selesai_ids) ? count($p->bab_selesai_ids) : 0;
                fputcsv($out, [
                    $i + 1,
                    $p->nama_peserta,
                    $p->user->email ?? 'Tamu Publik',
                    $p->materi->judul ?? '-',
                    $p->materi->jenjang->nama_jenjang ?? '-',
                    "{$selesai} / {$totalBab}",
                    $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-',
                    $p->lulus_ujian ? 'Lulus' : 'Belajar',
                    $p->nomor_sertifikat ?? '-',
                    $p->tanggal_lulus ? $p->tanggal_lulus->format('Y-m-d H:i') : '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function sertifikatIndex(Request $request)
    {
        $materiList = AcademyMateri::orderBy('judul')->get();
        $query = AcademyProgress::with(['materi.jenjang', 'user', 'peserta'])
            ->where('lulus_ujian', true);

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }

        if ($request->filled('sertifikat_status')) {
            $query->where('sertifikat_status', $request->sertifikat_status);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'like', "%{$search}%")
                  ->orWhere('nomor_sertifikat', 'like', "%{$search}%");
            });
        }

        $sertifikatList = $query->latest('sertifikat_diajukan_at')
            ->latest('tanggal_lulus')
            ->latest('updated_at')
            ->paginate(15)
            ->withQueryString();

        $stats = [
            'menunggu' => AcademyProgress::where('lulus_ujian', true)->where('sertifikat_status', 'menunggu')->count(),
            'disetujui' => AcademyProgress::where('lulus_ujian', true)->where('sertifikat_status', 'disetujui')->count(),
            'ditolak' => AcademyProgress::where('lulus_ujian', true)->where('sertifikat_status', 'ditolak')->count(),
            'belum_ajukan' => AcademyProgress::where('lulus_ujian', true)->where('sertifikat_status', 'belum_ajukan')->count(),
        ];

        return view('academy.admin.sertifikat', compact('sertifikatList', 'materiList', 'stats'));
    }

    public function setujuiSertifikat(Request $request, AcademyProgress $progress)
    {
        if (!$progress->lulus_ujian) {
            return redirect()->back()->with('error', 'Peserta ini belum lulus ujian sehingga sertifikat belum dapat diterbitkan.');
        }

        $nomorSertifikat = $progress->nomor_sertifikat;
        if (empty($nomorSertifikat)) {
            $nomorSertifikat = 'AFOA-' . date('Y') . '-' . str_pad((string) $progress->id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(3));
        }

        $progress->update([
            'nomor_sertifikat' => $nomorSertifikat,
            'sertifikat_status' => 'disetujui',
            'sertifikat_disetujui_at' => now(),
            'sertifikat_disetujui_oleh' => Auth::id(),
            'catatan_sertifikat' => $request->input('catatan_sertifikat'),
        ]);

        return redirect()->back()->with('success', 'Sertifikat atas nama "' . $progress->nama_peserta . '" telah disetujui dan diterbitkan.');
    }

    public function tolakSertifikat(Request $request, AcademyProgress $progress)
    {
        $request->validate([
            'catatan_sertifikat' => 'nullable|string|max:500',
        ]);

        $progress->update([
            'sertifikat_status' => 'ditolak',
            'sertifikat_disetujui_at' => now(),
            'sertifikat_disetujui_oleh' => Auth::id(),
            'catatan_sertifikat' => $request->input('catatan_sertifikat'),
        ]);

        return redirect()->back()->with('success', 'Pengajuan sertifikat ditandai ditolak.');
    }

    public function cetakSertifikatAdmin(AcademyProgress $progress)
    {
        if (!$progress->isSertifikatDisetujui()) {
            return redirect()->back()->with('error', 'Sertifikat belum disetujui admin. Klik Setujui terlebih dahulu untuk menerbitkan sertifikat.');
        }

        $materi = $progress->materi()->with('jenjang')->firstOrFail();

        $logoPath = public_path('img/logo_academy.jpeg');
        $logoBase64 = null;
        if (file_exists($logoPath)) {
            $logoBase64 = 'data:image/jpeg;base64,' . base64_encode(file_get_contents($logoPath));
        }

        $pdf = Pdf::loadView('academy.sertifikat_pdf', compact('materi', 'progress', 'logoBase64'))
            ->setPaper('a4', 'landscape')
            ->setOption(['isHtml5ParserEnabled' => true]);

        $filename = 'Sertifikat_' . Str::slug($materi->judul) . '_' . Str::slug($progress->nama_peserta) . '.pdf';

        return $pdf->stream($filename);
    }

    public function exportSertifikat(Request $request)
    {
        $query = AcademyProgress::with(['materi.jenjang'])
            ->where('lulus_ujian', true);

        if ($request->filled('academy_materi_id')) {
            $query->where('academy_materi_id', $request->academy_materi_id);
        }
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('nama_peserta', 'like', "%{$search}%")
                  ->orWhere('nomor_sertifikat', 'like', "%{$search}%");
            });
        }

        $rows = $query->latest('tanggal_lulus')->get();
        $filename = 'sertifikat-academy-' . date('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['No', 'Nomor Sertifikat', 'Nama Peserta', 'Jenjang', 'Materi', 'Nilai Ujian Akhir', 'Tanggal Lulus']);
            foreach ($rows as $i => $p) {
                fputcsv($out, [
                    $i + 1,
                    $p->nomor_sertifikat ?? '-',
                    $p->nama_peserta,
                    $p->materi->jenjang->nama_jenjang ?? '-',
                    $p->materi->judul ?? '-',
                    $p->skor_ujian_akhir !== null ? $p->skor_ujian_akhir : '-',
                    $p->tanggal_lulus ? $p->tanggal_lulus->format('Y-m-d') : '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
