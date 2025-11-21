@extends('layouts.app')

@section('title', 'Laporan Transaksi - Brankas Satba')

@section('content')
<div class="container-fluid">
    {{-- <!-- Debug section - Only visible to developers -->
    @if(auth()->user()->hasRole('superadmin'))
    <div class="row mb-3">
        <div class="col-12">
            <div class="card">
                <div class="card-header bg-info text-white">
                    <h6 class="m-0">Debug Information - Transaction Types</h6>
                </div>
                <div class="card-body">
                    <h6>Available Transaction Types in Database:</h6>
                    <table class="table table-sm table-striped">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Code</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($availableTransactionTypes as $type)
                            <tr>
                                <td>{{ $type->id }}</td>
                                <td>{{ $type->name }}</td>
                                <td>{{ $type->code }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    <div class="mt-3">
                        <h6>Current Filter:</h6>
                        <p>Type: <strong>{{ request('type') }}</strong></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
    <!-- End debug section --> --}}

    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Laporan Transaksi</h1>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <!-- Filters Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('transactions.report') }}" method="GET">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="location_id">Lokasi</label>
                                    <select class="form-control" id="location_id" name="location_id">
                                        <option value="">Semua Lokasi</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}" {{ request('location_id') == $location->id ? 'selected' : '' }}>
                                                {{ $location->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="item_id">Brangkas</label>
                                    <select class="form-control" id="item_id" name="item_id">
                                        <option value="">Semua Brangkas</option>
                                        @foreach($items as $item)
                                            <option value="{{ $item->id }}" {{ request('item_id') == $item->id ? 'selected' : '' }}>
                                                {{ $item->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="type">Tipe Transaksi</label>
                                    <select class="form-control" id="type" name="type">
                                        <option value="">Semua Tipe</option>
                                        <option value="depo" {{ request('type') == 'depo' ? 'selected' : '' }}>Masuk</option>
                                        <option value="withdraw" {{ request('type') == 'withdraw' ? 'selected' : '' }}>Keluar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="date_from">Dari Tanggal</label>
                                    <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="date_to">Sampai Tanggal</label>
                                    <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                                </div>
                            </div>
                        </div>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter"></i> Filter
                            </button>
                            <a href="{{ route('transactions.report') }}" class="btn btn-secondary">
                                <i class="fas fa-sync"></i> Reset
                            </a>
                            <button type="button" class="btn btn-success float-right" onclick="window.print()">
                                <i class="fas fa-print"></i> Cetak Laporan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row">
                <!-- Total Transactions Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-primary shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                        Total Transaksi</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_transactions'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total IN Transactions Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-success shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                        Transaksi Masuk</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_in'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-arrow-circle-down fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total OUT Transactions Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Transaksi Keluar</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $summary['total_out'] }}</div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-arrow-circle-up fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Net Stock Change Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-info shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                        Perubahan Stok</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $summary['total_quantity_in'] - $summary['total_quantity_out'] }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-balance-scale fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- STRIKE Transactions Card -->
                <div class="col-xl-3 col-md-6 mb-4">
                    <div class="card border-left-danger shadow h-100 py-2">
                        <div class="card-body">
                            <div class="row no-gutters align-items-center">
                                <div class="col mr-2">
                                    <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                                        Operasi STRIKE</div>
                                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                                        {{ $summary['total_strike'] }}
                                    </div>
                                </div>
                                <div class="col-auto">
                                    <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Daftar Transaksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Brangkas</th>
                                    <th>Lokasi</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Dibuat Oleh</th>
                                    <th>No. Referensi</th>
                                    <th>Catatan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr class="{{ $transaction['type']['movement_type'] === 'IN' ? 'bg-primary-subtle' : '' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $transaction['date'] }}</td>
                                    <td>
                                        @foreach($transaction['items'] as $item)
                                            <div class="mb-1">
                                                {{ $item['name'] }} ({{ $item['quantity'] }})
                                                @if($item['lot_number'] !== '-')
                                                    <br><small class="text-muted">Lot: {{ $item['lot_number'] }}</small>
                                                @endif
                                            </div>
                                        @endforeach
                                    </td>
                                    <td>{{ $transaction['location'] }}</td>
                                    <td>
                                        <span class="badge {{ $transaction['type']['movement_type'] === 'IN' ? 'bg-primary' : 'bg-warning' }}">
                                            {{ $transaction['type']['display_name'] }}
                                        </span>
                                    </td>
                                    <td>{{ $transaction['quantity'] }}</td>
                                    <td>{{ $transaction['created_by']['full_name'] }}</td>
                                    <td>{{ $transaction['reference_number'] }}</td>
                                    <td>
                                        @if(isset($transaction['notes']['nama']))
                                            <strong>Nama:</strong> {{ $transaction['notes']['nama'] }}<br>
                                        @endif
                                        @if(isset($transaction['notes']['kasus']))
                                            <strong>Kasus:</strong> {{ $transaction['notes']['kasus'] }}<br>
                                        @endif
                                        @if(isset($transaction['notes']['bb']))
                                            <strong>BB:</strong> 
                                            <pre class="mb-0" style="white-space: pre-wrap; word-wrap: break-word; font-family: inherit; margin-top: 5px;">{{ $transaction['notes']['bb'] }}</pre>
                                        @endif
                                        @if(isset($transaction['notes']['additional']))
                                            {{ $transaction['notes']['additional'] }}
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $transaction['approval']['status'] === 'approved' ? 'success' : 
                                            ($transaction['approval']['status'] === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($transaction['approval']['status']) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="9" class="text-center">Tidak ada data transaksi</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "ordering": true,
            "info": true,
            "autoWidth": false,
            "responsive": true,
            "searching": true,
            "lengthChange": true,
            "pageLength": 25,
            "language": {
                "lengthMenu": "Tampilkan _MENU_ data per halaman",
                "zeroRecords": "Tidak ada data yang ditemukan",
                "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                "infoEmpty": "Tidak ada data yang tersedia",
                "infoFiltered": "(difilter dari _MAX_ total data)",
                "search": "Cari:",
                "paginate": {
                    "first": "Pertama",
                    "last": "Terakhir",
                    "next": "Selanjutnya",
                    "previous": "Sebelumnya"
                }
            }
        });
    });
</script>
@endsection

@section('styles')
<style>
    @media print {
        .card-header, form, .navbar, .sidebar, .btn, footer {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        .card-body {
            padding: 0 !important;
        }
        
        body {
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .container-fluid {
            width: 100% !important;
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .row {
            width: 100% !important;
            margin: 0 !important;
        }
        
        table {
            width: 100% !important;
        }
        
        #dataTable_length, #dataTable_filter, #dataTable_info, #dataTable_paginate {
            display: none !important;
        }
    }
</style>
@endsection 