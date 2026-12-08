<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Berita;
use App\Models\TaudBerita;
use Illuminate\Support\Facades\Schema;

class FrontController extends Controller
{
    public function portal()
    {
        return view('portal');
    }

    public function ra()
    {
        // Ambil 3 berita terbaru yang berstatus Publish
        $beritaTerbaru = Berita::with('penulis')
                        ->where('status', 'Publish')
                        ->latest()
                        ->take(3)
                        ->get();

        return view('welcome', compact('beritaTerbaru'));
    }

    public function taud()
    {
        $beritaFolder = 'taud_berita';
        $beritaTerbaru = Schema::hasTable('taud_berita')
            ? TaudBerita::with('penulis')
                ->where('status', 'Publish')
                ->latest()
                ->take(3)
                ->get()
            : collect();

        return view('taud.landing', compact('beritaTerbaru', 'beritaFolder'));
    }

    public function academy()
    {
        return view('academy.landing');
    }

    public function semuaBeritaTaud()
    {
        $allBerita = Schema::hasTable('taud_berita')
            ? TaudBerita::where('status', 'Publish')->latest()->paginate(9)
            : collect();

        return view('kabar-sekolah.index', compact('allBerita'));
    }

    public function index()
    {
        return $this->ra();
    }

    public function semuaBerita()
    {
        // Menggunakan paginate(9) agar jika ada ratusan berita, otomatis terbagi per 9 data per halaman
        $allBerita = Berita::latest()->paginate(9);

        return view('kabar-sekolah.index', compact('allBerita'));
    }
}
