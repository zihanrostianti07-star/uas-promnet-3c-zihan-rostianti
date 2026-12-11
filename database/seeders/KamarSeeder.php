<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\TipeKamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
   
    public function run(): void
    {
        $fasilitasDasar = 'AC, Wi-Fi gratis, TV layar datar, Minibar, Kulkas, Kamar mandi pribadi, Area kerja, Brankas, Non-smoking';

        $daftarKamar = [
            [
                'tipe' => 'Standard',
                'nama_kamar' => 'Standard King - City View',
                'ukuran' => 33, 'kapasitas' => 2,
                'tipe_ranjang' => '1 King Bed', 'pemandangan' => 'City View',
                'harga' => 1350000, 'stok' => 12,
                'foto' => 'bawaan/standard-king-city.jpg',
                'fasilitas' => $fasilitasDasar,
                'deskripsi' => 'Kamar standar dengan satu ranjang King dan jendela besar menghadap pemandangan kota Bandung. Desain bernuansa Art Deco dengan sentuhan lokal khas Hotel Indigo.',
            ],
            [
                'tipe' => 'Standard',
                'nama_kamar' => 'Standard Twin - City View',
                'ukuran' => 33, 'kapasitas' => 2,
                'tipe_ranjang' => '2 Twin Bed', 'pemandangan' => 'City View',
                'harga' => 1350000, 'stok' => 10,
                'foto' => 'bawaan/standard-twin-city.jpg',
                'fasilitas' => $fasilitasDasar,
                'deskripsi' => 'Kamar dengan dua ranjang single, cocok untuk teman atau rekan kerja yang bepergian bersama. Menghadap pemandangan kota.',
            ],
            [
                'tipe' => 'Standard',
                'nama_kamar' => 'Standard King - Mountain View',
                'ukuran' => 33, 'kapasitas' => 2,
                'tipe_ranjang' => '1 King Bed', 'pemandangan' => 'Mountain View',
                'harga' => 1450000, 'stok' => 8,
                'foto' => 'bawaan/standard-king-mountain.jpg',
                'fasilitas' => $fasilitasDasar,
                'deskripsi' => 'Bangun pagi dengan udara sejuk dan pemandangan pegunungan kawasan Dago Pakar langsung dari kamar.',
            ],
            [
                'tipe' => 'Premium',
                'nama_kamar' => 'Premium King - City View',
                'ukuran' => 36, 'kapasitas' => 2,
                'tipe_ranjang' => '1 King Bed', 'pemandangan' => 'City View',
                'harga' => 1750000, 'stok' => 8,
                'foto' => 'bawaan/premium-king-city.jpg',
                'fasilitas' => $fasilitasDasar . ', Bathtub',
                'deskripsi' => 'Kamar premium yang lebih luas dengan bathtub dan area duduk, menghadap pemandangan kota dari ketinggian.',
            ],
            [
                'tipe' => 'Premium',
                'nama_kamar' => 'Premium Twin - Mountain View',
                'ukuran' => 40, 'kapasitas' => 2,
                'tipe_ranjang' => '2 Twin Bed', 'pemandangan' => 'Mountain View',
                'harga' => 1850000, 'stok' => 6,
                'foto' => 'bawaan/premium-twin-mountain.jpg',
                'fasilitas' => $fasilitasDasar . ', Bathtub',
                'deskripsi' => 'Kamar premium dua ranjang single dengan pemandangan pegunungan dan ruang gerak yang lega.',
            ],
            [
                'tipe' => 'Suite',
                'nama_kamar' => 'Suite King - City View',
                'ukuran' => 46, 'kapasitas' => 3,
                'tipe_ranjang' => '1 King Bed', 'pemandangan' => 'City View',
                'harga' => 2600000, 'stok' => 4,
                'foto' => 'bawaan/suite-king-city.jpg',
                'fasilitas' => $fasilitasDasar . ', Bathtub, Ruang tamu terpisah',
                'deskripsi' => 'Suite satu kamar tidur dengan ruang tamu terpisah dan bathtub. Pilihan tepat untuk staycation romantis.',
            ],
            [
                'tipe' => 'Suite',
                'nama_kamar' => 'Corner Suite - Mountain View',
                'ukuran' => 63, 'kapasitas' => 3,
                'tipe_ranjang' => '1 King Bed', 'pemandangan' => 'Mountain View',
                'harga' => 3400000, 'stok' => 2,
                'foto' => 'bawaan/corner-suite-mountain.jpg',
                'fasilitas' => $fasilitasDasar . ', Bathtub, Ruang tamu terpisah, Jendela sudut panorama',
                'deskripsi' => 'Suite sudut terluas dengan jendela panorama menghadap pegunungan. Ruang tamu dan kamar tidur dipisahkan untuk privasi maksimal.',
            ],
            [
                'tipe' => 'Family Suite',
                'nama_kamar' => 'Family Suite - 2 Bedrooms',
                'ukuran' => 46, 'kapasitas' => 5,
                'tipe_ranjang' => '2 Twin Bed', 'pemandangan' => 'City View',
                'harga' => 3000000, 'stok' => 3,
                'foto' => 'bawaan/family-suite.jpg',
                'fasilitas' => $fasilitasDasar . ', Bathtub, Akses kids club gratis',
                'deskripsi' => 'Suite keluarga untuk hingga 5 tamu. Anak-anak bisa bermain di kids club gratis dan kolam renang anak.',
            ],
        ];

        foreach ($daftarKamar as $data) {
            $tipeId = TipeKamar::where('nama_tipe', $data['tipe'])->value('id');
            unset($data['tipe']);

            Kamar::create($data + ['tipe_kamar_id' => $tipeId]);
        }
    }
}
