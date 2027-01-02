<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Master\TahunAjaranController;
use App\Http\Controllers\Master\KelasController;
use App\Http\Controllers\Master\GuruController;
use App\Http\Controllers\Master\SiswaController;
use App\Http\Controllers\Keuangan\KategoriTransaksiController;
use App\Http\Controllers\Keuangan\TransaksiController;
use App\Http\Controllers\Master\KenaikanKelasController;
use App\Http\Controllers\Master\AlumniController;
use App\Http\Controllers\Master\AkademikController;
use App\Http\Controllers\Wali\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\FrontController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\MateriParentingController;
use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AbsensiGuruController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\KategoriBarangController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\PeminjamanBarangController;
use App\Http\Controllers\KeuanganKomiteController;
use App\Http\Controllers\EraporController;
use App\Http\Controllers\SuratMasukController;
use App\Http\Controllers\SuratKeluarController;
use App\Http\Controllers\AcademyAdminController;
use App\Http\Controllers\AcademyPublicController;
use App\Http\Controllers\TaudAdminController;
use App\Http\Controllers\Taud\TahunAkademikController as TaudTahunAkademikController;
use App\Http\Controllers\Taud\KelasController as TaudKelasController;
use App\Http\Controllers\Taud\GuruController as TaudGuruController;
use App\Http\Controllers\Taud\SiswaController as TaudSiswaController;
use App\Http\Controllers\Taud\AlumniController as TaudAlumniController;
use App\Http\Controllers\Taud\AbsensiController as TaudAbsensiController;
use App\Http\Controllers\Taud\KenaikanKelasController as TaudKenaikanKelasController;
use App\Http\Controllers\Taud\PpdbController as TaudPpdbController;
use App\Http\Controllers\Taud\AbsensiGuruController as TaudAbsensiGuruController;
use App\Http\Controllers\Taud\BeritaController as TaudBeritaController;
use App\Http\Controllers\Taud\MateriParentingController as TaudMateriParentingController;
use App\Http\Controllers\Taud\KategoriTransaksiController as TaudKategoriTransaksiController;
use App\Http\Controllers\Taud\TransaksiController as TaudTransaksiController;
use App\Http\Controllers\Taud\KeuanganKomiteController as TaudKeuanganKomiteController;


// Jalur tamu
Route::get('/', [FrontController::class, 'portal'])->name('home');
Route::get('/ra', [FrontController::class, 'ra'])->name('ra.home');
Route::get('/taud', [FrontController::class, 'taud'])->name('taud.home');
Route::get('/academy', [AcademyPublicController::class, 'landing'])->name('academy.home');
Route::get('/academy/daftar', [AcademyPublicController::class, 'showRegister'])->name('academy.register');
Route::post('/academy/daftar', [AcademyPublicController::class, 'register'])->name('academy.register.submit');
Route::get('/academy/masuk', [AcademyPublicController::class, 'showLogin'])->name('academy.login');
Route::post('/academy/masuk', [AcademyPublicController::class, 'login'])->name('academy.login.submit');
Route::post('/academy/keluar', [AcademyPublicController::class, 'logout'])->name('academy.logout');
Route::get('/academy/kelas-saya', [AcademyPublicController::class, 'kelasSaya'])->name('academy.kelas-saya');
Route::get('/academy/sertifikat-saya', [AcademyPublicController::class, 'sertifikatSaya'])->name('academy.sertifikat-saya');
Route::post('/academy/token', [AcademyPublicController::class, 'masukDenganToken'])->name('academy.token.enter');
Route::post('/academy/belajar/{materi}/daftar', [AcademyPublicController::class, 'daftarMateri'])->name('academy.materi.daftar');
Route::post('/academy/belajar/{materi}/verifikasi-token', [AcademyPublicController::class, 'verifikasiToken'])->name('academy.token.verify');
Route::get('/academy/belajar/{materi}', [AcademyPublicController::class, 'belajar'])->name('academy.belajar');
Route::post('/academy/belajar/{materi}/bab/{bab}/selesai', [AcademyPublicController::class, 'selesaiBab'])->name('academy.bab.selesai');
Route::post('/academy/belajar/{materi}/bab/{bab}/quiz', [AcademyPublicController::class, 'submitQuiz'])->name('academy.quiz.submit');
Route::post('/academy/belajar/{materi}/ujian', [AcademyPublicController::class, 'submitUjianAkhir'])->name('academy.ujian.submit');
Route::post('/academy/belajar/{materi}/ajukan-sertifikat', [AcademyPublicController::class, 'ajukanSertifikat'])->name('academy.sertifikat.ajukan');
Route::get('/academy/belajar/{materi}/sertifikat', [AcademyPublicController::class, 'cetakSertifikat'])->name('academy.sertifikat');
Route::post('/taud/ppdb/daftar', [\App\Http\Controllers\Taud\PpdbController::class, 'store'])->name('taud.ppdb.store');
Route::get('/taud/ppdb/bukti/{noPendaftaran}', [\App\Http\Controllers\Taud\PpdbController::class, 'cetakBukti'])->name('taud.ppdb.bukti');
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/ppdb/bukti/{noPendaftaran}', [PpdbController::class, 'cetakBukti'])->name('ppdb.bukti');
Route::get('/kabar-sekolah', [FrontController::class, 'semuaBerita'])->name('berita.semua');
Route::get('/taud/kabar-sekolah', [FrontController::class, 'semuaBeritaTaud'])->name('taud.berita.semua');

