@extends('layouts.main', ['title' => 'Produk'])

@section('title-content')
    <i class="fas fa-box-open mr-2"></i>
    Produk
@endsection

@section('content')
<div class="row">
    <div class="col-xl-4 col-lg-6">
        <form method="POST" class="card card-orange card-outline"
            action="{{ route('produk.update', [
                'produk' => $produk->id,
            ]) }}">
            <div class="card-header">
                <h3 class="card-title">Ubah Produk</h3>
            </div>
            <div class="card-body">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Kode Produk</label>
                    <x-input name="kode_produk" type="text" :value="$produk->kode_produk" />
                </div>
                <div class="form-group">
                    <label>Nama Produk</label>
                    <x-input name="nama_produk" type="text" :value="$produk->nama_produk" />
                </div>
                <div class="form-group">
                    <label>Harga Produk</label>
                    <x-input name="harga_produk" type="text" :value="$produk->harga_produk" id="harga_produk" />
                </div>
                <div class="form-group">
                    <label>Harga Jual (otomatis)</label>
                    <input type="text" class="form-control" id="harga_jual" readonly 
                           style="background-color: #f8f9fa;" 
                           value="{{ $produk->harga_jual ?? ($produk->harga_produk * 1.5) }}" />
                    <small class="text-muted">Harga jual dengan keuntungan 20%</small>
                </div>
                <div class="form-group">
                    <label>Diskon (%)</label>
                    <x-input name="diskon" type="text" :value="$produk->diskon ?? 0" id="diskon" />
                </div>
                <div class="form-group">
                    <label>Harga Setelah Diskon (otomatis)</label>
                    <input type="text" class="form-control" id="harga_final" readonly 
                           style="background-color: #f8f9fa;" 
                           value="{{ $produk->harga ?? ($produk->harga_jual * (100 - ($produk->diskon ?? 0)) / 100) }}" />
                    <small class="text-muted">Harga setelah diskon akan dihitung otomatis</small>
                </div>
                <div class="form-group">
                    <label>Kategori</label>
                    <x-select name="kategori_id" :options="$kategoris" :value="$produk->kategori_id" />
                </div>
            </div>
            <div class="card-footer form-inline">
                <button type="submit" class="btn btn-primary">
                    Update Produk
                </button>
                <a href="{{ route('produk.index') }}" class="btn btn-secondary ml-auto">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const hargaProdukInput = document.getElementById('harga_produk');
    const hargaJualInput = document.getElementById('harga_jual');
    const diskonInput = document.getElementById('diskon');
    const hargaFinalInput = document.getElementById('harga_final');
    
    function formatRupiah(angka) {
        return new Intl.NumberFormat('id-ID').format(angka);
    }
    
    function parseRupiah(str) {
        return parseFloat(str.replace(/[^\d]/g, '')) || 0;
    }
    
    function hitungHarga() {
        const hargaProduk = parseRupiah(hargaProdukInput.value);
        const diskon = parseFloat(diskonInput.value) || 0;
        
        // Harga jual = harga produk + 20%
        const hargaJual = hargaProduk * 1.2;
        
        // Harga setelah diskon = harga jual - (harga jual * diskon%)
        const hargaFinal = hargaJual - (hargaJual * diskon / 100);
        
        hargaJualInput.value = formatRupiah(hargaJual);
        hargaFinalInput.value = formatRupiah(hargaFinal);
    }
    
    // Event listeners
    hargaProdukInput.addEventListener('input', hitungHarga);
    diskonInput.addEventListener('input', hitungHarga);
    
    // Hitung saat halaman dimuat
    hitungHarga();
});
</script>
@endsection