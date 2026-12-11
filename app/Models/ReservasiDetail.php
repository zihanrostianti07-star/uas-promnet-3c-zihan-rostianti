<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReservasiDetail extends Model
{
    protected $table = 'reservasi_detail';

    protected $fillable = [
        'reservasi_id',
        'kamar_id',
        'nama_kamar',
        'harga',
        'jumlah_kamar',
        'subtotal',
    ];

    public function reservasi(): BelongsTo
    {
        return $this->belongsTo(Reservasi::class, 'reservasi_id');
    }

    // kamar bisa null jika admin menghapus kamar (riwayat tetap aman lewat kolom nama_kamar)
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'kamar_id');
    }
}
