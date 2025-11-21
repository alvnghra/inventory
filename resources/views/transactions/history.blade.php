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
                    @if(request('location_id') || request('item_id') || request('type') || request('date_from') || request('date_to') || request('created_by'))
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
                        @if(request('created_by'))
                            <span class="filter-badge bg-danger text-white">
                                <i class="fas fa-user me-1"></i> Dibuat Oleh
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
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type" class="form-label fw-medium"><i class="fas fa-exchange-alt me-1 text-warning"></i> Tipe Transaksi</label>
                                    <select class="form-select shadow-none" id="type" name="type">
                                        <option value="">Semua Tipe</option>
                                        <option value="depo" {{ request('type') == 'depo' ? 'selected' : '' }}>Masuk</option>
                                        <option value="withdraw" {{ request('type') == 'withdraw' ? 'selected' : '' }}>Keluar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="created_by" class="form-label fw-medium"><i class="fas fa-user me-1 text-danger"></i> Dibuat Oleh</label>
                                    <input type="text" class="form-control shadow-none" id="created_by" name="created_by" value="{{ request('created_by') }}" placeholder="Cari nama...">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="date_from" class="form-label fw-medium"><i class="fas fa-calendar-minus me-1 text-success"></i> Dari Tanggal</label>
                                    <input type="date" class="form-control shadow-none" id="date_from" name="date_from" value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-3">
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
                                    <th>Dibuat Oleh</th>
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
                                                <i class="fas fa-plus me-1"></i> {{ $transaction->getTotalQuantity() }}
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
                                                <i class="fas fa-minus me-1"></i> {{ $transaction->getTotalQuantity() }}
                                            </span>
                                        @else
                                            {{ $transaction->getTotalQuantity() }}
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
                                            <i class="fas fa-map-marker-alt me-1"></i> 
                                            @if($transaction->isDeposit() && $transaction->destinationLocation)
                                                {{ $transaction->destinationLocation->name }}
                                            @elseif($transaction->isWithdrawal() && $transaction->sourceLocation)
                                                {{ $transaction->sourceLocation->name }}
                                            @else
                                                {{ $transaction->sourceLocation ? $transaction->sourceLocation->name : ($transaction->destinationLocation ? $transaction->destinationLocation->name : 'Unknown') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            {{ $transaction->createdBy ? $transaction->createdBy->full_name : '-' }}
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
                                    <td colspan="8" class="text-center py-5">
                                        <div class="empty-state d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                            <p class="text-muted mb-3">Tidak ada transaksi</p>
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
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title" id="transactionDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Detail Transaksi
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
                <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
                <a href="#" class="btn btn-primary rounded-pill transaction-view-link">
                    <i class="fas fa-external-link-alt me-1"></i>Lihat Detail Lengkap
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize modal
        const modal = document.getElementById('transactionDetailsModal');
        const bsModal = new bootstrap.Modal(modal);
        
        // Add click event to transaction rows
        const transactionRows = document.querySelectorAll('.transaction-row');
        transactionRows.forEach(row => {
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (e.target.closest('.btn') || e.target.closest('a')) {
                    return;
                }
                const transactionId = this.dataset.transactionId;
                if (transactionId) {
                    showTransactionDetails(transactionId);
                }
            });
        });

        // Function to show transaction details in modal
        function showTransactionDetails(transactionId) {
            const modalBody = modal.querySelector('.modal-body');
            const viewLink = modal.querySelector('.transaction-view-link');
            
            // Set the view link
            viewLink.href = `/transactions/${transactionId}`;
            
            // Show modal first
            bsModal.show();
            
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
            fetch(`/transactions/${transactionId}/details`, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Transaction not found');
                }
                return response.json();
            })
            .then(data => {
                const transaction = data;
                
                // Parse transaction notes to extract sections
                let namaValue = '';
                let kasusDeskripsi = '';
                let barangBukti = '';
                let photoSuspect = '';
                let photoBB = '';
                
                // Extract structured data from notes using regex to preserve all content including newlines
                if (transaction.notes) {
                    const namaMatch = transaction.notes.match(/Nama: (.+?)(?=\n|$)/);
                    const kasusMatch = transaction.notes.match(/Kasus: (.+?)(?=\n|$)/);
                    const bbMatch = transaction.notes.match(/BB: ([\s\S]+?)(?=\nFoto Suspect:|$)/);
                    const suspectPhotoMatch = transaction.notes.match(/Foto Suspect: (.+?)(?=\n|$)/);
                    const bbPhotoMatch = transaction.notes.match(/Foto BB: (.+?)(?=\n|$)/);
                    
                    namaValue = namaMatch ? namaMatch[1].trim() : '';
                    kasusDeskripsi = kasusMatch ? kasusMatch[1].trim() : '';
                    barangBukti = bbMatch ? bbMatch[1].trim() : '';
                    photoSuspect = suspectPhotoMatch ? suspectPhotoMatch[1].trim() : '';
                    photoBB = bbPhotoMatch ? bbPhotoMatch[1].trim() : '';
                }

                // Get transaction items
                const items = transaction.transaction_items || [];
                const itemsHtml = items.length > 0 
                    ? items.map(item => `
                        <div class="mb-2">
                            <span class="fw-medium">${item.item.name}</span>
                            <span class="badge bg-${transaction.type === 'depo' ? 'primary' : 'warning text-dark'} ms-2">${item.quantity}</span>
                        </div>
                    `).join('')
                    : `<div class="mb-2">
                        <span class="fw-medium">${transaction.item ? transaction.item.name : 'N/A'}</span>
                        <span class="badge bg-${transaction.type === 'depo' ? 'primary' : 'warning text-dark'} ms-2">${transaction.quantity || 0}</span>
                    </div>`;
                
                // Reset modal body with actual transaction content
                modalBody.innerHTML = `
                    <div class="row">
                        <div class="col-md-6">
                            <h6 class="mb-4">
                                <i class="fas fa-info-circle me-2 text-primary"></i>Informasi Transaksi
                            </h6>
                            
                            <div class="mb-3">
                                <div>Tipe Transaksi</div>
                                <span class="badge ${transaction.type === 'depo' ? 'bg-primary' : 'bg-warning text-dark'} rounded-pill">
                                    <i class="fas fa-${transaction.type === 'depo' ? 'arrow-circle-down' : 'arrow-circle-up'} me-1"></i>
                                    ${transaction.type === 'depo' ? 'Masuk' : 'Keluar'}
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <div>Item & Jumlah</div>
                                ${itemsHtml}
                            </div>
                            
                            <div class="mb-3">
                                <div>Total Quantity</div>
                                <span class="badge ${transaction.type === 'depo' ? 'bg-primary' : 'bg-warning text-dark'} rounded-pill">
                                    <i class="fas fa-${transaction.type === 'depo' ? 'plus' : 'minus'} me-1"></i>
                                    ${(() => {
                                        // Calculate total quantity from transaction items
                                        if (transaction.transaction_items && transaction.transaction_items.length > 0) {
                                            return transaction.transaction_items.reduce((total, item) => {
                                                return total + (parseInt(item.quantity) || 0);
                                            }, 0);
                                        }
                                        // Try other possible properties
                                        else if (transaction.total_quantity) {
                                            return transaction.total_quantity;
                                        }
                                        else if (transaction.quantity) {
                                            return transaction.quantity;
                                        }
                                        // Default fallback
                                        else {
                                            return '0';
                                        }
                                    })()}
                                </span>
                            </div>
                            
                            <div class="mb-3">
                                <div>Tanggal Transaksi</div>
                                <div>
                                    <i class="fas fa-calendar-alt text-primary me-2"></i>
                                    ${transaction.transaction_date || transaction.created_at}
                                </div>
                            </div>
                            
                            <div class="mb-3">
                                <div>Dibuat Oleh</div>
                                <div>
                                    <i class="fas fa-user text-primary me-2"></i>
                                    ${transaction.created_by ? transaction.created_by.full_name : '-'}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div>Lokasi</div>
                                <div>
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    ${transaction.location ? transaction.location.name : '-'}
                                </div>
                            </div>

                            <div class="mb-3">
                                <div>Status</div>
                                <span class="badge ${
                                    transaction.status === 'approved' ? 'bg-success' :
                                    transaction.status === 'rejected' ? 'bg-danger' :
                                    'bg-info'
                                } rounded-pill">
                                    <i class="fas fa-${
                                        transaction.status === 'approved' ? 'check' :
                                        transaction.status === 'rejected' ? 'times' :
                                        'clock'
                                    } me-1"></i>
                                    ${
                                        transaction.status === 'approved' ? 'Disetujui' :
                                        transaction.status === 'rejected' ? 'Ditolak' :
                                        'Menunggu Persetujuan'
                                    }
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            ${namaValue || kasusDeskripsi || barangBukti ? `
                            <h6 class="mb-4">
                                <i class="fas fa-file-alt me-2 text-primary"></i>Informasi Tambahan
                            </h6>
                            
                            ${namaValue ? `
                            <div class="mb-3">
                                <div>Nama Tersangka</div>
                                <div>${namaValue}</div>
                            </div>
                            ` : ''}
                            
                            ${kasusDeskripsi ? `
                            <div class="mb-3">
                                <div>Deskripsi Kasus</div>
                                <div>${kasusDeskripsi}</div>
                            </div>
                            ` : ''}
                            
                            ${barangBukti ? `
                            <div class="mb-3">
                                <div>Barang Bukti</div>
                                <pre class="bg-light p-2 rounded mb-0" style="white-space: pre-wrap; word-wrap: break-word;">${barangBukti}</pre>
                            </div>
                            ` : ''}
                            ` : ''}
                            
                            ${photoSuspect || photoBB ? `
                            <h6 class="mt-4 mb-4">
                                <i class="fas fa-image me-2 text-primary"></i>Foto
                            </h6>
                            
                            ${photoSuspect ? `
                            <div class="mb-3">
                                <div>Foto Tersangka</div>
                                <div class="bg-light p-2 rounded text-center">
                                    <a href="${photoSuspect}" target="_blank">
                                        <img src="${photoSuspect}" 
                                             class="img-fluid rounded mt-1" 
                                             style="max-height: 200px; width: auto;" 
                                             alt="Foto Tersangka"
                                             onerror="this.onerror=null; this.src='/assets/img/no-image.png'; this.alt='Foto tidak tersedia';">
                                    </a>
                                </div>
                            </div>
                            ` : ''}
                            
                            ${photoBB ? `
                            <div class="mb-3">
                                <div>Foto Barang Bukti</div>
                                <div class="bg-light p-2 rounded text-center">
                                    <a href="${photoBB}" target="_blank">
                                        <img src="${photoBB}" 
                                             class="img-fluid rounded mt-1" 
                                             style="max-height: 200px; width: auto;" 
                                             alt="Foto Barang Bukti"
                                             onerror="this.onerror=null; this.src='/assets/img/no-image.png'; this.alt='Foto tidak tersedia';">
                                    </a>
                                </div>
                            </div>
                            ` : ''}
                            ` : ''}
                        </div>
                    </div>
                `;
            })
            .catch(error => {
                console.error('Error:', error);
                modalBody.innerHTML = `
                    <div class="text-center py-5">
                        <i class="fas fa-exclamation-circle text-danger mb-3" style="font-size: 3rem;"></i>
                        <p class="text-danger mb-0">Gagal memuat detail transaksi</p>
                    </div>
                `;
            });
        }

        // Add click event listeners to details buttons
        document.querySelectorAll('.show-transaction-details').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const transactionId = this.getAttribute('data-transaction-id');
                if (transactionId) {
                    showTransactionDetails(transactionId);
                }
            });
        });

        // Ensure the transactions module is initialized for this page
        if (typeof window.initializeTransactions === 'function') {
            window.initializeTransactions();
        }
    });
</script>
@endsection 