<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    use HasFactory;

    public $timestamps = false;

    // Di Model Produk
protected $fillable = [
    'kode_produk', 
    'nama_produk', 
    'harga_produk', 
    'harga_jual',  // Tambahkan ini
    'harga', 
    'kategori_id', 
    'diskon', 
    'stok'
];

public function updateStok()
{
    // Jumlahkan stok yang tersedia dari tabel stok (asumsi ada model Stok dan relasi produk_id)
    $totalStok = \App\Models\Stok::where('produk_id', $this->id)->sum('jumlah');
    $this->stok = $totalStok;
    $this->save();
}


}
