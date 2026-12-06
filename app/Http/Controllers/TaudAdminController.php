<?php

namespace App\Http\Controllers;

use App\Models\TaudGuru;
use App\Models\TaudKelas;
use App\Models\TaudPpdbPendaftaran;
use App\Models\TaudSiswa;
use App\Models\TaudTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class TaudAdminController extends Controller
{
    public function dashboard()
    {
        $totalSiswa = Schema::hasTable('taud_siswa')
            ? TaudSiswa::where('status_siswa', 'Aktif')->count()
            : 0;
        $totalGuru = Schema::hasTable('taud_guru')
            ? TaudGuru::where('status_aktif', true)->count()
            : 0;
        $totalKelas = Schema::hasTable('taud_kelas')
            ? TaudKelas::count()
            : 0;
        $ppdbTotal = Schema::hasTable('taud_ppdb_pendaftaran')
            ? TaudPpdbPendaftaran::count()
            : 0;
        $ppdbPending = Schema::hasTable('taud_ppdb_pendaftaran')
            ? TaudPpdbPendaftaran::where('status', 'Pending')->count()
            : 0;
        $saldoKas = Schema::hasTable('taud_transaksi')
            ? (TaudTransaksi::where('jenis', 'Pemasukan')->sum('nominal') - TaudTransaksi::where('jenis', 'Pengeluaran')->sum('nominal'))
            : 0;
        $kelasSummary = (Schema::hasTable('taud_kelas') && Schema::hasTable('taud_siswa'))
            ? TaudKelas::withCount(['siswa' => function ($q) {
                $q->where('status_siswa', 'Aktif');
            }])->orderBy('nama_kelas')->get()
            : collect();

        return view('taud.admin.dashboard', compact('totalSiswa', 'totalGuru', 'totalKelas', 'ppdbTotal', 'ppdbPending', 'saldoKas', 'kelasSummary'));
    }

    public function module(string $module)
    {
        $modules = $this->getModuleDefinitions();

        if (!array_key_exists($module, $modules)) {
            abort(404);
        }

        $config = $modules[$module];

        return view('taud.admin.module', [
            'moduleKey' => $module,
            'config' => $config,
        ]);
    }

    private function getModuleDefinitions(): array
    {
        return [
            'tahun-ajaran' => [
                'title' => 'Tahun Ajaran',
                'subtitle' => 'Pengaturan tahun ajaran aktif dan periode semester TAUD Al Futuh.',
                'category' => 'Data Master',
                'icon' => 'bi-calendar2-range',
                'accent' => 'orange',
                'action_label' => 'Tambah Tahun Ajaran',
                'columns' => ['No', 'Tahun Ajaran', 'Semester', 'Status', 'Aksi'],
                'rows' => [
                    ['1', '2026 / 2027', 'Ganjil (I)', '<span class="badge badge-taud-green">Aktif</span>', 'Edit | Hapus'],
                    ['2', '2025 / 2026', 'Genap (II)', '<span class="badge badge-taud-muted">Arsip</span>', 'Edit | Hapus'],
                ],
            ],
            'kelas' => [
                'title' => 'Data Kelas / Halaqah',
                'subtitle' => 'Pengelolaan rombongan belajar dan kelompok halaqah tahfidz usia dini.',
                'category' => 'Data Master',
                'icon' => 'bi-door-open',
                'accent' => 'green',
                'action_label' => 'Tambah Kelas',
                'columns' => ['No', 'Nama Kelas / Halaqah', 'Kelompok Usia', 'Wali Halaqah', 'Kapasitas'],
                'rows' => [
                    ['1', 'Halaqah Abu Bakar', '3 - 4 Tahun', 'Ustadzah Aminah', '15 Santri'],
                    ['2', 'Halaqah Umar bin Khattab', '4 - 5 Tahun', 'Ustadzah Fatimah', '15 Santri'],
                    ['3', 'Halaqah Utsman bin Affan', '5 - 6 Tahun', 'Ustadzah Khadijah', '15 Santri'],
                ],
            ],
            'guru' => [
                'title' => 'Data Guru & Ustadzah (GTK)',
                'subtitle' => 'Daftar pendidik, pengampu tahfidz, dan tenaga kependidikan TAUD Al Futuh.',
                'category' => 'Data Master',
                'icon' => 'bi-person-badge',
                'accent' => 'orange',
                'action_label' => 'Tambah Guru',
                'columns' => ['No', 'Nama Lengkap', 'Jabatan / Amanah', 'No. HP / WA', 'Status'],
                'rows' => [
                    ['1', 'Ustadzah Aminah, S.Pd', 'Kepala TAUD & Pengampu', '0812-3456-7890', '<span class="badge badge-taud-green">Aktif</span>'],
                    ['2', 'Ustadzah Fatimah', 'Musyrifah Tahfidz', '0857-1122-3344', '<span class="badge badge-taud-green">Aktif</span>'],
                    ['3', 'Ustadzah Khadijah', 'Pendamping Halaqah', '0858-9988-7766', '<span class="badge badge-taud-green">Aktif</span>'],
                ],
            ],
            'siswa' => [
                'title' => 'Data Santri TAUD',
                'subtitle' => 'Basis data induk santri aktif beserta data wali murid.',
                'category' => 'Data Master',
                'icon' => 'bi-people',
                'accent' => 'green',
                'action_label' => 'Tambah Santri',
                'columns' => ['No', 'NIS', 'Nama Santri', 'Kelas / Halaqah', 'Nama Wali', 'Status'],
                'rows' => [
                    ['1', 'TAUD-2601', 'Ahmad Zayd Al-Fatih', 'Halaqah Umar', 'Bapak Hendra', '<span class="badge badge-taud-green">Aktif</span>'],
                    ['2', 'TAUD-2602', 'Aisyah Humaira', 'Halaqah Abu Bakar', 'Ibu Sari', '<span class="badge badge-taud-green">Aktif</span>'],
                    ['3', 'TAUD-2603', 'Umar Abdurrahman', 'Halaqah Utsman', 'Bapak Ridwan', '<span class="badge badge-taud-green">Aktif</span>'],
                ],
            ],
            'alumni' => [
                'title' => 'Data Alumni TAUD',
                'subtitle' => 'Rekam jejak santri yang telah menyelesaikan jenjang TAUD Al Futuh.',
                'category' => 'Data Master',
                'icon' => 'bi-mortarboard',
                'accent' => 'orange',
                'action_label' => 'Export Alumni',
                'columns' => ['No', 'NIS', 'Nama Alumni', 'Tahun Lulus', 'Capaian Tahfidz'],
                'rows' => [
                    ['1', 'TAUD-2401', 'Bilal Al-Ghifari', '2025 / 2026', 'Juz 30 (Mutqin)'],
                    ['2', 'TAUD-2402', 'Hafshah Az-Zahra', '2025 / 2026', 'Juz 30 (28 Surah)'],
                ],
            ],
            'akademik' => [
                'title' => 'Data Akademik & Tahfidz',
                'subtitle' => 'Pemantauan setoran hafalan Al-Qur\'an, muraja\'ah, dan capaian harian santri.',
                'category' => 'Akademik',
                'icon' => 'bi-book-half',
                'accent' => 'orange',
                'action_label' => 'Catat Setoran Tahfidz',
                'columns' => ['No', 'Nama Santri', 'Halaqah', 'Surah / Ayat Terakhir', 'Predikat'],
                'rows' => [
                    ['1', 'Ahmad Zayd Al-Fatih', 'Halaqah Umar', 'QS. An-Naba 1-20', '<span class="badge badge-taud-green">Mumtaz</span>'],
                    ['2', 'Aisyah Humaira', 'Halaqah Abu Bakar', 'QS. Al-Ma\'un 1-7', '<span class="badge badge-taud-orange">Jayyid Jiddan</span>'],
                ],
            ],
            'absensi' => [
                'title' => 'Absensi Santri',
                'subtitle' => 'Pencatatan kehadiran harian santri TAUD Al Futuh.',
                'category' => 'Akademik',
                'icon' => 'bi-calendar-check',
                'accent' => 'green',
                'action_label' => 'Input Absensi Hari Ini',
                'columns' => ['No', 'Tanggal', 'Kelas / Halaqah', 'Hadir', 'Izin / Sakit', 'Alfa'],
                'rows' => [
                    ['1', 'Hari Ini', 'Halaqah Abu Bakar', '14', '1', '0'],
                    ['2', 'Hari Ini', 'Halaqah Umar', '15', '0', '0'],
                ],
            ],
            'kenaikan-kelas' => [
                'title' => 'Kenaikan Kelas / Tingkat',
                'subtitle' => 'Proses kenaikan tingkat halaqah atau kelulusan santri ke jenjang berikutnya.',
                'category' => 'Akademik',
                'icon' => 'bi-graph-up-arrow',
                'accent' => 'orange',
                'action_label' => 'Proses Kenaikan',
                'columns' => ['No', 'Kelas Asal', 'Kelas Tujuan', 'Jumlah Santri', 'Status'],
                'rows' => [
                    ['1', 'Halaqah Abu Bakar', 'Halaqah Umar', '15 Santri', '<span class="badge badge-taud-orange">Menunggu Proses</span>'],
                ],
            ],
            'keuangan-kategori' => [
                'title' => 'Kategori Transaksi',
                'subtitle' => 'Pengaturan pos pemasukan dan pengeluaran keuangan TAUD Al Futuh.',
                'category' => 'Keuangan',
                'icon' => 'bi-tags',
                'accent' => 'green',
                'action_label' => 'Tambah Kategori',
                'columns' => ['No', 'Nama Kategori', 'Jenis', 'Keterangan'],
                'rows' => [
                    ['1', 'Infaq Bulanan (SPP)', '<span class="badge badge-taud-green">Pemasukan</span>', 'Iuran bulanan santri TAUD'],
                    ['2', 'Operasional Halaqah', '<span class="badge badge-taud-orange">Pengeluaran</span>', 'Pengadaan mushaf & alat peraga'],
                ],
            ],
            'keuangan-transaksi' => [
                'title' => 'Buku Kas TAUD',
                'subtitle' => 'Catatan arus kas pemasukan, pengeluaran, dan pembayaran SPP santri.',
                'category' => 'Keuangan',
                'icon' => 'bi-wallet2',
                'accent' => 'orange',
                'action_label' => 'Catat Transaksi',
                'columns' => ['No', 'Tanggal', 'Keterangan', 'Jenis', 'Nominal'],
                'rows' => [
                    ['1', '01 Des 2026', 'Pembayaran SPP Santri (15 Anak)', '<span class="badge badge-taud-green">Masuk</span>', 'Rp 2.250.000'],
                    ['2', '03 Des 2026', 'Pengadaan Juz \'Amma Bergambar', '<span class="badge badge-taud-orange">Keluar</span>', 'Rp 450.000'],
                ],
            ],
            'inventaris-kategori' => [
                'title' => 'Kategori Barang Inventaris',
                'subtitle' => 'Klasifikasi sarana prasarana dan perlengkapan belajar TAUD.',
                'category' => 'Inventaris',
                'icon' => 'bi-box-seam',
                'accent' => 'green',
                'action_label' => 'Tambah Kategori',
                'columns' => ['No', 'Kode', 'Nama Kategori', 'Jumlah Item'],
                'rows' => [
                    ['1', 'INV-QRN', 'Mushaf & Media Tahfidz', '45 Unit'],
                    ['2', 'INV-APE', 'Alat Permainan Edukatif (APE)', '28 Unit'],
                ],
            ],
            'inventaris-ruangan' => [
                'title' => 'Data Ruangan',
                'subtitle' => 'Daftar ruang kelas, ruang tahfidz, dan area bermain TAUD Al Futuh.',
                'category' => 'Inventaris',
                'icon' => 'bi-building',
                'accent' => 'orange',
                'action_label' => 'Tambah Ruangan',
                'columns' => ['No', 'Kode Ruang', 'Nama Ruangan', 'Kondisi'],
                'rows' => [
                    ['1', 'R-01', 'Ruang Halaqah Utama', '<span class="badge badge-taud-green">Baik</span>'],
                    ['2', 'R-02', 'Ruang Bermain Edukatif', '<span class="badge badge-taud-green">Baik</span>'],
                ],
            ],
            'inventaris-pencatatan' => [
                'title' => 'Pendataan Inventaris',
                'subtitle' => 'Daftar aset dan barang inventaris milik TAUD Al Futuh.',
                'category' => 'Inventaris',
                'icon' => 'bi-clipboard-data',
                'accent' => 'green',
                'action_label' => 'Tambah Barang',
                'columns' => ['No', 'Nama Barang', 'Ruangan', 'Jumlah', 'Kondisi'],
                'rows' => [
                    ['1', 'Meja Belajar Lipat Anak', 'Ruang Halaqah Utama', '20 Unit', '<span class="badge badge-taud-green">Baik</span>'],
                    ['2', 'Rak Buku & Mushaf', 'Ruang Halaqah Utama', '4 Unit', '<span class="badge badge-taud-green">Baik</span>'],
                ],
            ],
            'inventaris-peminjaman' => [
                'title' => 'Peminjaman Barang',
                'subtitle' => 'Pencatatan peminjaman dan pengembalian sarana TAUD Al Futuh.',
                'category' => 'Inventaris',
                'icon' => 'bi-arrow-left-right',
                'accent' => 'orange',
                'action_label' => 'Catat Peminjaman',
                'columns' => ['No', 'Nama Peminjam', 'Barang', 'Tanggal Pinjam', 'Status'],
                'rows' => [
                    ['1', 'Ustadzah Fatimah', 'Speaker Portable Muraja\'ah', '05 Des 2026', '<span class="badge badge-taud-green">Dikembalikan</span>'],
                ],
            ],
            'erapor' => [
                'title' => 'E-Rapor TAUD Al Futuh',
                'subtitle' => 'Penilaian capaian tahfidz, adab, perkembangan anak, dan cetak rapor santri.',
                'category' => 'Penilaian',
                'icon' => 'bi-award',
                'accent' => 'orange',
                'action_label' => 'Cetak Rekap E-Rapor',
                'columns' => ['No', 'Nama Santri', 'Halaqah', 'Target Hafalan', 'Status Rapor'],
                'rows' => [
                    ['1', 'Ahmad Zayd Al-Fatih', 'Halaqah Umar', 'Juz 30 (50%)', '<span class="badge badge-taud-green">Siap Cetak</span>'],
                    ['2', 'Aisyah Humaira', 'Halaqah Abu Bakar', 'Juz 30 (35%)', '<span class="badge badge-taud-orange">Draft</span>'],
                ],
            ],
            'berita' => [
                'title' => 'Berita Publik TAUD',
                'subtitle' => 'Kelola artikel kegiatan, prestasi santri, dan pengumuman pada landing page TAUD.',
                'category' => 'Kelola Konten',
                'icon' => 'bi-newspaper',
                'accent' => 'green',
                'action_label' => 'Tulis Berita Baru',
                'columns' => ['No', 'Judul Berita', 'Tanggal Publikasi', 'Status'],
                'rows' => [
                    ['1', 'Munaqosyah Tahfidz Juz 30 Semester Ganjil', '02 Des 2026', '<span class="badge badge-taud-green">Publish</span>'],
                    ['2', 'Kegiatan Outing Class & Tadabbur Alam', '20 Nov 2026', '<span class="badge badge-taud-green">Publish</span>'],
                ],
            ],
            'parenting' => [
                'title' => 'Ruang Edukasi Orang Tua',
                'subtitle' => 'Materi parenting Islami dan panduan muraja\'ah di rumah untuk wali santri.',
                'category' => 'Kelola Konten',
                'icon' => 'bi-journal-richtext',
                'accent' => 'orange',
                'action_label' => 'Tambah Materi Parenting',
                'columns' => ['No', 'Judul Materi', 'Kategori', 'Tanggal Unggah'],
                'rows' => [
                    ['1', 'Tips Mendampingi Anak Menghafal Al-Qur\'an di Rumah', 'Tahfidz Keluarga', '01 Des 2026'],
                ],
            ],
            'absensi-guru' => [
                'title' => 'Absensi Guru & Ustadzah',
                'subtitle' => 'Rekap kehadiran harian pendidik dan tenaga kependidikan TAUD Al Futuh.',
                'category' => 'Kepegawaian',
                'icon' => 'bi-person-check',
                'accent' => 'green',
                'action_label' => 'Catat Absensi Guru',
                'columns' => ['No', 'Nama Ustadzah', 'Tanggal', 'Jam Datang', 'Status'],
                'rows' => [
                    ['1', 'Ustadzah Aminah, S.Pd', 'Hari Ini', '06:45 WIB', '<span class="badge badge-taud-green">Hadir</span>'],
                    ['2', 'Ustadzah Fatimah', 'Hari Ini', '06:50 WIB', '<span class="badge badge-taud-green">Hadir</span>'],
                ],
            ],
            'ppdb' => [
                'title' => 'PPDB TAUD Al Futuh',
                'subtitle' => 'Verifikasi pendaftar santri baru dari formulir PPDB online TAUD.',
                'category' => 'Penerimaan Santri',
                'icon' => 'bi-person-plus',
                'accent' => 'orange',
                'action_label' => 'Filter Pendaftar',
                'columns' => ['No', 'No. Daftar', 'Nama Calon Santri', 'Nama Wali', 'Status'],
                'rows' => [
                    ['1', 'PPDB-TAUD-01', 'Muhammad Al-Faruq', 'Bapak Yusuf', '<span class="badge badge-taud-orange">Menunggu Verifikasi</span>'],
                    ['2', 'PPDB-TAUD-02', 'Maryam Azzahra', 'Ibu Salma', '<span class="badge badge-taud-green">Diterima</span>'],
                ],
            ],
            'keuangan-komite' => [
                'title' => 'Keuangan Komite TAUD',
                'subtitle' => 'Pengelolaan dana komite, infaq kegiatan, dan transparansi anggaran bersama wali santri.',
                'category' => 'Keuangan Komite',
                'icon' => 'bi-cash-coin',
                'accent' => 'green',
                'action_label' => 'Catat Kas Komite',
                'columns' => ['No', 'Tanggal', 'Uraian Kegiatan', 'Masuk / Keluar', 'Nominal'],
                'rows' => [
                    ['1', '04 Des 2026', 'Iuran Komite Bulanan Wali Santri', '<span class="badge badge-taud-green">Masuk</span>', 'Rp 950.000'],
                ],
            ],
        ];
    }
}
