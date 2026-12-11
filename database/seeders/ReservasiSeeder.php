<?php

namespace Database\Seeders;

use App\Models\Kamar;
use App\Models\Reservasi;
use App\Models\ReservasiDetail;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::where('email', 'user@indigo.test')->first();

        $contoh = [
            ['kode' => 'IND-SEED-001', 'status' => 'menunggu',     'mulai' => 7,   'malam' => 2, 'kamar' => [['Standard King - City View', 1]]],
            ['kode' => 'IND-SEED-002', 'status' => 'dikonfirmasi', 'mulai' => 3,   'malam' => 3, 'kamar' => [['Premium King - City View', 1], ['Standard Twin - City View', 1]]],
            ['kode' => 'IND-SEED-003', 'status' => 'selesai',      'mulai' => -12, 'malam' => 2, 'kamar' => [['Suite King - City View', 1]]],
            ['kode' => 'IND-SEED-004', 'status' => 'dibatalkan',   'mulai' => -5,  'malam' => 1, 'kamar' => [['Family Suite - 2 Bedrooms', 1]]],
        ];

        foreach ($contoh as $data) {
            $checkIn = now()->addDays($data['mulai'])->startOfDay();
            $checkOut = $checkIn->copy()->addDays($data['malam']);

            $reservasi = Reservasi::create([
                'user_id' => $user->id,
                'kode' => $data['kode'],
                'nama_tamu' => $user->name,
                'telepon' => '081234567890',
                'check_in' => $checkIn,
                'check_out' => $checkOut,
                'jumlah_malam' => $data['malam'],
                'total' => 0,
                'status' => $data['status'],
                'catatan' => null,
            ]);

            $total = 0;

            foreach ($data['kamar'] as [$namaKamar, $jumlah]) {
                $kamar = Kamar::where('nama_kamar', $namaKamar)->first();
                $subtotal = $kamar->harga * $jumlah * $data['malam'];
                $total += $subtotal;

                ReservasiDetail::create([
                    'reservasi_id' => $reservasi->id,
                    'kamar_id' => $kamar->id,
                    'nama_kamar' => $kamar->nama_kamar,
                    'harga' => $kamar->harga,
                    'jumlah_kamar' => $jumlah,
                    'subtotal' => $subtotal,
                ]);

                if ($reservasi->masihAktif()) {
                    $kamar->decrement('stok', $jumlah);
                }
            }

            $reservasi->update(['total' => $total]);
        }
    }
}
