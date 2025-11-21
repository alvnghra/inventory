@extends('layouts.app')

@section('title', 'Review Transaksi - Brankas Satba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-clipboard-check me-2"></i> Review Transaksi
                </h1>
                <a href="{{ route('approvals.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <!-- Transaction Details Card -->
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="m-0 fw-bold text-primary"><i class="fas fa-info-circle me-2"></i>Detail Transaksi</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Item</th>
                                    <td>: 
                                        @if($transaction->transactionItems->count() > 0)
                                            <strong>Multiple Items ({{ $transaction->transactionItems->count() }})</strong>
                                            <div class="mt-2">
                                                <ul class="list-group">
                                                    @foreach($transaction->transactionItems as $item)
                                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                                            {{ $item->item->name }}
                                                            <span class="badge bg-success rounded-pill">x {{ $item->quantity }}</span>
                                                        </li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @else
                                            <strong>{{ $transaction->item ? $transaction->item->name : 'Unknown Item' }}</strong>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Tipe Transaksi</th>
                                    <td>: 
                                        <span style="
                                            font-size: 0.9rem; 
                                            min-width: 80px;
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
                                    </td>
                                </tr>
                                <tr>
                                    <th>Jumlah</th>
                                    <td>: <strong>{{ $transaction->getTotalQuantity() }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Tanggal</th>
                                    <td>: {{ $transaction->transaction_date->format('d M Y H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <th width="30%">Lokasi</th>
                                    <td>: 
                                        @if($transaction->isDeposit() && $transaction->destinationLocation)
                                            <strong>{{ $transaction->destinationLocation->name }}</strong>
                                        @elseif($transaction->isWithdrawal() && $transaction->sourceLocation)
                                            <strong>{{ $transaction->sourceLocation->name }}</strong>
                                        @else
                                            <strong>{{ $transaction->sourceLocation ? $transaction->sourceLocation->name : ($transaction->destinationLocation ? $transaction->destinationLocation->name : 'Unknown') }}</strong>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th>Staff</th>
                                    <td>: <strong>{{ $transaction->createdBy->username }}</strong></td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td>: 
                                        <span class="badge bg-info rounded-pill">
                                            <i class="fas fa-clock me-1"></i>
                                            {{ $transaction->getStatusLabel() }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Referensi</th>
                                    <td>: {{ $transaction->reference_number ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <th>STRIKE</th>
                                    <td>: 
                                        @if($transaction->is_strike)
                                            <span class="badge bg-danger">
                                                <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">No</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12">
                            <h6 class="fw-bold">Catatan Staff:</h6>
                            <div class="p-3 bg-light rounded">
                                {{ $transaction->notes ?? 'Tidak ada catatan.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approval Actions Card -->
            <div class="row">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-4 border-success border-start border-5">
                        <div class="card-header bg-white py-3">
                            <h5 class="m-0 fw-bold text-success"><i class="fas fa-check-circle me-2"></i>Setujui Transaksi</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('approvals.approve', $transaction) }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="admin_notes" class="form-label">Catatan Admin (Opsional)</label>
                                    <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" placeholder="Tambahkan catatan opsional untuk persetujuan ini..."></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-success">
                                        <i class="fas fa-check me-1"></i> Setujui Transaksi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 mb-4 border-danger border-start border-5">
                        <div class="card-header bg-white py-3">
                            <h5 class="m-0 fw-bold text-danger"><i class="fas fa-times-circle me-2"></i>Tolak Transaksi</h5>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('approvals.reject', $transaction) }}" method="POST">
                                @csrf
                                <div class="form-group mb-3">
                                    <label for="reject_admin_notes" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="reject_admin_notes" name="admin_notes" rows="3" placeholder="Berikan alasan penolakan transaksi ini..." required></textarea>
                                </div>
                                <div class="d-grid gap-2">
                                    <button type="submit" class="btn btn-danger">
                                        <i class="fas fa-times me-1"></i> Tolak Transaksi
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection 