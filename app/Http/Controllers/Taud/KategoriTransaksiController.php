<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudKategoriTransaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KategoriTransaksiController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('taud_kategori_transaksi');
        $kategori = $tableReady
            ? TaudKategoriTransaksi::withCount('transaksi')->orderBy('jenis')->orderBy('nama_kategori')->get()
            : collect();

        return view('taud.admin.keuangan_kategori', compact('tableReady', 'kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['Pemasukan', 'Pengeluaran'])],
            'deskripsi' => ['nullable', 'string'],
        ]);

        TaudKategoriTransaksi::create($validated);

        return redirect()->route('taud.admin.keuangan.kategori.index')
            ->with('success', 'Kategori transaksi TAUD berhasil ditambahkan.');
    }

    public function update(Request $request, TaudKategoriTransaksi $kategori)
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['Pemasukan', 'Pengeluaran'])],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $kategori->update($validated);

        return redirect()->route('taud.admin.keuangan.kategori.index')
            ->with('success', 'Kategori transaksi TAUD berhasil diperbarui.');
    }

    public function destroy(TaudKategoriTransaksi $kategori)
    {
        if ($kategori->transaksi()->exists()) {
            return redirect()->route('taud.admin.keuangan.kategori.index')
                ->with('error', 'Kategori tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $kategori->delete();

        return redirect()->route('taud.admin.keuangan.kategori.index')
            ->with('success', 'Kategori transaksi TAUD berhasil dihapus.');
    }
}
