<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $produks = Produk::join('kategoris', 'kategoris.id', '=', 'produks.kategori_id')
            ->orderBy('produks.id')
            ->select('produks.*', 'nama_kategori')
            ->when($search, function ($q, $search) {
                return $q->where('kode_produk', 'like', "%{$search}%")
                         ->orWhere('nama_produk', 'like', "%{$search}%");
            })
            ->paginate();

        if ($search) $produks->appends(['search' => $search]);

        return view('produk.index', [
            'produks' => $produks
        ]);
    }

    public function create()
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.create', [
            'kategoris' => $kategoris
        ]);
    }

   public function store(Request $request)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks'],
            'nama_produk' => ['required', 'max:150'],
            'harga_produk' => ['required', 'numeric', 'min:0'],
            'diskon' => ['nullable', 'numeric', 'between:0,100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        // Parsing harga produk (menghilangkan format rupiah jika ada)
        $hargaProduk = (float) str_replace(['.', ',', ' '], '', $request->harga_produk);
        $diskon = $request->diskon ?? 0;

        // Hitung harga jual dengan keuntungan 20%
        $hargaJual = $hargaProduk * 1.2;
        
        // Hitung harga setelah diskon
        $hargaSetelahDiskon = $hargaJual - ($hargaJual * $diskon / 100);

        Produk::create([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga_produk' => $hargaProduk,
            'harga_jual' => $hargaJual,
            'diskon' => $diskon,
            'harga' => $hargaSetelahDiskon,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('produk.index')->with('store', 'success');
    }


    
    public function show(Produk $produk)
    {
        abort(404);
    }

    public function edit(Produk $produk)
    {
        $dataKategori = Kategori::orderBy('nama_kategori')->get();

        $kategoris = [
            ['', 'Pilih Kategori:']
        ];

        foreach ($dataKategori as $kategori) {
            $kategoris[] = [$kategori->id, $kategori->nama_kategori];
        }

        return view('produk.edit', [
            'produk' => $produk,
            'kategoris' => $kategoris,
        ]);
    }

   public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'kode_produk' => ['required', 'max:250', 'unique:produks,kode_produk,' . $produk->id],
            'nama_produk' => ['required', 'max:150'],
            'harga_produk' => ['required', 'numeric', 'min:0'],
            'diskon' => ['nullable', 'numeric', 'between:0,100'],
            'kategori_id' => ['required', 'exists:kategoris,id'],
        ]);

        // Parsing harga produk (menghilangkan format rupiah jika ada)
        $hargaProduk = (float) str_replace(['.', ',', ' '], '', $request->harga_produk);
        $diskon = $request->diskon ?? 0;

        // Hitung harga jual dengan keuntungan 20%
        $hargaJual = $hargaProduk * 1.5;
        
        // Hitung harga setelah diskon
        $hargaSetelahDiskon = $hargaJual - ($hargaJual * $diskon / 100);

        $produk->update([
            'kode_produk' => $request->kode_produk,
            'nama_produk' => $request->nama_produk,
            'harga_produk' => $hargaProduk,
            'harga_jual' => $hargaJual,
            'diskon' => $diskon,
            'harga' => $hargaSetelahDiskon,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('produk.index')->with('update', 'success');
    }


    public function destroy(Produk $produk)
    {
        $produk->delete();

        return back()->with('destroy', 'success');
    }
}