@extends('layouts.app')

@section('title', 'Deposit Barang')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-arrow-circle-down me-2 text-primary"></i>Deposit Barang</h2>
        <a href="{{ route('depo.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Deposit
        </a>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header py-3 bg-white d-flex justify-content-between align-items-center">
            <h6 class="m-0 fw-bold text-primary"><i class="fas fa-history me-2"></i>Deposit History</h6>
            <div class="d-flex">
                <div class="dropdown me-2">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-download me-1"></i> Export
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="exportDropdown">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-excel me-2"></i>Excel</a></li>
                        <li><a class="dropdown-item" href="#"><i class="fas fa-file-pdf me-2"></i>PDF</a></li>
                    </ul>
                </div>
                <a href="{{ route('depo.index') }}" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-sync-alt me-1"></i> Refresh
                </a>
            </div>
        </div>
        
        <div class="card-body">
            @livewire('depo.depo-list')
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Any additional scripts if needed
</script>
@endsection 