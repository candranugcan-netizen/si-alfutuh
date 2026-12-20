<?php

namespace App\Http\Controllers;

use App\Exports\AcademySoalTemplateExport;
use App\Imports\AcademySoalImport;
use App\Models\AcademyBab;
use App\Models\AcademyJenjang;
use App\Models\AcademyMateri;
use App\Models\AcademyProgress;
use App\Models\AcademySoal;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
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

    public function storeMateri(Request $request)
    {
        $data = $request->validate([
            'academy_jenjang_id' => 'required|exists:academy_jenjang,id',
            'judul' => 'required|string|max:200',
            'deskripsi' => 'nullable|string',
            'tipe_kelas' => 'required|in:website,teleconference',
            'link_teleconference' => 'nullable|url|max:500',
            'jadwal_teleconference' => 'nullable|date',
            'jadwal_buka_at' => 'nullable|date',
            'passing_grade' => 'nullable|integer|min:1|max:100',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $data['passing_grade'] = $data['passing_grade'] ?? 70;
        $data['urutan'] = $data['urutan'] ?? ((int) AcademyMateri::where('academy_jenjang_id', $data['academy_jenjang_id'])->max('urutan') + 1);
        $data['is_published'] = $request->boolean('is_published', true);

        $materi = AcademyMateri::create($data);

        return redirect()->route('academy.admin.materi.show', $materi->id)
            ->with('success', 'Materi utama berhasil dibuat. Silakan tambahkan Bab, Quiz, dan Ujian Akhir.');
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
            'tipe_kelas' => 'required|in:website,teleconference',
            'link_teleconference' => 'nullable|url|max:500',
            'jadwal_teleconference' => 'nullable|date',
            'jadwal_buka_at' => 'nullable|date',
            'passing_grade' => 'nullable|integer|min:1|max:100',
            'urutan' => 'nullable|integer|min:1',
        ]);

        $data['passing_grade'] = $data['passing_grade'] ?? 70;
        $data['is_published'] = $request->boolean('is_published');

        $materi->update($data);

        return redirect()->back()
            ->with('success', 'Pengaturan materi utama berhasil diperbarui.');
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

    // --- 3. BAB MATERI (Video YouTube, Teks Deskripsi, PDF, Jadwal) ---

    public function storeBab(Request $request, AcademyMateri $materi)
    {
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

        return redirect()->route('academy.admin.materi.show', $materi->id)
            ->with('success', 'Bab pelajaran berhasil ditambahkan.');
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

        return redirect()->route('academy.admin.materi.show', $bab->academy_materi_id)
            ->with('success', 'Bab pelajaran berhasil diperbarui.');
    }

    public function destroyBab(AcademyBab $bab)
    {
        $materiId = $bab->academy_materi_id;
        if ($bab->file_pdf && Storage::disk('public')->exists('academy_pdf/' . $bab->file_pdf)) {
            Storage::disk('public')->delete('academy_pdf/' . $bab->file_pdf);
        }
        $bab->delete();

        return redirect()->route('academy.admin.materi.show', $materiId)
            ->with('success', 'Bab pelajaran berhasil dihapus.');
    }

    // --- 4. QUIZ & UJIAN AKHIR (4 atau 5 Opsi + Import Excel) ---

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

        return redirect()->route('academy.admin.materi.show', $materi->id)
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
        $query = AcademyProgress::with(['materi.jenjang', 'user'])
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

        $sertifikatList = $query->latest('tanggal_lulus')->latest('updated_at')->paginate(15)->withQueryString();

        return view('academy.admin.sertifikat', compact('sertifikatList', 'materiList'));
    }

    public function cetakSertifikatAdmin(AcademyProgress $progress)
    {
        if (!$progress->lulus_ujian) {
            return redirect()->back()->with('error', 'Peserta ini belum lulus Ujian Akhir sehingga sertifikat belum tersedia.');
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
