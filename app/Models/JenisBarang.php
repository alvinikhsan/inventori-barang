<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisBarang extends Model
{
    protected $table = 'jenis_barang'; // ⬅️ Ini WAJIB karena nama tabel bukan jamak
    protected $primaryKey = 'id_jenis_barang';
    public $incrementing = true;
    protected $fillable = ['nama_jenis_barang'];

    public function barangs()
    {
        return $this->hasMany(Barang::class, 'id_jenis_barang');
    } 
}
