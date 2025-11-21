@extends('layouts.app')

@section('title', 'Persetujuan Transaksi - Brankas Satba')

@section('styles')
<style>
    .approval-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        overflow: hidden;
        margin-bottom: 1.5rem;
    }
    
    .approval-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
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
    
    .card-footer {
        background: white;
        border-top: none;
        padding: 1rem 1.5rem;
    }
    
    .table-responsive {
        padding: 0;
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
    
    .status-badge {
        padding: 0.4rem 0.8rem;
        border-radius: 50px;
        font-weight: 500;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
    
    .action-btn {
        border-radius: 50px;
        transition: all 0.2s;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        margin: 0 0.2rem;
    }
    
    .action-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(0,0,0,0.15);
    }
    
    .action-btn.approve {
        background: linear-gradient(45deg, #1cc88a, #20c997);
        border: none;
    }
    
    .action-btn.reject {
        background: linear-gradient(45deg, #e74a3b, #e95c4f);
        border: none;
    }
    
    .action-btn.view {
        background: linear-gradient(45deg, #4e73df, #3a65d8);
        border: none;
    }
    
    .transaction-row {
        transition: all 0.2s ease;
    }
    
    .transaction-row:hover {
        background-color: rgba(78, 115, 223, 0.05) !important;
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
    
    .filter-badge {
        padding: 0.3rem 0.6rem;
        border-radius: 50px;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
        display: inline-block;
        transition: all 0.2s;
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
    
    .nav-tabs {
        border-bottom: none;
        margin-bottom: 1.5rem;
    }
    
    .nav-tabs .nav-link {
        border: none;
        border-radius: 50px;
        padding: 0.6rem 1.2rem;
        margin-right: 0.5rem;
        color: #5a5c69;
        font-weight: 500;
        transition: all 0.2s;
    }
    
    .nav-tabs .nav-link:hover {
        background-color: #f8f9fc;
        color: #4e73df;
    }
    
    .nav-tabs .nav-link.active {
        color: white;
        background: linear-gradient(45deg, #4e73df, #3a65d8);
        box-shadow: 0 4px 10px rgba(78, 115, 223, 0.3);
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
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-3">
    <div class="row">
        <div class="col-lg-12">
            <h1 class="main-title h3 text-primary">
                <i class="fas fa-clipboard-check me-2"></i> Persetujuan Transaksi
            </h1>

            <!-- Filters Card -->
            <div class="card approval-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-primary"><i class="fas fa-filter me-2"></i>Filter Transaksi</h5>
                    <a href="{{ route('approvals.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                        <i class="fas fa-sync-alt me-1"></i> Reset Filter
                    </a>
                </div>
                <div class="card-body">
                    @if(request('type') || request('date_from') || request('date_to'))
                    <div class="mb-3">
                        <span class="text-muted me-2">Filter Aktif:</span>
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
                    
                    <form action="{{ route('approvals.index') }}" method="GET" class="mb-0">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="type" class="form-label fw-medium"><i class="fas fa-exchange-alt me-1 text-warning"></i> Tipe Transaksi</label>
                                    <select class="form-select shadow-none" id="type" name="type">
                                        <option value="">Semua Tipe</option>
                                        <option value="depo" {{ request('type') == 'depo' ? 'selected' : '' }}>Masuk</option>
                                        <option value="withdraw" {{ request('type') == 'withdraw' ? 'selected' : '' }}>Keluar</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_from" class="form-label fw-medium"><i class="fas fa-calendar-minus me-1 text-success"></i> Dari Tanggal</label>
                                    <input type="date" class="form-control shadow-none" id="date_from" name="date_from" value="{{ request('date_from') }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_to" class="form-label fw-medium"><i class="fas fa-calendar-plus me-1 text-success"></i> Sampai Tanggal</label>
                                    <input type="date" class="form-control shadow-none" id="date_to" name="date_to" value="{{ request('date_to') }}">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Hidden inputs to preserve pagination states for all tabs -->
                        <input type="hidden" name="pending_page" value="{{ request('pending_page', 1) }}">
                        <input type="hidden" name="approved_page" value="{{ request('approved_page', 1) }}">
                        <input type="hidden" name="rejected_page" value="{{ request('rejected_page', 1) }}">
                        
                        <div class="form-group mt-3">
                            <button type="submit" class="btn btn-primary rounded-pill px-4">
                                <i class="fas fa-filter me-1"></i> Terapkan Filter
                            </button>
                            <a href="{{ route('approvals.index') }}" class="btn btn-secondary rounded-pill px-4">
                                <i class="fas fa-sync me-1"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Pending Approvals Card -->
            <div class="card approval-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="m-0 fw-bold text-primary"><i class="fas fa-clock me-2"></i>Transaksi Tertunda</h5>
                    <span class="badge bg-info text-white rounded-pill px-3 py-2">{{ $pendingTransactions->total() }} Transaksi</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="pendingTransactionsTable">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-3">Tanggal</th>
                                    <th>Item</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Lokasi</th>
                                    <th>Dibuat Oleh</th>
                                    <th>STRIKE</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pendingTransactions as $transaction)
                                <tr class="transaction-row {{ $transaction->isDeposit() ? 'bg-primary-subtle' : ($transaction->isWithdrawal() ? 'bg-warning-subtle' : '') }}">
                                    <td class="ps-3">
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            {{ $transaction->transaction_date ? (is_string($transaction->transaction_date) ? $transaction->transaction_date : $transaction->transaction_date->format('d M Y H:i')) : (is_string($transaction->created_at) ? $transaction->created_at : $transaction->created_at->format('d M Y H:i')) }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->transactionItems->count() > 0)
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
                                        <span class="badge bg-info text-dark">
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
                                        @if($transaction->is_strike)
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-2">
                                            <a href="{{ route('approvals.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                                Details
                                            </a>
                                            <a href="{{ route('approvals.approve', ['transaction' => $transaction->id]) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-check me-1"></i> Setujui
                                            </a>
                                            <a href="{{ route('approvals.reject', ['transaction' => $transaction->id]) }}?admin_notes=Ditolak" class="btn btn-sm btn-danger">
                                                <i class="fas fa-times me-1"></i> Tolak
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="empty-state d-flex flex-column align-items-center justify-content-center">
                                            <i class="fas fa-clipboard-check fa-3x mb-3 text-muted"></i>
                                            <p class="text-muted mb-3">Tidak ada transaksi tertunda</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if($pendingTransactions->count() > 0)
                    <div class="card-footer">
                        {{ $pendingTransactions->appends([
                            'type' => request('type'),
                            'date_from' => request('date_from'),
                            'date_to' => request('date_to'),
                            'approved_page' => request('approved_page', 1),
                            'rejected_page' => request('rejected_page', 1)
                        ])->links() }}
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Approved/Rejected Transactions Section -->
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-lg-12">
            <!-- Tabs for Transaction Status -->
            <ul class="nav nav-tabs" id="transactionTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="approved-tab" data-bs-toggle="tab" data-bs-target="#approved" type="button" role="tab" aria-controls="approved" aria-selected="true">
                        <i class="fas fa-check-circle text-success me-2"></i>Disetujui
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="rejected-tab" data-bs-toggle="tab" data-bs-target="#rejected" type="button" role="tab" aria-controls="rejected" aria-selected="false">
                        <i class="fas fa-times-circle text-danger me-2"></i>Ditolak
                    </button>
                </li>
            </ul>
            
            <!-- Tab Content -->
            <div class="tab-content" id="transactionTabsContent">
                <!-- Approved Transactions Tab -->
                <div class="tab-pane fade show active" id="approved" role="tabpanel" aria-labelledby="approved-tab">
                    <div class="card approval-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-success"><i class="fas fa-check-circle me-2"></i>Transaksi Disetujui</h5>
                            <span class="badge bg-success text-white rounded-pill px-3 py-2">{{ $approvedTransactions->total() ?? 0 }} Transaksi</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="approvedTransactionsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Tanggal</th>
                                            <th>Item</th>
                                            <th>Tipe</th>
                                            <th>Jumlah</th>
                                            <th>Dibuat Oleh</th>
                                            <th>STRIKE</th>
                                            <th>Disetujui Oleh</th>
                                            <th>Tanggal Persetujuan</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($approvedTransactions as $transaction)
                                        <tr class="transaction-row {{ $transaction->isDeposit() ? 'bg-primary-subtle' : ($transaction->isWithdrawal() ? 'bg-warning-subtle' : '') }}">
                                            <td class="ps-3">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </span>
                                                    {{ $transaction->transaction_date ? (is_string($transaction->transaction_date) ? $transaction->transaction_date : $transaction->transaction_date->format('d M Y H:i')) : (is_string($transaction->created_at) ? $transaction->created_at : $transaction->created_at->format('d M Y H:i')) }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($transaction->transactionItems->count() > 0)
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
                                                <div class="d-flex align-items-center">
                                                    {{ $transaction->createdBy ? $transaction->createdBy->full_name : '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($transaction->is_strike)
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ optional($transaction->approval)->approver ? optional($transaction->approval)->approver->full_name : '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                {{ optional($transaction->approval)->approved_at ? (is_string(optional($transaction->approval)->approved_at) ? optional($transaction->approval)->approved_at : optional($transaction->approval)->approved_at->format('d M Y H:i')) : '-' }}
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-external-link-alt me-1"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-5">
                                                <div class="empty-state d-flex flex-column align-items-center justify-content-center">
                                                    <i class="fas fa-check-circle fa-3x mb-3 text-muted"></i>
                                                    <p class="text-muted mb-3">Tidak ada transaksi yang disetujui</p>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            @if($approvedTransactions->count() > 0)
                            <div class="card-footer">
                                {{ $approvedTransactions->appends([
                                    'type' => request('type'),
                                    'date_from' => request('date_from'),
                                    'date_to' => request('date_to'),
                                    'pending_page' => request('pending_page', 1),
                                    'rejected_page' => request('rejected_page', 1)
                                ])->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
                
                <!-- Rejected Transactions Tab -->
                <div class="tab-pane fade" id="rejected" role="tabpanel" aria-labelledby="rejected-tab">
                    <div class="card approval-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold text-danger"><i class="fas fa-times-circle me-2"></i>Transaksi Ditolak</h5>
                            <span class="badge bg-danger text-white rounded-pill px-3 py-2">{{ $rejectedTransactions->total() ?? 0 }} Transaksi</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0" id="rejectedTransactionsTable">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="ps-3">Tanggal</th>
                                            <th>Item</th>
                                            <th>Tipe</th>
                                            <th>Jumlah</th>
                                            <th>Dibuat Oleh</th>
                                            <th>STRIKE</th>
                                            <th>Ditolak Oleh</th>
                                            <th>Alasan Penolakan</th>
                                            <th class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($rejectedTransactions as $transaction)
                                        <tr class="transaction-row {{ $transaction->isDeposit() ? 'bg-primary-subtle' : ($transaction->isWithdrawal() ? 'bg-warning-subtle' : '') }}">
                                            <td class="ps-3">
                                                <div class="d-flex align-items-center">
                                                    <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                                        <i class="fas fa-calendar-alt"></i>
                                                    </span>
                                                    {{ $transaction->transaction_date ? (is_string($transaction->transaction_date) ? $transaction->transaction_date : $transaction->transaction_date->format('d M Y H:i')) : (is_string($transaction->created_at) ? $transaction->created_at : $transaction->created_at->format('d M Y H:i')) }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($transaction->transactionItems->count() > 0)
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
                                                <div class="d-flex align-items-center">
                                                    {{ $transaction->createdBy ? $transaction->createdBy->full_name : '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                @if($transaction->is_strike)
                                                    <span class="badge bg-danger">
                                                        <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                                    </span>
                                                @else
                                                    <span class="badge bg-secondary">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    {{ optional($transaction->approval)->rejectedBy ? optional($transaction->approval)->rejectedBy->full_name : '-' }}
                                                </div>
                                            </td>
                                            <td>
                                                {{ optional($transaction->approval)->admin_notes ?: '-' }}
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fas fa-external-link-alt me-1"></i> Detail
                                                </a>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="9" class="text-center py-5">
                                                <div class="empty-state d-flex flex-column align-items-center justify-content-center">
                                                    <i class="fas fa-times-circle fa-3x mb-3 text-muted"></i>
                                                    <p class="text-muted mb-3">Tidak ada transaksi yang ditolak</p>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                            
                            @if($rejectedTransactions->count() > 0)
                            <div class="card-footer">
                                {{ $rejectedTransactions->appends([
                                    'type' => request('type'),
                                    'date_from' => request('date_from'),
                                    'date_to' => request('date_to'),
                                    'pending_page' => request('pending_page', 1),
                                    'approved_page' => request('approved_page', 1)
                                ])->links() }}
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Approval Modal -->
<div class="modal fade" id="quickApprovalModal" tabindex="-1" aria-labelledby="quickApprovalModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickApprovalModalLabel">Setujui Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Replace the existing form with a basic direct form -->
                <div id="transaction-details">
                    <p>ID Transaksi: <span id="approval-transaction-id"></span></p>
                </div>
                
                <p>Apakah Anda yakin ingin menyetujui transaksi ini?</p>
                
                <div id="debug-approval-url" class="alert alert-info mb-3" style="word-break: break-all;">
                    URL Debug akan tampil disini
                </div>
                
                <!-- Alternatif link untuk debugging -->
                <div class="alert alert-warning mb-3">
                    <p>Jika tombol Setujui tidak berfungsi, coba gunakan link alternatif ini:</p>
                    <a id="approval-alt-link" href="#" class="btn btn-warning mt-2 mb-2" style="display:none;">
                        <i class="fas fa-external-link-alt me-1"></i> Setujui dengan GET Method
                    </a>
                    
                    <hr>
                    <p>Atau gunakan tombol action alternatif di bawah ini:</p>
                    <div id="direct-approval-buttons">
                        <!-- Tombol akan ditambahkan melalui JavaScript -->
                    </div>
                </div>
                
                <!-- Basic Form Example -->
                <form id="directApprovalForm" method="POST" action="">
                    @csrf
                    @method('POST')
                    <input type="hidden" id="direct-transaction-id-input" name="transaction_id" value="">
                    <input type="hidden" name="_method" value="POST">
                    <div class="mb-3">
                        <label for="admin_notes" class="form-label">Catatan Admin (Opsional)</label>
                        <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Setujui</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Quick Rejection Modal -->
<div class="modal fade" id="quickRejectModal" tabindex="-1" aria-labelledby="quickRejectModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickRejectModalLabel">Tolak Transaksi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- Replace the existing form with a basic direct form -->
                <div id="transaction-details">
                    <p>ID Transaksi: <span id="reject-transaction-id"></span></p>
                </div>
                
                <p>Apakah Anda yakin ingin menolak transaksi ini?</p>
                
                <div id="debug-reject-url" class="alert alert-info mb-3" style="word-break: break-all;">
                    URL Debug akan tampil disini
                </div>
                
                <!-- Alternatif link untuk debugging -->
                <div class="alert alert-warning mb-3">
                    <p>Jika tombol Tolak tidak berfungsi, coba gunakan link alternatif ini:</p>
                    <a id="reject-alt-link" href="#" class="btn btn-warning mt-2 mb-2" style="display:none;">
                        <i class="fas fa-external-link-alt me-1"></i> Tolak dengan GET Method
                    </a>
                    
                    <hr>
                    <p>Atau gunakan tombol action alternatif di bawah ini:</p>
                    <div id="direct-reject-buttons">
                        <!-- Tombol akan ditambahkan melalui JavaScript -->
                    </div>
                </div>
                
                <!-- Basic Form Example -->
                <form id="directRejectForm" method="POST" action="">
                    @csrf
                    @method('POST')
                    <input type="hidden" id="direct-reject-transaction-id-input" name="transaction_id" value="">
                    <input type="hidden" name="_method" value="POST">
                    <div class="mb-3">
                        <label for="reject_admin_notes" class="form-label">Alasan Penolakan (Wajib)</label>
                        <textarea class="form-control" id="reject_admin_notes" name="admin_notes" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                </form>
            </div>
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

        // Enable tabs
        const tabTriggerList = [].slice.call(document.querySelectorAll('#transactionTabs .nav-link'));
        tabTriggerList.forEach(function (tabTriggerEl) {
            tabTriggerEl.addEventListener('click', function (event) {
                event.preventDefault();
                const tab = new bootstrap.Tab(tabTriggerEl);
                tab.show();
            });
        });
        
        // Add hover effect to transaction rows
        const transactionRows = document.querySelectorAll('.transaction-row');
        transactionRows.forEach(row => {
            row.style.cursor = 'pointer';
            
            row.addEventListener('click', function(e) {
                // Don't trigger if clicking on action buttons
                if (e.target.closest('.btn') || e.target.closest('a') || e.target.tagName === 'A') {
                    return;
                }
                
                // Find the detail link in this row and click it
                const detailLink = this.querySelector('a[href*="/transactions/"]') || this.querySelector('a[href*="/approvals/"]');
                if (detailLink) {
                    detailLink.click();
                }
            });
        });
        
        // Function to show loading overlay
        function showLoadingOverlay(message = 'Loading...') {
            // Create and show loading overlay
            const loadingOverlay = document.createElement('div');
            loadingOverlay.style.position = 'fixed';
            loadingOverlay.style.top = '0';
            loadingOverlay.style.left = '0';
            loadingOverlay.style.width = '100%';
            loadingOverlay.style.height = '100%';
            loadingOverlay.style.backgroundColor = 'rgba(255, 255, 255, 0.7)';
            loadingOverlay.style.display = 'flex';
            loadingOverlay.style.justifyContent = 'center';
            loadingOverlay.style.alignItems = 'center';
            loadingOverlay.style.zIndex = '9999';
            
            // Add loading spinner
            loadingOverlay.innerHTML = `
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 fw-medium text-primary">${message}</p>
                </div>
            `;
            
            document.body.appendChild(loadingOverlay);
        }
        
        // Confirmation for approval/rejection actions
        const approveButtons = document.querySelectorAll('.action-btn.approve');
        const rejectButtons = document.querySelectorAll('.action-btn.reject');
        
        approveButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin ingin menyetujui transaksi ini?')) {
                    e.preventDefault();
                } else {
                    showLoadingOverlay('Sedang memproses persetujuan...');
                }
            });
        });
        
        rejectButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                const reason = prompt('Alasan penolakan:', 'Ditolak');
                if (reason === null) {
                    e.preventDefault();
                    return;
                }
                
                // Get the current href and append or replace the admin_notes parameter
                let href = this.getAttribute('href');
                const hasParams = href.includes('?');
                
                if (hasParams) {
                    // Check if admin_notes already exists in the URL
                    if (href.includes('admin_notes=')) {
                        // Replace existing admin_notes parameter
                        href = href.replace(/admin_notes=[^&]*/, `admin_notes=${encodeURIComponent(reason)}`);
                    } else {
                        // Append admin_notes parameter
                        href += `&admin_notes=${encodeURIComponent(reason)}`;
                    }
                } else {
                    // Add admin_notes as the first parameter
                    href += `?admin_notes=${encodeURIComponent(reason)}`;
                }
                
                this.setAttribute('href', href);
                showLoadingOverlay('Sedang memproses penolakan...');
            });
        });
        
        // Add animation for tab switching
        document.querySelectorAll('#transactionTabs .nav-link').forEach(tab => {
            tab.addEventListener('shown.bs.tab', function() {
                const targetId = this.getAttribute('data-bs-target');
                const targetPane = document.querySelector(targetId);
                
                if (targetPane) {
                    targetPane.style.animation = 'fadeIn 0.3s ease-out';
                    setTimeout(() => {
                        targetPane.style.animation = '';
                    }, 300);
                }
            });
        });
        
        // Function to handle filter form submission with loading indicator
        const filterForm = document.querySelector('form[action*="approvals.index"]');
        if (filterForm) {
            filterForm.addEventListener('submit', function() {
                showLoadingOverlay('Sedang memproses filter...');
            });
        }
    });
</script>
@endsection 