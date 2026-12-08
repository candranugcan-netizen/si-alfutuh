<?php

namespace App\Http\Controllers;

use App\Models\AcademyBab;
use App\Models\AcademyJenjang;
use App\Models\AcademyMateri;
use App\Models\AcademyProgress;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AcademyPublicController extends Controller
{
    public function landing()
    {
        $jenjangList = AcademyJenjang::where('is_active', true)
            ->with(['materi' => function ($q) {
                $q->where('is_published', true)
                  ->withCount(['bab' => function ($b) {
                      $b->where('is_published', true);
                  }])
                  ->orderBy('urutan')
                  ->orderBy('id');
            }])
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $semuaMateri = $jenjangList->pluck('materi')->flatten();
        $materiWebsite = $semuaMateri->where('tipe_kelas', 'website')->values();
        $materiTeleconference = $semuaMateri->where('tipe_kelas', 'teleconference')->values();

        return view('academy.landing', compact('jenjangList', 'materiWebsite', 'materiTeleconference'));
    }

    /**
     * Ambil atau buat record progress belajar untuk user login atau pengunjung publik
     */
    protected function getOrCreateProgress(Request $request, AcademyMateri $materi): AcademyProgress
    {
        if (Auth::check()) {
            $progress = AcademyProgress::where('academy_materi_id', $materi->id)
                ->where('user_id', Auth::id())
                ->first();

            if (!$progress) {
                $progress = AcademyProgress::create([
                    'user_id' => Auth::id(),
                    'academy_materi_id' => $materi->id,
                    'nama_peserta' => Auth::user()->name,
                    'bab_selesai_ids' => [],
                    'skor_quiz' => [],
                ]);
            }

            return $progress;
        }

        $token = $request->session()->get('academy_guest_token');
        if (!$token) {
            $token = Str::random(32);
            $request->session()->put('academy_guest_token', $token);
        }

        $progress = AcademyProgress::where('academy_materi_id', $materi->id)
            ->where('session_token', $token)
            ->first();

        if (!$progress) {
            $progress = AcademyProgress::create([
                'session_token' => $token,
                'academy_materi_id' => $materi->id,
                'nama_peserta' => 'Peserta Academy',
                'bab_selesai_ids' => [],
                'skor_quiz' => [],
            ]);
        }

        return $progress;
    }

    public function belajar(Request $request, AcademyMateri $materi)
    {
        $materi->load(['jenjang', 'bab.soalQuiz', 'soalUjianAkhir']);

        if (!$materi->isTerbukaPublik()) {
            return view('academy.terjadwal', compact('materi'));
        }

        $babList = $materi->bab->filter(fn ($b) => $b->isTerbukaPublik())->values();
        $progress = $this->getOrCreateProgress($request, $materi);

        $mode = $request->query('mode', 'bab'); // 'bab' atau 'ujian'
        $activeBab = null;

        if ($mode !== 'ujian' && $babList->isNotEmpty()) {
            $babId = (int) $request->query('bab', $babList->first()->id);
            $activeBab = $babList->firstWhere('id', $babId) ?? $babList->first();
        }

        $babSelesaiIds = $progress->bab_selesai_ids ?? [];
        $allBabDone = $babList->isEmpty() || $babList->every(fn ($b) => in_array($b->id, $babSelesaiIds));
        $lastBab = $babList->last();
        $canAccessUjian = $allBabDone || ($lastBab && in_array($lastBab->id, $babSelesaiIds));

        return view('academy.belajar', compact(
            'materi',
            'babList',
            'activeBab',
            'mode',
            'progress',
            'babSelesaiIds',
            'canAccessUjian'
        ));
    }

    public function selesaiBab(Request $request, AcademyMateri $materi, AcademyBab $bab)
    {
        if (!$materi->isTerbukaPublik() || $bab->academy_materi_id !== $materi->id) {
            abort(403);
        }

        $progress = $this->getOrCreateProgress($request, $materi);
        $ids = $progress->bab_selesai_ids ?? [];
        if (!in_array($bab->id, $ids)) {
            $ids[] = $bab->id;
            $progress->update(['bab_selesai_ids' => array_values($ids)]);
        }

        // Cari bab berikutnya
        $babList = $materi->bab()->where('is_published', true)->orderBy('urutan')->orderBy('id')->get()
            ->filter(fn ($b) => $b->isTerbukaPublik())->values();
        $currentIndex = $babList->search(fn ($b) => $b->id === $bab->id);
        $nextBab = ($currentIndex !== false && isset($babList[$currentIndex + 1])) ? $babList[$currentIndex + 1] : null;

        if ($nextBab) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $nextBab->id])
                ->with('success', 'Bab "' . $bab->judul . '" ditandai selesai. Lanjut ke bab berikutnya.');
        }

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
            ->with('success', 'Seluruh bab selesai. Anda sekarang dapat mengerjakan Ujian Akhir.');
    }

    public function submitQuiz(Request $request, AcademyMateri $materi, AcademyBab $bab)
    {
        if (!$materi->isTerbukaPublik() || $bab->academy_materi_id !== $materi->id) {
            abort(403);
        }

        $soalList = $bab->soalQuiz()->get();
        if ($soalList->isEmpty()) {
            return back()->with('error', 'Belum ada soal quiz pada bab ini.');
        }

        $jawabanUser = $request->input('jawaban', []);
        $benar = 0;

        foreach ($soalList as $soal) {
            $pilihan = strtoupper(trim((string) ($jawabanUser[$soal->id] ?? '')));
            if ($pilihan === $soal->jawaban_benar) {
                $benar++;
            }
        }

        $skor = (int) round(($benar / $soalList->count()) * 100);

        $progress = $this->getOrCreateProgress($request, $materi);
        $skorQuiz = $progress->skor_quiz ?? [];
        $skorQuiz[$bab->id] = $skor;

        $ids = $progress->bab_selesai_ids ?? [];
        if (!in_array($bab->id, $ids)) {
            $ids[] = $bab->id;
        }

        $progress->update([
            'skor_quiz' => $skorQuiz,
            'bab_selesai_ids' => array_values($ids),
        ]);

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $bab->id])
            ->with('quiz_result', [
                'skor' => $skor,
                'benar' => $benar,
                'total' => $soalList->count(),
            ]);
    }

    public function submitUjianAkhir(Request $request, AcademyMateri $materi)
    {
        if (!$materi->isTerbukaPublik()) {
            abort(403);
        }

        $request->validate([
            'nama_peserta' => 'required|string|max:150',
        ]);

        $soalList = $materi->soalUjianAkhir()->get();
        $progress = $this->getOrCreateProgress($request, $materi);

        $skor = 100;
        $benar = 0;
        $total = $soalList->count();

        if ($total > 0) {
            $jawabanUser = $request->input('jawaban', []);
            foreach ($soalList as $soal) {
                $pilihan = strtoupper(trim((string) ($jawabanUser[$soal->id] ?? '')));
                if ($pilihan === $soal->jawaban_benar) {
                    $benar++;
                }
            }
            $skor = (int) round(($benar / $total) * 100);
        }

        $lulus = $skor >= $materi->passing_grade;
        $nomorSertifikat = $progress->nomor_sertifikat;
        $tanggalLulus = $progress->tanggal_lulus;

        if ($lulus && empty($nomorSertifikat)) {
            $nomorSertifikat = 'AFOA-' . date('Y') . '-' . str_pad((string) $progress->id, 4, '0', STR_PAD_LEFT) . '-' . strtoupper(Str::random(3));
            $tanggalLulus = now();
        }

        $progress->update([
            'nama_peserta' => trim($request->input('nama_peserta')),
            'skor_ujian_akhir' => $skor,
            'lulus_ujian' => $lulus || $progress->lulus_ujian,
            'nomor_sertifikat' => $nomorSertifikat,
            'tanggal_lulus' => $tanggalLulus,
        ]);

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
            ->with('ujian_result', [
                'skor' => $skor,
                'benar' => $benar,
                'total' => $total,
                'lulus' => $lulus,
                'passing_grade' => $materi->passing_grade,
            ]);
    }

    public function cetakSertifikat(Request $request, AcademyMateri $materi)
    {
        $progress = $this->getOrCreateProgress($request, $materi);

        if (!$progress->lulus_ujian) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
                ->with('error', 'Selesaikan dan lulus Ujian Akhir terlebih dahulu untuk mengunduh sertifikat.');
        }

        $materi->load('jenjang');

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
}
