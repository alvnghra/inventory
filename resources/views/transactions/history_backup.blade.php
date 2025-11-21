@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Brankas Satba')

@section('styles')
<style>
    .history-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s;
    }
    
    .history-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    
    .transaction-row {
        transition: all 0.2s ease;
        cursor: pointer;
    }
    
    .transaction-row:hover {
        background-color: rgba(78, 115, 223, 0.05) !important;
    }
    
    .badge-status {
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .badge-type {
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .filter-badge {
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
    
    .card-header {
        border-bottom: none;
        padding: 1.2rem 1.5rem;
        background: white;
        border-radius: 12px 12px 0 0 !important;
    }
    
    .main-title {
        position: relative;
        display: inline-block;
        margin-bottom: 1.5rem;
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
    
    .btn-action {
        border-radius: 50px;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.15);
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
    
    .empty-state {
        padding: 3rem;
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
    
    .modal-content {
        border: none;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .modal-header {
        border-bottom: none;
    }
    
    .modal-footer {
        border-top: none;
    }
    
    .card-footer {
        background: white;
        border-top: none;
        padding: 1rem 1.5rem;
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
    
    .user-avatar {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        background: linear-gradient(45deg, #4e73df, #36b9cc);
        color: white;
        border-radius: 50%;
        transition: all 0.3s;
    }
    
    .user-avatar:hover {
        transform: scale(1.1);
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
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="main-title h3 text-primary">
                <i class="fas fa-history me-2"></i> Riwayat Transaksi
            </h1>

            <!-- Filters Card -->
            <div class="card history-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-primary"><i class="fas fa-filter me-2"></i>Filter Transaksi</h5>
                    <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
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
                                <i class="fas fa-box me-1"></i> Item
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

                    <form action="{{ route('transactions.history') }}" method="GET">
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
                                    <label for="item_id" class="form-label fw-medium"><i class="fas fa-box me-1 text-primary"></i> Item</label>
                                    <select class="form-select shadow-none" id="item_id" name="item_id">
                                        <option value="">Semua Items</option>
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
                        <div class="form-group mt-3 d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-filter me-1"></i> Terapkan Filter
                            </button>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary rounded-pill dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="fas fa-download me-1"></i> Export
                                </button>
                                <ul class="dropdown-menu" aria-labelledby="exportDropdown">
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
                        </div>
                    </form>
                </div>
            </div>

            <!-- Transactions History Card -->
            <div class="card history-card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-primary"><i class="fas fa-history me-2"></i>Daftar Riwayat Transaksi</h5>
                    <span class="badge bg-primary rounded-pill px-3 py-2">{{ $transactions->total() }} Transaksi</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="transactionsHistoryTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Tanggal</th>
                                    <th>Item</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Lokasi</th>
                                    <th>User</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transactions as $transaction)
                                <tr class="transaction-row {{ $transaction->isDeposit() ? 'bg-primary-subtle' : ($transaction->isWithdrawal() ? 'bg-warning-subtle' : '') }}" data-transaction-id="{{ $transaction->id }}">
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : $transaction->created_at->format('d M Y H:i') }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            <span class="badge bg-light text-dark border me-1 mb-1">
                                                <i class="fas fa-boxes me-1"></i>{{ $transaction->transactionItems->count() }} items
                                            </span>
                                            <div class="mt-1">
                                            @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                                <span class="fw-medium">{{ $transItem->item->name }}</span>{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                            @endforeach
                                            @if($transaction->transactionItems->count() > 2)
                                                <span class="text-muted">dan {{ $transaction->transactionItems->count() - 2 }} lainnya</span>
                                            @endif
                                            </div>
                                        @else
                                            <span class="fw-medium">{{ $transaction->item ? $transaction->item->name : 'Multiple Items' }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span style="
                                            font-size: 0.85rem; 
                                            min-width: 80px;
                                            padding: 0.4rem 0.8rem;
                                            border-radius: 50px;
                                            font-weight: 500;
                                            display: inline-block;
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                            background-color: {{ $transaction->isDeposit() ? '#4e73df' : '#ffc107' }}; 
                                            color: {{ $transaction->isDeposit() ? '#ffffff' : '#212529' }};">
                                            <i class="fas fa-{{ $transaction->isDeposit() ? 'arrow-circle-down' : 'arrow-circle-up' }} me-1"></i>
                                            {{ $transaction->getTypeLabel() }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($transaction->isDeposit())
                                            <span style="
                                                font-size: 0.85rem; 
                                                min-width: 45px;
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #4e73df;
                                                color: #ffffff;">
                                                <i class="fas fa-plus me-1"></i> {{ $transaction->id }}
                                            </span>
                                        @elseif($transaction->isWithdrawal())
                                            <span style="
                                                font-size: 0.85rem; 
                                                min-width: 45px;
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #ffc107;
                                                color: #212529;">
                                                <i class="fas fa-minus me-1"></i> {{ $transaction->id }}
                                            </span>
                                        @else
                                            {{ $transaction->id }}
                                        @endif
                                    </td>
                                    <td>
                                        <span style="
                                            font-size: 0.85rem; 
                                            padding: 0.3rem 0.6rem;
                                            border-radius: 50px;
                                            font-weight: 500;
                                            display: inline-block;
                                            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                            background-color: #00bcd4;
                                            color: #212529;">
                                            <i class="fas fa-map-marker-alt me-1"></i> {{ $transaction->location->name }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{ $transaction->createdBy ? $transaction->createdBy->username : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->status == 'pending')
                                            <span style="
                                                font-size: 0.85rem; 
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #0dcaf0;
                                                color: #212529;">
                                                <i class="fas fa-clock me-1"></i> Menunggu Persetujuan
                                            </span>
                                        @elseif($transaction->status == 'approved')
                                            <span style="
                                                font-size: 0.85rem; 
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #198754;
                                                color: #ffffff;">
                                                <i class="fas fa-check me-1"></i> Disetujui
                                            </span>
                                        @elseif($transaction->status == 'rejected')
                                            <span style="
                                                font-size: 0.85rem; 
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #dc3545;
                                                color: #ffffff;">
                                                <i class="fas fa-times me-1"></i> Ditolak
                                            </span>
                                        @elseif($transaction->status == 'draft')
                                            <span style="
                                                font-size: 0.85rem; 
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #6c757d;
                                                color: #ffffff;">
                                                <i class="fas fa-file me-1"></i> Draft
                                            </span>
                                        @else
                                            <span style="
                                                font-size: 0.85rem; 
                                                padding: 0.3rem 0.6rem;
                                                border-radius: 50px;
                                                font-weight: 500;
                                                display: inline-block;
                                                box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                                background-color: #6c757d;
                                                color: #ffffff;">
                                                {{ $transaction->getStatusLabel() }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary btn-action show-transaction-details" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#transactionDetailsModal" 
                                            data-transaction-id="{{ $transaction->id }}">
                                            <i class="fas fa-eye me-1"></i> Details
                                        </button>
                                        <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-info btn-action">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <p>Tidak ada transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($transactions->count() > 0)
                    <div class="card-footer">
                        {{ $transactions->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-labelledby="transactionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="transactionDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Detail Transaksi
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Content will be filled by JavaScript -->
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat detail transaksi...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">Tutup</button>
                <a href="#" class="btn btn-primary rounded-pill transaction-view-link">Lihat Detail Lengkap</a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Add click event to transaction rows
        const transactionRows = document.querySelectorAll('.transaction-row');
        transactionRows.forEach(row => {
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (e.target.closest('.btn') || e.target.closest('a')) {
                    return;
                }
                const transactionId = this.dataset.transactionId;
                const detailsButton = this.querySelector('.show-transaction-details');
                if (detailsButton) {
                    detailsButton.click();
                }
            });
        });

        // Function to show transaction details in modal
        function showTransactionDetails(transactionId) {
            // Show loading state in modal
            const modal = document.getElementById('transactionDetailsModal');
            const modalBody = modal.querySelector('.modal-body');
            const viewLink = modal.querySelector('.transaction-view-link');
            
            // Set the view link
            viewLink.href = `/transactions/${transactionId}`;
            
            // Add loading state
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat detail transaksi...</p>
                </div>
            `;
            
            // Fetch transaction details
            fetch(`/api/transactions/${transactionId}`)
                .then(response => response.json())
                .then(data => {
                    // Update modal content
                    renderTransactionDetails(data, modalBody);
                })
                .catch(error => {
                    modalBody.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Error loading transaction details. Please try again.
                        </div>
                    `;
                    console.error('Error:', error);
                });
        }
        
        // Function to render transaction details in modal
        function renderTransactionDetails(transaction, container) {
            const type = transaction.type === 'depo' ? 'Masuk' : 'Keluar';
            const typeBgColor = transaction.type === 'depo' ? '#4e73df' : '#ffc107';
            const typeTextColor = transaction.type === 'depo' ? '#ffffff' : '#212529';
            
            let statusBgColor, statusTextColor, statusIcon;
            
            if (transaction.status === 'approved') {
                statusBgColor = '#198754'; // green
                statusTextColor = '#ffffff';
                statusIcon = 'check';
                statusLabel = 'Disetujui';
            } else if (transaction.status === 'rejected') {
                statusBgColor = '#dc3545'; // red
                statusTextColor = '#ffffff';
                statusIcon = 'times';
                statusLabel = 'Ditolak';
            } else if (transaction.status === 'draft') {
                statusBgColor = '#6c757d'; // gray
                statusTextColor = '#ffffff';
                statusIcon = 'file';
                statusLabel = 'Draft';
            } else {
                statusBgColor = '#0dcaf0'; // info
                statusTextColor = '#212529';
                statusIcon = 'clock';
                statusLabel = 'Menunggu Persetujuan';
            }
            
            let items = '';
            if (transaction.transaction_items && transaction.transaction_items.length > 0) {
                items = `
                    <div class="table-responsive mt-3">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${transaction.transaction_items.map(item => `
                                    <tr>
                                        <td>${item.item ? item.item.name : 'Unknown Item'}</td>
                                        <td>${item.id}</td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `;
            }
            
            container.innerHTML = `
                <div class="transaction-details">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Tanggal Transaksi</h6>
                                <p class="mb-0">${transaction.transaction_date || transaction.created_at}</p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Tipe Transaksi</h6>
                                <span style="
                                    font-size: 0.85rem; 
                                    min-width: 80px;
                                    padding: 0.3rem 0.6rem;
                                    border-radius: 50px;
                                    font-weight: 500;
                                    display: inline-block;
                                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                    background-color: ${typeBgColor};
                                    color: ${typeTextColor};">
                                    <i class="fas fa-${transaction.type === 'depo' ? 'arrow-circle-down' : 'arrow-circle-up'} me-1"></i>
                                    ${type}
                                </span>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Status</h6>
                                <span style="
                                    font-size: 0.85rem; 
                                    min-width: 80px;
                                    padding: 0.3rem 0.6rem;
                                    border-radius: 50px;
                                    font-weight: 500;
                                    display: inline-block;
                                    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
                                    background-color: ${statusBgColor};
                                    color: ${statusTextColor};">
                                    <i class="fas fa-${statusIcon} me-1"></i>
                                    ${statusLabel}
                                </span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Lokasi</h6>
                                <p class="mb-0">
                                    <i class="fas fa-map-marker-alt me-1 text-info"></i>
                                    ${transaction.location ? transaction.location.name : 'Unknown Location'}
                                </p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Dibuat Oleh</h6>
                                <p class="mb-0">
                                    ${transaction.created_by ? transaction.created_by.username : 'Unknown User'}
                                </p>
                            </div>
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">Catatan</h6>
                                <p class="mb-0">${transaction.notes || '-'}</p>
                            </div>
                        </div>
                    </div>
                    
                    <hr>
                    
                    <div class="mt-3">
                        <h6 class="fw-bold">Item Transaksi</h6>
                        ${items}
                    </div>
                </div>
            `;
        }
        
        // Event listener for show transaction details buttons
        const showDetailsBtns = document.querySelectorAll('.show-transaction-details');
        showDetailsBtns.forEach(btn => {
            btn.addEventListener('click', function() {
                const transactionId = this.getAttribute('data-transaction-id');
                showTransactionDetails(transactionId);
            });
        });
    });
</script>
@endsection 