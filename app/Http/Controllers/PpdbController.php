<?php

namespace App\Http\Controllers;

use App\Models\PpdbPendaftaran;
use App\Models\Siswa;
use App\Models\User;
use App\Models\OrangTua;
use App\Models\Kelas;
use App\Models\TahunAjaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

// --- IMPOR LIBRARY KOMPRESI VERSI 3 ---
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class PpdbController extends Controller
{
    // --- 1. BAGIAN UNTUK ORANG TUA (LANDING PAGE) ---

    public function store(Request $request)
    {
        $tahunAktif = TahunAjaran::getActive();
        if ($tahunAktif && array_key_exists('buka_penerimaan', $tahunAktif->getAttributes()) && !$tahunAktif->buka_penerimaan) {
            return redirect(route('ra.home') . '#ppdb')->with('error', "Pendaftaran PPDB RA untuk Tahun Ajaran {$tahunAktif->nama} Semester {$tahunAktif->semester} sedang ditutup.");
        }

        $request->validate([
            'nama_lengkap' => 'required',
            'nik_atau_akta' => 'required|unique:ppdb_pendaftaran',
            'email_ortu' => 'required|email',
            'file_kk' => 'required|mimes:pdf,jpg,jpeg,png|max:10240', // 10MB
            'file_akta' => 'required|mimes:pdf,jpg,jpeg,png|max:10240',
            'file_foto' => 'required|image|mimes:jpg,jpeg,png|max:10240',
        ]);

        // FUNGSI KOMPRESI PINTAR UNTUK INTERVENTION IMAGE V3
        $prosesFile = function ($file, $prefix) {
            $ekstensi = strtolower($file->getClientOriginalExtension());
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            // Jika gambar (png/jpg), kita akan paksa simpan sebagai .jpg agar kompresi maksimal
            $ekstensiFinal = in_array($ekstensi, ['jpg', 'jpeg', 'png']) ? 'jpg' : $ekstensi;
            $namaFile = time() . '_' . $prefix . '_' . Str::slug($namaAsli) . '.' . $ekstensiFinal;

            $pathTujuan = Storage::disk('public')->path('uploads/ppdb');

            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }

            if (in_array($ekstensi, ['jpg', 'jpeg', 'png'])) {
                // Inisialisasi ImageManager versi 3
                $manager = new ImageManager(new Driver());

                // Baca file yang diunggah
                $img = $manager->read($file->getRealPath());

                // Perkecil ukuran maksimal lebar 1200px (scaleDown mencegah gambar kecil malah dibesarkan)
                $img->scaleDown(width: 1200);

                // Simpan sebagai format JPEG dengan kualitas 60%
                $img->toJpeg(60)->save($pathTujuan . '/' . $namaFile);
            } else {
                // Jika PDF, pindahkan langsung tanpa kompresi
                $file->move($pathTujuan, $namaFile);
            }

            return $namaFile;
        };

        // EKSEKUSI PROSES
        $fileKK = $prosesFile($request->file('file_kk'), 'kk');
        $fileAkta = $prosesFile($request->file('file_akta'), 'akta');
        $fileFoto = $prosesFile($request->file('file_foto'), 'foto');

        // Generate No Pendaftaran
        $lastId = PpdbPendaftaran::max('id') ?? 0;
        $noPendaftaran = 'PPDB-' . date('Y') . '-' . str_pad($lastId + 1, 4, '0', STR_PAD_LEFT);

        // Simpan Data
        PpdbPendaftaran::create(array_merge($request->except(['_token', 'file_kk', 'file_akta', 'file_foto']), [
            'no_pendaftaran' => $noPendaftaran,
            'file_kk' => $fileKK,
            'file_akta' => $fileAkta,
            'file_foto' => $fileFoto,
            'status' => 'Pending'
        ]));

        return redirect(route('ra.home') . '#ppdb')
            ->with('success', 'Pendaftaran PPDB RA Berhasil! Nomor Pendaftaran Anda: ' . $noPendaftaran)
            ->with('ppdb_receipt', [
                'jenjang' => 'RA Al Futuh',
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
        $pendaftaran = PpdbPendaftaran::where('no_pendaftaran', $noPendaftaran)->firstOrFail();

        $logoPath = public_path('img/logo_ra.png');
        if (!File::exists($logoPath)) {
            $logoPath = public_path('img/logo.png');
        }
        $logoBase64 = File::exists($logoPath)
            ? 'data:image/png;base64,' . base64_encode(File::get($logoPath))
            : null;

        $pdf = Pdf::loadView('ppdb.bukti_pdf', [
            'pendaftaran' => $pendaftaran,
            'jenjangNama' => 'RA Al Futuh',
            'sebutanPeserta' => 'Siswa',
            'accentColor' => '#15803d',
            'softBg' => '#f0fdf4',
            'softBorder' => '#bbf7d0',
            'logoBase64' => $logoBase64,
        ])->setPaper('a4', 'portrait');

        return $pdf->stream('Bukti_PPDB_RA_' . $pendaftaran->no_pendaftaran . '.pdf');
    }


    // --- 2. BAGIAN UNTUK ADMIN (DASHBOARD) ---

    public function index(Request $request)
    {
        $query = PpdbPendaftaran::query();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Pencarian berdasarkan nama atau nomor pendaftaran
        if ($request->filled('search')) {
            $keyword = $request->search;
            $query->where(function ($q) use ($keyword) {
                $q->where('nama_lengkap', 'like', "%{$keyword}%")
                  ->orWhere('no_pendaftaran', 'like', "%{$keyword}%")
                  ->orWhere('nama_ayah', 'like', "%{$keyword}%")
                  ->orWhere('email_ortu', 'like', "%{$keyword}%");
            });
        }

        $pendaftar = $query->latest()->paginate(15)->withQueryString();

        $stats = [
            'total'    => PpdbPendaftaran::count(),
            'pending'  => PpdbPendaftaran::where('status', 'Pending')->count(),
            'diterima' => PpdbPendaftaran::where('status', 'Diterima')->count(),
            'ditolak'  => PpdbPendaftaran::where('status', 'Ditolak')->count(),
        ];

        $tahunAktif = TahunAjaran::getActive();

        return view('ppdb.index', compact('pendaftar', 'stats', 'tahunAktif'));
    }

    public function show($id)
    {
        $pendaftaran = PpdbPendaftaran::findOrFail($id);
        $kelasList = Kelas::orderBy('nama_kelas')->get();
        return view('ppdb.show', compact('pendaftaran', 'kelasList'));
    }

    public function terima(Request $request, $id)
    {
        $pendaftaran = PpdbPendaftaran::findOrFail($id);

        if ($pendaftaran->status != 'Pending') {
            return back()->with('error', 'Data ini sudah diproses sebelumnya.');
        }

        // Pastikan kelas tujuan tersedia sebelum memproses data & memindahkan berkas
        $kelasTujuan = $request->filled('kelas_id')
            ? Kelas::find($request->input('kelas_id'))
            : Kelas::orderBy('id')->first();

        if (!$kelasTujuan) {
            return back()->with('error', 'Gagal menerima pendaftar: belum ada data Kelas di Data Master. Silakan tambahkan minimal satu kelas di menu Data Kelas terlebih dahulu.');
        }

        $tahunAktif = TahunAjaran::getActive();
        $tahunMasuk = ($tahunAktif && $tahunAktif->tahun_mulai) ? $tahunAktif->tahun_mulai : (int) date('Y');
        $jenisKelamin = ($pendaftaran->jenis_kelamin == 'Laki-laki') ? 'L' : 'P';

        DB::transaction(function () use ($pendaftaran, $kelasTujuan, $tahunMasuk, $jenisKelamin) {
            // A. CEK & BUAT AKUN USERS (Berdasarkan Email)
            $user = User::where('email', $pendaftaran->email_ortu)->first();
            if (!$user) {
                $user = User::create([
                    'name' => $pendaftaran->nama_ayah ?: ($pendaftaran->nama_ibu ?: $pendaftaran->nama_lengkap),
                    'email' => $pendaftaran->email_ortu,
                    'password' => Hash::make('ortu' . date('Y')),
                ]);
            }
            if (!$user->hasRole('Orang Tua')) {
                $user->assignRole('Orang Tua');
            }

            // B. CEK & BUAT PROFIL ORANG TUA
            $profilOrtu = OrangTua::where('user_id', $user->id)->first();
            if (!$profilOrtu) {
                $profilOrtu = OrangTua::create([
                    'user_id' => $user->id,
                    'nama_wali' => $pendaftaran->nama_ayah ?: ($pendaftaran->nama_ibu ?: $pendaftaran->nama_lengkap),
                    'no_hp' => $pendaftaran->no_hp_ortu,
                ]);
            }

            // C. MASUKKAN DATA KE TABEL SISWA
            Siswa::create([
                'kelas_id' => $kelasTujuan->id,
                'orang_tua_id' => $profilOrtu->id,
                'nominal_spp' => 90000.00,
                'status_siswa' => 'Aktif',
                'tahun_masuk' => $tahunMasuk,

                // File Dokumen
                'foto_anak' => $pendaftaran->file_foto,
                'akta_kelahiran' => $pendaftaran->file_akta,
                'kartu_keluarga' => $pendaftaran->file_kk,

                // Data Pribadi Siswa
                'nis' => null,
                'nama_siswa' => $pendaftaran->nama_lengkap,
                'jenis_kelamin' => $jenisKelamin,
                'tempat_lahir' => $pendaftaran->tempat_lahir,
                'tanggal_lahir' => $pendaftaran->tanggal_lahir,
                'agama' => $pendaftaran->agama,
                'alamat' => $pendaftaran->alamat_lengkap,
                'nama_ayah' => $pendaftaran->nama_ayah,
                'nama_ibu' => $pendaftaran->nama_ibu,
            ]);

            // D. UBAH STATUS PENDAFTAR
            $pendaftaran->update(['status' => 'Diterima']);
        });

        // E. PINDAHKAN FILE KE FOLDER RESMI DOKUMEN SISWA (setelah transaksi DB sukses)
        $folderTujuan = Storage::disk('public')->path('dokumen_siswa');
        if (!File::exists($folderTujuan)) {
            File::makeDirectory($folderTujuan, 0755, true);
        }

        foreach (['file_foto', 'file_akta', 'file_kk'] as $item) {
            $namaFile = $pendaftaran->$item;
            if (!$namaFile) {
                continue;
            }

            $pathLama = Storage::disk('public')->path('uploads/ppdb/' . $namaFile);
            if (!File::exists($pathLama) && File::exists(public_path('uploads/ppdb/' . $namaFile))) {
                $pathLama = public_path('uploads/ppdb/' . $namaFile);
            }
            $pathBaru = $folderTujuan . '/' . $namaFile;

            if (File::exists($pathLama)) {
                File::move($pathLama, $pathBaru);
            }
        }

        return back()->with('success', 'Siswa Diterima ke kelas ' . $kelasTujuan->nama_kelas . '! Data otomatis masuk ke tabel Siswa & Orang Tua.');
    }

    public function tolak($id)
    {
        $pendaftaran = PpdbPendaftaran::findOrFail($id);
        $pendaftaran->update(['status' => 'Ditolak']);
        return back()->with('success', 'Pendaftaran siswa telah ditolak.');
    }

    public function destroy($id)
    {
        $pendaftaran = PpdbPendaftaran::findOrFail($id);

        // Hapus berkas fisik di folder PPDB hanya jika belum diterima (agar dokumen siswa aktif tetap aman)
        if ($pendaftaran->status !== 'Diterima') {
            foreach (['file_foto', 'file_akta', 'file_kk'] as $field) {
                $namaFile = $pendaftaran->$field;
                if (!$namaFile) {
                    continue;
                }
                if (Storage::disk('public')->exists('uploads/ppdb/' . $namaFile)) {
                    Storage::disk('public')->delete('uploads/ppdb/' . $namaFile);
                }
                $publicPath = public_path('uploads/ppdb/' . $namaFile);
                if (File::exists($publicPath)) {
                    File::delete($publicPath);
                }
            }
        }

        $pendaftaran->delete();

        return redirect()->route('ppdb.index')->with('success', 'Data pendaftar PPDB berhasil dihapus.');
    }
}
