<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\TaudGuru;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class GuruController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_guru');
        $gurus = collect();

        if ($tableReady) {
            $query = TaudGuru::query();
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('nama_guru', 'like', "%{$s}%")
                      ->orWhere('nik', 'like', "%{$s}%")
                      ->orWhere('jabatan', 'like', "%{$s}%");
                });
            }
            $gurus = $query->orderBy('nama_guru')->get();
        }

        return view('taud.admin.guru', compact('tableReady', 'gurus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['nullable', 'string', 'max:50'],
            'nama_guru' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif', true);
        TaudGuru::create($validated);

        return redirect()->route('taud.admin.guru.index')
            ->with('success', 'Data Guru / Ustadzah TAUD berhasil ditambahkan.');
    }

    public function update(Request $request, TaudGuru $guru)
    {
        $validated = $request->validate([
            'nik' => ['nullable', 'string', 'max:50'],
            'nama_guru' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'no_hp' => ['nullable', 'string', 'max:30'],
            'alamat' => ['nullable', 'string'],
        ]);

        $validated['status_aktif'] = $request->boolean('status_aktif');
        $guru->update($validated);

        return redirect()->route('taud.admin.guru.index')
            ->with('success', 'Data Guru / Ustadzah TAUD berhasil diperbarui.');
    }

    public function destroy(TaudGuru $guru)
    {
        $guru->delete();

        return redirect()->route('taud.admin.guru.index')
            ->with('success', 'Data Guru / Ustadzah TAUD berhasil dihapus.');
    }
}
