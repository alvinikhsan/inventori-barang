<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
     protected $table = 'data_barang'; // pastikan sama dengan tabel migrasi
    protected $fillable = [
        'nama_barang',
        'id_jenis_barang', // ⬅️ pastikan field ini benar (bukan 'jenis')
        'stok',
        'harga_beli',
        'harga_jual',
        'foto'
    ];

    public function jenisBarang()
    {
        return $this->belongsTo(JenisBarang::class, 'id_jenis_barang');
    }
}
