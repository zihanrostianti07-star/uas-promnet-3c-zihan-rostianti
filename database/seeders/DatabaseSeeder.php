<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Urutan penting: tipe_kamar harus ada sebelum kamar,
        // dan kamar + user harus ada sebelum reservasi.
        $this->call([
            UserSeeder::class,
            TipeKamarSeeder::class,
            KamarSeeder::class,
            ReservasiSeeder::class,
        ]);
    }
}
