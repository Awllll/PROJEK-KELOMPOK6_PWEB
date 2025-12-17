<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('detail_transaksi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_id')->constrained('transaksi')->cascadeOnDelete();
            $table->foreignId('produk_id')->constrained('produks')->onDelete('cascade');
            
            // PERBAIKAN: Tambahkan ->nullable() untuk kolom ukuran_id dan kemanisan_id
            // Karena tidak semua produk memiliki personalisasi (ukuran & kemanisan)
            $table->foreignId('ukuran_id')->nullable()->constrained('ukurans');
            $table->foreignId('kemanisan_id')->nullable()->constrained('tingkat_kemanisans')->onDelete('cascade');
            
            $table->integer('jumlah');
            $table->integer('harga_saat_transaksi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_transaksi');
    }
};