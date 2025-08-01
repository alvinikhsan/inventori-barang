<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBarangKeluarTable extends Migration
{
    public function up()
    {
        Schema::create('barang_keluar', function (Blueprint $table) {
            $table->id();
            $table->string('id_transaksi')->unique();
            $table->unsignedBigInteger('barang_id')->nullable(); // foreign key ke data_barang
            $table->string('nama_barang');
            $table->string('jenis_barang');
            $table->date('tanggal_keluar');
            $table->integer('jumlah_keluar');
            $table->integer('harga_jual');
            $table->integer('total_jual');
            $table->timestamps();

            $table->foreign('barang_id')->references('id')->on('data_barang')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::dropIfExists('barang_keluar');
    }
}
