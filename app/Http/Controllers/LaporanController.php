<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\DetilPenjualan;
use DB;

class LaporanController extends Controller
{
    public function index()
    {
        return view('laporan.form');
    }

   public function harian(Request $request)
{
    $penjualan = Penjualan::join('users', 'users.id', 'penjualans.user_id')
    ->join('pelanggans', 'pelanggans.id', 'penjualans.pelanggan_id')
    ->leftJoin('detil_penjualans', 'detil_penjualans.penjualan_id', '=', 'penjualans.id')
    ->leftJoin('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
    ->whereDate('penjualans.tanggal', $request->tanggal)
    ->select(
        'penjualans.id',
        'penjualans.nomor_transaksi',
        'penjualans.tanggal',
        'penjualans.total',
        'penjualans.status',
        'pelanggans.nama as nama_pelanggan',
        'users.nama as nama_kasir',
        DB::raw("GROUP_CONCAT(CONCAT(produks.nama_produk, ' (', detil_penjualans.jumlah, ')') SEPARATOR '<br>') as produk_detail")
    )
    ->groupBy(
        'penjualans.id',
        'penjualans.nomor_transaksi',
        'penjualans.tanggal',
        'penjualans.total',
        'penjualans.status',
        'pelanggans.nama',
        'users.nama'
    )
    ->orderBy('penjualans.id')
    ->get();


    return view('laporan.harian', [
        'penjualan' => $penjualan
    ]);
}


    public function bulanan(Request $request)
{
    // Query dengan status transaksi
    $penjualan = Penjualan::select(
        DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y') as tgl"),
        DB::raw('COUNT(*) as total_transaksi'),
        DB::raw("COUNT(CASE WHEN status != 'batal' OR status IS NULL THEN 1 END) as transaksi_berhasil"),
        DB::raw("COUNT(CASE WHEN status = 'batal' THEN 1 END) as transaksi_batal"),
        DB::raw("SUM(CASE WHEN status != 'batal' OR status IS NULL THEN total ELSE 0 END) as total_berhasil")
    )
    ->whereMonth('tanggal', $request->bulan)
    ->whereYear('tanggal', $request->tahun)
    ->groupBy(DB::raw("DATE_FORMAT(tanggal, '%d/%m/%Y')"))
    ->orderBy('tanggal')
    ->get();

    // Data produk terlaris (hanya dari transaksi yang berhasil)
    $produk_terlaris = DetilPenjualan::join('penjualans', 'penjualans.id', 'detil_penjualans.penjualan_id')
        ->join('produks', 'produks.id', 'detil_penjualans.produk_id')
        ->select(
            'produks.nama_produk',
            DB::raw('SUM(detil_penjualans.jumlah) as jumlah_terlaris')
        )
        ->whereMonth('penjualans.tanggal', $request->bulan)
        ->whereYear('penjualans.tanggal', $request->tahun)
        ->where(function($query) {
            $query->where('penjualans.status', '!=', 'batal')
                  ->orWhereNull('penjualans.status');
        })
        ->groupBy('produks.id', 'produks.nama_produk')
        ->orderBy('jumlah_terlaris', 'desc')
        ->limit(10)
        ->get();

    // Hitung ringkasan bulanan
    $ringkasan = [
        'total_transaksi' => $penjualan->sum('total_transaksi'),
        'transaksi_berhasil' => $penjualan->sum('transaksi_berhasil'),
        'transaksi_batal' => $penjualan->sum('transaksi_batal'),
        'total_pendapatan' => $penjualan->sum('total_berhasil')
    ];

    $nama_bulan = [
        'Januari', 'Februari', 'Maret', 'April', 'Mei',
        'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
    ];

    $bulan = isset($nama_bulan[$request->bulan - 1]) ? $nama_bulan[$request->bulan - 1] : null;
    $tahun = $request->tahun; // ✅ tambahin ini

    return view('laporan.bulanan', [
        'penjualan' => $penjualan,
        'produk_terlaris' => $produk_terlaris,
        'ringkasan' => $ringkasan,
        'bulan' => $bulan,
        'tahun' => $tahun,
    ]);
}




   public function labaRugiHarian(Request $request)
    {
        $tanggal = $request->tanggal;
        
       $data = DB::table('detil_penjualans')
    ->join('penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
    ->join('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
    ->leftJoin('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
    ->whereDate('penjualans.tanggal', $tanggal)
    ->select([
        'penjualans.tanggal', 
        'produks.kode_produk',
        'produks.nama_produk',
        'kategoris.nama_kategori as kategori',
        'produks.harga_produk as harga_modal',         // modal dari master produk
        'detil_penjualans.harga_produk as harga_jual', // harga jual dari transaksi
        DB::raw('SUM(detil_penjualans.jumlah) as jumlah'),
        DB::raw('SUM(detil_penjualans.jumlah * produks.harga_produk) as total_modal'),
        DB::raw('SUM(detil_penjualans.jumlah * detil_penjualans.harga_produk) as total_pendapatan'),
        DB::raw('SUM(detil_penjualans.jumlah * detil_penjualans.harga_produk) - SUM(detil_penjualans.jumlah * produks.harga_produk) as laba_rugi')
    ])
    ->groupBy(
        'penjualans.tanggal', // ✅ masukin ke group by
        'produks.id',
        'produks.kode_produk',
        'produks.nama_produk',
        'kategoris.nama_kategori',
        'produks.harga_produk',
        'detil_penjualans.harga_produk'
    )
    ->orderBy('produks.kode_produk')
    ->get();

        // Hitung total keseluruhan
        $total_modal = $data->sum('total_modal');
        $total_pendapatan = $data->sum('total_pendapatan');
        $total_laba_rugi = $total_pendapatan - $total_modal;

        return view('laporan.laba-rugi-harian', compact('data', 'tanggal', 'total_modal', 'total_pendapatan', 'total_laba_rugi'));
    }

    public function labaRugiBulanan(Request $request)
    {
        $bulan = $request->bulan;
        $tahun = $request->tahun;
        
       $data = DB::table('detil_penjualans')
    ->join('penjualans', 'penjualans.id', '=', 'detil_penjualans.penjualan_id')
    ->join('produks', 'produks.id', '=', 'detil_penjualans.produk_id')
    ->leftJoin('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
    ->whereMonth('penjualans.tanggal', $bulan)
    ->whereYear('penjualans.tanggal', $tahun)

    ->select([
        DB::raw('DATE(penjualans.tanggal) as tanggal'), // ✅ ambil tanggal transaksi
        'produks.kode_produk',
        'produks.nama_produk',
        'kategoris.nama_kategori as kategori',
        'produks.harga_produk as harga_modal',         // modal dari master produk
        DB::raw('AVG(detil_penjualans.harga_produk) as harga_jual_rata'),
         // harga jual dari transaksi
        DB::raw('SUM(detil_penjualans.jumlah) as jumlah'),
        DB::raw('SUM(detil_penjualans.jumlah * produks.harga_produk) as total_modal'),
        DB::raw('SUM(detil_penjualans.jumlah * detil_penjualans.harga_produk) as total_pendapatan'),
        DB::raw('SUM(detil_penjualans.jumlah * detil_penjualans.harga_produk) - SUM(detil_penjualans.jumlah * produks.harga_produk) as laba_rugi')
    ])
    ->groupBy(
        'tanggal',
        'produks.id',
        'produks.kode_produk',
        'produks.nama_produk',
        'kategoris.nama_kategori',
        'produks.harga_produk',
        'detil_penjualans.harga_produk'
    )
    ->orderBy('produks.kode_produk')
    ->get();


        // Hitung total keseluruhan
        $total_modal = $data->sum('total_modal');
        $total_pendapatan = $data->sum('total_pendapatan');
        $total_laba_rugi = $total_pendapatan - $total_modal;

        // Nama bulan
        $nama_bulan = [
            'Januari', 'Februari', 'Maret', 'April', 'Mei',
            'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'
        ];
        $nama_bulan_text = isset($nama_bulan[$bulan - 1]) ? $nama_bulan[$bulan - 1] : null;

        return view('laporan.laba-rugi-bulanan', compact('data', 'bulan', 'tahun', 'nama_bulan_text', 'total_modal', 'total_pendapatan', 'total_laba_rugi'));
    }
}