<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetilPenjualan extends Model
{

     public $timestamps = false;
    protected $fillable = [
        'penjualan_id',
        'produk_id',
        'nama_produk',   // wajib
        'harga_produk',
        'harga_jual',    // wajib
        'jumlah',
        'subtotal'
    ];
}
