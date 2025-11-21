@extends('layouts.app')

@section('title', 'Daftar Transaksi - Brankas Satba')

@section('styles')
<style>
    .transaction-card {
        transition: all 0.3s ease;
        border-radius: 10px;
    }
    
    .transaction-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    
    .action-buttons .btn {
        border-radius: 50px;
        transition: all 0.2s;
    }
    
    .action-buttons .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .filter-section {
        border-radius: 10px;
        transition: all 0.3s ease;
    }
    
    .filter-badge {
        font-size: 0.8rem;
        padding: 0.3rem 0.6rem;
        border-radius: 50px;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        display: inline-block;
        transition: all 0.2s;
    }
    
    .filter-badge:hover {
        box-shadow: 0 3px 6px rgba(0,0,0,0.1);
    }
    
    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .main-title {
        position: relative;
        display: inline-block;
    }
    
    .main-title:after {
        content: '';
        position: absolute;
        width: 40%;
        height: 4px;
        border-radius: 2px;
        background: linear-gradient(90deg, #4e73df, #36b9cc);
        bottom: -10px;
        left: 0;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(78, 115, 223, 0.05) !important;
        transition: all 0.2s ease;
    }
    
    .table th {
        font-weight: 600;
        color: #495057;
    }
    
    .user-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        color: white;
        transition: all 0.3s;
    }
    
    .user-avatar:hover {
        transform: scale(1.1);
    }
    
    .date-badge {
        background: linear-gradient(45deg, #f8f9fa, #e9ecef);
        border: none;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    }
    
    .item-name {
        font-weight: 500;
        color: #343a40;
    }
    
    .empty-state {
        padding: 3rem 1rem;
        text-align: center;
    }
    
    .empty-state i {
        font-size: 3.5rem;
        color: #d1d3e2;
        margin-bottom: 1.5rem;
    }
    
    .empty-state p {
        font-size: 1.1rem;
        color: #858796;
    }
    
    .btn-add {
        border-radius: 50px;
        padding: 0.6rem 1.2rem;
        font-weight: 500;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s;
    }
    
    .btn-add:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 15px rgba(0,0,0,0.15);
    }
    
    .dropdown-menu {
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        border: none;
        animation: fadeIn 0.2s ease-out;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .form-select, .form-control {
        border-radius: 8px;
        padding: 0.6rem 1rem;
        border: 1px solid #e3e6f0;
        transition: all 0.2s;
    }
    
    .form-select:focus, .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(78, 115, 223, 0.25);
        border-color: #bac8f3;
    }
    
    .card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    
    .card-header {
        border-bottom: none;
        padding: 1.2rem 1.5rem;
        background: white;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .pagination {
        justify-content: center;
    }
    
    .pagination .page-item .page-link {
        border-radius: 50px;
        margin: 0 3px;
        color: #4e73df;
        border: none;
        box-shadow: 0 2px 5px rgba(0,0,0,0.05);
    }
    
    .pagination .page-item.active .page-link {
        background-color: #4e73df;
        color: white;
    }
    
    .quantity-badge {
        font-size: 0.85rem;
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-3">
    <!-- Page Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="main-title fw-bold text-primary"><i class="fas fa-exchange-alt me-2"></i>Daftar Transaksi</h2>
        <div class="action-buttons">
            <a href="{{ route('depo.create') }}" class="btn btn-success btn-add me-2">
                <i class="fas fa-plus-circle me-1"></i> Tambah Deposit
            </a>
            <a href="{{ route('withdraw.create') }}" class="btn btn-warning btn-add">
                <i class="fas fa-minus-circle me-1"></i> Tambah Withdraw
            </a>
        </div>
    </div>

    <!-- Filters Card -->
    <div class="card filter-section shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-filter me-2"></i>Filter Transaksi</h6>
            <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                <i class="fas fa-sync-alt me-1"></i> Reset Filter
            </a>
        </div>
        <div class="card-body">
            @if(request('location_id') || request('item_id') || request('type') || request('date_from') || request('date_to'))
            <div class="mb-3">
                <span class="text-muted me-2">Filter Aktif:</span>
                @if(request('location_id'))
                    <span class="filter-badge bg-info text-dark">
                        <i class="fas fa-map-marker-alt me-1"></i> Lokasi
                    </span>
                @endif
                @if(request('item_id'))
                    <span class="filter-badge bg-primary text-white">
                        <i class="fas fa-box me-1"></i> Brangkas
                    </span>
                @endif
                @if(request('type'))
                    <span class="filter-badge bg-warning text-dark">
                        <i class="fas fa-exchange-alt me-1"></i> {{ request('type') == 'depo' ? 'Masuk' : 'Keluar' }}
                    </span>
                @endif
                @if(request('date_from') || request('date_to'))
                    <span class="filter-badge bg-success text-white">
                        <i class="fas fa-calendar-alt me-1"></i> Tanggal
                    </span>
                @endif
            </div>
            @endif
            
            <form action="{{ route('transactions.index') }}" method="GET">
                <div class="row g-3">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="location_id" class="form-label fw-medium"><i class="fas fa-map-marker-alt me-1 text-info"></i> Lokasi</label>
                            <select class="form-select shadow-none" id="location_id" name="location_id">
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
                            <label for="item_id" class="form-label fw-medium"><i class="fas fa-box me-1 text-primary"></i> Brangkas</label>
                            <select class="form-select shadow-none" id="item_id" name="item_id">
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
                            <label for="type" class="form-label fw-medium"><i class="fas fa-exchange-alt me-1 text-warning"></i> Tipe Transaksi</label>
                            <select class="form-select shadow-none" id="type" name="type">
                                <option value="">Semua Tipe</option>
                                <option value="depo" {{ request('type') == 'depo' ? 'selected' : '' }}>Masuk</option>
                                <option value="withdraw" {{ request('type') == 'withdraw' ? 'selected' : '' }}>Keluar</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="date_from" class="form-label fw-medium"><i class="fas fa-calendar-minus me-1 text-success"></i> Dari Tanggal</label>
                            <input type="date" class="form-control shadow-none" id="date_from" name="date_from" value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="date_to" class="form-label fw-medium"><i class="fas fa-calendar-plus me-1 text-success"></i> Sampai Tanggal</label>
                            <input type="date" class="form-control shadow-none" id="date_to" name="date_to" value="{{ request('date_to') }}">
                        </div>
                    </div>
                </div>
                <div class="form-group d-flex justify-content-between mt-3">
                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="fas fa-filter me-1"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('transactions.report') }}" class="btn btn-success rounded-pill px-4">
                        <i class="fas fa-file-alt me-1"></i> Lihat Laporan
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Transactions Card -->
    <div class="card transaction-card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-list me-2"></i>Daftar Transaksi</h6>
            <div class="d-flex">
                <div class="dropdown me-2">
                    <button class="btn btn-sm btn-outline-secondary rounded-pill dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="fas fa-file-excel me-2 text-success"></i>Excel
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item d-flex align-items-center" href="#">
                                <i class="fas fa-file-pdf me-2 text-danger"></i>PDF
                            </a>
                        </li>
                    </ul>
                </div>
                <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </a>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="transactionsTable">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th>Brangkas</th>
                            <th>Lokasi</th>
                            <th>Tipe</th>
                            <th>Jumlah</th>
                            <th>Dibuat Oleh</th>
                            <th>No. Referensi</th>
                            <th>Catatan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                        <tr class="{{ $transaction->isDeposit() ? 'bg-primary-subtle' : ($transaction->isWithdrawal() ? 'bg-warning-subtle' : '') }}" data-transaction-id="{{ $transaction->id }}">
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <span class="date-badge badge bg-light text-dark me-2">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : $transaction->created_at->format('d M Y H:i') }}
                                </div>
                            </td>
                            <td>
                                @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                    @if($transaction->transactionItems->count() > 1)
                                        <span class="badge bg-light text-dark border me-1 mb-1">
                                            <i class="fas fa-boxes me-1"></i>{{ $transaction->transactionItems->count() }} items
                                        </span>
                                        <div class="mt-1">
                                        @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                            <span class="item-name">{{ $transItem->item->name }}</span>{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                        @endforeach
                                        @if($transaction->transactionItems->count() > 2)
                                            <span class="text-muted">dan {{ $transaction->transactionItems->count() - 2 }} lainnya</span>
                                        @endif
                                        </div>
                                    @else
                                        <span class="item-name">{{ $transaction->transactionItems->first()->item->name }}</span>
                                    @endif
                                @elseif($transaction->item)
                                    <span class="item-name">{{ $transaction->item->name }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">
                                    <i class="fas fa-map-marker-alt me-1"></i> 
                                    @if($transaction->isDeposit() && $transaction->destinationLocation)
                                        {{ $transaction->destinationLocation->name }}
                                    @elseif($transaction->isWithdrawal() && $transaction->sourceLocation)
                                        {{ $transaction->sourceLocation->name }}
                                    @elseif($transaction->location)
                                        {{ $transaction->location->name }}
                                    @else
                                        Unknown Location
                                    @endif
                                </span>
                            </td>
                            <td>
                                <span class="status-badge" style="
                                    font-size: 0.85rem; 
                                    min-width: 80px;
                                    padding: 0.4rem 0.8rem;
                                    border-radius: 50px;
                                    font-weight: 500;
                                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                    background-color: {{ $transaction->isDeposit() ? '#4e73df' : '#ffc107' }}; 
                                    color: {{ $transaction->isDeposit() ? '#ffffff' : '#212529' }};">
                                    @if($transaction->isDeposit())
                                        <i class="fas fa-arrow-circle-down me-1"></i>
                                    @elseif($transaction->isWithdrawal())
                                        <i class="fas fa-arrow-circle-up me-1"></i>
                                    @endif
                                    {{ $transaction->getTypeLabel() }}
                                </span>
                            </td>
                            <td>
                                @if($transaction->isDeposit())
                                    <span style="
                                        font-size: 0.85rem; 
                                        min-width: 45px;
                                        padding: 0.4rem 0.8rem;
                                        border-radius: 50px;
                                        font-weight: 500;
                                        display: inline-block;
                                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                        background-color: #4e73df;
                                        color: #ffffff;">
                                        <i class="fas fa-plus me-1"></i>
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            {{ $transaction->transactionItems->sum('quantity') }}
                                        @elseif(isset($transaction->quantity))
                                            {{ $transaction->quantity }}
                                        @else
                                            0
                                        @endif
                                    </span>
                                @elseif($transaction->isWithdrawal())
                                    <span style="
                                        font-size: 0.85rem; 
                                        min-width: 45px;
                                        padding: 0.4rem 0.8rem;
                                        border-radius: 50px;
                                        font-weight: 500;
                                        display: inline-block;
                                        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                        background-color: #ffc107;
                                        color: #212529;">
                                        <i class="fas fa-minus me-1"></i>
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            {{ $transaction->transactionItems->sum('quantity') }}
                                        @elseif(isset($transaction->quantity))
                                            {{ $transaction->quantity }}
                                        @else
                                            0
                                        @endif
                                    </span>
                                @else
                                    {{ $transaction->quantity }}
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    @if($transaction->createdBy)
                                        <span class="fw-medium">{{ $transaction->createdBy->full_name }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                @if($transaction->reference_number)
                                    <span class="badge bg-light text-dark border">
                                        <i class="fas fa-hashtag me-1"></i> {{ $transaction->reference_number }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $hasNama = strpos($transaction->notes ?? '', 'Nama:') !== false;
                                    $hasKasus = strpos($transaction->notes ?? '', 'Kasus:') !== false;
                                    $hasBB = strpos($transaction->notes ?? '', 'BB:') !== false;
                                    $hasPhotos = strpos($transaction->notes ?? '', 'Foto') !== false;
                                    
                                    $sections = [];
                                    if ($hasNama) $sections[] = 'Nama';
                                    if ($hasKasus) $sections[] = 'Kasus';
                                    if ($hasBB) $sections[] = 'BB';
                                    if ($hasPhotos) $sections[] = 'Foto';
                                @endphp
                                
                                @if(count($sections) > 0)
                                    <span class="badge bg-light text-dark">
                                        <i class="fas fa-file-alt me-1"></i> {{ implode(', ', $sections) }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                    Details
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div class="empty-state d-flex flex-column align-items-center justify-content-center">
                                    <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                    <p class="text-muted mb-3">Tidak ada transaksi yang ditemukan</p>
                                    <div class="mt-2">
                                        <a href="{{ route('depo.create') }}" class="btn btn-sm btn-primary me-2">
                                            <i class="fas fa-plus-circle me-1"></i> Tambah Deposit
                                        </a>
                                        <a href="{{ route('withdraw.create') }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-minus-circle me-1"></i> Tambah Withdraw
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if($transactions->count() > 0)
            <div class="card-footer bg-white py-3">
                {{ $transactions->links() }}
            </div>
            @endif
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Enable tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        // Add click event to transaction rows
        const transactionRows = document.querySelectorAll('tr[data-transaction-id]');
        transactionRows.forEach(row => {
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (e.target.closest('.btn') || e.target.closest('a')) {
                    return;
                }
                const transactionId = this.dataset.transactionId;
                window.location.href = `/transactions/${transactionId}`;
            });
            
            // Add pointer cursor to indicate clickable
            row.style.cursor = 'pointer';
        });
    });

    // Ensure the transactions module is initialized for this page
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof window.initializeTransactions === 'function') {
            window.initializeTransactions();
        }
    });
</script>
@endsection 