<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'nama'=>'Adelia Amanda',
            'username'=>'adelia',
            'role'=>'petugas',
            'password'=> bcrypt('password'),
        ]);

        \App\Models\User::create([
            'nama'=>'Diska Tria',
            'username'=>'diska',
            'role'=>'petugas',
            'password'=> bcrypt('password'),
        ]);
        \App\Models\User::create([
            'nama'=>'Aldhi Ekananda',
            'username'=>'aldhi',
            'role'=>'admin',
            'password'=> bcrypt('password'),
        ]);
        \App\Models\User::create([
            'nama'=>'Patah Yasin',
            'username'=>'patah yasin',
            'role'=>'admin',
            'password'=> bcrypt('password'),
        ]);
        \App\Models\User::create([
            'nama'=>'Halizah Nur',
            'username'=>'halizah nur',
            'role'=>'admin',
            'password'=> bcrypt('password'),
        ]);
        
        
        \App\Models\Pelanggan::create([
            'nama'=>'Jokowi Dodo',
            'alamat'=>'Solo',
            'nomor_tlp'=>'082288877766'
        ]);

        \App\Models\Pelanggan::create([
            'nama'=>'Hanifah',
            'alamat'=>'Kalipucang',
            'nomor_tlp'=>'082288866677'
        ]);
        \App\Models\Pelanggan::create([
            'nama'=>'Arhan Pratama',
            'alamat'=>'Blora',
            'nomor_tlp'=>'0822888689'
        ]);
        \App\Models\Pelanggan::create([
            'nama'=>'Khairunisa Putri',
            'alamat'=>'Patimuan',
            'nomor_tlp'=>'08228457653'
        ]);
        \App\Models\Pelanggan::create([
            'nama'=>'Aqila Misha',
            'alamat'=>'Cilacap',
            'nomor_tlp'=>'0822765467'
        ]);

        \App\Models\Kategori::create([
            'nama_kategori'=>'Makanan',
        ]);

        \App\Models\Kategori::create([
            'nama_kategori'=>'Minuman',
        ]);
        \App\Models\Kategori::create([
            'nama_kategori'=>'Kesehatan',
        ]);
        \App\Models\Kategori::create([
            'nama_kategori'=>'Kecantikan',
        ]);
        \App\Models\Kategori::create([
            'nama_kategori'=>'Elektronik',
        ]);

        // Produk Kecantikan

        \App\Models\Produk::create([
            'kategori_id'=>4,
            'kode_produk'=>'1001',
            'nama_produk'=>'Viva Milk Cleanser Green Tea',
            'harga'=>8000,
            'harga_jual'=>9000,
            'harga_produk'=>8000,
            'stok' => 250
        ]);
        
        \App\Models\Produk::create([
            'kategori_id'=>4,
            'kode_produk'=>'1002',
            'nama_produk'=>'ONLY YOU Tone-up Cream',
            'harga'=>50000,
            'harga_jual'=>60000,
            'harga_produk'=>50000,
            'stok' => 300
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>4,
            'kode_produk'=>'1003',
            'nama_produk'=>'Raecca Lippie Lip Cream',
            'harga'=>89000,
              'harga_jual'=>106800,
            'harga_produk'=>89000,
            'stok' => 78
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>4,
            'kode_produk'=>'1004',
            'nama_produk'=>'Scora Face Wash',
            'harga'=>40000,
              'harga_jual'=>48000,
            'harga_produk'=>40000,
            'stok' => 354
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>4,
            'kode_produk'=>'1005',
            'nama_produk'=>'Hadalabo Gokujyun Lotion Milk',
            'harga'=>50000,
              'harga_jual'=>60000,
            'harga_produk'=>50000,
            'stok' => 30
        ]);

        // Produk Kesehatan

        \App\Models\Produk::create([
            'kategori_id'=>3,
            'kode_produk'=>'1006',
            'nama_produk'=>'Paracetamol 500g',
            'harga'=>15000,
            'harga_jual'=>18000,
            'harga_produk'=>15000,
            'stok' => 239
            
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>3,
            'kode_produk'=>'1007',
            'nama_produk'=>'Fresh Care Minyak Kayu Putih 10 mL',
            'harga'=>17000,
              'harga_jual'=>20400,
            'harga_produk'=>17000,
            'stok' => 200
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>3,
            'kode_produk'=>'1008',
            'nama_produk'=>'Promag Tablet',
            'harga'=>65000,
              'harga_jual'=>78000,
            'harga_produk'=>65000,
            'stok' => 307
        ]);
        

        // Produk Elektronik
        \App\Models\Produk::create([
            'kategori_id'=>5,
            'kode_produk'=>'109',
            'nama_produk'=>'Samsung LED TV 43 inch',
            'harga'=>3500000,
              'harga_jual'=>4200000,
            'harga_produk'=>3500000,
            'stok' => 364
        ]);
        \App\Models\Produk::create([
            'kategori_id'=>5,
            'kode_produk'=>'1010',
            'nama_produk'=>'ASUS Laptop VivoBook 14',
            'harga'=>6800000,
              'harga_jual'=>8160000,
            'harga_produk'=>6800000,
            'stok' => 100
        ]);
        
       
        // Stok Kecantikan

        \App\Models\stok::create([
            'produk_id' => 1,
            'nama_suplier' => 'Viva Milk',
            'jumlah' => 250,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        \App\Models\stok::create([
            'produk_id' => 2,
            'nama_suplier' => 'Toko ONLY YOU',
            'jumlah' => 100,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 3,
            'nama_suplier' => 'Raecca Produk',
            'jumlah' => 67,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 4,
            'nama_suplier' => 'SCORA',
            'jumlah' => 90,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 5,
            'nama_suplier' => 'Hadalabo',
            'jumlah' => 122,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);

        // Stok Kesehatan

        \App\Models\stok::create([
            'produk_id' => 6,
            'nama_suplier' => 'Paracetamol',
            'jumlah' => 200,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 7,
            'nama_suplier' => 'Fresh Care',
            'jumlah' => 180,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 8,
            'nama_suplier' => 'Promag',
            'jumlah' => 77,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
       

        // Stok Elektronik
        \App\Models\stok::create([
            'produk_id' => 9,
            'nama_suplier' => 'Samsung',
            'jumlah' => 400,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
        \App\Models\stok::create([
            'produk_id' => 10,
            'nama_suplier' => 'ASUS',
            'jumlah' => 469,
            'tanggal' => date('Y-m-d', strtotime('-1 week'))
        ]);
    }
}
