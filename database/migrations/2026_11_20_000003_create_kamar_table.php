<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Dijalankan saat: php artisan migrate
     * Catatan: tabel tipe_kamar harus dibuat lebih dulu (foreign key).
     */
    public function up(): void
    {
        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipe_kamar_id')
                ->constrained('tipe_kamar')   // merujuk ke tipe_kamar.id
                ->cascadeOnDelete();          // tipe dihapus -> kamarnya ikut terhapus
            $table->string('nama_kamar', 120);
            $table->unsignedSmallInteger('ukuran');          // luas kamar (m2)
            $table->unsignedTinyInteger('kapasitas');        // jumlah tamu maksimal
            $table->string('tipe_ranjang', 60);              // 1 King Bed / 2 Twin Bed
            $table->string('pemandangan', 60);               // City View / Mountain View
            $table->unsignedInteger('harga');                // harga per malam (Rupiah)
            $table->unsignedInteger('stok')->default(0);     // jumlah kamar yang masih tersedia
            $table->string('fasilitas', 500)->nullable();    // dipisah koma
            $table->text('deskripsi');
            $table->string('foto')->nullable();              // alamat file gambar
            $table->timestamps();
        });
    }

    /**
     * Dijalankan saat: php artisan migrate:rollback
     */
    public function down(): void
    {
        Schema::dropIfExists('kamar');
    }
};
