<?php

namespace App\Http\Controllers;

use App\Models\AcademyBab;
use App\Models\AcademyJenjang;
use App\Models\AcademyMateri;
use App\Models\AcademyPendaftaran;
use App\Models\AcademyPeserta;
use App\Models\AcademyProgress;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AcademyPublicController extends Controller
{
    protected function currentPeserta(): ?AcademyPeserta
    {
        if (!Schema::hasTable('academy_peserta')) {
            return null;
        }
        $id = session('academy_peserta_id');
        if (!$id) {
            return null;
        }
        return AcademyPeserta::find($id);
    }

    protected function isAdminPreview(): bool
    {
        return Auth::check() && Auth::user()->hasAnyRole(['Super Admin', 'Admin', 'Kepala Sekolah', 'Guru']);
    }

    protected function getPendaftaran(?AcademyPeserta $peserta, AcademyMateri $materi): ?AcademyPendaftaran
    {
        if (!$peserta || !Schema::hasTable('academy_pendaftaran')) {
            return null;
        }
        return AcademyPendaftaran::where('academy_peserta_id', $peserta->id)
            ->where('academy_materi_id', $materi->id)
            ->first();
    }

    public function landing()
    {
        $jenjangList = AcademyJenjang::where('is_active', true)
            ->with(['materi' => function ($q) {
                $q->where('is_published', true)
                  ->withCount([
                      'bab' => function ($b) {
                          $b->where('is_published', true);
                      },
                      'soalUjianAkhir',
                  ])
                  ->orderBy('urutan')
                  ->orderBy('id');
            }])
            ->orderBy('urutan')
            ->orderBy('id')
            ->get();

        $semuaMateri = $jenjangList->pluck('materi')->flatten();
        $materiWebsite = $semuaMateri->where('tipe_kelas', 'website')->values();
        $materiTeleconference = $semuaMateri->where('tipe_kelas', 'teleconference')->values();
        $materiQuiz = $semuaMateri->where('tipe_kelas', 'quiz')->values();

        $peserta = $this->currentPeserta();
        $pendaftaranMap = collect();
        if ($peserta && Schema::hasTable('academy_pendaftaran')) {
            $pendaftaranMap = AcademyPendaftaran::where('academy_peserta_id', $peserta->id)
                ->get()
                ->keyBy('academy_materi_id');
        }

        return view('academy.landing', compact(
            'jenjangList',
            'materiWebsite',
            'materiTeleconference',
            'materiQuiz',
            'peserta',
            'pendaftaranMap'
        ));
    }

    // --- AUTENTIKASI PESERTA KHUSUS AL FUTUH ACADEMY ---

    public function showRegister(Request $request)
    {
        if ($this->currentPeserta()) {
            return redirect()->route('academy.kelas-saya');
        }
        $intendedMateri = $request->query('materi');
        return view('academy.auth.register', compact('intendedMateri'));
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:academy_peserta,email',
            'no_wa' => 'required|string|max:30',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.unique' => 'Email ini sudah terdaftar sebagai peserta Academy. Silakan masuk.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $peserta = AcademyPeserta::create([
            'nama_lengkap' => trim($data['nama_lengkap']),
            'email' => strtolower(trim($data['email'])),
            'no_wa' => trim($data['no_wa']),
            'password' => $data['password'],
        ]);

        $request->session()->put('academy_peserta_id', $peserta->id);
        $request->session()->regenerate();

        $materiId = $request->input('intended_materi');
        if ($materiId && AcademyMateri::where('id', $materiId)->exists()) {
            return redirect()->route('academy.belajar', $materiId)
                ->with('success', 'Pendaftaran berhasil! Selamat datang di Al Futuh Online Academy.');
        }

        return redirect()->route('academy.kelas-saya')
            ->with('success', 'Pendaftaran akun Academy berhasil! Silakan pilih materi yang ingin Anda ikuti.');
    }

    public function showLogin(Request $request)
    {
        if ($this->currentPeserta()) {
            return redirect()->route('academy.kelas-saya');
        }
        $intendedMateri = $request->query('materi');
        return view('academy.auth.login', compact('intendedMateri'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $peserta = AcademyPeserta::where('email', strtolower(trim($credentials['email'])))->first();

        if (!$peserta || !Hash::check($credentials['password'], $peserta->password)) {
            return back()->withErrors([
                'email' => 'Email atau kata sandi peserta Academy tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->put('academy_peserta_id', $peserta->id);
        $request->session()->regenerate();

        $materiId = $request->input('intended_materi');
        if ($materiId && AcademyMateri::where('id', $materiId)->exists()) {
            return redirect()->route('academy.belajar', $materiId);
        }

        return redirect()->route('academy.kelas-saya')
            ->with('success', 'Berhasil masuk sebagai ' . $peserta->nama_lengkap . '.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('academy_peserta_id');
        return redirect()->route('academy.home')->with('success', 'Anda telah keluar dari akun peserta Academy.');
    }

    public function kelasSaya()
    {
        $peserta = $this->currentPeserta();
        if (!$peserta) {
            return redirect()->route('academy.login')
                ->with('error', 'Silakan masuk atau daftar akun Academy untuk melihat kelas Anda.');
        }

        $pendaftaranList = AcademyPendaftaran::with([
                'materi.jenjang',
                'materi.bab',
                'materi' => function ($q) {
                    $q->withCount('soalUjianAkhir');
                },
            ])
            ->where('academy_peserta_id', $peserta->id)
            ->latest('updated_at')
            ->get();

        $progressMap = AcademyProgress::where('academy_peserta_id', $peserta->id)
            ->get()
            ->keyBy('academy_materi_id');

        return view('academy.kelas_saya', compact('peserta', 'pendaftaranList', 'progressMap'));
    }

    public function sertifikatSaya()
    {
        $peserta = $this->currentPeserta();
        if (!$peserta) {
            return redirect()->route('academy.login')
                ->with('error', 'Silakan masuk atau daftar akun Academy untuk melihat daftar sertifikat Anda.');
        }

        $sertifikatList = AcademyProgress::with([
                'materi.jenjang',
                'materi' => function ($q) {
                    $q->withCount('soalUjianAkhir');
                },
            ])
            ->where('academy_peserta_id', $peserta->id)
            ->whereHas('materi', function ($q) {
                $q->where('tipe_kelas', 'website')
                  ->whereHas('soalUjianAkhir');
            })
            ->where(function ($q) {
                $q->where('lulus_ujian', true)
                  ->orWhereIn('sertifikat_status', ['menunggu', 'disetujui', 'ditolak']);
            })
            ->latest('sertifikat_disetujui_at')
            ->latest('sertifikat_diajukan_at')
            ->latest('updated_at')
            ->get();

        return view('academy.sertifikat_saya', compact('peserta', 'sertifikatList'));
    }

    // --- PENDAFTARAN MATERI & PEMBAYARAN MANUAL ---

    public function daftarMateri(Request $request, AcademyMateri $materi)
    {
        if (!$materi->isTerbukaPublik()) {
            return view('academy.terjadwal', compact('materi'));
        }

        $peserta = $this->currentPeserta();
        if (!$peserta) {
            return redirect()->route('academy.register', ['materi' => $materi->id])
                ->with('error', 'Silakan daftar akun Al Futuh Academy terlebih dahulu untuk mengakses materi.');
        }

        $existing = $this->getPendaftaran($peserta, $materi);

        // 1. Materi GRATIS -> langsung aktif
        if (!$materi->is_berbayar || (int) $materi->harga <= 0) {
            if (!$existing) {
                AcademyPendaftaran::create([
                    'academy_peserta_id' => $peserta->id,
                    'academy_materi_id' => $materi->id,
                    'metode_pembayaran' => 'gratis',
                    'nominal' => 0,
                    'status' => 'aktif',
                    'dikonfirmasi_at' => now(),
                ]);
            } elseif ($existing->status !== 'aktif') {
                $existing->update([
                    'status' => 'aktif',
                    'dikonfirmasi_at' => now(),
                ]);
            }

            return redirect()->route('academy.belajar', $materi->id)
                ->with('success', 'Anda berhasil terdaftar di materi "' . $materi->judul . '". Selamat belajar!');
        }

        // 2. Materi BERBAYAR -> wajib Transfer Manual + bukti transfer
        $metode = $request->input('metode_pembayaran', 'transfer_manual');
        if ($metode === 'qris') {
            return back()->with('error', 'Metode pembayaran QRIS belum tersedia. Silakan gunakan Transfer Manual.');
        }

        $data = $request->validate([
            'nama_pengirim' => 'required|string|max:150',
            'bank_pengirim' => 'required|string|max:100',
            'bukti_transfer' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:4096',
            'catatan_peserta' => 'nullable|string|max:500',
        ], [
            'nama_pengirim.required' => 'Nama pengirim rekening wajib diisi.',
            'bank_pengirim.required' => 'Nama bank pengirim wajib diisi.',
            'bukti_transfer.required' => 'Bukti transfer wajib diunggah.',
            'bukti_transfer.mimes' => 'Format bukti transfer harus JPG, PNG, WEBP, atau PDF.',
            'bukti_transfer.max' => 'Ukuran bukti transfer maksimal 4 MB.',
        ]);

        $file = $request->file('bukti_transfer');
        $filename = 'bukti_' . $materi->id . '_' . $peserta->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->storeAs('academy_bukti', $filename, 'public');

        if ($existing) {
            $existing->update([
                'metode_pembayaran' => 'transfer_manual',
                'nominal' => (int) $materi->harga,
                'nama_pengirim' => trim($data['nama_pengirim']),
                'bank_pengirim' => trim($data['bank_pengirim']),
                'bukti_transfer' => $filename,
                'catatan_peserta' => $data['catatan_peserta'] ?? null,
                'status' => 'pending',
                'catatan_admin' => null,
            ]);
        } else {
            AcademyPendaftaran::create([
                'academy_peserta_id' => $peserta->id,
                'academy_materi_id' => $materi->id,
                'metode_pembayaran' => 'transfer_manual',
                'nominal' => (int) $materi->harga,
                'nama_pengirim' => trim($data['nama_pengirim']),
                'bank_pengirim' => trim($data['bank_pengirim']),
                'bukti_transfer' => $filename,
                'catatan_peserta' => $data['catatan_peserta'] ?? null,
                'status' => 'pending',
            ]);
        }

        return redirect()->route('academy.belajar', $materi->id)
            ->with('success', 'Bukti transfer berhasil dikirim. Admin akan segera memverifikasi pembayaran Anda.');
    }

    // --- TOKEN KHUSUS UNTUK MATERI HANYA QUIZ ---

    public function masukDenganToken(Request $request)
    {
        $request->validate([
            'token_akses' => 'required|string|max:32',
        ]);

        $token = strtoupper(trim($request->input('token_akses')));
        $materi = AcademyMateri::where('is_published', true)
            ->where('token_akses', $token)
            ->first();

        if (!$materi) {
            return back()->with('error', 'Token quiz tidak ditemukan atau materi belum dipublikasikan.');
        }

        $request->session()->put('academy_quiz_unlocked_' . $materi->id, true);

        return redirect()->route('academy.belajar', $materi->id)
            ->with('success', 'Token valid! Silakan lanjutkan ke quiz.');
    }

    public function verifikasiToken(Request $request, AcademyMateri $materi)
    {
        $request->validate([
            'token_akses' => 'required|string|max:32',
        ]);

        $inputToken = strtoupper(trim($request->input('token_akses')));
        $validToken = strtoupper(trim((string) $materi->token_akses));

        if (!$validToken || !hash_equals($validToken, $inputToken)) {
            return back()->with('error', 'Token akses quiz salah. Pastikan penulisan token sesuai dengan yang diberikan admin.');
        }

        $request->session()->put('academy_quiz_unlocked_' . $materi->id, true);

        return redirect()->route('academy.belajar', $materi->id)
            ->with('success', 'Token benar! Anda sekarang dapat mengerjakan quiz.');
    }

    // --- PROGRESS BELAJAR ---

    protected function getOrCreateProgress(Request $request, AcademyMateri $materi): AcademyProgress
    {
        $peserta = $this->currentPeserta();
        if ($peserta) {
            $progress = AcademyProgress::where('academy_materi_id', $materi->id)
                ->where('academy_peserta_id', $peserta->id)
                ->first();

            if (!$progress) {
                $progress = AcademyProgress::create([
                    'academy_peserta_id' => $peserta->id,
                    'academy_materi_id' => $materi->id,
                    'nama_peserta' => $peserta->nama_lengkap,
                    'bab_selesai_ids' => [],
                    'skor_quiz' => [],
                ]);
            }

            return $progress;
        }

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

    protected function isQuizPassed(AcademyBab $bab, AcademyProgress $progress, int $passingGrade): bool
    {
        $hasQuiz = $bab->relationLoaded('soalQuiz') ? $bab->soalQuiz->isNotEmpty() : $bab->soalQuiz()->exists();
        if (!$hasQuiz) {
            return true;
        }
        $skorQuiz = $progress->skor_quiz ?? [];
        return isset($skorQuiz[$bab->id]) && (int) $skorQuiz[$bab->id] >= $passingGrade;
    }

    protected function isBabCompleted(AcademyBab $bab, AcademyProgress $progress, int $passingGrade): bool
    {
        $selesaiIds = $progress->bab_selesai_ids ?? [];
        if (!in_array($bab->id, $selesaiIds)) {
            return false;
        }
        return $this->isQuizPassed($bab, $progress, $passingGrade);
    }

    protected function buildBabAccessMap($babList, AcademyProgress $progress, int $passingGrade, bool $isAdminPreview): array
    {
        $map = [];
        $allPrevDone = true;
        foreach ($babList as $b) {
            $map[$b->id] = $isAdminPreview ? true : $allPrevDone;
            if (!$this->isBabCompleted($b, $progress, $passingGrade)) {
                $allPrevDone = false;
            }
        }
        return $map;
    }

    protected function getQuizState(AcademyBab $bab, AcademyProgress $progress, int $passingGrade): array
    {
        $skorQuiz = $progress->skor_quiz ?? [];
        $attemptsMap = $progress->quiz_attempts ?? [];
        $bestScore = array_key_exists($bab->id, $skorQuiz) ? (int) $skorQuiz[$bab->id] : null;
        $attemptInfo = $attemptsMap[$bab->id] ?? ['total' => 0, 'perbaikan' => 0];
        $totalAttempts = (int) ($attemptInfo['total'] ?? 0);
        $perbaikanUsed = (int) ($attemptInfo['perbaikan'] ?? 0);
        $maxPerbaikan = 3;

        $isPerfect = ($bestScore !== null && $bestScore >= 100);
        $isPassed = ($bestScore !== null && $bestScore >= $passingGrade);
        $isRemidi = ($bestScore !== null && $bestScore < $passingGrade);

        if ($isPerfect) {
            $canAttempt = false;
            $sisaPerbaikan = 0;
            $reason = 'Nilai sudah sempurna (100). Quiz tidak dapat dikerjakan lagi.';
        } elseif ($isPassed) {
            $sisaPerbaikan = max(0, $maxPerbaikan - $perbaikanUsed);
            $canAttempt = $sisaPerbaikan > 0;
            $reason = $canAttempt
                ? "Mode perbaikan nilai: sisa {$sisaPerbaikan} dari {$maxPerbaikan} kesempatan."
                : 'Batas maksimal 3 kali perbaikan nilai telah tercapai.';
        } else {
            $canAttempt = true;
            $sisaPerbaikan = $maxPerbaikan;
            $reason = $isRemidi
                ? 'Mode remidi: kesempatan mencoba tidak terbatas hingga mencapai nilai minimal ' . $passingGrade . '.'
                : 'Kerjakan quiz hingga mencapai nilai minimal ' . $passingGrade . '.';
        }

        return [
            'best_score' => $bestScore,
            'total_attempts' => $totalAttempts,
            'perbaikan_used' => $perbaikanUsed,
            'max_perbaikan' => $maxPerbaikan,
            'sisa_perbaikan' => $sisaPerbaikan,
            'is_perfect' => $isPerfect,
            'is_passed' => $isPassed,
            'is_remidi' => $isRemidi,
            'can_attempt' => $canAttempt,
            'reason' => $reason,
        ];
    }

    public function belajar(Request $request, AcademyMateri $materi)
    {
        $materi->load(['jenjang', 'bab.soalQuiz', 'soalUjianAkhir']);

        if (!$materi->isTerbukaPublik()) {
            return view('academy.terjadwal', compact('materi'));
        }

        $peserta = $this->currentPeserta();
        $isAdminPreview = $this->isAdminPreview();
        $pendaftaran = $this->getPendaftaran($peserta, $materi);

        // 1. Cek pendaftaran / pembayaran (kecuali Admin Preview)
        if (!$isAdminPreview) {
            if (!$peserta || !$pendaftaran || !$pendaftaran->isAktif()) {
                return view('academy.akses_materi', compact('materi', 'peserta', 'pendaftaran'));
            }
        }

        // 2. Cek token khusus untuk materi "Hanya Quiz"
        if ($materi->isQuizOnly() && !$isAdminPreview) {
            $unlocked = $request->session()->get('academy_quiz_unlocked_' . $materi->id) === true;
            if (!$unlocked && !empty($materi->token_akses)) {
                return view('academy.quiz_token', compact('materi', 'peserta'));
            }
        }

        // 3. Bedakan tampilan belajar berdasarkan tipe kelas:
        //    - website: Bab -> Quiz Bab (terpisah) -> Ujian Akhir -> Pengajuan Sertifikat
        //    - teleconference: Link rapat saja (+ quiz evaluasi opsional jika admin menambahkan soal)
        //    - quiz: Hanya quiz saja (setelah token benar)
        $progress = $this->getOrCreateProgress($request, $materi);
        $passingGrade = (int) ($materi->passing_grade ?: 70);
        $isQuizOnly = $materi->tipe_kelas === 'quiz';
        $isTeleconference = $materi->tipe_kelas === 'teleconference';
        $hasUjianAkhir = $materi->soalUjianAkhir->isNotEmpty();
        $hasSertifikat = $materi->tipe_kelas === 'website' && $hasUjianAkhir;
        $babAccessMap = [];
        $quizState = null;

        if ($isQuizOnly || $isTeleconference) {
            $babList = collect();
            $mode = 'ujian';
            $activeBab = null;
            $babSelesaiIds = [];
            $canAccessUjian = $hasUjianAkhir;
        } else {
            $babList = $materi->bab->filter(fn ($b) => $b->isTerbukaPublik())->values();
            $babAccessMap = $this->buildBabAccessMap($babList, $progress, $passingGrade, $isAdminPreview);
            $babSelesaiIds = $progress->bab_selesai_ids ?? [];

            $allBabCompleted = $babList->isEmpty() || $babList->every(fn ($b) => $this->isBabCompleted($b, $progress, $passingGrade));
            $canAccessUjian = $hasUjianAkhir && ($isAdminPreview || $allBabCompleted);

            $mode = $request->query('mode', 'bab');
            if (!in_array($mode, ['bab', 'quiz', 'ujian'], true)) {
                $mode = 'bab';
            }
            $activeBab = null;

            if (in_array($mode, ['bab', 'quiz'], true) && $babList->isNotEmpty()) {
                $babId = (int) $request->query('bab', $babList->first()->id);
                $requestedBab = $babList->firstWhere('id', $babId) ?? $babList->first();

                // Blokir lompat ke bab yang belum terbuka
                if (!($babAccessMap[$requestedBab->id] ?? false)) {
                    $fallbackBab = $babList->first(fn ($b) => !$this->isBabCompleted($b, $progress, $passingGrade)) ?? $babList->first();
                    return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $fallbackBab->id])
                        ->with('error', 'Selesaikan materi dan lulus quiz bab sebelumnya terlebih dahulu untuk membuka bab ini.');
                }

                $activeBab = $requestedBab;
                if ($activeBab && $activeBab->soalQuiz->isNotEmpty()) {
                    $quizState = $this->getQuizState($activeBab, $progress, $passingGrade);
                }
            }

            if ($mode === 'ujian' && !$canAccessUjian) {
                $fallbackBab = $babList->first(fn ($b) => !$this->isBabCompleted($b, $progress, $passingGrade)) ?? $babList->first();
                if ($fallbackBab) {
                    return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $fallbackBab->id])
                        ->with('error', $hasUjianAkhir
                            ? 'Selesaikan seluruh bab dan lulus semua quiz terlebih dahulu sebelum membuka Ujian Akhir.'
                            : 'Ujian Akhir belum tersedia untuk materi ini.');
                }
                $mode = 'bab';
            }
        }

        return view('academy.belajar', compact(
            'materi',
            'babList',
            'activeBab',
            'mode',
            'progress',
            'babSelesaiIds',
            'babAccessMap',
            'quizState',
            'passingGrade',
            'canAccessUjian',
            'hasUjianAkhir',
            'hasSertifikat',
            'isQuizOnly',
            'isTeleconference',
            'peserta',
            'isAdminPreview'
        ));
    }

    public function selesaiBab(Request $request, AcademyMateri $materi, AcademyBab $bab)
    {
        if (!$materi->isTerbukaPublik() || $bab->academy_materi_id !== $materi->id) {
            abort(403);
        }

        $progress = $this->getOrCreateProgress($request, $materi);
        $passingGrade = (int) ($materi->passing_grade ?: 70);

        // Wajib lulus quiz bab jika bab tersebut memiliki quiz
        if (!$this->isAdminPreview() && !$this->isQuizPassed($bab, $progress, $passingGrade)) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $bab->id, 'mode' => 'quiz'])
                ->with('error', 'Anda harus mengerjakan dan lulus Quiz Bab ' . $bab->urutan . ' (nilai minimal ' . $passingGrade . ') sebelum lanjut ke bab berikutnya.');
        }

        $ids = $progress->bab_selesai_ids ?? [];
        if (!in_array($bab->id, $ids)) {
            $ids[] = $bab->id;
            $progress->update(['bab_selesai_ids' => array_values($ids)]);
        }

        $babList = $materi->bab()->where('is_published', true)->orderBy('urutan')->orderBy('id')->get()
            ->filter(fn ($b) => $b->isTerbukaPublik())->values();
        $currentIndex = $babList->search(fn ($b) => $b->id === $bab->id);
        $nextBab = ($currentIndex !== false && isset($babList[$currentIndex + 1])) ? $babList[$currentIndex + 1] : null;

        if ($nextBab) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $nextBab->id])
                ->with('success', 'Bab "' . $bab->judul . '" selesai. Silakan lanjut ke bab berikutnya.');
        }

        if ($materi->tipe_kelas === 'website' && $materi->soalUjianAkhir()->exists()) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
                ->with('success', 'Seluruh bab selesai. Anda sekarang dapat mengerjakan Ujian Akhir.');
        }

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $bab->id])
            ->with('success', 'Alhamdulillah, seluruh bab materi telah selesai dipelajari.');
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

        $progress = $this->getOrCreateProgress($request, $materi);
        $passingGrade = (int) ($materi->passing_grade ?: 70);
        $state = $this->getQuizState($bab, $progress, $passingGrade);

        // Enforce aturan batas pengerjaan quiz
        if (!$state['can_attempt']) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $bab->id, 'mode' => 'quiz'])
                ->with('error', $state['reason']);
        }

        $jawabanUser = $request->input('jawaban', []);
        $benar = 0;

        foreach ($soalList as $soal) {
            $pilihan = strtoupper(trim((string) ($jawabanUser[$soal->id] ?? '')));
            if ($pilihan === $soal->jawaban_benar) {
                $benar++;
            }
        }

        $skorBaru = (int) round(($benar / $soalList->count()) * 100);
        $skorTerbaik = $state['best_score'] !== null ? max($state['best_score'], $skorBaru) : $skorBaru;
        $lulusSekarang = $skorBaru >= $passingGrade;

        $skorQuiz = $progress->skor_quiz ?? [];
        $skorQuiz[$bab->id] = $skorTerbaik;

        $attemptsMap = $progress->quiz_attempts ?? [];
        $prevAttempt = $attemptsMap[$bab->id] ?? ['total' => 0, 'perbaikan' => 0];
        $newTotal = ((int) ($prevAttempt['total'] ?? 0)) + 1;
        $newPerbaikan = (int) ($prevAttempt['perbaikan'] ?? 0);

        // Hitung kuota perbaikan HANYA jika sebelumnya sudah lulus (passing_grade <= skor < 100)
        if ($state['is_passed'] && !$state['is_perfect']) {
            $newPerbaikan++;
        }

        $attemptsMap[$bab->id] = [
            'total' => $newTotal,
            'perbaikan' => $newPerbaikan,
        ];

        $ids = $progress->bab_selesai_ids ?? [];
        if ($skorTerbaik >= $passingGrade && !in_array($bab->id, $ids)) {
            $ids[] = $bab->id;
        }

        $progress->update([
            'skor_quiz' => $skorQuiz,
            'quiz_attempts' => $attemptsMap,
            'bab_selesai_ids' => array_values($ids),
        ]);

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'bab' => $bab->id, 'mode' => 'quiz'])
            ->with('quiz_result', [
                'skor' => $skorBaru,
                'skor_terbaik' => $skorTerbaik,
                'benar' => $benar,
                'total' => $soalList->count(),
                'lulus' => $lulusSekarang || ($skorTerbaik >= $passingGrade),
                'passing_grade' => $passingGrade,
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

        // Ujian akhir / quiz hanya bisa dikerjakan 1x saat lulus; remidi tidak terbatas bila belum lulus
        if ($progress->lulus_ujian) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
                ->with('error', 'Anda sudah lulus dengan skor ' . ($progress->skor_ujian_akhir ?? '-') . '. Ujian/quiz ini sudah terkunci dan tidak dapat dikerjakan ulang.');
        }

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
        $tanggalLulus = $progress->tanggal_lulus;

        if ($lulus && empty($tanggalLulus)) {
            $tanggalLulus = now();
        }

        // Sertifikat TIDAK langsung diterbitkan — menunggu user menyimpan nama & persetujuan admin
        $progress->update([
            'nama_peserta' => trim($request->input('nama_peserta')),
            'skor_ujian_akhir' => $skor,
            'lulus_ujian' => $lulus || $progress->lulus_ujian,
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

    public function ajukanSertifikat(Request $request, AcademyMateri $materi)
    {
        if (!$materi->hasSertifikat()) {
            return redirect()->back()->with('error', 'Sertifikat hanya tersedia untuk kelas website yang memiliki Ujian Akhir.');
        }

        $request->validate([
            'nama_peserta' => 'required|string|max:150',
        ], [
            'nama_peserta.required' => 'Nama lengkap untuk sertifikat wajib diisi.',
        ]);

        $progress = $this->getOrCreateProgress($request, $materi);

        if (!$progress->lulus_ujian) {
            return redirect()->back()->with('error', 'Selesaikan dan lulus Ujian Akhir terlebih dahulu sebelum mengajukan sertifikat.');
        }

        $progress->update([
            'nama_peserta' => trim($request->input('nama_peserta')),
            'tanggal_lulus' => $progress->tanggal_lulus ?: now(),
            'sertifikat_status' => 'menunggu',
            'sertifikat_diajukan_at' => now(),
            'catatan_sertifikat' => null,
        ]);

        return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
            ->with('success', 'Data nama tersimpan. Pengajuan sertifikat Anda sedang menunggu persetujuan admin.');
    }

    public function cetakSertifikat(Request $request, AcademyMateri $materi)
    {
        if (!$materi->hasSertifikat()) {
            return redirect()->route('academy.belajar', $materi->id)
                ->with('error', 'Sertifikat hanya tersedia untuk kelas website yang memiliki Ujian Akhir.');
        }

        $progress = $this->getOrCreateProgress($request, $materi);

        if (!$progress->lulus_ujian) {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
                ->with('error', 'Selesaikan dan lulus terlebih dahulu untuk mengajukan sertifikat.');
        }

        if ($progress->sertifikat_status !== 'disetujui') {
            return redirect()->route('academy.belajar', ['materi' => $materi->id, 'mode' => 'ujian'])
                ->with('error', 'Sertifikat Anda belum disetujui admin. Silakan simpan data nama Anda dan tunggu persetujuan admin.');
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
