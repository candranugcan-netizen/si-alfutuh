<?php

namespace Database\Seeders;

use App\Models\Komite;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TaudKomiteSeeder extends Seeder
{
    /**
     * Membuat akun Komite TAUD secara aman tanpa menimpa data yang sudah ada.
     */
    public function run(): void
    {
        Role::firstOrCreate(['name' => 'Komite', 'guard_name' => 'web']);

        $komiteTaudPassword = config('services.seed_passwords.komite_taud') ?? env('SEED_KOMITE_TAUD_PASSWORD');
        if (empty($komiteTaudPassword)) {
            throw new \RuntimeException('SEED_KOMITE_TAUD_PASSWORD belum diatur di file .env.');
        }

        $user = User::firstOrCreate(
            ['email' => 'komitetaud@alfutuh.com'],
            [
                'name' => 'Komite TAUD Al Futuh',
                'password' => Hash::make($komiteTaudPassword),
            ]
        );

        if (!$user->hasRole('Komite')) {
            $user->assignRole('Komite');
        }

        Komite::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_komite' => 'Komite TAUD Al Futuh',
                'jabatan' => 'Pengurus Komite TAUD',
                'periode' => date('Y') . '/' . (date('Y') + 1),
            ]
        );
    }
}
