<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudKeuanganKomite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KeuanganKomiteController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('taud_keuangan_komite');
        $transaksi = collect();
        $totalPemasukan = 0;
        $totalPengeluaran = 0;
        $saldoAkhir = 0;

        if ($tableReady) {
            $transaksi = TaudKeuanganKomite::with(['komite', 'user'])
                ->latest('tanggal')
                ->latest('id')
                ->paginate(12);

            $totalPemasukan = TaudKeuanganKomite::where('jenis_transaksi', 'pemasukan')->sum('nominal');
            $totalPengeluaran = TaudKeuanganKomite::where('jenis_transaksi', 'pengeluaran')->sum('nominal');
            $saldoAkhir = $totalPemasukan - $totalPengeluaran;
        }

        return view('taud.admin.keuangan_komite', compact(
            'tableReady',
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldoAkhir'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_transaksi' => ['required', 'in:pemasukan,pengeluaran'],
            'kategori' => ['required', 'string', 'max:50'],
            'nominal' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'bukti_nota' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
        ]);

        $namaFile = null;
        if ($request->hasFile('bukti_nota') && $request->file('bukti_nota')->isValid()) {
            $file = $request->file('bukti_nota');
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = 'taud_' . time() . '_nota_' . Str::slug($namaAsli) . '.' . $file->getClientOriginalExtension();

            $pathTujuan = Storage::disk('public')->path('taud_bukti_komite');
            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }
            $file->move($pathTujuan, $namaFile);
        }

        TaudKeuanganKomite::create([
            'komite_id' => Auth::user()->komite?->id,
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jenis_transaksi' => $request->jenis_transaksi,
            'kategori' => $request->kategori,
            'nominal' => $request->nominal,
            'keterangan' => $request->keterangan,
            'bukti_nota' => $namaFile,
        ]);

        return redirect()->route('taud.admin.keuangan-komite.index')
            ->with('success', 'Catatan keuangan komite TAUD berhasil disimpan.');
    }

    public function destroy(TaudKeuanganKomite $keuanganKomite)
    {
        if ($keuanganKomite->bukti_nota) {
            $pathFile = Storage::disk('public')->path('taud_bukti_komite/' . $keuanganKomite->bukti_nota);
            if (File::exists($pathFile)) {
                File::delete($pathFile);
            }
        }

        $keuanganKomite->delete();

        return redirect()->route('taud.admin.keuangan-komite.index')
            ->with('success', 'Transaksi komite TAUD berhasil dihapus.');
    }
}
