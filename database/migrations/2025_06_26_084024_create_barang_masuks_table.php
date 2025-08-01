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
        Schema::create('barang_masuks', function (Blueprint $table) {
            $table->id();
            $table->string('id_transaksi')->unique();
            $table->unsignedBigInteger('barang_id')->nullable();
            $table->string('nama_barang');
            $table->string('jenis_barang');
            $table->date('tanggal_masuk');
            $table->integer('jumlah_masuk');
            $table->integer('harga_beli');
            $table->integer('total_beli');
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('data_barang')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barang_masuks');
    }
};
