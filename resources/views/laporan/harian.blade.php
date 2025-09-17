@extends('layouts.laporan', ['title' => 'Laporan Harian'])

@section('content')

<style>
    .badge-success {
        background-color: #28a745 !important;
        color: white !important;
    }
    .badge-danger {
        background-color: #dc3545 !important;
        color: white !important;
    }
    .badge-secondary {
        background-color: #6c757d !important;
        color: white !important;
    }
    .text-strikethrough {
        text-decoration: line-through;
        color: #dc3545 !important;
    }
    .total-batal {
        color: #6c757d !important;
        font-weight: normal;
    }
</style>

<h1 class="text-center">Laporan Harian</h1>

<p>Tanggal : {{ date('d/m/Y', strtotime(request()->tanggal)) }}</p>

<table class="table table-bordered table-sm">
    <thead>
        <tr>
            <th>No</th>
            <th>No. Transaksi</th>
            <th>Nama Pelanggan</th>
            <th>Nama Produk & Jumlah</th>
            <th>Kasir</th>
            <th>Status</th>
            <th>Waktu</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($penjualan as $key => $row)
        <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $row->nomor_transaksi }}</td>
            <td>{{ $row->nama_pelanggan }}</td>
           <td>{!! $row->produk_detail ?: '-' !!}</td>
            <td>{{ $row->nama_kasir }}</td>
            <td>
                @if(strtolower($row->status) == 'selesai')
                    <span class="badge badge-success">{{ ucwords($row->status) }}</span>
                @elseif(strtolower($row->status) == 'batal')
                    <span class="badge badge-danger">{{ ucwords($row->status) }}</span>
                @else
                    <span class="badge badge-secondary">{{ ucwords($row->status) }}</span>
                @endif
            </td>
            <td>{{ date('H:i:s', strtotime($row->tanggal)) }}</td>
            <td>
                @if(strtolower($row->status) == 'batal')
                    <span class="total-batal">{{ number_format($row->total, 0, ',', '.') }}</span>
                @else
                    {{ number_format($row->total, 0, ',', '.') }}
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="7">Jumlah Total</th>
            <th>{{ number_format($penjualan->sum('total'), 0, ',', '.') }}</th>
        </tr>
    </tfoot>
</table>

<!-- Ringkasan yang dipercantik -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card border-primary">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-chart-bar"></i> Ringkasan Transaksi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-6">
                        <div class="text-center p-3 bg-success text-white rounded">
                            <h4 class="mb-1">{{ $penjualan->where('status', 'selesai')->count() }}</h4>
                            <small>Transaksi Selesai</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center p-3 bg-danger text-white rounded">
                            <h4 class="mb-1">{{ $penjualan->where('status', 'batal')->count() }}</h4>
                            <small>Transaksi Batal</small>
                        </div>
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <div class="p-3 bg-info text-white rounded">
                        <h4 class="mb-1">{{ $penjualan->count() }}</h4>
                        <small>Total Transaksi</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card border-success">
            <div class="card-header bg-success text-white">
                <h5 class="mb-0"><i class="fas fa-money-bill-wave"></i> Ringkasan Keuangan</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <span><strong>Total Penjualan Bersih:</strong></span>
                        <span class="badge badge-success badge-lg">
                            Rp {{ number_format($penjualan->where('status', 'selesai')->sum('total'), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-light rounded">
                        <span><strong>Total Dibatalkan:</strong></span>
                        <span class="badge badge-danger badge-lg">
                            Rp {{ number_format($penjualan->where('status', 'batal')->sum('total'), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                
                <div class="mt-3">
                    <div class="d-flex justify-content-between align-items-center p-3 bg-primary text-white rounded">
                        <span><strong>Grand Total:</strong></span>
                        <span class="h5 mb-0">
                            Rp {{ number_format($penjualan->sum('total'), 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Kasir -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card border-info">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0"><i class="fas fa-users"></i> Statistik Kasir</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    @php
                        $kasirStats = $penjualan->groupBy('nama_kasir')->map(function($group) {
                            return [
                                'total_transaksi' => $group->count(),
                                'total_penjualan' => $group->sum('total'),
                                'selesai' => $group->where('status', 'selesai')->count(),
                                'batal' => $group->where('status', 'batal')->count()
                            ];
                        });
                    @endphp
                    
                    @foreach($kasirStats as $kasir => $stats)
                    <div class="col-md-4 mb-3">
                        <div class="card h-100">
                            <div class="card-body text-center">
                                <h6 class="card-title text-primary">{{ $kasir }}</h6>
                                <div class="row text-center">
                                    <div class="col-12 mb-2">
                                        <span class="badge badge-primary">{{ $stats['total_transaksi'] }} Transaksi</span>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-success">Selesai: {{ $stats['selesai'] }}</small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-danger">Batal: {{ $stats['batal'] }}</small>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        Rp {{ number_format($stats['total_penjualan'], 0, ',', '.') }}
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>




@endsection