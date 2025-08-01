<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('data_barang', function (Blueprint $table) {
            $table->boolean('qr_code_generated')->default(false)->after('foto');
        });
    }

    public function down(): void
    {
        Schema::table('data_barang', function (Blueprint $table) {
            $table->dropColumn('qr_code_generated');
        });
    }
};

