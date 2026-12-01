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
use App\Http\Controllers\Master\EijazahController;


// Jalur tamu
Route::get('/', [FrontController::class, 'index'])->name('home');
Route::post('/ppdb/daftar', [PpdbController::class, 'store'])->name('ppdb.store');
Route::get('/kabar-sekolah', [FrontController::class, 'semuaBerita'])->name('berita.semua');

// Fallback akses storage public jika symlink OS belum aktif
Route::get('/storage/{path}', function ($path) {
    $filePath = storage_path('app/public/' . $path);
    if (!file_exists($filePath)) {
        abort(404);
    }
    return response()->file($filePath);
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


Route::post('/migrate-database-rahasia', function (\Illuminate\Http\Request $request) {
    $migrationKey = config('services.database_migration_key');
    $providedKey = $request->header('X-Database-Migration-Key');

    if (!is_string($migrationKey) || $migrationKey === '' || !is_string($providedKey) || !hash_equals($migrationKey, $providedKey)) {
        abort(403, 'Akses ditolak.');
    }

    try {
        ini_set('max_execution_time', 300);
        ini_set('memory_limit', '256M');

        $exitCode = Artisan::call('migrate', [
            '--force' => true,
            '--isolated' => true,
        ]);
        $output = Artisan::output();

        return response()->json([
            'exit_code' => $exitCode,
            'output' => $output,
        ], $exitCode === 0 ? 200 : 500);
    } catch (\Throwable $e) {
        report($e);

        return response()->json([
            'message' => 'Migrasi gagal. Periksa log aplikasi untuk detail.',
        ], 500);
    }
})->middleware(['auth', 'role:Super Admin', 'throttle:3,1'])->name('ops.database.migrate');
// Rute untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

// Rute untuk user (sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [HomeController::class, 'index'])->name('dashboard');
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

    Route::middleware('role:Super Admin|Tata Usaha')->prefix('e-ijazah')->name('eijazah.')->group(function () {
        Route::get('/', [EijazahController::class, 'index'])->name('index');
        Route::get('/{siswa}/edit', [EijazahController::class, 'edit'])->name('edit');
        Route::post('/{siswa}', [EijazahController::class, 'save'])->name('save');
        Route::get('/{eijazah}/cetak', [EijazahController::class, 'cetak'])->name('cetak');
        Route::get('/{eijazah}/scan', [EijazahController::class, 'unduhScan'])->name('unduh-scan');
    });

    Route::prefix('wali')->name('wali.')->middleware(['auth'])->group(function () {
        Route::get('/index', [DashboardController::class, 'index'])->name('dashboard');
    });
});

Route::middleware(['auth', 'role:Komite|Super Admin'])->group(function () {
    Route::resource('keuangan-komite', KeuanganKomiteController::class)->only([
        'index', 'store', 'destroy'
    ]);
});
