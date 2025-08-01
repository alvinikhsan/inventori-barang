<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DataBarang extends Model
{
    protected $table = 'data_barang'; // Pastikan nama tabel sesuai
    public $timestamps = false; // Nonaktifkan jika tabel tidak punya created_at & updated_at

    protected $fillable = [
        'id_barang', // Tambahkan ini sebagai kolom biasa (bukan primary key)
        'nama_barang',
        'id_jenis_barang',
        'stok',
        'stok_minimum',
        'harga_jual',
        'harga_beli',
        'foto',
        'qr_code_generated', // tambahkan ini
    ];

   public function jenisBarang()
{
    return $this->belongsTo(JenisBarang::class, 'id_jenis_barang', 'id_jenis_barang');
}

}
