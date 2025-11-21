@extends('layouts.app')

@section('title', 'Dashboard - Brankas Satba')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</h2>
        <div>
            <span class="badge bg-primary px-3 py-2" id="currentDateTime">
                <i class="far fa-calendar-alt me-1"></i> {{ now()->format('d M Y H:i:s') }}
            </span>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row g-4">
        <div class="col-xl-3 col-md-6">
            <div class="card text-white h-100" style="background: linear-gradient(45deg, #3a86ff, #4361ee);">
                <div class="card-body position-relative overflow-hidden">
                    <i class="fas fa-boxes position-absolute opacity-25" style="right: 10px; bottom: 0; font-size: 5rem;"></i>
                    <h5 class="card-title mb-1">Total Items</h5>
                    <div class="d-flex align-items-baseline">
                        <span class="display-4 fw-bold mb-2">{{ $totalItems ?? 0 }}</span>
                        <span class="ms-2 small">items</span>
                    </div>
                    <a href="{{ route('items.index') }}" class="text-white text-decoration-none stretched-link">
                        <span class="small">View Details <i class="fas fa-arrow-right ms-1"></i></span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card text-white h-100" style="background: linear-gradient(45deg, #38b000, #70e000);">
                <div class="card-body position-relative overflow-hidden">
                    <i class="fas fa-clock position-absolute opacity-25" style="right: 10px; bottom: 0; font-size: 5rem;"></i>
                    <h5 class="card-title mb-1">Menunggu Persetujuan</h5>
                    <div class="d-flex align-items-baseline">
                        <span class="display-4 fw-bold mb-2">{{ $pendingCount ?? 0 }}</span>
                        <span class="ms-2 small">transaksi</span>
                    </div>
                    <a href="{{ route('approvals.index') }}" class="text-white text-decoration-none stretched-link">
                        <span class="small">View Details <i class="fas fa-arrow-right ms-1"></i></span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card text-dark h-100" style="background: linear-gradient(45deg, #ffbe0b, #fdc500);">
                <div class="card-body position-relative overflow-hidden">
                    <i class="fas fa-exchange-alt position-absolute opacity-25" style="right: 10px; bottom: 0; font-size: 5rem;"></i>
                    <h5 class="card-title mb-1">Transaksi Hari Ini</h5>
                    <div class="d-flex align-items-baseline">
                        <span class="display-4 fw-bold mb-2">{{ $todayTransactions ?? 0 }}</span>
                        <span class="ms-2 small">transaksi</span>
                    </div>
                    <a href="{{ route('transactions.history') }}" class="text-dark text-decoration-none stretched-link">
                        <span class="small">View Details <i class="fas fa-arrow-right ms-1"></i></span>
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="card text-dark h-100" style="background: linear-gradient(45deg, #00b4d8, #90e0ef);">
                <div class="card-body position-relative overflow-hidden">
                    <i class="fas fa-users position-absolute opacity-25" style="right: 10px; bottom: 0; font-size: 5rem;"></i>
                    <h5 class="card-title mb-1">Total Users</h5>
                    <div class="d-flex align-items-baseline">
                        <span class="display-4 fw-bold mb-2">{{ $totalUsers ?? 0 }}</span>
                        <span class="ms-2 small">users</span>
                    </div>
                    @if(auth()->user()->hasRole('admin'))
                    <a href="{{ route('users.index') }}" class="text-dark text-decoration-none stretched-link">
                        <span class="small">View Details <i class="fas fa-arrow-right ms-1"></i></span>
                    </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Recent Transactions & Low Stock -->
    <div class="row mt-4 g-4">
        <div class="col-lg-7 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-exchange-alt me-2"></i>Recent Transactions</h5>
                    <div>
                        <a href="{{ route('transactions.history') }}" class="btn btn-sm btn-outline-primary me-2">
                            <i class="fas fa-history me-1"></i> History
                        </a>
                        <a href="{{ route('transactions.index') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-list me-1"></i> View All
                        </a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentTransactions) && count($recentTransactions) > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Item</th>
                                    <th>Type</th>
                                    <th>Quantity</th>
                                    <th>Date</th>
                                    <th>User</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($recentTransactions as $transaction)
                                <tr>
                                    <td class="fw-medium">
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                                {{ $transItem->item->name }}{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                            @endforeach
                                            @if($transaction->transactionItems->count() > 2)
                                                dan {{ $transaction->transactionItems->count() - 2 }} lainnya
                                            @endif
                                        @else
                                            {{ $transaction->item ? $transaction->item->name : 'Unknown Item' }}
                                        @endif
                                    </td>
                                    <td>
                                        <span style="
                                            font-size: 0.85rem; 
                                            min-width: 80px;
                                            padding: 0.3rem 0.6rem;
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
                                    <td><small>{{ $transaction->transaction_date->format('d M, H:i') }}</small></td>
                                    <td><small>{{ $transaction->createdBy->full_name }}</small></td>
                                    <td>
                                        <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-info show-transaction-details" data-transaction-id="{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i> Details
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-exchange-alt mb-3" style="font-size: 2.5rem; color: #e9ecef;"></i>
                        <p class="text-muted">No recent transactions found.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        
        <div class="col-lg-5 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="mb-0 fw-bold text-success"><i class="fas fa-check-circle me-2"></i>Recent Approvals</h5>
                    <a href="{{ route('transactions.history') }}?status=approved" class="btn btn-sm btn-outline-success">View All</a>
                </div>
                <div class="card-body p-0">
                    @if(isset($recentApprovals) && count($recentApprovals) > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentApprovals as $transaction)
                        <div class="approval-item p-3 border-bottom">
                            <div class="d-flex">
                                <div class="approval-icon me-3">
                                    <div class="icon-circle bg-{{ $transaction->isDeposit() ? 'primary' : 'warning' }}-subtle">
                                        <i class="fas fa-{{ $transaction->isDeposit() ? 'arrow-circle-down' : 'arrow-circle-up' }} text-{{ $transaction->isDeposit() ? 'primary' : 'warning' }}"></i>
                                    </div>
                                </div>
                                <div class="approval-content flex-grow-1">
                                    <p class="mb-1 approval-description fw-medium">
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                                {{ $transItem->item->name }}{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                            @endforeach
                                            @if($transaction->transactionItems->count() > 2)
                                                dan {{ $transaction->transactionItems->count() - 2 }} lainnya
                                            @endif
                                        @else
                                            {{ $transaction->item ? $transaction->item->name : 'Unknown Item' }}
                                        @endif
                                        <span class="badge {{ $transaction->isDeposit() ? 'bg-primary' : 'bg-warning text-dark' }} ms-2">
                                            {{ $transaction->getTotalQuantity() }}
                                        </span>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="text-muted small">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            {{ $transaction->isDeposit() ? $transaction->destinationLocation->name : $transaction->sourceLocation->name }}
                                        </span>
                                        <span class="text-muted small">
                                            <i class="far fa-clock me-1"></i>
                                            @if($transaction->updated_at)
                                                {{ $transaction->updated_at->diffForHumans() }}
                                            @elseif($transaction->transaction_date)
                                                {{ $transaction->transaction_date->diffForHumans() }}
                                            @elseif($transaction->created_at)
                                                {{ $transaction->created_at->diffForHumans() }}
                                            @else
                                                N/A
                                            @endif
                                        </span>
                                    </div>
                                </div>
                                <div class="ms-2">
                                    <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-light show-transaction-details" data-transaction-id="{{ $transaction->id }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-double mb-3" style="font-size: 2.5rem; color: #e9ecef;"></i>
                        <p class="text-muted">No recent approvals found.</p>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Only: Pending Approvals Section -->
    @if(auth()->user()->hasAnyRole(['admin', 'superadmin']) && isset($pendingApprovals) && $pendingApprovalsCount > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h5 class="mb-0 fw-bold text-info">
                        <i class="fas fa-clipboard-check me-2"></i>Transaksi Menunggu Persetujuan
                        <span class="badge bg-info text-white ms-2">{{ $pendingApprovalsCount }}</span>
                    </h5>
                    <a href="{{ route('approvals.index') }}" class="btn btn-sm btn-info">
                        <i class="fas fa-list me-1"></i> Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Item</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Staff</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingApprovals as $transaction)
                                <tr>
                                    <td><small>{{ $transaction->transaction_date->format('d M, H:i') }}</small></td>
                                    <td class="fw-medium">
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                                {{ $transItem->item->name }}{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                            @endforeach
                                            @if($transaction->transactionItems->count() > 2)
                                                dan {{ $transaction->transactionItems->count() - 2 }} lainnya
                                            @endif
                                        @else
                                            {{ $transaction->item ? $transaction->item->name : 'Unknown Item' }}
                                        @endif
                                    </td>
                                    <td>
                                        <span style="
                                            font-size: 0.85rem; 
                                            min-width: 80px;
                                            padding: 0.3rem 0.6rem;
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
                                    <td><small>{{ $transaction->createdBy->full_name }}</small></td>
                                    <td>
                                        <a href="{{ route('approvals.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                            <i class="fas fa-check-circle me-1"></i> Review
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    <!-- Quick Actions -->
    <div class="row mt-2 g-4">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-bolt me-2"></i>Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="action-grid">
                        <div class="action-card add-item">
                            <a href="{{ route('items.create') }}" class="action-link">
                                <div class="action-icon">
                                    <i class="fas fa-plus-circle"></i>
                                </div>
                                <div class="action-text">Add New Item</div>
                            </a>
                        </div>
                        <div class="action-card add-deposit">
                            <a href="{{ route('depo.create') }}" class="action-link">
                                <div class="action-icon">
                                    <i class="fas fa-arrow-circle-down"></i>
                                </div>
                                <div class="action-text">New Deposit</div>
                            </a>
                        </div>
                        <div class="action-card add-withdrawal">
                            <a href="{{ route('withdraw.create') }}" class="action-link">
                                <div class="action-icon">
                                    <i class="fas fa-arrow-circle-up"></i>
                                </div>
                                <div class="action-text">New Withdrawal</div>
                            </a>
                        </div>
                        <div class="action-card check-inventory">
                            <a href="{{ route('items.index') }}" class="action-link">
                                <div class="action-icon">
                                    <i class="fas fa-search"></i>
                                </div>
                                <div class="action-text">Check Inventory</div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 

<!-- Transaction Details Modal -->
<div class="modal fade" id="transactionDetailsModal" tabindex="-1" aria-labelledby="transactionDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="transactionDetailsModalLabel">
                    <i class="fas fa-info-circle me-2"></i>Transaction Details
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Konten modal akan diisi oleh JavaScript -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <a href="#" class="btn btn-primary transaction-view-link">View Full Details</a>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Update current date time every second
    function updateDateTime() {
        const now = new Date();
        const options = { 
            day: '2-digit', 
            month: 'short', 
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: false
        };
        document.getElementById('currentDateTime').innerHTML = 
            '<i class="far fa-calendar-alt me-1"></i> ' + 
            now.toLocaleDateString('id-ID', options).replace(',', '');
    }

    // Update immediately and then every second
    updateDateTime();
    setInterval(updateDateTime, 1000);

    document.addEventListener('DOMContentLoaded', function() {
        // Function to show transaction details in modal
        function showTransactionDetails(transactionId) {
            // Show loading state in modal
            const modal = document.getElementById('transactionDetailsModal');
            const modalBody = modal.querySelector('.modal-body');
            
            // Show modal with loading state
            const modalInstance = new bootstrap.Modal(modal);
            modalInstance.show();
            
            // Add loading state
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-muted">Loading transaction details...</p>
                </div>
            `;
            
            // Fetch transaction details from server using AJAX
            fetch(`/transactions/${transactionId}?format=json`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Transaction not found');
                    }
                    return response.json();
                })
                .then(transaction => {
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
                    
                    // Reset modal body with actual transaction content styled like the example
                modalBody.innerHTML = `
                    <div class="row">
                            <div class="col-md-5">
                            <div class="transaction-info">
                                <h5 class="transaction-item-name mb-3">
                                        <i class="fas fa-box me-2 ${transaction.transactionType.name === 'depo' ? 'text-success' : 'text-warning'}"></i>
                                    ${transaction.item_name}
                                </h5>
                                
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                            <div class="transaction-icon-container me-3" style="color: ${transaction.transactionType.name === 'depo' ? '#28a745' : '#ffc107'}">
                                                <i class="fas fa-${transaction.transactionType.name === 'depo' ? 'arrow-circle-down' : 'arrow-circle-up'} transaction-icon"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Transaction Type</div>
                                            <div class="transaction-type fw-bold">
                                                    <span class="badge ${transaction.transactionType.name === 'depo' ? 'bg-success' : 'bg-warning text-dark'}">
                                                        ${transaction.transactionType.name === 'depo' ? 'Masuk' : 'Keluar'}
                                                </span>
                                                </div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="transaction-icon-container me-3">
                                            <i class="fas fa-hashtag transaction-icon"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Quantity</div>
                                            <div class="transaction-quantity fw-bold">${transaction.quantity}</div>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="transaction-icon-container me-3">
                                            <i class="fas fa-calendar-alt transaction-icon"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Transaction Date</div>
                                                <div class="transaction-date fw-bold">${transaction.transaction_date} WIB</div>
                                            </div>
                                    </div>
                                </div>
                                
                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="transaction-icon-container me-3">
                                            <i class="fas fa-user transaction-icon"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Created By</div>
                                                <div class="transaction-user fw-bold">${transaction.created_by_name}</div>
                                            </div>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <div class="transaction-icon-container me-3">
                                            <i class="fas fa-map-marker-alt transaction-icon"></i>
                                        </div>
                                        <div>
                                            <div class="text-muted small">Location</div>
                                                <div class="transaction-location fw-bold">${transaction.location_name}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7">
                                ${namaValue ? `
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-user-circle me-2"></i> Informasi Tersangka</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <div class="text-muted small mb-1">Nama</div>
                                            <div class="fw-bold">${namaValue}</div>
                                        </div>
                                        ${photoSuspect ? `
                                        <div class="mt-3">
                                            <div class="text-muted small mb-1">Foto Tersangka</div>
                                            <img src="${photoSuspect}" class="img-fluid rounded" style="max-height: 150px;" alt="Suspect Photo" onclick="window.open('${photoSuspect}', '_blank');">
                                        </div>
                                        ` : ''}
                                    </div>
                                </div>
                                ` : ''}
                                
                                ${kasusDeskripsi ? `
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-exclamation-triangle me-2"></i> Informasi Kasus</h6>
                                        </div>
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <div class="text-uppercase">${kasusDeskripsi}</div>
                                        </div>
                                    </div>
                                </div>
                                ` : ''}
                                
                                ${barangBukti ? `
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-box-open me-2"></i> Barang Bukti</h6>
                                    </div>
                                    <div class="card-body">
                                        <pre class="small mb-0" style="white-space: pre-wrap; word-wrap: break-word;">${barangBukti}</pre>
                                        ${photoBB ? `
                                        <div class="mt-3">
                                            <div class="text-muted small mb-1">Foto Barang Bukti</div>
                                            <img src="${photoBB}" class="img-fluid rounded" style="max-height: 150px;" alt="Evidence Photo" onclick="window.open('${photoBB}', '_blank');">
                                        </div>
                                        ` : ''}
                            </div>
                        </div>
                                ` : ''}
                        </div>
                    </div>
                `;
                
                // Update the view full details link
                    const viewLink = modal.querySelector('.transaction-view-link');
                    if (viewLink) {
                        viewLink.href = `/transactions/${transaction.id}`;
                    }
                })
                .catch(error => {
                    console.error('Error fetching transaction:', error);
                    modalBody.innerHTML = `
                        <div class="text-center py-5">
                            <i class="fas fa-exclamation-circle text-danger" style="font-size: 3rem;"></i>
                            <p class="mt-3 text-danger">Transaction not found</p>
                            <p class="small text-muted">Please ensure the transaction exists and you have permission to view it.</p>
                        </div>
                    `;
                });
        }
        
        // Add click event listeners to details buttons in the transaction table
        document.querySelectorAll('.show-transaction-details').forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                const transactionId = this.getAttribute('data-transaction-id');
                if (transactionId) {
                showTransactionDetails(transactionId);
                } else {
                    console.error('No transaction ID provided');
                }
            });
        });

        // Ensure the dashboard module is initialized for this page
        if (typeof window.initializeDashboard === 'function') {
            window.initializeDashboard();
        }
    });
</script>

<style>
    /* Recent Approvals Styling */
    .approval-item {
        transition: all 0.2s ease;
    }
    
    .approval-item:hover {
        background-color: rgba(0, 0, 0, 0.02);
    }
    
    .approval-item:last-child {
        border-bottom: none !important;
    }
    
    .icon-circle {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .bg-primary-subtle {
        background-color: rgba(78, 115, 223, 0.1);
    }
    
    .bg-success-subtle {
        background-color: rgba(28, 200, 138, 0.1);
    }
    
    .bg-info-subtle {
        background-color: rgba(54, 185, 204, 0.1);
    }
    
    .bg-warning-subtle {
        background-color: rgba(246, 194, 62, 0.1);
    }
    
    .bg-danger-subtle {
        background-color: rgba(231, 74, 59, 0.1);
    }
    
    .approval-description {
        line-height: 1.3;
        word-break: break-word;
    }
    
    /* Dark mode support */
    [data-theme="dark"] .approval-item:hover {
        background-color: rgba(255, 255, 255, 0.05);
    }
    
    [data-theme="dark"] .bg-primary-subtle {
        background-color: rgba(78, 115, 223, 0.15);
    }
    
    [data-theme="dark"] .bg-success-subtle {
        background-color: rgba(28, 200, 138, 0.15);
    }
    
    [data-theme="dark"] .bg-info-subtle {
        background-color: rgba(54, 185, 204, 0.15);
    }
    
    [data-theme="dark"] .bg-warning-subtle {
        background-color: rgba(246, 194, 62, 0.15);
    }
    
    [data-theme="dark"] .bg-danger-subtle {
        background-color: rgba(231, 74, 59, 0.15);
    }
</style>
@endsection 