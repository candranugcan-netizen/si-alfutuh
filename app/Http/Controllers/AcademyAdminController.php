<?php

namespace App\Http\Controllers;

use App\Exports\AcademySoalTemplateExport;
use App\Imports\AcademySoalImport;
use App\Models\AcademyBab;
use App\Models\AcademyJenjang;
use App\Models\AcademyMateri;
use App\Models\AcademyProgress;
use App\Models\AcademySoal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class AcademyAdminController extends Controller
{
    public function dashboard()
    {
        $jenjangList = AcademyJenjang::withCount('materi')->orderBy('urutan')->orderBy('id')->get();
        $materiList = AcademyMateri::with('jenjang')
            ->withCount(['bab', 'soal', 'progress as lulus_count' => function ($q) {
                $q->where('lulus_ujian', true);
            }])
            ->orderBy('academy_jenjang_id')
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $stats = [
            'jenjang' => $jenjangList->count(),
            'materi' => $materiList->count(),
            'bab' => AcademyBab::count(),
            'soal' => AcademySoal::count(),
            'lulus' => AcademyProgress::where('lulus_ujian', true)->count(),
        ];

        $progressTerbaru = AcademyProgress::with('materi')
            ->latest('updated_at')
            ->take(10)
            ->get();

        return view('academy.admin.dashboard', compact('jenjangList', 'materiList', 'stats', 'progressTerbaru'));
    }

    // --- 1. JENJANG KELAS ---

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

        return redirect()->route('academy.admin.dashboard')->with('success', 'Jenjang kelas berhasil ditambahkan.');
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

        return redirect()->route('academy.admin.dashboard')->with('success', 'Jenjang kelas berhasil diperbarui.');
    }

    public function destroyJenjang(AcademyJenjang $jenjang)
    {
        $jenjang->delete();

        return redirect()->route('academy.admin.dashboard')->with('success', 'Jenjang kelas berhasil dihapus.');
    }

    // --- 2. MATERI UTAMA ---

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

        return redirect()->route('academy.admin.materi.show', $materi->id)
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

        return redirect()->route('academy.admin.dashboard')->with('success', 'Materi utama berhasil dihapus.');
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

        return redirect()->route('academy.admin.materi.show', $materi->id)
            ->with('success', 'Soal ' . ($data['jenis'] === 'quiz' ? 'Quiz' : 'Ujian Akhir') . ' berhasil ditambahkan.');
    }

    public function destroySoal(AcademySoal $soal)
    {
        $materiId = $soal->academy_materi_id;
        $soal->delete();

        return redirect()->route('academy.admin.materi.show', $materiId)
            ->with('success', 'Soal berhasil dihapus.');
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
}
