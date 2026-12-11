<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'user_id',
        'kode',
        'nama_tamu',
        'telepon',
        'check_in',
        'check_out',
        'jumlah_malam',
        'total',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'check_in' => 'date',
            'check_out' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function detail(): HasMany
    {
        return $this->hasMany(ReservasiDetail::class, 'reservasi_id');
    }

    public function getTotalRupiahAttribute(): string
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    // Kelas badge Bootstrap (POV user, template Eduleb) sesuai status
    public function getBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'text-bg-warning',
            'dikonfirmasi' => 'text-bg-primary',
            'selesai' => 'text-bg-success',
            'dibatalkan' => 'text-bg-secondary',
            default => 'text-bg-light',
        };
    }

    // Kelas badge-table (POV admin, template Spark Admin) sesuai status
    public function getBadgeAdminAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'pending',
            'dikonfirmasi' => 'info',
            'selesai' => 'success',
            'dibatalkan' => 'failed',
            default => 'secondary',
        };
    }

    // Status yang masih "memegang" stok kamar
    public function masihAktif(): bool
    {
        return in_array($this->status, ['menunggu', 'dikonfirmasi']);
    }

    /**
     * Mengembalikan stok kamar saat reservasi dibatalkan / selesai (tamu check-out).
     */
    public function kembalikanStok(): void
    {
        foreach ($this->detail()->with('kamar')->get() as $item) {
            if ($item->kamar) {
                $item->kamar->increment('stok', $item->jumlah_kamar);
            }
        }
    }
}
