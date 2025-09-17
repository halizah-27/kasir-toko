<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Faktur Pembayaran</title>
    <style>
        @media print {
            @page {
                size: 80mm 200mm;
                margin: 0;
            }
            body {
                margin: 0;
                padding: 3mm;
            }
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 0;
            line-height: 1.4;
        }

        .invoice {
            width: 100%;
            max-width: 70mm;
            margin: 0 auto;
        }

        .header-top {
            text-align: center;
            font-weight: bold;
            font-size: 14px;
            margin-bottom: 8px;
        }

        .logo {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            display: block;
            margin: 0 auto 8px;
        }

        .shop-name {
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 8px 0 5px;
        }

        .shop-info {
            text-align: center;
            font-size: 11px;
            line-height: 1.3;
            margin: 5px 0;
        }

        .contact-info {
            text-align: center;
            font-size: 10px;
            font-weight: bold;
            margin: 3px 0;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        .center {
            text-align: center;
        }

        .right {
            text-align: right;
        }

        hr {
            border: none;
            border-top: 1px dashed #666;
            margin: 8px 0;
        }

        .transaction-info {
            font-size: 11px;
            line-height: 1.4;
            margin: 8px 0;
        }

        .transaction-info div {
            margin: 2px 0;
        }

        .item-table {
            margin: 8px 0;
        }

        .item-row td {
            padding: 2px 0;
            font-size: 11px;
            vertical-align: top;
        }

        .item-name {
            padding-right: 5px;
        }

        .item-price {
            text-align: right;
            white-space: nowrap;
        }

        .discount-info {
            font-size: 9px;
            color: #666;
            margin-top: 1px;
            font-style: italic;
        }

        .summary {
            margin: 8px 0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            font-size: 11px;
            margin: 2px 0;
        }

        .summary-row.total {
            font-weight: bold;
            font-size: 12px;
            border-top: 1px solid #333;
            padding-top: 3px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            font-size: 13px;
            font-weight: bold;
            margin: 15px 0 5px;
        }

        .thank-you {
            text-align: center;
            font-size: 10px;
            margin-top: 8px;
        }
    </style>
</head>

<body onload="javascript:window.print()">
    <div class="invoice">
        <div class="header-top">
            FAKTUR PEMBAYARAN
        </div>
        
        <img src="{{ asset('images/logo.png') }}" class="logo" alt="Logo">
        
        <div class="shop-name">{{ config('app.name') }}</div>
        <div class="shop-info">
            Jl. Raya Padaherang Km.1, Desa Padaherang <br>
            Kec.Padaherang - Kab.Pangandaran
        </div>
        <div class="contact-info">
            Telp: 0812-3456-7890 | WA: 0812-3456-7890
        </div>
        
        <hr>
        
        <div class="transaction-info">
            <div><strong>No. Transaksi:</strong> {{ $penjualan->nomor_transaksi }}</div>
            <div><strong>Tanggal:</strong> {{ date('d/m/Y H:i', strtotime($penjualan->tanggal)) }}</div>
            <div><strong>Pelanggan:</strong> {{ $pelanggan->nama }}</div>
            <div><strong>Kasir:</strong> {{ $user->nama }}</div>
        </div>
        
        <hr>
        
        <table class="item-table">
            @foreach ($detilPenjualan as $row)
                @php
                    try {
                        $produkMaster = \App\Models\Produk::find($row->produk_id);
                        $hargaAsli = 0;
                        $hargaSetelahDiskon = 0;
                        $diskonPersen = 0;
                        $adaDiskon = false;
                        $hargaDisplay = (float) $row->harga_produk;
                        
                        if ($produkMaster) {
                            $hargaAsli = (float) $produkMaster->harga_produk;
                            $hargaSetelahDiskon = (float) $produkMaster->harga;
                            
                            if ($hargaAsli > 0 && $hargaSetelahDiskon < $hargaAsli) {
                                $adaDiskon = true;
                                $diskonPersen = round((($hargaAsli - $hargaSetelahDiskon) / $hargaAsli) * 100, 1);
                                $hargaDisplay = $hargaSetelahDiskon;
                            } else {
                                $adaDiskon = false;
                                $diskonPersen = 0;
                                $hargaDisplay = $hargaAsli > 0 ? $hargaAsli : $hargaDisplay;
                            }
                        } else {
                            $adaDiskon = false;
                            $diskonPersen = 0;
                        }
                    } catch (Exception $e) {
                        $adaDiskon = false;
                        $diskonPersen = 0;
                        $hargaDisplay = (float) $row->harga_produk;
                    }
                @endphp
               
    <tr class="item-row">
        <td class="item-name">
            <strong>{{ $row->nama_produk }}</strong><br>
            {{ $row->jumlah }} x Rp {{ number_format($row->harga_produk, 0, ',', '.') }}
        </td>
        <td class="item-price">
            <strong>Rp {{ number_format($row->subtotal, 0, ',', '.') }}</strong>
        </td>
    </tr>
@endforeach

                   
        </table>
        
        <hr>
        
        <div class="summary">
            <div class="summary-row">
                <span>Sub Total</span>
                <span>Rp {{ number_format($penjualan->subtotal, 0, ',', '.') }}</span>
            </div>
            @if (($penjualan->pajak ?? 0) > 0)
            <div class="summary-row">
                <span>PPN (10%)</span>
                <span>Rp {{ number_format($penjualan->pajak, 0, ',', '.') }}</span>
            </div>
            @endif
            <div class="summary-row total">
                <span>TOTAL</span>
                <span>Rp {{ number_format($penjualan->total, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Tunai</span>
                <span>Rp {{ number_format($penjualan->tunai, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span>Kembalian</span>
                <span>Rp {{ number_format($penjualan->kembalian, 0, ',', '.') }}</span>
            </div>
        </div>
        
        <hr>
        
        <div class="footer">
            TERIMA KASIH
        </div>
        <div class="thank-you">
            Barang yang sudah dibeli tidak dapat dikembalikan<br>
            Kecuali ada perjanjian khusus
        </div>
    </div>
</body>

</html>
