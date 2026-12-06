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

        $user = User::firstOrCreate(
            ['email' => 'komitetaud@alfutuh.com'],
            [
                'name' => 'Komite TAUD Al Futuh',
                'password' => Hash::make('alfutuh123'),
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
