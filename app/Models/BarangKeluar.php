<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class BarangKeluar extends Model
{
   protected $table = 'barang_keluar';

    protected $fillable = [
        'id_transaksi', 'barang_id', 'nama_barang', 'jenis_barang',
        'tanggal_keluar', 'jumlah_keluar', 'harga_jual', 'total_jual'
    ];

    public function dataBarang()
{
    return $this->belongsTo(DataBarang::class, 'barang_id');
}
public function jenisBarang()
{
    return $this->belongsTo(JenisBarang::class, 'jenis_barang', 'id_jenis_barang');
}

}
