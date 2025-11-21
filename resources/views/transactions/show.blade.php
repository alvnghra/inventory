@extends('layouts.app')

@section('title', 'Detail Transaksi - Brankas Satba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-{{ $transaction->transactionType->name == 'depo' ? 'arrow-circle-down text-success' : 'arrow-circle-up text-warning' }} me-2"></i> 
                    Detail Transaksi
                </h1>
                <a href="{{ route('transactions.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="row">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                            <h5 class="m-0 fw-bold {{ $transaction->transactionType->name == 'depo' ? 'text-success' : 'text-warning' }}">
                                <i class="fas fa-info-circle me-2"></i> Informasi Transaksi
                            </h5>
                            <span style="
                                font-size: 1rem; 
                                min-width: 100px;
                                padding: 0.375rem 0.75rem;
                                border-radius: 50px;
                                font-weight: 500;
                                display: inline-block;
                                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                                background-color: {{ $transaction->isDeposit() ? '#4e73df' : '#ffc107' }}; 
                                color: {{ $transaction->isDeposit() ? '#ffffff' : '#212529' }};">
                                <i class="fas fa-{{ $transaction->isDeposit() ? 'arrow-circle-down' : 'arrow-circle-up' }} me-1"></i>
                                {{ $transaction->getTypeLabel() }}
                            </span>
                        </div>
                        <div class="card-body">
                            <div class="row mb-4">
                                <div class="col-md-6">
                                    <div class="transaction-info mb-4">
                                        <h5 class="transaction-item-name mb-3">
                                            <i class="fas fa-box me-2 {{ $transaction->transactionType->name == 'depo' ? 'text-success' : 'text-warning' }}"></i>
                                            @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                                <span>Multiple Items ({{ $transaction->transactionItems->count() }})</span>
                                            @else
                                                {{ $transaction->item ? $transaction->item->name : 'Unknown Item' }}
                                            @endif
                                        </h5>
                                        
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                        <div class="mb-3">
                                            <ul class="list-group">
                                                @foreach($transaction->transactionItems as $transItem)
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        {{ $transItem->item->name }}
                                                        <span class="badge bg-success rounded-pill">x {{ $transItem->quantity }}</span>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                        @endif
                                        
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="transaction-icon-container me-3">
                                                    <i class="fas fa-{{ $transaction->isDeposit() ? 'arrow-circle-down text-success' : 'arrow-circle-up text-warning' }} transaction-icon"></i>
                                                </div>
                                                <div>
                                                    <div class="text-muted small">Transaction Type</div>
                                                    <div class="transaction-type fw-bold">
                                                        <span style="
                                                            font-size: 1rem; 
                                                            min-width: 100px;
                                                            padding: 0.375rem 0.75rem;
                                                            border-radius: 50px;
                                                            font-weight: 500;
                                                            display: inline-block;
                                                            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                                                        <span style="
                                                            font-size: 1rem; 
                                                            min-width: 100px;
                                                            padding: 0.375rem 0.75rem;
                                                            border-radius: 50px;
                                                            font-weight: 500;
                                                            display: inline-block;
                                                            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
                                                            background-color: {{ $transaction->isDeposit() ? '#4e73df' : '#ffc107' }}; 
                                                            color: {{ $transaction->isDeposit() ? '#ffffff' : '#212529' }};">
                                                            <i class="fas fa-{{ $transaction->isDeposit() ? 'arrow-circle-down' : 'arrow-circle-up' }} me-1"></i>
                                                            {{ $transaction->getTypeLabel() }}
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
                                                    <div class="transaction-quantity fw-bold">{{ $transaction->getTotalQuantity() }}</div>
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
                                                    <div class="transaction-date fw-bold">{{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : $transaction->created_at->format('d M Y H:i') }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="transaction-icon-container me-3">
                                                    <i class="fas fa-user transaction-icon"></i>
                                                </div>
                                                <div>
                                                    <div class="text-muted small">Dibuat Oleh</div>
                                                    <div class="transaction-user fw-bold">{{ $transaction->createdBy ? $transaction->createdBy->full_name : '-' }}</div>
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
                                                    <div class="transaction-location fw-bold">{{ $transaction->location->name }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="transaction-icon-container me-3">
                                                    <i class="fas fa-exclamation-triangle transaction-icon {{ $transaction->is_strike ? 'text-danger' : 'text-secondary' }}"></i>
                                                </div>
                                                <div>
                                                    <div class="text-muted small">STRIKE</div>
                                                    <div class="transaction-strike fw-bold">
                                                        @if($transaction->is_strike)
                                                            <span class="badge bg-danger">
                                                                <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                                            </span>
                                                        @else
                                                            <span class="badge bg-secondary">No</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        @if($transaction->reference_number)
                                        <div class="mb-3">
                                            <div class="d-flex align-items-center mb-2">
                                                <div class="transaction-icon-container me-3">
                                                    <i class="fas fa-hashtag transaction-icon"></i>
                                                </div>
                                                <div>
                                                    <div class="text-muted small">Reference Number</div>
                                                    <div class="transaction-reference fw-bold">{{ $transaction->reference_number }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    @php
                                        // Parse transaction notes to extract structured data
                                        $nama = '';
                                        $kasus = '';
                                        $bb = '';
                                        $suspectPhoto = '';
                                        $bbPhoto = '';
                                        
                                        if($transaction->notes) {
                                            // Menggunakan regex untuk mengambil semua konten barang bukti, termasuk baris baru
                                            $namaMatch = [];
                                            $kasusMatch = [];
                                            $bbMatch = [];
                                            $suspectPhotoMatch = [];
                                            $bbPhotoMatch = [];
                                            
                                            preg_match('/Nama: (.+?)(?=\n|$)/', $transaction->notes, $namaMatch);
                                            preg_match('/Kasus: (.+?)(?=\n|$)/', $transaction->notes, $kasusMatch);
                                            preg_match('/BB: ([\s\S]+?)(?=\nFoto Suspect:|$)/', $transaction->notes, $bbMatch);
                                            preg_match('/Foto Suspect: (.+?)(?=\n|$)/', $transaction->notes, $suspectPhotoMatch);
                                            preg_match('/Foto BB: (.+?)(?=\n|$)/', $transaction->notes, $bbPhotoMatch);
                                            
                                            $nama = isset($namaMatch[1]) ? $namaMatch[1] : '';
                                            $kasus = isset($kasusMatch[1]) ? $kasusMatch[1] : '';
                                            $bb = isset($bbMatch[1]) ? $bbMatch[1] : '';
                                            $suspectPhoto = isset($suspectPhotoMatch[1]) ? $suspectPhotoMatch[1] : '';
                                            $bbPhoto = isset($bbPhotoMatch[1]) ? $bbPhotoMatch[1] : '';
                                        }
                                    @endphp
                                    
                                    <!-- Suspect Information Section -->
                                    @if($nama)
                                    <div class="mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light d-flex align-items-center">
                                                <i class="fas fa-user-circle me-2 text-primary"></i>
                                                <span class="fw-bold">Informasi Tersangka</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="d-flex mb-2">
                                                    <div style="width: 100px;" class="text-muted">Nama</div>
                                                    <div class="fw-medium">{{ $nama }}</div>
                                                </div>
                                                @if($suspectPhoto)
                                                <div class="mt-3">
                                                    <div class="text-muted mb-2">Foto Tersangka</div>
                                                    <a href="{{ $suspectPhoto }}" target="_blank" class="d-block">
                                                        <img src="{{ $suspectPhoto }}" alt="Suspect Photo" class="img-fluid rounded shadow-sm" style="max-height: 200px; cursor: pointer;">
                                                    </a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Withdraw Photo Section (even without suspect name) -->
                                    @if(!$nama && $suspectPhoto)
                                    <div class="mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light d-flex align-items-center">
                                                <i class="fas fa-image me-2 text-primary"></i>
                                                <span class="fw-bold">Foto Withdraw</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="mt-2">
                                                    <a href="{{ $suspectPhoto }}" target="_blank" class="d-block">
                                                        <img src="{{ $suspectPhoto }}" alt="Withdraw Photo" class="img-fluid rounded shadow-sm" style="max-height: 200px; cursor: pointer;">
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Case Information Section -->
                                    @if($kasus)
                                    <div class="mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light d-flex align-items-center">
                                                <i class="fas fa-gavel me-2 text-warning"></i>
                                                <span class="fw-bold">Informasi Kasus</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="p-2 rounded bg-light">
                                                    {{ $kasus }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- Evidence Section -->
                                    @if($bb)
                                    <div class="mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light d-flex align-items-center">
                                                <i class="fas fa-box me-2 text-danger"></i>
                                                <span class="fw-bold">Barang Bukti</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="p-2 rounded bg-light">
                                                    <pre class="small mb-0" style="white-space: pre-wrap; word-wrap: break-word;">{{ $bb }}</pre>
                                                </div>
                                                
                                                @if($bbPhoto)
                                                <div class="mt-3">
                                                    <div class="text-muted mb-2">Foto Barang Bukti</div>
                                                    <a href="{{ $bbPhoto }}" target="_blank" class="d-block">
                                                        <img src="{{ $bbPhoto }}" alt="BB Photo" class="img-fluid rounded shadow-sm" style="max-height: 200px; cursor: pointer;">
                                                    </a>
                                                </div>
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                    
                                    <!-- General Notes Section if no structured data -->
                                    @if(!$nama && !$kasus && !$bb && !$suspectPhoto && !$bbPhoto && $transaction->notes)
                                    <div class="mb-3">
                                        <div class="card border-0 shadow-sm">
                                            <div class="card-header bg-light d-flex align-items-center">
                                                <i class="fas fa-sticky-note me-2 text-info"></i>
                                                <span class="fw-bold">Catatan</span>
                                            </div>
                                            <div class="card-body">
                                                <div class="p-2 rounded bg-light">
                                                    {{ $transaction->notes }}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <!-- Transaction Status and Approval Information -->
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="transaction-icon-container me-3">
                                        <i class="fas fa-{{ $transaction->status == 'pending' ? 'clock' : ($transaction->status == 'approved' ? 'check-circle' : 'times-circle') }} transaction-icon"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Status</div>
                                        <div class="transaction-status fw-bold">
                                            <span class="badge {{ $transaction->getStatusBadgeClass() }}">
                                                {{ $transaction->getStatusLabel() }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($transaction->approval && ($transaction->status == 'approved' || $transaction->status == 'rejected'))
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="transaction-icon-container me-3">
                                        <i class="fas fa-user-shield transaction-icon"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Diproses Oleh</div>
                                        <div class="transaction-approver fw-bold">
                                            {{ $transaction->approval && $transaction->approval->approver ? $transaction->approval->approver->full_name : '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            {{ $transaction->approval && $transaction->approval->approved_at ? \Carbon\Carbon::parse($transaction->approval->approved_at)->format('d M Y H:i') : '-' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @if($transaction->approval && $transaction->approval->admin_notes)
                            <div class="mb-3">
                                <div class="d-flex align-items-center mb-2">
                                    <div class="transaction-icon-container me-3">
                                        <i class="fas fa-comment-alt transaction-icon"></i>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Catatan Admin</div>
                                        <div class="transaction-admin-notes">
                                            <pre class="bg-light p-2 rounded small mb-0">{{ $transaction->approval->admin_notes }}</pre>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endif
                            @endif
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-header bg-white py-3">
                            <h5 class="m-0 fw-bold text-primary">
                                <i class="fas fa-cogs me-2"></i> Actions
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-primary" onclick="window.print()">
                                    <i class="fas fa-print me-2"></i> Print Transaction Details
                                </button>
                                
                                <!-- Item Details Button -->
                                @if($transaction->item_id)
                                    <a href="{{ route('items.show', $transaction->item_id) }}" class="btn btn-info">
                                        <i class="fas fa-box me-2"></i> View Item Details
                                    </a>
                                @elseif($transaction->transactionItems && $transaction->transactionItems->count() > 0 && $transaction->transactionItems->first())
                                    <a href="{{ route('items.show', $transaction->transactionItems->first()->item_id) }}" class="btn btn-info">
                                        <i class="fas fa-boxes me-2"></i> View Item Details
                                    </a>
                                @endif
                                
                                <a href="{{ route('transactions.create') }}" class="btn btn-success">
                                    <i class="fas fa-plus me-2"></i> Create New Transaction
                                </a>
                                
                                <!-- Report Button -->
                                @if($transaction->item_id)
                                    <a href="{{ route('transactions.report') }}?item_id={{ $transaction->item_id }}" class="btn btn-warning">
                                        <i class="fas fa-file-alt me-2"></i> Item Transaction Report
                                    </a>
                                @elseif($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                    <a href="{{ route('transactions.report') }}" class="btn btn-warning">
                                        <i class="fas fa-file-alt me-2"></i> Transaction Report
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('styles')
<style>
    @media print {
        .navbar, .sidebar, footer, .card-header, .actions-card {
            display: none !important;
        }
        
        .card {
            border: none !important;
            box-shadow: none !important;
        }
        
        body {
            padding: 0 !important;
            margin: 0 !important;
        }
        
        .container-fluid {
            padding: 0 !important;
        }
        
        a[href]:after {
            content: none !important;
        }
    }
    
    .transaction-bb pre {
        white-space: pre-wrap;
        word-wrap: break-word;
    }
    
    /* Fix for dropdown buttons */
    .d-grid .dropdown {
        width: 100%;
    }
    
    .d-grid .dropdown-toggle {
        width: 100%;
        text-align: center;
    }
    
    .d-grid .dropdown-menu {
        width: 100%;
    }
</style>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize all dropdowns
        var dropdownElementList = [].slice.call(document.querySelectorAll('.dropdown-toggle'));
        var dropdownList = dropdownElementList.map(function (dropdownToggleEl) {
            return new bootstrap.Dropdown(dropdownToggleEl);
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