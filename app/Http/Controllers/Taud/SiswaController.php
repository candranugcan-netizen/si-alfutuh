<?php

namespace App\Http\Controllers\Taud;

use App\Http\Controllers\Controller;
use App\Models\OrangTua;
use App\Models\TaudKelas;
use App\Models\TaudSiswa;
use App\Models\TaudTahunAkademik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $tableReady = Schema::hasTable('taud_siswa')
            && Schema::hasTable('taud_kelas')
            && Schema::hasTable('taud_tahun_akademik');

        $tahunAkademikList = Schema::hasTable('taud_tahun_akademik')
            ? TaudTahunAkademik::orderByDesc('tahun_mulai')->get()
            : collect();
        $activeTA = TaudTahunAkademik::getActive();
        $kelasList = Schema::hasTable('taud_kelas')
            ? TaudKelas::orderBy('nama_kelas')->get()
            : collect();

        $siswas = collect();
        if ($tableReady) {
            $query = TaudSiswa::with(['kelas', 'tahunAkademik', 'orangTua.user']);

            if ($request->filled('status_siswa')) {
                $query->where('status_siswa', $request->status_siswa);
            }
            if ($request->filled('taud_kelas_id')) {
                $query->where('taud_kelas_id', $request->taud_kelas_id);
            }
            if ($request->filled('taud_tahun_akademik_id')) {
                $query->where('taud_tahun_akademik_id', $request->taud_tahun_akademik_id);
            }
            if ($request->filled('search')) {
                $s = $request->search;
                $query->where(function ($q) use ($s) {
                    $q->where('nama_siswa', 'like', "%{$s}%")
                      ->orWhere('nis', 'like', "%{$s}%")
                      ->orWhere('nama_wali', 'like', "%{$s}%");
                });
            }

            $siswas = $query->latest()->paginate(12)->withQueryString();
        }

        return view('taud.admin.siswa', compact(
            'tableReady',
            'siswas',
            'kelasList',
            'tahunAkademikList',
            'activeTA'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'taud_tahun_akademik_id' => ['nullable', 'exists:taud_tahun_akademik,id'],
            'taud_kelas_id' => ['nullable', 'exists:taud_kelas,id'],
            'nis' => ['nullable', 'string', 'max:50', 'unique:taud_siswa,nis'],
            'nama_siswa' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'nama_wali' => ['required', 'string', 'max:150'],
            'email_ortu' => ['required', 'email', 'max:150'],
            'no_hp_wali' => ['nullable', 'string', 'max:30'],
            'agama' => ['nullable', 'string', 'max:30'],
            'anak_ke' => ['nullable', 'string', 'max:20'],
            'nominal_spp' => ['nullable', 'integer', 'min:0'],
            'status_siswa' => ['required', Rule::in(['Aktif', 'Lulus', 'Keluar'])],
            'foto_anak' => ['nullable', 'image', 'max:5120'],
            'akta_kelahiran' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'kartu_keluarga' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            // 1. Cek / buat akun login Orang Tua berdasarkan email (mendukung kakak-adik)
            $user = User::where('email', $validated['email_ortu'])->first();
            if (!$user) {
                $user = User::create([
                    'name' => $validated['nama_wali'],
                    'email' => $validated['email_ortu'],
                    'password' => Hash::make('ortu123'),
                ]);
                $user->assignRole('Orang Tua');
            }

            // 2. Ambil / buat profil Orang Tua
            $orangTua = OrangTua::where('user_id', $user->id)->first();
            if (!$orangTua) {
                $orangTua = OrangTua::create([
                    'user_id' => $user->id,
                    'nama_wali' => $validated['nama_wali'],
                    'no_hp' => $validated['no_hp_wali'] ?? '-',
                ]);
            }

            // 3. Tentukan Tahun Akademik
            if (empty($validated['taud_tahun_akademik_id'])) {
                $ta = TaudTahunAkademik::getActive();
            } else {
                $ta = TaudTahunAkademik::find($validated['taud_tahun_akademik_id']);
            }

            $siswa = TaudSiswa::create([
                'taud_tahun_akademik_id' => $ta?->id,
                'taud_kelas_id' => $validated['taud_kelas_id'] ?? null,
                'orang_tua_id' => $orangTua->id,
                'nis' => $validated['nis'] ?? null,
                'nama_siswa' => $validated['nama_siswa'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $validated['no_hp_wali'] ?? null,
                'agama' => ($validated['agama'] ?? null) ?: 'Islam',
                'anak_ke' => $validated['anak_ke'] ?? null,
                'nominal_spp' => $validated['nominal_spp'] ?? 0,
                'status_siswa' => $validated['status_siswa'],
                'tahun_masuk' => $ta?->tahun_ajaran,
            ]);

            // 4. Upload dokumen jika ada
            $dokumen = $this->handleDocuments($request);
            if (!empty($dokumen)) {
                $siswa->update($dokumen);
            }
        });

        return redirect()->route('taud.admin.siswa.index')
            ->with('success', 'Data Santri TAUD & Akun Login Orang Tua berhasil disimpan.');
    }

    public function update(Request $request, TaudSiswa $siswa)
    {
        $validated = $request->validate([
            'taud_tahun_akademik_id' => ['nullable', 'exists:taud_tahun_akademik,id'],
            'taud_kelas_id' => ['nullable', 'exists:taud_kelas,id'],
            'nis' => ['nullable', 'string', 'max:50', Rule::unique('taud_siswa', 'nis')->ignore($siswa->id)],
            'nama_siswa' => ['required', 'string', 'max:150'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'nama_wali' => ['required', 'string', 'max:150'],
            'email_ortu' => ['required', 'email', 'max:150'],
            'no_hp_wali' => ['nullable', 'string', 'max:30'],
            'agama' => ['nullable', 'string', 'max:30'],
            'anak_ke' => ['nullable', 'string', 'max:20'],
            'nominal_spp' => ['nullable', 'integer', 'min:0'],
            'status_siswa' => ['required', Rule::in(['Aktif', 'Lulus', 'Keluar'])],
            'foto_anak' => ['nullable', 'image', 'max:5120'],
            'akta_kelahiran' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'kartu_keluarga' => ['nullable', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        DB::transaction(function () use ($request, $siswa, $validated) {
            $ta = !empty($validated['taud_tahun_akademik_id'])
                ? TaudTahunAkademik::find($validated['taud_tahun_akademik_id'])
                : $siswa->tahunAkademik;

            // Sinkronkan atau buat relasi akun Orang Tua
            $orangTua = $siswa->orangTua;
            if ($orangTua) {
                $orangTua->update([
                    'nama_wali' => $validated['nama_wali'],
                    'no_hp' => $validated['no_hp_wali'] ?? $orangTua->no_hp,
                ]);
                if ($orangTua->user) {
                    $emailTaken = User::where('email', $validated['email_ortu'])
                        ->where('id', '!=', $orangTua->user->id)
                        ->exists();
                    if (!$emailTaken) {
                        $orangTua->user->update([
                            'name' => $validated['nama_wali'],
                            'email' => $validated['email_ortu'],
                        ]);
                    }
                }
            } else {
                $user = User::where('email', $validated['email_ortu'])->first();
                if (!$user) {
                    $user = User::create([
                        'name' => $validated['nama_wali'],
                        'email' => $validated['email_ortu'],
                        'password' => Hash::make('ortu123'),
                    ]);
                    $user->assignRole('Orang Tua');
                }
                $orangTua = OrangTua::firstOrCreate(
                    ['user_id' => $user->id],
                    ['nama_wali' => $validated['nama_wali'], 'no_hp' => $validated['no_hp_wali'] ?? '-']
                );
            }

            $updateData = [
                'taud_tahun_akademik_id' => $ta?->id,
                'taud_kelas_id' => $validated['taud_kelas_id'] ?? null,
                'orang_tua_id' => $orangTua->id,
                'nis' => $validated['nis'] ?? null,
                'nama_siswa' => $validated['nama_siswa'],
                'jenis_kelamin' => $validated['jenis_kelamin'],
                'tempat_lahir' => $validated['tempat_lahir'] ?? null,
                'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
                'nama_wali' => $validated['nama_wali'],
                'no_hp_wali' => $validated['no_hp_wali'] ?? null,
                'agama' => ($validated['agama'] ?? null) ?: 'Islam',
                'anak_ke' => $validated['anak_ke'] ?? null,
                'nominal_spp' => $validated['nominal_spp'] ?? 0,
                'status_siswa' => $validated['status_siswa'],
                'tahun_masuk' => $ta?->tahun_ajaran,
            ];

            $dokumen = $this->handleDocuments($request, $siswa);
            if (!empty($dokumen)) {
                $updateData = array_merge($updateData, $dokumen);
            }

            $siswa->update($updateData);
        });

        return redirect()->route('taud.admin.siswa.index')
            ->with('success', 'Data Santri TAUD & Akun Orang Tua berhasil diperbarui.');
    }

    public function destroy(TaudSiswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('taud.admin.siswa.index')
            ->with('success', 'Data Santri TAUD berhasil dihapus.');
    }

    private function handleDocuments(Request $request, ?TaudSiswa $existing = null): array
    {
        $manager = new ImageManager(new Driver());
        $fields = ['foto_anak', 'akta_kelahiran', 'kartu_keluarga'];
        $saved = [];

        foreach ($fields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $ext = strtolower($file->getClientOriginalExtension());
                $filename = 'taud_' . time() . '_' . $field . '_' . uniqid() . '.' . $ext;

                if ($existing && $existing->$field && Storage::disk('public')->exists('dokumen_siswa/' . $existing->$field)) {
                    Storage::disk('public')->delete('dokumen_siswa/' . $existing->$field);
                }

                if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                    $img = $manager->read($file);
                    $img->scaleDown(width: 1200);
                    Storage::disk('public')->put('dokumen_siswa/' . $filename, $img->toJpeg(75));
                } else {
                    $file->storeAs('dokumen_siswa', $filename, 'public');
                }

                $saved[$field] = $filename;
            }
        }

        return $saved;
    }
}
