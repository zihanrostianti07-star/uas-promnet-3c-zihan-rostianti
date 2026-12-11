<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class TipeKamarSeeder extends Seeder
{
    public function run(): void
    {
        $daftarTipe = [
            [
                'nama_tipe' => 'Standard',
                'deskripsi' => 'Kamar nyaman untuk 2 tamu dengan pilihan ranjang King atau Twin, pemandangan kota atau pegunungan Dago Pakar.',
            ],
            [
                'nama_tipe' => 'Premium',
                'deskripsi' => 'Kamar yang lebih luas dengan area duduk dan pemandangan terbaik dari sisi resor.',
            ],
            [
                'nama_tipe' => 'Suite',
                'deskripsi' => 'Suite dengan ruang tamu terpisah, cocok untuk staycation dan perjalanan bisnis.',
            ],
            [
                'nama_tipe' => 'Family Suite',
                'deskripsi' => 'Suite luas untuk keluarga hingga 5 tamu, dekat dengan kids club dan kolam renang.',
            ],
        ];

        foreach ($daftarTipe as $tipe) {
            TipeKamar::create($tipe);
        }
    }
}
