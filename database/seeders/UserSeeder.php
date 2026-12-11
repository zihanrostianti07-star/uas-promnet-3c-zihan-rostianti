<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun resepsionis / pengelola hotel (admin)
        User::create([
            'name' => 'Admin Indigo',
            'email' => 'admin@indigo.test',
            'password' => 'password', // otomatis di-hash oleh cast 'hashed' pada Model User
            'role' => 'admin',
        ]);

        // Akun tamu (user biasa)
        User::create([
            'name' => 'Siti Pengunjung',
            'email' => 'user@indigo.test',
            'password' => 'password',
            'role' => 'user',
        ]);
    }
}
