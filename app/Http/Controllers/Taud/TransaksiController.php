<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudKategoriTransaksi;
use App\Models\TaudSiswa;
use App\Models\TaudTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_transaksi') && Schema::hasTable('taud_kategori_transaksi');
        $transaksi = collect();
        $kategori = collect();
        $kategoriPemasukan = collect();
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        $saldoAkhir = 0;

        if ($tableReady) {
            $query = TaudTransaksi::with(['kategori', 'siswa.kelas', 'sumberDana']);

            if ($request->filled('start_date') && $request->filled('end_date')) {
                $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
            }
            if ($request->filled('jenis')) {
                $query->where('jenis', $request->jenis);
            }
            if ($request->filled('taud_kategori_transaksi_id')) {
                $query->where('taud_kategori_transaksi_id', $request->taud_kategori_transaksi_id);
            }
            if ($request->filled('pos_dana')) {
                $posDana = $request->pos_dana;
                $query->where(function ($q) use ($posDana) {
                    $q->where(function ($p) use ($posDana) {
                        $p->where('jenis', 'Pemasukan')->where('taud_kategori_transaksi_id', $posDana);
                    })->orWhere(function ($p) use ($posDana) {
                        $p->where('jenis', 'Pengeluaran')->where('sumber_dana_id', $posDana);
                    });
                });
            }
            if ($request->filled('keyword')) {
                $kw = $request->keyword;
                $query->where(function ($q) use ($kw) {
                    $q->where('no_transaksi', 'like', "%{$kw}%")
                      ->orWhere('keterangan', 'like', "%{$kw}%")
                      ->orWhere('untuk_bulan', 'like', "%{$kw}%")
                      ->orWhereHas('siswa', function ($sq) use ($kw) {
                          $sq->where('nama_siswa', 'like', "%{$kw}%");
                      });
                });
            }

            if ($request->filled('pos_dana')) {
                $posDana = $request->pos_dana;
                $qIn = TaudTransaksi::where('jenis', 'Pemasukan')->where('taud_kategori_transaksi_id', $posDana);
                $qOut = TaudTransaksi::where('jenis', 'Pengeluaran')->where('sumber_dana_id', $posDana);
                if ($request->filled('start_date') && $request->filled('end_date')) {
                    $qIn->whereBetween('tanggal', [$request->start_date, $request->end_date]);
                    $qOut->whereBetween('tanggal', [$request->start_date, $request->end_date]);
                }
                $totalPemasukan = $qIn->sum('nominal');
                $totalPengeluaran = $qOut->sum('nominal');
            } else {
                $totalPemasukan = (clone $query)->where('jenis', 'Pemasukan')->sum('nominal');
                $totalPengeluaran = (clone $query)->where('jenis', 'Pengeluaran')->sum('nominal');
            }

            $saldoAkhir = $totalPemasukan - $totalPengeluaran;
            $transaksi = $query->latest('tanggal')->latest('id')->paginate(12)->withQueryString();
            $kategori = TaudKategoriTransaksi::orderBy('nama_kategori')->get();
            $kategoriPemasukan = TaudKategoriTransaksi::where('jenis', 'Pemasukan')->orderBy('nama_kategori')->get();
        }

        return view('taud.admin.keuangan_transaksi', compact(
            'tableReady',
            'transaksi',
            'kategori',
            'kategoriPemasukan',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir'
        ));
    }

    public function create()
    {
        $tableReady = Schema::hasTable('taud_transaksi') && Schema::hasTable('taud_kategori_transaksi');
        $kategori = $tableReady ? TaudKategoriTransaksi::orderBy('nama_kategori')->get() : collect();
        $kategoriPemasukan = $tableReady ? TaudKategoriTransaksi::where('jenis', 'Pemasukan')->orderBy('nama_kategori')->get() : collect();
        $siswa = Schema::hasTable('taud_siswa')
            ? TaudSiswa::with('kelas')->where('status_siswa', 'Aktif')->orderBy('nama_siswa')->get()
            : collect();

        $daftarBulan = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
        $tahunSekarang = (int) date('Y');
        // Rentang tahun bebas (2 tahun lalu s/d 5 tahun ke depan) seperti di RA, tidak terikat tahun akademik
        $daftarTahun = range($tahunSekarang - 2, $tahunSekarang + 5);

        return view('taud.admin.keuangan_transaksi_create', compact(
            'tableReady',
            'kategori',
            'kategoriPemasukan',
            'siswa',
            'daftarBulan',
            'daftarTahun'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', 'in:Pemasukan,Pengeluaran'],
            'taud_kategori_transaksi_id' => ['required', 'exists:taud_kategori_transaksi,id'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'taud_siswa_id' => ['nullable', 'exists:taud_siswa,id'],
            'untuk_bulan' => ['nullable', 'string'],
            'untuk_tahun' => ['nullable', 'string'],
            'bulan_dipilih' => ['nullable', 'array'],
            'bulan_dipilih.*' => ['string'],
            'keterangan' => ['nullable', 'string'],
            'sumber_dana_id' => ['nullable', 'exists:taud_kategori_transaksi,id'],
        ]);

        // Validasi saldo kantong dana untuk pengeluaran
        if ($request->jenis === 'Pengeluaran') {
            if ($request->filled('sumber_dana_id')) {
                $posDana = $request->sumber_dana_id;
                $saldoPos = TaudTransaksi::where('jenis', 'Pemasukan')->where('taud_kategori_transaksi_id', $posDana)->sum('nominal')
                    - TaudTransaksi::where('jenis', 'Pengeluaran')->where('sumber_dana_id', $posDana)->sum('nominal');

                if ($request->nominal > $saldoPos) {
                    return back()->withInput()->withErrors([
                        'nominal' => 'Gagal! Saldo Pos Dana terpilih tidak mencukupi (Saldo: Rp ' . number_format($saldoPos, 0, ',', '.') . ').'
                    ]);
                }
            } else {
                $saldoGlobal = TaudTransaksi::where('jenis', 'Pemasukan')->sum('nominal')
                    - TaudTransaksi::where('jenis', 'Pengeluaran')->sum('nominal');

                if ($request->nominal > $saldoGlobal) {
                    return back()->withInput()->withErrors([
                        'nominal' => 'Gagal! Saldo Kas Umum TAUD tidak mencukupi (Saldo: Rp ' . number_format($saldoGlobal, 0, ',', '.') . ').'
                    ]);
                }
            }
        }

        $tanggalFormat = date('Ymd', strtotime($request->tanggal));

        // Penanganan pembayaran SPP multi-bulan (tidak terikat tahun akademik)
        if ($request->jenis === 'Pemasukan' && $request->filled('bulan_dipilih') && is_array($request->bulan_dipilih) && count($request->bulan_dipilih) > 0) {
            if (!$request->filled('taud_siswa_id')) {
                return back()->withInput()->withErrors(['taud_siswa_id' => 'Pilih santri terlebih dahulu untuk pembayaran SPP multi-bulan.']);
            }

            $unpaidMonths = [];
            $skippedMonths = [];

            foreach ($request->bulan_dipilih as $bln) {
                $blnTrimmed = trim($bln);
                $exists = TaudTransaksi::where('taud_siswa_id', $request->taud_siswa_id)
                    ->where('taud_kategori_transaksi_id', $request->taud_kategori_transaksi_id)
                    ->where('untuk_bulan', $blnTrimmed)
                    ->exists();

                if (!$exists) {
                    $unpaidMonths[] = $blnTrimmed;
                } else {
                    $skippedMonths[] = $blnTrimmed;
                }
            }

            if (empty($unpaidMonths)) {
                return back()->withInput()->withErrors([
                    'nominal' => 'Gagal! Semua bulan yang dipilih (' . implode(', ', $skippedMonths) . ') sudah lunas sebelumnya.'
                ]);
            }

            $totalBulan = count($unpaidMonths);
            $nominalPerBulan = round($request->nominal / $totalBulan, 2);

            DB::transaction(function () use ($request, $unpaidMonths, $nominalPerBulan, $tanggalFormat) {
                foreach ($unpaidMonths as $bln) {
                    $noTransaksi = 'TRX-TAUD-' . $tanggalFormat . '-' . strtoupper(bin2hex(random_bytes(3)));
                    TaudTransaksi::create([
                        'no_transaksi' => $noTransaksi,
                        'tanggal' => $request->tanggal,
                        'jenis' => 'Pemasukan',
                        'taud_kategori_transaksi_id' => $request->taud_kategori_transaksi_id,
                        'taud_siswa_id' => $request->taud_siswa_id,
                        'untuk_bulan' => $bln,
                        'user_id' => Auth::id(),
                        'nominal' => $nominalPerBulan,
                        'keterangan' => $request->keterangan,
                        'sumber_dana_id' => null,
                    ]);
                }
            });

            $pesan = "Transaksi SPP TAUD berhasil dicatat untuk {$totalBulan} bulan (" . implode(', ', $unpaidMonths) . ')!';
            if (!empty($skippedMonths)) {
                $pesan .= ' (Dilewati karena sudah lunas: ' . implode(', ', $skippedMonths) . ').';
            }

            return redirect()->route('taud.admin.keuangan.transaksi.index')->with('success', $pesan);
        }

        // Penanganan 1 transaksi biasa / SPP 1 bulan
        $untukBulan = null;
        if ($request->jenis === 'Pemasukan' && $request->filled('untuk_bulan')) {
            $bulanInput = trim($request->untuk_bulan);
            $tahunInput = $request->filled('untuk_tahun') ? trim($request->untuk_tahun) : date('Y');
            $untukBulan = preg_match('/\b\d{4}\b/', $bulanInput) ? $bulanInput : "{$bulanInput} {$tahunInput}";

            if ($request->filled('taud_siswa_id')) {
                $exists = TaudTransaksi::where('taud_siswa_id', $request->taud_siswa_id)
                    ->where('taud_kategori_transaksi_id', $request->taud_kategori_transaksi_id)
                    ->where('untuk_bulan', $untukBulan)
                    ->exists();

                if ($exists) {
                    return back()->withInput()->withErrors([
                        'untuk_bulan' => "Gagal! Pembayaran untuk periode {$untukBulan} pada santri ini sudah tercatat lunas."
                    ]);
                }
            }
        }

        $noTransaksi = 'TRX-TAUD-' . $tanggalFormat . '-' . strtoupper(bin2hex(random_bytes(3)));

        TaudTransaksi::create([
            'no_transaksi' => $noTransaksi,
            'tanggal' => $request->tanggal,
            'jenis' => $request->jenis,
            'taud_kategori_transaksi_id' => $request->taud_kategori_transaksi_id,
            'sumber_dana_id' => $request->jenis === 'Pengeluaran' ? $request->sumber_dana_id : null,
            'taud_siswa_id' => $request->taud_siswa_id,
            'untuk_bulan' => $untukBulan,
            'user_id' => Auth::id(),
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('taud.admin.keuangan.transaksi.index')
            ->with('success', "Transaksi {$noTransaksi} berhasil dicatat.");
    }

    public function destroy(TaudTransaksi $transaksi)
    {
        $transaksi->delete();

        return redirect()->route('taud.admin.keuangan.transaksi.index')
            ->with('success', 'Transaksi TAUD berhasil dihapus.');
    }

    /**
     * AJAX: Ambil nominal SPP santri dan daftar bulan yang sudah dibayar (lintas tahun)
     */
    public function getSppSantri($id)
    {
        $siswa = TaudSiswa::findOrFail($id);
        $sppKategoriIds = TaudKategoriTransaksi::where('nama_kategori', 'like', '%SPP%')->pluck('id');

        $paidMonths = TaudTransaksi::where('taud_siswa_id', $id)
            ->whereIn('taud_kategori_transaksi_id', $sppKategoriIds)
            ->whereNotNull('untuk_bulan')
            ->pluck('untuk_bulan')
            ->toArray();

        return response()->json([
            'nominal_spp' => (int) ($siswa->nominal_spp ?? 0),
            'paid_months' => $paidMonths,
        ]);
    }
}
