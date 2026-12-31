<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\TaudKelas;
use App\Models\TaudPpdbPendaftaran;
use App\Models\TaudSiswa;
use App\Models\TaudTahunAkademik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class PpdbController extends Controller
{
    /**
     * Simpan pendaftaran online dari halaman landing TAUD
     */
    public function store(Request $request)
    {
        if (!Schema::hasTable('taud_ppdb_pendaftaran')) {
            return redirect(route('taud.home') . '#ppdb')
                ->withErrors(['ppdb' => 'Sistem PPDB TAUD sedang disiapkan. Silakan hubungi admin.']);
        }

        $activeTA = TaudTahunAkademik::getActive();
        if ($activeTA && !$activeTA->buka_penerimaan) {
            return redirect(route('taud.home') . '#ppdb')
                ->with('error', "Pendaftaran PPDB TAUD untuk Tahun Akademik {$activeTA->tahun_ajaran} ({$activeTA->semester}) saat ini sedang ditutup.");
        }

        $request->validate([
            'nama_lengkap' => 'required|string|max:150',
            'nama_panggilan' => 'nullable|string|max:100',
            'nik_atau_akta' => 'required|string|max:50|unique:taud_ppdb_pendaftaran,nik_atau_akta',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required|string|max:100',
            'tanggal_lahir' => 'required|date',
            'nama_ayah' => 'required|string|max:150',
            'nama_ibu' => 'required|string|max:150',
            'email_ortu' => 'required|email|max:150',
            'no_hp_ortu' => 'required|string|max:30',
            'alamat_lengkap' => 'required|string',
            'file_kk' => 'required|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_akta' => 'required|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_foto' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        $prosesFile = function ($file, $prefix) {
            $ekstensi = strtolower($file->getClientOriginalExtension());
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $ekstensiFinal = in_array($ekstensi, ['jpg', 'jpeg', 'png']) ? 'jpg' : $ekstensi;
            $namaFile = 'taud_' . time() . '_' . $prefix . '_' . Str::slug($namaAsli) . '.' . $ekstensiFinal;

            $pathTujuan = Storage::disk('public')->path('uploads/taud_ppdb');
            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }

            if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
                $manager = new ImageManager(new Driver());
                $img = $manager->read($file->getRealPath());
                $img->scaleDown(width: 1200);
                $img->toJpeg(65)->save($pathTujuan . '/' . $namaFile);
            } else {
                $file->move($pathTujuan, $namaFile);
            }

            return $namaFile;
        };

        $fileKK = $prosesFile($request->file('file_kk'), 'kk');
        $fileAkta = $prosesFile($request->file('file_akta'), 'akta');
        $fileFoto = $prosesFile($request->file('file_foto'), 'foto');

        $lastId = TaudPpdbPendaftaran::max('id') ?? 0;
        $noPendaftaran = 'PPDB-TAUD-' . date('Y') . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

        TaudPpdbPendaftaran::create(array_merge($request->except(['_token', 'file_kk', 'file_akta', 'file_foto']), [
            'taud_tahun_akademik_id' => $activeTA?->id,
            'no_pendaftaran' => $noPendaftaran,
            'file_kk' => $fileKK,
            'file_akta' => $fileAkta,
            'file_foto' => $fileFoto,
            'status' => 'Pending',
        ]));

        return redirect(route('taud.home') . '#ppdb')
            ->with('success', 'Pendaftaran PPDB TAUD Berhasil! Nomor Pendaftaran Anda: ' . $noPendaftaran)
            ->with('ppdb_receipt', [
                'jenjang' => 'TAUD Al Futuh',
                'no_pendaftaran' => $noPendaftaran,
                'nama_lengkap' => $request->nama_lengkap,
                'nama_ortu' => $request->nama_ayah ?: ($request->nama_ibu ?: 'Orang Tua / Wali'),
                'no_hp' => $request->no_hp_ortu,
                'status' => 'Pending (Menunggu Verifikasi Admin)',
                'tanggal' => now()->translatedFormat('d F Y, H:i') . ' WIB',
            ]);
    }

    public function cetakBukti($noPendaftaran)
    {
        $pendaftaran = TaudPpdbPendaftaran::where('no_pendaftaran', $noPendaftaran)->firstOrFail();

        $logoPath = public_path('img/logo_taud.png');
        if (!File::exists($logoPath)) {
            $logoPath = public_path('img/logo.png');
        }
        $logoBase64 = File::exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(File::get($logoPath))
            : null;

        $pdf = Pdf::loadView('ppdb.bukti_pdf', [
            'pendaftaran' => $pendaftaran,
            'jenjangNama' => 'TAUD Al Futuh',
            'sebutanPeserta' => 'Santri',
            'accentColor' => '#c2410c',
            'softBg' => '#fff7ed',
            'softBorder' => '#fed7aa',
            'logoBase64' => $logoBase64,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Bukti_PPDB_TAUD_' . $pendaftaran->no_pendaftaran . '.pdf');
    }

    /**
     * Halaman daftar pendaftar PPDB TAUD untuk Admin
     */
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_ppdb_pendaftaran') && Schema::hasTable('taud_tahun_akademik');
        $tahunAkademikList = Schema::hasTable('taud_tahun_akademik')
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')->get()
            : collect();
        $activeTA = TaudTahunAkademik::getActive();

        $pendaftar = collect();
        $stats = ['total' => 0, 'pending' => 0, 'diterima' => 0, 'ditolak' => 0];

        if ($tableReady) {
            $query = TaudPpdbPendaftaran::with('tahunAkademik');

            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            if ($request->filled('taud_tahun_akademik_id')) {
                $query->where('taud_tahun_akademik_id', $request->taud_tahun_akademik_id);
            }
            if ($request->filled('search')) {
                $kw = $request->search;
                $query->where(function ($q) use ($kw) {
                    $q->where('nama_lengkap', 'like', "%{$kw}%")
                      ->orWhere('no_pendaftaran', 'like', "%{$kw}%")
                      ->orWhere('nama_ayah', 'like', "%{$kw}%")
                      ->orWhere('email_ortu', 'like', "%{$kw}%");
                });
            }

            $pendaftar = $query->latest()->paginate(15)->withQueryString();
            $stats = [
                'total' => TaudPpdbPendaftaran::count(),
                'pending' => TaudPpdbPendaftaran::where('status', 'Pending')->count(),
                'diterima' => TaudPpdbPendaftaran::where('status', 'Diterima')->count(),
                'ditolak' => TaudPpdbPendaftaran::where('status', 'Ditolak')->count(),
            ];
        }

        return view('taud.admin.ppdb', compact('tableReady', 'pendaftar', 'stats', 'tahunAkademikList', 'activeTA'));
    }

    public function show($id)
    {
        $pendaftaran = TaudPpdbPendaftaran::with('tahunAkademik')->findOrFail($id);
        $kelasList = Schema::hasTable('taud_kelas') ? TaudKelas::orderBy('nama_kelas')->get() : collect();
        return view('taud.admin.ppdb_show', compact('pendaftaran', 'kelasList'));
    }

    public function terima(Request $request, $id)
    {
        $pendaftaran = TaudPpdbPendaftaran::findOrFail($id);

        if ($pendaftaran->status !== 'Pending') {
            return back()->with('error', 'Data pendaftaran ini sudah diproses sebelumnya.');
        }

        $ta = $pendaftaran->tahunAkademik ?? TaudTahunAkademik::getActive();
        if ($ta && !$ta->buka_penerimaan) {
            return back()->with('error', "Penerimaan (PPDB) pada Tahun Akademik {$ta->tahun_ajaran} ({$ta->semester}) sedang ditutup.");
        }

        DB::transaction(function () use ($request, $pendaftaran, $ta) {
            // 1. Cek / buat akun login Orang Tua
            $user = User::where('email', $pendaftaran->email_ortu)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $pendaftaran->nama_ayah,
                    'email' => $pendaftaran->email_ortu,
                    'password' => Hash::make('ortu' . date('Y')),
                ]);
                $user->assignRole('Orang Tua');
            }

            // 2. Cek / buat profil Orang Tua
            $profilOrtu = OrangTua::where('user_id', $user->id)->first();
            if (!$profilOrtu) {
                $profilOrtu = OrangTua::create([
                    'user_id' => $user->id,
                    'nama_wali' => $pendaftaran->nama_ayah,
                    'no_hp' => $pendaftaran->no_hp_ortu,
                ]);
            }

            // 3. Pindahkan dokumen ke folder dokumen_siswa
            $folderTujuan = Storage::disk('public')->path('dokumen_siswa');
            if (!File::exists($folderTujuan)) {
                File::makeDirectory($folderTujuan, 0755, true);
            }

            foreach (['file_foto', 'file_akta', 'file_kk'] as $item) {
                $namaFile = $pendaftaran->$item;
                if (!$namaFile) {
                    continue;
                }
                $pathLama = Storage::disk('public')->path('uploads/taud_ppdb/' . $namaFile);
                if (File::exists($pathLama)) {
                    File::move($pathLama, $folderTujuan . '/' . $namaFile);
                }
            }

            $kelasId = $request->input('taud_kelas_id') ?: optional(TaudKelas::first())->id;

            TaudSiswa::create([
                'taud_tahun_akademik_id' => $ta?->id,
                'taud_kelas_id' => $kelasId,
                'orang_tua_id' => $profilOrtu->id,
                'nama_siswa' => $pendaftaran->nama_lengkap,
                'jenis_kelamin' => $pendaftaran->jenis_kelamin === 'Laki-laki' ? 'L' : 'P',
                'tempat_lahir' => $pendaftaran->tempat_lahir,
                'tanggal_lahir' => $pendaftaran->tanggal_lahir,
                'alamat' => $pendaftaran->alamat_lengkap,
                'nama_wali' => $pendaftaran->nama_ayah,
                'no_hp_wali' => $pendaftaran->no_hp_ortu,
                'agama' => 'Islam',
                'status_siswa' => 'Aktif',
                'tahun_masuk' => $ta?->tahun_ajaran ?? date('Y'),
                'foto_anak' => $pendaftaran->file_foto,
                'akta_kelahiran' => $pendaftaran->file_akta,
                'kartu_keluarga' => $pendaftaran->file_kk,
            ]);

            $pendaftaran->update(['status' => 'Diterima']);
        });

        return redirect()->route('taud.admin.ppdb.index')
            ->with('success', 'Calon santri diterima! Data santri TAUD dan akun login Orang Tua berhasil dibuat.');
    }

    public function tolak($id)
    {
        $pendaftaran = TaudPpdbPendaftaran::findOrFail($id);
        if ($pendaftaran->status !== 'Pending') {
            return back()->with('error', 'Data pendaftaran ini sudah diproses sebelumnya.');
        }

        $pendaftaran->update(['status' => 'Ditolak']);

        return redirect()->route('taud.admin.ppdb.index')
            ->with('success', 'Pendaftaran TAUD telah ditandai Ditolak.');
    }
}