// Fallback akses storage public jika symlink OS belum aktif
Route::get('/storage/{path}', function ($path) {
    $docRoot = !empty($_SERVER['DOCUMENT_ROOT']) ? rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') : null;
    $candidates = array_filter([
        $docRoot ? $docRoot . '/storage/' . $path : null,
        \Illuminate\Support\Facades\Storage::disk('public')->path($path),
        storage_path('app/public/' . $path),
        public_path('storage/' . $path),
    ]);
    foreach ($candidates as $filePath) {
        if (file_exists($filePath) && is_file($filePath)) {
            return response()->file($filePath);
        }
    }
    abort(404);
})->where('path', '.*');

// Route download dokumen siswa & PPDB (aman & memaksa download attachment)
Route::get('/dokumen/download', function (\Illuminate\Http\Request $request) {
    $file = basename($request->query('file'));
    $kategori = $request->query('kategori', 'Dokumen');
    $nama = $request->query('nama', 'Siswa');
    $cleanNama = \Illuminate\Support\Str::slug($nama);

    if (!$file) {
        abort(404, 'Berkas tidak ditemukan.');
    }

    $ext = pathinfo($file, PATHINFO_EXTENSION);
    $cleanKategori = \Illuminate\Support\Str::slug($kategori);
    $downloadName = "{$cleanKategori}_{$cleanNama}.{$ext}";

    $locations = [
        storage_path('app/public/dokumen_siswa/' . $file),
        public_path('storage/dokumen_siswa/' . $file),
        public_path('dokumen_siswa/' . $file),
        public_path('uploads/ppdb/' . $file),
        storage_path('app/public/uploads/ppdb/' . $file),
        public_path('storage/uploads/ppdb/' . $file),
    ];

    foreach ($locations as $loc) {
        if (file_exists($loc) && is_file($loc)) {
            return response()->download($loc, $downloadName);
        }
    }

    abort(404, 'File fisik dokumen tidak ditemukan di server.');
})->name('dokumen.download')->middleware('auth');


Route::match(['get', 'post'], '/migrate-database-rahasia', function (\Illuminate\Http\Request $request) {
    $migrationKey = config('services.database_migration_key');
    $providedKey = $request->header('X-Database-Migration-Key')
        ?? $request->query('key')
        ?? $request->input('key');

    if (is_string($migrationKey) && $migrationKey !== '') {
        if (!is_string($providedKey) || !hash_equals($migrationKey, $providedKey)) {
            abort(403, 'Akses ditolak. Kunci migrasi tidak sesuai.');
        }
    }

    try {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '256M');

        // Hanya menjalankan migrasi baru yang belum tercatat (tidak menimpa/menghapus data lama)
        $exitCode = Artisan::call('migrate', [
            '--force' => true,
        ]);
        $output = Artisan::output();

        return response()->json([
            'status' => $exitCode === 0 ? 'success' : 'error',
            'exit_code' => $exitCode,
            'output' => trim($output),
        ], $exitCode === 0 ? 200 : 500);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'status' => 'error',
            'message' => 'Migrasi gagal: ' . $e->getMessage(),
        ], 500);
    }
})->middleware(['auth', 'role:Super Admin', 'throttle:5,1'])->name('ops.database.migrate');

