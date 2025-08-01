<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BarangMasuk extends Model
{
    protected $table = 'barang_masuk';

    protected $fillable = [
        'id_transaksi', 'barang_id','nama_barang', 'jenis_barang',
        'tanggal_masuk', 'jumlah_masuk', 'harga_beli', 'total_beli'
    ];

    public function dataBarang()
{
    return $this->belongsTo(DataBarang::class, 'barang_id');
}

}
