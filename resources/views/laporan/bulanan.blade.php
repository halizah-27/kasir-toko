@extends('layouts.laporan', ['title' => 'Laporan Bulanan'])

@section('content')
    <h1 class="text-center">Laporan Bulanan</h1>

    <p>Bulan : {{ $bulan }} {{ $tahun }}</p>

    <table class="table table-bordered table-sm">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Total Transaksi</th>
                <th>Transaksi Berhasil</th>
                <th>Transaksi Batal</th>
                <th>Total (Berhasil)</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($penjualan as $key => $row)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $row->tgl }}</td>
                    <td>{{ $row->total_transaksi }}</td>
                    <td>{{ $row->transaksi_berhasil }}</td>
                    <td>{{ $row->transaksi_batal }}</td>
                    <td>{{ number_format($row->total_berhasil, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr class="font-weight-bold">
                <th colspan="2">Jumlah Total</th>
                <th>{{ $ringkasan['total_transaksi'] }}</th>
<th>{{ $ringkasan['transaksi_berhasil'] }}</th>
<th>{{ $ringkasan['transaksi_batal'] }}</th>
<th>{{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</th>

            </tr>
        </tfoot>
    </table>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Ringkasan Bulanan</h5>
                </div>
                <div class="card-body">
                    <p><strong>Total Transaksi:</strong> {{ $ringkasan['total_transaksi'] }}</p>
<p><strong>Transaksi Berhasil:</strong> {{ $ringkasan['transaksi_berhasil'] }}</p>
<p><strong>Transaksi Batal:</strong> {{ $ringkasan['transaksi_batal'] }}</p>
<p><strong>Total Pendapatan:</strong> {{ number_format($ringkasan['total_pendapatan'], 0, ',', '.') }}</p>

                </div>
            </div>
        </div>
    </div>


{{-- CSS Tambahan - Tambahkan di bagian style di layouts/laporan.blade.php --}}
<style>
.summary-card {
    background: #ffffff;
    border-radius: 8px;
    padding: 20px;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
    border: 1px solid #e9ecef;
}

.summary-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.summary-number {
    font-size: 1.8rem;
    font-weight: 700;
    line-height: 1.2;
}

.summary-label {
    font-size: 0.9rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.summary-icon {
    opacity: 0.8;
}

.card {
    border-radius: 10px;
}

.card-header {
    border-radius: 10px 10px 0 0 !important;
}

@media (max-width: 768px) {
    .summary-number {
        font-size: 1.5rem;
    }
    
    .summary-card {
        padding: 15px;
        margin-bottom: 15px;
    }
}

@media print {
    .summary-card {
        border: 1px solid #000;
        box-shadow: none;
        break-inside: avoid;
    }
    
    .summary-card:hover {
        transform: none;
        box-shadow: none;
    }
    
    .progress {
        border: 1px solid #000;
    }
    
    .progress-bar {
        background: #000 !important;
    }
}
</style>
@endsection