Route::match(['get', 'post'], '/seed-komite-taud-rahasia', function (\Illuminate\Http\Request $request) {
    $migrationKey = config('services.database_migration_key');
    $providedKey = $request->header('X-Database-Migration-Key')
        ?? $request->query('key')
        ?? $request->input('key');

    if (is_string($migrationKey) && $migrationKey !== '') {
        if (!is_string($providedKey) || !hash_equals($migrationKey, $providedKey)) {
            abort(403, 'Akses ditolak. Kunci seeder tidak sesuai.');
        }
    }

    try {
        $exitCode = Artisan::call('db:seed', [
            '--class' => \Database\Seeders\TaudKomiteSeeder::class,
            '--force' => true,
        ]);
        $output = Artisan::output();

        return response()->json([
            'status' => $exitCode === 0 ? 'success' : 'error',
            'exit_code' => $exitCode,
            'message' => 'Seeder akun Komite TAUD (komitetaud@alfutuh.com) selesai dijalankan tanpa menimpa data lama.',
            'output' => trim($output),
        ], $exitCode === 0 ? 200 : 500);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'status' => 'error',
            'message' => 'Seeder gagal: ' . $e->getMessage(),
        ], 500);
    }
})->middleware(['auth', 'role:Super Admin', 'throttle:5,1'])->name('ops.taud.seed-komite');
// Rute untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});  

