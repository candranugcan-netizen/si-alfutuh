<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Komite;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Membuat daftar Role
        $roles = ['Super Admin', 'Kepala Sekolah', 'Guru', 'Bendahara', 'Tata Usaha', 'Orang Tua', 'Komite'];
        foreach ($roles as $role) {
            Role::findOrCreate($role);
        }

        // 2. Membuat Akun Admin Utama
        $admin1Password = config('services.seed_passwords.admin1') ?? env('SEED_ADMIN1_PASSWORD');
        if (empty($admin1Password)) {
            throw new \RuntimeException('SEED_ADMIN1_PASSWORD belum diatur di file .env.');
        }

        $admin1 = User::firstOrCreate(
            ['email' => 'admin@alfutuh.com'],
            [
                'name' => 'Admin RA Al Futuh',
                'password' => Hash::make($admin1Password),
            ]
        );
        $admin1->assignRole('Super Admin');

        // 3. Membuat Akun Admin Kedua
        $admin2Password = config('services.seed_passwords.admin2') ?? env('SEED_ADMIN2_PASSWORD');
        if (empty($admin2Password)) {
            throw new \RuntimeException('SEED_ADMIN2_PASSWORD belum diatur di file .env.');
        }

        $admin2 = User::firstOrCreate(
            ['email' => 'admin2@alfutuh.com'],
            [
                'name' => 'Admin RA Al Futuh 2',
                'password' => Hash::make($admin2Password),
            ]
        );
        $admin2->assignRole('Super Admin');

        // 4. [BARU] Membuat Akun Komite Utama
        $komitePassword = config('services.seed_passwords.komite_ra') ?? env('SEED_KOMITE_PASSWORD');
        if (empty($komitePassword)) {
            throw new \RuntimeException('SEED_KOMITE_PASSWORD belum diatur di file .env.');
        }

        $userKomite = User::firstOrCreate(
            ['email' => 'komite@alfutuh.com'],
            [
                'name' => 'Pengurus Komite RA',
                'password' => Hash::make($komitePassword),
            ]
        );
        $userKomite->assignRole('Komite');

        Komite::firstOrCreate(
            ['user_id' => $userKomite->id],
            [
                'nama_komite' => 'Pengurus Komite RA',
                'jabatan' => 'Bendahara Komite',
                'periode' => date('Y') . '/' . (date('Y') + 1),
            ]
        );
    }
}
