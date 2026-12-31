<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;


class BeritaController extends Controller
{
    public function index()
    {
        $berita = Berita::latest()->get();
        return view('berita.index', compact('berita'));
    }

    public function create()
    {
        return view('berita.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'gambar' => 'image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required'
        ]);

        $namaGambar = null;
        if ($request->hasFile('gambar')) {
        $gambar = $request->file('gambar');
        $namaGambar = time() . '_' . $gambar->getClientOriginalName();

        // GANTI NAMA FOLDER MENJADI 'uploads/berita'
        $pathTujuan = Storage::disk('public')->path('berita');

            if (!file_exists($pathTujuan)) {
                mkdir($pathTujuan, 0755, true);
            }

            $gambar->move($pathTujuan, $namaGambar);
    }

        Berita::create([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
            'status' => $request->status,
            'user_id' => Auth::id(),
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $berita = Berita::findOrFail($id);
        return view('berita.edit', compact('berita'));
    }

    public function update(Request $request, $id)
    {
        $berita = Berita::findOrFail($id);

        $request->validate([
            'judul' => 'required',
            'konten' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'required|in:Publish,Draft',
        ]);

        $namaGambar = $berita->gambar;
        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $namaGambarBaru = time() . '_' . $gambar->getClientOriginalName();
            $pathTujuan = Storage::disk('public')->path('berita');

            if (!file_exists($pathTujuan)) {
                mkdir($pathTujuan, 0755, true);
            }

            $gambar->move($pathTujuan, $namaGambarBaru);

            if ($berita->gambar) {
                $pathLama = Storage::disk('public')->path('berita/' . $berita->gambar);
                if (file_exists($pathLama)) {
                    unlink($pathLama);
                }
            }

            $namaGambar = $namaGambarBaru;
        }

        $berita->update([
            'judul' => $request->judul,
            'slug' => Str::slug($request->judul),
            'konten' => $request->konten,
            'gambar' => $namaGambar,
            'status' => $request->status,
        ]);

        return redirect()->route('berita.index')->with('success', 'Berita berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $berita = Berita::findOrFail($id);

        // GANTI PATH MENJADI 'uploads/berita'
        $pathGambar = Storage::disk('public')->path('berita/' . $berita->gambar);

        if ($berita->gambar && file_exists($pathGambar)) {
            unlink($pathGambar);
        }

        $berita->delete();

        return redirect()->route('berita.index')->with('success', 'Berita berhasil dihapus!');
    }
}
