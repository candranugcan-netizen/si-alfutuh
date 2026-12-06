<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudMateriParenting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MateriParentingController extends Controller
{
    public function index()
    {
        $tableReady = Schema::hasTable('taud_materi_parenting');
        $materi = $tableReady ? TaudMateriParenting::latest()->get() : collect();

        return view('taud.admin.parenting', compact('tableReady', 'materi'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'tipe' => ['required', 'in:pdf,video'],
            'file_pdf' => ['required_if:tipe,pdf', 'nullable', 'mimes:pdf,PDF', 'max:20480'],
            'link_youtube' => ['required_if:tipe,video', 'nullable', 'url'],
        ]);

        $data = [
            'judul' => $request->judul,
            'deskripsi' => $request->deskripsi,
            'tipe' => $request->tipe,
            'file_pdf' => null,
            'link_youtube' => null,
        ];

        if ($request->tipe === 'pdf' && $request->hasFile('file_pdf')) {
            $file = $request->file('file_pdf');
            $namaAsli = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $namaFile = 'taud_' . time() . '_parenting_' . Str::slug($namaAsli) . '.pdf';
            $pathTujuan = Storage::disk('public')->path('taud_materi_parenting');
            if (!File::exists($pathTujuan)) {
                File::makeDirectory($pathTujuan, 0755, true);
            }
            $file->move($pathTujuan, $namaFile);
            $data['file_pdf'] = $namaFile;
        }

        if ($request->tipe === 'video' && $request->link_youtube) {
            preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->link_youtube, $match);
            $data['link_youtube'] = $match[1] ?? null;
        }

        TaudMateriParenting::create($data);

        return redirect()->route('taud.admin.parenting.index')
            ->with('success', 'Materi parenting TAUD berhasil ditambahkan.');
    }

    public function destroy(TaudMateriParenting $parenting)
    {
        if ($parenting->tipe === 'pdf' && $parenting->file_pdf) {
            $pathFile = Storage::disk('public')->path('taud_materi_parenting/' . $parenting->file_pdf);
            if (File::exists($pathFile)) {
                File::delete($pathFile);
            }
        }

        $parenting->delete();

        return redirect()->route('taud.admin.parenting.index')
            ->with('success', 'Materi parenting TAUD berhasil dihapus.');
    }
}
