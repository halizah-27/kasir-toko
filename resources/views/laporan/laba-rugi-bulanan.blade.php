<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Laba-Rugi Bulanan - {{ $nama_bulan_text }} {{ $tahun }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .company-info {
            text-align: center;
            margin-bottom: 20px;
        }
        .report-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }
        .report-date {
            font-size: 14px;
            margin: 5px 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .summary {
            margin-top: 20px;
            border: 2px solid #333;
            padding: 15px;
        }
        .summary h3 {
            margin: 0 0 10px 0;
            text-align: center;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            padding: 5px 0;
            border-bottom: 1px solid #ccc;
        }
        .summary-row:last-child {
            border-bottom: 2px solid #333;
            font-weight: bold;
            font-size: 14px;
        }
        .profit {
            color: green;
        }
        .loss {
            color: red;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
         <div class="company-info">
            <h2>Maju Jaya</h2>
            <p>Jln Sudirman No.9 Jawa Tengah</p>
            <p>Telp: 0882005085904| Email: majujaya.com</p>
        </div>
        <div class="report-title">LAPORAN LABA-RUGI BULANAN</div>
        <div class="report-date">Periode: {{ $nama_bulan_text }} {{ $tahun }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Tanggal Transaksi</th>
                <th width="10%">Kode Produk</th>
                <th width="20%">Nama Produk</th>
                <th width="15%">Kategori</th>
                <th width="8%">Total Qty</th>
                <th width="12%">Harga Modal</th>
                <th width="12%">Harga Jual</th>
                <th width="12%">Total Modal</th>
                <th width="12%">Total Pendapatan</th>
                <th width="12%">Laba/Rugi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}</td>
                <td class="text-center">{{ $item->kode_produk }}</td>
                <td>{{ $item->nama_produk }}</td>
                <td>{{ $item->kategori ?? 'Tidak ada kategori' }}</td>
                <td class="text-center">{{ number_format($item->jumlah, 0) }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_modal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->harga_jual_rata, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->total_modal, 0, ',', '.') }}</td>
                <td class="text-right">Rp {{ number_format($item->total_pendapatan, 0, ',', '.') }}</td>
                <td class="text-right {{ $item->laba_rugi >= 0 ? 'profit' : 'loss' }}">
                    Rp {{ number_format($item->laba_rugi, 0, ',', '.') }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="10" class="text-center">Tidak ada data untuk periode yang dipilih</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="summary">
        <h3>RINGKASAN LABA-RUGI BULANAN</h3>
        <div class="summary-row">
            <span>Total Modal:</span>
            <span>Rp {{ number_format($total_modal, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row">
            <span>Total Pendapatan:</span>
            <span>Rp {{ number_format($total_pendapatan, 0, ',', '.') }}</span>
        </div>
        <div class="summary-row {{ $total_laba_rugi >= 0 ? 'profit' : 'loss' }}">
            <span>{{ $total_laba_rugi >= 0 ? 'TOTAL LABA' : 'TOTAL RUGI' }}:</span>
            <span>Rp {{ number_format($total_laba_rugi, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="footer">
        <p>Dicetak pada: {{ date('d/m/Y H:i:s') }}</p>
        <p>Halaman 1 dari 1</p>
    </div>

    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 10px 20px; background: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
            Print Laporan
        </button>
        <button onclick="window.close()" style="padding: 10px 20px; background: #dc3545; color: white; border: none; border-radius: 5px; cursor: pointer; margin-left: 10px;">
            Tutup
        </button>
    </div>

    <script>
        // Auto print ketika halaman dimuat
        window.onload = function() {
            // Uncomment baris di bawah jika ingin auto print
            // window.print();
        };
    </script>
</body>
</html>