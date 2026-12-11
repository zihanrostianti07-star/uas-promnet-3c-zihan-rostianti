<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rincian kamar pada setiap reservasi (satu reservasi bisa berisi beberapa tipe kamar).
     */
    public function up(): void
    {
        Schema::create('reservasi_detail', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->cascadeOnDelete();
            $table->foreignId('kamar_id')->nullable()->constrained('kamar')->nullOnDelete();
            $table->string('nama_kamar', 120);                // salinan nama saat dipesan
            $table->unsignedInteger('harga');                 // salinan harga per malam saat dipesan
            $table->unsignedSmallInteger('jumlah_kamar');
            $table->unsignedBigInteger('subtotal');           // harga x jumlah_kamar x malam
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_detail');
    }
};
