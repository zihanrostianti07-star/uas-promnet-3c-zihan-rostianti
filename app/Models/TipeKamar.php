<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';

    protected $fillable = ['nama_tipe', 'deskripsi'];

    // Satu tipe memiliki banyak kamar
    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class, 'tipe_kamar_id');
    }
}
