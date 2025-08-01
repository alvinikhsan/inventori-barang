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
       Schema::create('barangs', function (Blueprint $table) {
    $table->id(); // primary key
    $table->string('nama_barang');
    $table->unsignedBigInteger('id_jenis_barang'); // pastikan ini match
    $table->foreign('id_jenis_barang')->references('id_jenis_barang')->on('jenis_barang')->onDelete('cascade');
    $table->integer('stok');
    $table->decimal('harga_jual', 15, 2);
    $table->decimal('harga_beli', 15, 2);
    $table->string('foto')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
