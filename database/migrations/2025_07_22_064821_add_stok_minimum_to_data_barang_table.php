<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('data_barang', function (Blueprint $table) {
        $table->integer('stok_minimum')->default(5)->after('stok');
    });
}

public function down()
{
    Schema::table('data_barang', function (Blueprint $table) {
        $table->dropColumn('stok_minimum');
    });
}
};
