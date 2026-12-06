<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudBerita;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BeritaController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('taud_berita');
        $berita = $tableReady ? TaudBerita::with('penulis')->latest()->get() : collect();

        return view('taud.admin.berita', compact('tableReady', 'berita'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'status' => ['required', 'in:Publish,Draft'],
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            $gambar = $request->file('gambar');
            $namaGambar = 'taud_' . time() . '_' . Str::slug(pathinfo($gambar->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gambar->getClientOriginalExtension();
            $pathTujuan = Storage::disk('public')->path('taud_berita');
            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }
            $gambar->move($pathTujuan, $namaGambar);
        }

        TaudBerita::create([
            'user_id' => Auth::id(),
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
            'status' => $request->status,
        ]);

        return redirect()->route('taud.admin.berita.index')
            ->with('success', 'Berita TAUD berhasil ditambahkan.');
    }

    public function update(Request $request, TaudBerita $beritum)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'konten' => ['required', 'string'],
            'gambar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'status' => ['required', 'in:Publish,Draft'],
        ]);

        $namaGambar = $beritum->gambar;
        if ($request->hasFile('gambar') && $request->file('gambar')->isValid()) {
            if ($namaGambar) {
                $oldPath = Storage::disk('public')->path('taud_berita/' . $namaGambar);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }
            $gambar = $request->file('gambar');
            $namaGambar = 'taud_' . time() . '_' . Str::slug(pathinfo($gambar->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $gambar->getClientOriginalExtension();
            $pathTujuan = Storage::disk('public')->path('taud_berita');
            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }
            $gambar->move($pathTujuan, $namaGambar);
        }

        $beritum->update([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
            'status' => $request->status,
        ]);

        return redirect()->route('taud.admin.berita.index')
            ->with('success', 'Berita TAUD berhasil diperbarui.');
    }

    public function destroy(TaudBerita $beritum)
    {
        if ($beritum->gambar) {
            $pathGambar = Storage::disk('public')->path('taud_berita/' . $beritum->gambar);
            if (File::exists($pathGambar)) {
                File::delete($pathGambar);
            }
        }

        $beritum->delete();

        return redirect()->route('taud.admin.berita.index')
            ->with('success', 'Berita TAUD berhasil dihapus.');
    }
}
