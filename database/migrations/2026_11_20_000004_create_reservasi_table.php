<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel reservasi = "tabel penjualan/transaksi" pada kriteria UAS.
     */
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('kode', 20)->unique();            // contoh: IND261120AB12
            $table->string('nama_tamu', 100);
            $table->string('telepon', 20);
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedSmallInteger('jumlah_malam');
            $table->unsignedBigInteger('total');             // total seluruh kamar x malam (Rupiah)
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'dibatalkan'])
                ->default('menunggu');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
