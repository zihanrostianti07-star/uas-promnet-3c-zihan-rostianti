<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $fillable = [
        'tipe_kamar_id',
        'nama_kamar',
        'ukuran',
        'kapasitas',
        'tipe_ranjang',
        'pemandangan',
        'harga',
        'stok',
        'fasilitas',
        'deskripsi',
        'foto',
    ];

    // Satu kamar dimiliki oleh satu tipe
    public function tipeKamar(): BelongsTo
    {
        return $this->belongsTo(TipeKamar::class, 'tipe_kamar_id');
    }

    /**
     * Accessor foto_url (seperti cover_url pada modul Pertemuan 12).
     *
     * Isi kolom foto:
     * - kosong           -> gambar placeholder
     * - bawaan/xxx.jpg   -> foto yang kamu taruh sendiri di public/img/kamar/xxx.jpg
     * - kamar/abc123.jpg -> hasil upload admin (storage/app/public/kamar)
     */
    public function getFotoUrlAttribute(): string
    {
        $placeholder = asset('img/placeholder-kamar.svg');

        if (! $this->foto) {
            return $placeholder;
        }

        if (str_starts_with($this->foto, 'bawaan/')) {
            $file = 'img/kamar/' . substr($this->foto, strlen('bawaan/'));

            return file_exists(public_path($file)) ? asset($file) : $placeholder;
        }

        return asset('storage/' . $this->foto);
    }

    // Harga dalam format Rupiah, contoh: Rp 1.350.000
    public function getHargaRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }

    // Fasilitas tersimpan sebagai teks dipisah koma -> diubah menjadi array
    public function getDaftarFasilitasAttribute(): array
    {
        if (! $this->fasilitas) {
            return [];
        }

        return array_values(array_filter(array_map('trim', explode(',', $this->fasilitas))));
    }
}