// Rute untuk user (sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/pilih-dashboard', function () {
        return view('admin.portal');
    })->name('admin.portal');

    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
    Route::post('master/tahun-ajaran/{tahun_ajaran}/activate', [TahunAjaranController::class, 'activate'])->name('tahun-ajaran.activate');
    Route::resource('master/tahun-ajaran', TahunAjaranController::class)->names('tahun-ajaran');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::resource('master/kelas', KelasController::class)->names('kelas')->parameters(['kelas' => 'kelas']);

    Route::get('master/guru/export-excel', [GuruController::class, 'exportExcel'])->name('guru.export');
    Route::post('master/guru/import-excel', [GuruController::class, 'importExcel'])->name('guru.import');
    Route::resource('master/guru', GuruController::class)->names('guru');
    Route::get('master/siswa/export-excel', [SiswaController::class, 'exportExcel'])->name('siswa.export');
    Route::post('master/siswa/import-excel', [SiswaController::class, 'importExcel'])->name('siswa.import');
    Route::resource('master/siswa', SiswaController::class)->names('siswa')->parameters(['siswa' => 'siswa']);
    Route::resource('berita', BeritaController::class);

    Route::get('/ppdb', [PpdbController::class, 'index'])->name('ppdb.index');
    Route::get('/ppdb/{id}', [PpdbController::class, 'show'])->name('ppdb.show');
    Route::post('/ppdb/terima/{id}', [PpdbController::class, 'terima'])->name('ppdb.terima');
    Route::post('/ppdb/tolak/{id}', [PpdbController::class, 'tolak'])->name('ppdb.tolak');
    Route::delete('/ppdb/{id}', [PpdbController::class, 'destroy'])->name('ppdb.destroy');

    Route::get('/admin/parenting', [MateriParentingController::class, 'indexAdmin'])->name('admin.parenting.index');
    Route::post('/admin/parenting/store', [MateriParentingController::class, 'store'])->name('admin.parenting.store');
    Route::delete('/admin/parenting/delete/{id}', [MateriParentingController::class, 'destroy'])->name('admin.parenting.destroy');

    Route::get('/parenting', [MateriParentingController::class, 'indexOrtu'])->name('ortu.parenting.index');
    Route::get('/parenting/{id}', [MateriParentingController::class, 'showOrtu'])->name('ortu.parenting.show');

    Route::get('/absensi_guru', [AbsensiGuruController::class, 'index'])->name('absensi_guru.index');
    Route::get('/absensi_guru/catat', [AbsensiGuruController::class, 'create'])->name('absensi_guru.create');
    Route::post('/absensi_guru/catat', [AbsensiGuruController::class, 'store'])->name('absensi_guru.store');
    Route::delete('/absensi_guru/{absensi}', [AbsensiGuruController::class, 'destroy'])->name('absensi_guru.destroy');
    Route::get('/absensi-guru/export/excel', [AbsensiGuruController::class, 'exportExcel'])->name('absensi_guru.exportExcel');
    Route::get('/absensi-guru/export/pdf', [AbsensiGuruController::class, 'exportPdf'])->name('absensi_guru.exportPdf');


    Route::prefix('inventaris')->name('inventaris.')->group(function () {

    Route::get('/cetak-qr', [InventarisController::class, 'cetakQr'])->name('cetakQr');
    Route::get('/export-excel', [InventarisController::class, 'exportExcel'])->name('exportExcel');
    Route::get('/export-pdf', [InventarisController::class, 'exportPdf'])->name('exportPdf');

    // Rute Resource otomatis untuk: index, create, store, show, edit, update, dan destroy
    Route::resource('pencatatan', InventarisController::class);
    Route::resource('kategori_barang', KategoriBarangController::class)->only(['index', 'store', 'destroy']);
    Route::resource('ruangan', RuanganController::class)->only(['index', 'store', 'destroy']);

    Route::post('peminjaman/{id}/kembalikan', [PeminjamanBarangController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::resource('peminjaman', PeminjamanBarangController::class)->except(['edit', 'update', 'show']);
    Route::get('peminjaman/export-pdf', [PeminjamanBarangController::class, 'exportPdf'])->name('peminjaman.exportPdf');
    Route::get('peminjaman/{id}/cetak-surat', [PeminjamanBarangController::class, 'cetakSurat'])->name('peminjaman.cetakSurat');
    Route::post('peminjaman/{id}/kembalikan', [PeminjamanBarangController::class, 'kembalikan'])->name('peminjaman.kembalikan');
    Route::resource('peminjaman', PeminjamanBarangController::class)->except(['edit', 'update', 'show']);
    });


    Route::prefix('keuangan')->name('keuangan.')->group(function () {
    // Route Kategori
        Route::resource('kategori', KategoriTransaksiController::class)->except(['create', 'edit', 'show']);

        // Route Jalur AJAX Ambil Data SPP Siswa (Letakkan di atas resource agar tidak bentrok)
        Route::get('transaksi/get-spp/{id}', [TransaksiController::class, 'getSppSiswa'])->name('transaksi.getSpp');

        // Route Transaksi Buku Kas
        Route::resource('transaksi', TransaksiController::class)->except(['edit', 'update', 'show']);
        Route::get('transaksi/export/excel', [TransaksiController::class, 'exportExcel'])->name('transaksi.exportExcel');
        Route::get('transaksi/export/pdf', [TransaksiController::class, 'exportPdf'])->name('transaksi.exportPdf');
    });

    Route::prefix('master')->name('master.')->group(function () {
    // Rute Kenaikan Kelas
        Route::get('/kenaikan-kelas', [KenaikanKelasController::class, 'index'])->name('kenaikan-kelas.index');
        Route::post('/kenaikan-kelas', [KenaikanKelasController::class, 'process'])->name('kenaikan-kelas.process');

        Route::get('/absensi', [AbsensiController::class, 'index'])->name('absensi.index');
        Route::post('/absensi', [AbsensiController::class, 'store'])->name('absensi.store');
        Route::get('/absensi/export/excel', [\App\Http\Controllers\AbsensiController::class, 'exportExcel'])->name('absensi.export.excel');
        Route::get('/absensi/export/pdf', [\App\Http\Controllers\AbsensiController::class, 'exportPdf'])->name('absensi.export.pdf');
                // Tambahkan di dalam group route guru/admin Anda
        Route::get('/absensi/rekap-bulanan/excel', [\App\Http\Controllers\AbsensiController::class, 'exportBulananExcel'])->name('absensi.export_bulanan.excel');
        Route::get('/absensi/rekap-bulanan/pdf', [\App\Http\Controllers\AbsensiController::class, 'exportBulananPdf'])->name('absensi.export_bulanan.pdf');

        Route::get('/alumni', [AlumniController::class, 'index'])->name('alumni.index');
        Route::get('/akademik', [AkademikController::class, 'index'])->name('akademik.index');
        Route::post('/akademik/alquran', [AkademikController::class, 'storeAlquran'])->name('akademik.store-alquran');
        Route::post('/akademik/aisma', [AkademikController::class, 'storeAisma'])->name('akademik.store-aisma');
        Route::post('/akademik/kenangan', [AkademikController::class, 'storeKenangan'])->name('akademik.store-kenangan');

        Route::get('/akademik/{siswa}', [AkademikController::class, 'show'])->name('akademik.show');
        Route::get('/akademik/{siswa}/cetak', [AkademikController::class, 'cetakPdf'])->name('akademik.cetak');
        Route::get('/akademik/kelas/{kelas}/cetak', [AkademikController::class, 'cetakRekapKelas'])->name('akademik.cetak-rekap');
        Route::delete('/akademik/alquran/{id}', [AkademikController::class, 'destroyAlquran'])->name('akademik.destroy-alquran');
        Route::delete('/akademik/aisma/{id}', [AkademikController::class, 'destroyAisma'])->name('akademik.destroy-aisma');
        Route::delete('/akademik/kenangan/{id}', [AkademikController::class, 'destroyKenangan'])->name('akademik.destroy-kenangan');
    });

    // Rute Persuratan RA (Register Surat Masuk & Generate/Register Surat Keluar)
    Route::resource('surat-masuk', SuratMasukController::class)
        ->only(['index', 'store', 'update', 'destroy'])
        ->parameters(['surat-masuk' => 'suratMasuk']);
    Route::get('surat-keluar/{suratKeluar}/cetak', [SuratKeluarController::class, 'cetakPdf'])->name('surat-keluar.cetak');
    Route::resource('surat-keluar', SuratKeluarController::class)
        ->except(['show'])
        ->parameters(['surat-keluar' => 'suratKeluar']);

    // Rute e-Rapor & Laporan Perkembangan Siap Cetak
    Route::prefix('erapor')->name('erapor.')->group(function () {
        Route::get('/', [EraporController::class, 'index'])->name('index');
        Route::get('/edit/{siswaId}', [EraporController::class, 'edit'])->name('edit');
        Route::put('/update/{erapor}', [EraporController::class, 'update'])->name('update');
        Route::delete('/{erapor}', [EraporController::class, 'destroy'])->name('destroy');
        Route::get('/cetak-indikator/{erapor}', [EraporController::class, 'cetakIndikator'])->name('cetakIndikator');
        Route::get('/cetak-perkembangan/{erapor}', [EraporController::class, 'cetakLaporanPerkembangan'])->name('cetakPerkembangan');
        Route::get('/cetak-lengkap/{erapor}', [EraporController::class, 'cetakLengkap'])->name('cetakLengkap');

        // Manajemen Indikator (Tambah, Hapus, dan Reset Default)
        Route::post('/{erapor}/indikator', [EraporController::class, 'tambahIndikator'])->name('tambahIndikator');
        Route::delete('/indikator/{nilaiId}', [EraporController::class, 'hapusIndikator'])->name('hapusIndikator');
        Route::post('/{erapor}/reset-indikator', [EraporController::class, 'resetIndikator'])->name('resetIndikator');
    });

    Route::prefix('wali')->name('wali.')->middleware(['auth'])->group(function () {
        Route::get('/index', [DashboardController::class, 'index'])->name('dashboard');
    });

    // Rute Admin Khusus TAUD Al Futuh
    Route::prefix('taud-admin')->name('taud.admin.')->group(function () {
        // Keuangan Komite TAUD (dapat diakses Komite & Admin/Guru)
        Route::middleware(['role:Komite|Super Admin|Kepala Sekolah|Guru'])->group(function () {
            Route::resource('keuangan-komite', TaudKeuanganKomiteController::class)
                ->only(['index', 'store', 'destroy'])
                ->parameters(['keuangan-komite' => 'keuanganKomite']);
        });

        // Menu Admin/Guru TAUD (Komite tidak dapat mengakses)
        Route::middleware(['role:Super Admin|Kepala Sekolah|Guru'])->group(function () {
            Route::get('/', [TaudAdminController::class, 'dashboard'])->name('dashboard');

            // Tahun Akademik TAUD (Data Krusial)
            Route::get('/tahun-ajaran', [TaudTahunAkademikController::class, 'index'])->name('tahun-ajaran.index');
            Route::post('/tahun-ajaran', [TaudTahunAkademikController::class, 'store'])->name('tahun-ajaran.store');
            Route::put('/tahun-ajaran/{tahunAkademik}', [TaudTahunAkademikController::class, 'update'])->name('tahun-ajaran.update');
            Route::post('/tahun-ajaran/{tahunAkademik}/activate', [TaudTahunAkademikController::class, 'activate'])->name('tahun-ajaran.activate');
            Route::delete('/tahun-ajaran/{tahunAkademik}', [TaudTahunAkademikController::class, 'destroy'])->name('tahun-ajaran.destroy');

            // Data Master TAUD: Kelas, Guru, Siswa, Alumni
            Route::resource('kelas', TaudKelasController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['kelas' => 'kela']);
            Route::resource('guru', TaudGuruController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::resource('siswa', TaudSiswaController::class)->only(['index', 'store', 'update', 'destroy']);
            Route::get('/alumni', [TaudAlumniController::class, 'index'])->name('alumni.index');

            // Akademik TAUD: Absensi & Kenaikan Kelas
            Route::get('/absensi', [TaudAbsensiController::class, 'index'])->name('absensi.index');
            Route::post('/absensi', [TaudAbsensiController::class, 'store'])->name('absensi.store');
            Route::get('/kenaikan-kelas', [TaudKenaikanKelasController::class, 'index'])->name('kenaikan-kelas.index');
            Route::post('/kenaikan-kelas', [TaudKenaikanKelasController::class, 'process'])->name('kenaikan-kelas.process');

            // PPDB TAUD
            Route::get('/ppdb', [TaudPpdbController::class, 'index'])->name('ppdb.index');
            Route::get('/ppdb/{id}', [TaudPpdbController::class, 'show'])->name('ppdb.show');
            Route::post('/ppdb/{id}/terima', [TaudPpdbController::class, 'terima'])->name('ppdb.terima');
            Route::post('/ppdb/{id}/tolak', [TaudPpdbController::class, 'tolak'])->name('ppdb.tolak');

            // Absensi Guru TAUD
            Route::get('/absensi-guru', [TaudAbsensiGuruController::class, 'index'])->name('absensi-guru.index');
            Route::post('/absensi-guru', [TaudAbsensiGuruController::class, 'store'])->name('absensi-guru.store');
            Route::delete('/absensi-guru/{absensi}', [TaudAbsensiGuruController::class, 'destroy'])->name('absensi-guru.destroy');

            // Kelola Konten TAUD: Berita & Ruang Edukasi Orang Tua
            Route::resource('berita', TaudBeritaController::class)->only(['index', 'store', 'update', 'destroy'])->parameters(['berita' => 'beritum']);
            Route::get('/parenting', [TaudMateriParentingController::class, 'index'])->name('parenting.index');
            Route::post('/parenting', [TaudMateriParentingController::class, 'store'])->name('parenting.store');
            Route::delete('/parenting/{parenting}', [TaudMateriParentingController::class, 'destroy'])->name('parenting.destroy');

            // Keuangan TAUD: Kategori & Buku Kas / SPP Multi-Bulan
            Route::prefix('keuangan')->name('keuangan.')->group(function () {
                Route::resource('kategori', TaudKategoriTransaksiController::class)->only(['index', 'store', 'update', 'destroy']);
                Route::get('transaksi/get-spp/{id}', [TaudTransaksiController::class, 'getSppSantri'])->name('transaksi.getSpp');
                Route::resource('transaksi', TaudTransaksiController::class)->only(['index', 'create', 'store', 'destroy']);
            });

            Route::get('/{module}', [TaudAdminController::class, 'module'])->name('module');
        });
    });

    // Rute Admin Khusus Al Futuh Online Academy
    Route::prefix('academy-admin')->name('academy.admin.')->middleware(['role:Super Admin|Kepala Sekolah|Guru'])->group(function () {
        Route::get('/', [AcademyAdminController::class, 'dashboard'])->name('dashboard');

        // 1. Jenjang Kelas
        Route::get('/jenjang', [AcademyAdminController::class, 'jenjangIndex'])->name('jenjang.index');
        Route::post('/jenjang', [AcademyAdminController::class, 'storeJenjang'])->name('jenjang.store');
        Route::put('/jenjang/{jenjang}', [AcademyAdminController::class, 'updateJenjang'])->name('jenjang.update');
        Route::delete('/jenjang/{jenjang}', [AcademyAdminController::class, 'destroyJenjang'])->name('jenjang.destroy');

        // 2. Materi Utama & Teleconference
        Route::get('/materi', [AcademyAdminController::class, 'materiIndex'])->name('materi.index');
        Route::get('/teleconference', [AcademyAdminController::class, 'teleconferenceIndex'])->name('teleconference.index');
        Route::post('/materi', [AcademyAdminController::class, 'storeMateri'])->name('materi.store');
        Route::get('/materi/{materi}', [AcademyAdminController::class, 'showMateri'])->name('materi.show');
        Route::put('/materi/{materi}', [AcademyAdminController::class, 'updateMateri'])->name('materi.update');
        Route::post('/materi/{materi}/regenerate-token', [AcademyAdminController::class, 'regenerateToken'])->name('materi.regenerate-token');
        Route::delete('/materi/{materi}', [AcademyAdminController::class, 'destroyMateri'])->name('materi.destroy');

        // 2b. Pendaftaran & Konfirmasi Pembayaran Manual
        Route::get('/pendaftaran', [AcademyAdminController::class, 'pendaftaranIndex'])->name('pendaftaran.index');
        Route::post('/pendaftaran/{pendaftaran}/setujui', [AcademyAdminController::class, 'setujuiPendaftaran'])->name('pendaftaran.setujui');
        Route::post('/pendaftaran/{pendaftaran}/tolak', [AcademyAdminController::class, 'tolakPendaftaran'])->name('pendaftaran.tolak');
        Route::delete('/pendaftaran/{pendaftaran}', [AcademyAdminController::class, 'destroyPendaftaran'])->name('pendaftaran.destroy');

        // 3. Bab-bab Materi (Halaman Terpisah khusus Kelas Website)
        Route::get('/bab', [AcademyAdminController::class, 'babIndex'])->name('bab.index');
        Route::post('/materi/{materi}/bab', [AcademyAdminController::class, 'storeBab'])->name('bab.store');
        Route::put('/bab/{bab}', [AcademyAdminController::class, 'updateBab'])->name('bab.update');
        Route::delete('/bab/{bab}', [AcademyAdminController::class, 'destroyBab'])->name('bab.destroy');

        // 4. Quiz & Evaluasi Akhir (Halaman Terpisah) + Bank Soal + Import Excel
        Route::get('/evaluasi', [AcademyAdminController::class, 'evaluasiIndex'])->name('evaluasi.index');
        Route::get('/soal', [AcademyAdminController::class, 'soalIndex'])->name('soal.index');
        Route::get('/soal/template-excel', [AcademyAdminController::class, 'downloadTemplateSoal'])->name('soal.template');
        Route::post('/materi/{materi}/soal', [AcademyAdminController::class, 'storeSoal'])->name('soal.store');
        Route::post('/materi/{materi}/soal/import', [AcademyAdminController::class, 'importSoal'])->name('soal.import');
        Route::put('/soal/{soal}', [AcademyAdminController::class, 'updateSoal'])->name('soal.update');
        Route::delete('/soal/{soal}', [AcademyAdminController::class, 'destroySoal'])->name('soal.destroy');

        // 5. Progres Peserta & Sertifikat Kelulusan
        Route::get('/peserta', [AcademyAdminController::class, 'pesertaIndex'])->name('peserta.index');
        Route::get('/peserta/export', [AcademyAdminController::class, 'exportPeserta'])->name('peserta.export');
        Route::delete('/peserta/{progress}', [AcademyAdminController::class, 'destroyPeserta'])->name('peserta.destroy');

        Route::get('/sertifikat', [AcademyAdminController::class, 'sertifikatIndex'])->name('sertifikat.index');
        Route::get('/sertifikat/export', [AcademyAdminController::class, 'exportSertifikat'])->name('sertifikat.export');
        Route::post('/sertifikat/{progress}/setujui', [AcademyAdminController::class, 'setujuiSertifikat'])->name('sertifikat.setujui');
        Route::post('/sertifikat/{progress}/tolak', [AcademyAdminController::class, 'tolakSertifikat'])->name('sertifikat.tolak');
        Route::get('/sertifikat/{progress}/cetak', [AcademyAdminController::class, 'cetakSertifikatAdmin'])->name('sertifikat.cetak');
    });
});

Route::middleware(['auth', 'role:Komite|Super Admin'])->group(function () {
    Route::resource('keuangan-komite', KeuanganKomiteController::class)->only([
        'index', 'store', 'destroy'
    ]);
});
