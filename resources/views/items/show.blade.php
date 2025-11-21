@extends('layouts.app')

@section('title', 'Detail Brangkas - Brankas Satba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{ $item->name }}</h1>
                <div>
                    @if(!auth()->user()->hasRole('staff'))
                    <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    @endif
                    <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <div class="row">
                <!-- Display item information for each location -->
                @if($locations->count() > 0)
                    @foreach($locations as $location)
                        <div class="col-lg-6 mb-4">
                            <div class="card shadow">
                                <div class="card-header py-3">
                                    <h6 class="m-0 font-weight-bold text-primary">Informasi Brangkas</h6>
                                </div>
                                <div class="card-body">
                                    @php
                                        $locationId = $location->id;
                                        $locationStock = isset($locationStockLevels[$locationId]) ? $locationStockLevels[$locationId] : 0;
                                        
                                        $locationStatus = 'bg-success';
                                        if ($locationStock <= $item->min_stock) {
                                            $locationStatus = 'bg-danger';
                                        } elseif ($locationStock <= $item->min_stock * 1.5) {
                                            $locationStatus = 'bg-warning text-dark';
                                        }
                                    @endphp

                                    <table class="table table-bordered">
                                        <tr>
                                            <th style="width: 35%">Nama Brangkas</th>
                                            <td>{{ $item->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Lokasi</th>
                                            <td>{{ $location->name }}</td>
                                        </tr>
                                        <tr>
                                            <th>Deskripsi</th>
                                            <td>{{ $item->description ?: 'Tidak Ada' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Minimal Stok</th>
                                            <td>{{ $item->min_stock }}</td>
                                        </tr>
                                        <tr>
                                            <th>Total Stok Saat Ini</th>
                                            <td><span class="badge {{ $locationStatus }}">{{ $locationStock }}</span></td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Ditambahkan</th>
                                            <td>{{ $item->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Terakhir Diperbarui</th>
                                            <td>{{ $item->updated_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <div class="alert alert-info">
                            Tidak ada lokasi yang tersedia. Harap tambahkan lokasi terlebih dahulu.
                        </div>
                    </div>
                @endif
            </div>

            <!-- Replace Warehouse A and Storage B sections with dynamic generation -->
            <div class="row mb-4 mt-4">
                <div class="col-12">
                    <h4 class="mb-3">Informasi Stok Semua Lokasi</h4>
                </div>
            </div>

            <div class="row mb-4">
                @foreach($locations as $location)
                    <div class="col-lg-6 mb-4">
                        <div class="card shadow">
                            <div class="card-header py-3 bg-primary text-white">
                                <h6 class="m-0 font-weight-bold">Informasi Brangkas - {{ $location->name }}</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $locationId = $location->id;
                                    $locationStock = isset($locationStockLevels[$locationId]) ? $locationStockLevels[$locationId] : 0;
                                    
                                    $locationStatus = 'bg-success';
                                    if ($locationStock <= $item->min_stock) {
                                        $locationStatus = 'bg-danger';
                                    } elseif ($locationStock <= $item->min_stock * 1.5) {
                                        $locationStatus = 'bg-warning text-dark';
                                    }
                                    $locationPercentage = $item->min_stock > 0 ? ($locationStock / $item->min_stock) * 100 : 100;
                                @endphp

                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5>Stok Saat Ini:</h5>
                                    <h3><span class="badge {{ $locationStatus }} fs-4">{{ $locationStock }}</span></h3>
                                </div>

                                <div class="progress mb-4">
                                    <div class="progress-bar {{ $locationStatus }}" role="progressbar" 
                                        style="width: {{ min($locationPercentage, 100) }}%" 
                                        aria-valuenow="{{ $locationStock }}" 
                                        aria-valuemin="0" 
                                        aria-valuemax="{{ $item->min_stock }}"></div>
                                </div>

                                <div class="mt-3">
                                    @if($locationStock <= $item->min_stock)
                                        <div class="alert alert-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i> Stok {{ $location->name }} berada di bawah batas minimum!
                                        </div>
                                    @elseif($locationStock <= $item->min_stock * 1.5)
                                        <div class="alert alert-warning">
                                            <i class="fas fa-exclamation-circle me-2"></i> Stok {{ $location->name }} mendekati batas minimum!
                                        </div>
                                    @else
                                        <div class="alert alert-success">
                                            <i class="fas fa-check-circle me-2"></i> Stok {{ $location->name }} dalam kondisi normal
                                        </div>
                                    @endif
                                </div>

                                @if(auth()->user()->hasRole('superadmin'))
                                <div class="mt-4 text-center">
                                    <button class="btn btn-success btn-sm me-2" data-bs-toggle="modal" data-bs-target="#addStockModal{{ $location->id }}">
                                        <i class="fas fa-plus-circle me-1"></i> Tambah Stok
                                    </button>
                                    <button class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#reduceStockModal{{ $location->id }}" 
                                            {{ $locationStock <= 0 ? 'disabled' : '' }}>
                                        <i class="fas fa-minus-circle me-1"></i> Kurangi Stok
                                    </button>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Add Stock Modal for {{ $location->name }} -->
                    <div class="modal fade" id="addStockModal{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="addStockModal{{ $location->id }}Label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{ route('transactions.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="type" value="depo">
                                    <input type="hidden" name="location_id" value="{{ $location->id }}">
                                    
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="addStockModal{{ $location->id }}Label">Tambah Stok - {{ $location->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="quantity_{{ $location->id }}_in">Jumlah <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="quantity_{{ $location->id }}_in" name="quantity" required min="1">
                                        </div>
                                        <div class="form-group">
                                            <label for="reference_number_{{ $location->id }}_in">Nomor Referensi <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="reference_number_{{ $location->id }}_in" name="reference_number" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nama_{{ $location->id }}_in">Nama Tersangka</label>
                                            <input type="text" class="form-control" id="nama_{{ $location->id }}_in" name="nama">
                                        </div>
                                        <div class="form-group">
                                            <label for="kasus_{{ $location->id }}_in">Detail Kasus</label>
                                            <textarea class="form-control" id="kasus_{{ $location->id }}_in" name="kasus" rows="2"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="bb_{{ $location->id }}_in">Barang Bukti</label>
                                            <textarea class="form-control" id="bb_{{ $location->id }}_in" name="bb" rows="2"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="suspect_photo_{{ $location->id }}_in">URL Foto Tersangka</label>
                                            <input type="text" class="form-control" id="suspect_photo_{{ $location->id }}_in" name="suspect_photo" placeholder="https://example.com/image.jpg">
                                        </div>
                                        <div class="form-group">
                                            <label for="bb_photo_{{ $location->id }}_in">URL Foto Barang Bukti</label>
                                            <input type="text" class="form-control" id="bb_photo_{{ $location->id }}_in" name="bb_photo" placeholder="https://example.com/image.jpg">
                                        </div>
                                        <div class="form-group">
                                            <label for="notes_{{ $location->id }}_in">Catatan Tambahan</label>
                                            <textarea class="form-control" id="notes_{{ $location->id }}_in" name="notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-success">Tambah Stok</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Reduce Stock Modal for {{ $location->name }} -->
                    <div class="modal fade" id="reduceStockModal{{ $location->id }}" tabindex="-1" role="dialog" aria-labelledby="reduceStockModal{{ $location->id }}Label" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <form action="{{ route('transactions.store') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="item_id" value="{{ $item->id }}">
                                    <input type="hidden" name="type" value="withdraw">
                                    <input type="hidden" name="location_id" value="{{ $location->id }}">
                                    
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="reduceStockModal{{ $location->id }}Label">Kurangi Stok - {{ $location->name }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label for="quantity_{{ $location->id }}_out">Jumlah <span class="text-danger">*</span></label>
                                            <input type="number" class="form-control" id="quantity_{{ $location->id }}_out" name="quantity" required min="1" max="{{ $locationStock }}">
                                        </div>
                                        <div class="form-group">
                                            <label for="reference_number_{{ $location->id }}_out">Nomor Referensi <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="reference_number_{{ $location->id }}_out" name="reference_number" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="nama_{{ $location->id }}_out">Nama Tersangka</label>
                                            <input type="text" class="form-control" id="nama_{{ $location->id }}_out" name="nama">
                                        </div>
                                        <div class="form-group">
                                            <label for="kasus_{{ $location->id }}_out">Detail Kasus</label>
                                            <textarea class="form-control" id="kasus_{{ $location->id }}_out" name="kasus" rows="2"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="bb_{{ $location->id }}_out">Barang Bukti</label>
                                            <textarea class="form-control" id="bb_{{ $location->id }}_out" name="bb" rows="2"></textarea>
                                        </div>
                                        <div class="form-group">
                                            <label for="suspect_photo_{{ $location->id }}_out">URL Foto Tersangka</label>
                                            <input type="text" class="form-control" id="suspect_photo_{{ $location->id }}_out" name="suspect_photo" placeholder="https://example.com/image.jpg">
                                        </div>
                                        <div class="form-group">
                                            <label for="bb_photo_{{ $location->id }}_out">URL Foto Barang Bukti</label>
                                            <input type="text" class="form-control" id="bb_photo_{{ $location->id }}_out" name="bb_photo" placeholder="https://example.com/image.jpg">
                                        </div>
                                        <div class="form-group">
                                            <label for="notes_{{ $location->id }}_out">Catatan Tambahan</label>
                                            <textarea class="form-control" id="notes_{{ $location->id }}_out" name="notes" rows="3"></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Kurangi Stok</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Transaction History -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Transaksi</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="transactionsTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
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
                                <tr class="{{ $transaction->transactionType->name == 'depo' ? 'table-success-subtle' : 'table-warning-subtle' }}">
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-light text-dark border me-2">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') : $transaction->created_at->format('d M Y H:i') }}
                                        </div>
                                    </td>
                                    <td class="fw-medium">
                                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                            <span class="badge bg-light text-dark border me-1 mb-1">
                                                <i class="fas fa-boxes me-1"></i>{{ $transaction->transactionItems->count() }} items
                                            </span>
                                            <div>
                                            @foreach($transaction->transactionItems->take(2) as $index => $transItem)
                                                {{ $transItem->item->name }}{{ $index < min(1, $transaction->transactionItems->count() - 1) ? ', ' : '' }}
                                            @endforeach
                                            @if($transaction->transactionItems->count() > 2)
                                                <span class="text-muted">dan {{ $transaction->transactionItems->count() - 2 }} lainnya</span>
                                            @endif
                                            </div>
                                        @else
                                            {{ $transaction->item ? $transaction->item->name : 'Multiple Items' }}
                                        @endif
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
                                        <span class="fw-semibold">{{ $transaction->getTotalQuantity() }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            <i class="fas fa-map-marker-alt me-1"></i>
                                            @if($transaction->isDeposit() && $transaction->destinationLocation)
                                                {{ $transaction->destinationLocation->name }}
                                            @elseif($transaction->isWithdrawal() && $transaction->sourceLocation)
                                                {{ $transaction->sourceLocation->name }}
                                            @else
                                                {{ $transaction->sourceLocation ? $transaction->sourceLocation->name : ($transaction->destinationLocation ? $transaction->destinationLocation->name : 'Tidak Diketahui') }}
                                            @endif
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="avatar bg-light text-dark border rounded-circle me-2" style="width: 30px; height: 30px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-user"></i>
                                            </span>
                                            {{ $transaction->createdBy ? $transaction->createdBy->username : '-' }}
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaction->status == 'pending')
                                            <span class="badge bg-info">
                                                <i class="fas fa-clock me-1"></i> Menunggu
                                            </span>
                                        @elseif($transaction->status == 'approved')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Disetujui
                                            </span>
                                        @elseif($transaction->status == 'rejected')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Ditolak
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-question-circle me-1"></i> {{ $transaction->status }}
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-primary show-transaction-details" 
                                            data-bs-toggle="modal" 
                                            data-bs-target="#transactionDetailsModal" 
                                            data-transaction-id="{{ $transaction->id }}">
                                            <i class="fas fa-eye me-1"></i> Details
                                        </button>
                                        <a href="{{ route('transactions.show', $transaction->id) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-external-link-alt"></i>
                                        </a>
                                        @if($transaction->status == 'pending' && auth()->user()->hasAnyRole(['admin', 'superadmin']))
                                            <a href="{{ route('approvals.show', $transaction->id) }}" class="btn btn-sm btn-success">
                                                <i class="fas fa-check-circle me-1"></i> Review
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="fas fa-inbox mb-3" style="font-size: 2.5rem;"></i>
                                            <p>Tidak ada data transaksi</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                        {{ $transactions->links() }}
                    </div>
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
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat detail transaksi...</p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="#" class="btn btn-primary transaction-view-link">Lihat Detail Lengkap</a>
                <div class="transaction-approval-actions"></div>
            </div>
            
            <!-- Approval/Rejection Forms (Hidden by Default) -->
            <div class="approval-forms" style="display: none;">
                <!-- Approve Form -->
                <div id="approveForm" class="p-3 border-top">
                    <h5 class="text-success"><i class="fas fa-check-circle me-2"></i>Setujui Transaksi</h5>
                    <form action="" method="POST" class="approve-transaction-form">
                        @csrf
                        <div class="mb-3">
                            <label for="approve_notes" class="form-label">Catatan Admin (Opsional)</label>
                            <textarea class="form-control" id="approve_notes" name="admin_notes" rows="2" placeholder="Tambahkan catatan persetujuan..."></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2 cancel-approval-form">Batal</button>
                            <button type="submit" class="btn btn-success"><i class="fas fa-check me-1"></i> Setujui</button>
                        </div>
                    </form>
                </div>
                
                <!-- Reject Form -->
                <div id="rejectForm" class="p-3 border-top">
                    <h5 class="text-danger"><i class="fas fa-times-circle me-2"></i>Tolak Transaksi</h5>
                    <form action="" method="POST" class="reject-transaction-form">
                        @csrf
                        <div class="mb-3">
                            <label for="reject_notes" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="reject_notes" name="admin_notes" rows="2" placeholder="Masukkan alasan penolakan..." required></textarea>
                        </div>
                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-secondary me-2 cancel-approval-form">Batal</button>
                            <button type="submit" class="btn btn-danger"><i class="fas fa-times me-1"></i> Tolak</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // DataTable initialization
        $('#transactionsTable').DataTable({
            "paging": false,
            "ordering": true,
            "info": false,
            "searching": false,
            "language": {
                "emptyTable": "Tidak ada data transaksi",
                "zeroRecords": "Tidak ada data yang cocok"
            }
        });
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        // Function to show transaction details in modal
        function showTransactionDetails(transactionId) {
            // Show loading state in modal
            const modal = document.getElementById('transactionDetailsModal');
            const modalBody = modal.querySelector('.modal-body');
            const approvalActionsDiv = modal.querySelector('.transaction-approval-actions');
            const approvalForms = modal.querySelector('.approval-forms');
            const approveForm = modal.querySelector('#approveForm');
            const rejectForm = modal.querySelector('#rejectForm');
            
            // Reset forms and hide them initially
            approvalForms.style.display = 'none';
            modal.querySelector('.approve-transaction-form').reset();
            modal.querySelector('.reject-transaction-form').reset();
            
            // Add loading state
            modalBody.innerHTML = `
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Memuat...</span>
                    </div>
                    <p class="mt-3 text-muted">Memuat detail transaksi...</p>
                </div>
            `;
            
            // Clear approval actions
            approvalActionsDiv.innerHTML = '';
            
            // Fetch transaction details from API
            fetch(`/transactions/${transactionId}/details`)
                .then(response => response.json())
                .then(transaction => {
                    let type = transaction.transaction_type ? transaction.transaction_type.name : 'tidak diketahui';
                    let itemName = transaction.item_name || 'Item Tidak Diketahui';
                    let quantity = transaction.quantity || 0;
                    let date = transaction.date;
                    let user = transaction.created_by_name || 'Pengguna Tidak Diketahui';
                    let location = transaction.location;
                    let status = transaction.status || 'tidak diketahui';
                    
                    // Parse notes for additional info
                    let nama = '';
                    let kasus = '';
                    let bb = '';
                    
                    if (transaction.notes) {
                        // Use regex to extract sections while preserving newlines
                        const namaMatch = transaction.notes.match(/Nama: (.+?)(?=\n|$)/);
                        const kasusMatch = transaction.notes.match(/Kasus: (.+?)(?=\n|$)/);
                        const bbMatch = transaction.notes.match(/BB: ([\s\S]+?)(?=\nFoto Suspect:|$)/);
                        
                        nama = namaMatch ? namaMatch[1].trim() : '';
                        kasus = kasusMatch ? kasusMatch[1].trim() : '';
                        bb = bbMatch ? bbMatch[1].trim() : '';
                    }
                    
                    // Create the items HTML
                    let itemsHtml = '';
                    if (transaction.items && transaction.items.length > 0) {
                        itemsHtml = '<div class="mt-4"><h6 class="fw-bold">Daftar Item:</h6><ul class="list-group">';
                        transaction.items.forEach(item => {
                            itemsHtml += `
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    ${item.name}
                                    <span class="badge bg-success rounded-pill">x ${item.quantity}</span>
                                </li>
                            `;
                        });
                        itemsHtml += '</ul></div>';
                    }
                    
                    // Determine status badge
                    let statusBadge = '';
                    switch(status) {
                        case 'pending':
                            statusBadge = '<span class="badge bg-info"><i class="fas fa-clock me-1"></i> Menunggu Persetujuan</span>';
                            break;
                        case 'approved':
                            statusBadge = '<span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Disetujui</span>';
                            break;
                        case 'rejected':
                            statusBadge = '<span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Ditolak</span>';
                            break;
                        default:
                            statusBadge = `<span class="badge bg-secondary"><i class="fas fa-question-circle me-1"></i> ${status}</span>`;
                    }
                    
                    // Populate the modal with actual transaction content
                    modalBody.innerHTML = `
                        <div class="row">
                            <div class="col-md-6">
                                <div class="transaction-info">
                                    <h5 class="transaction-item-name mb-3">
                                        <i class="fas fa-box me-2 ${type === 'depo' ? 'text-success' : 'text-warning'}"></i>
                                        ${transaction.items && transaction.items.length > 0 ? `Beberapa Item (${transaction.items.length})` : itemName}
                                    </h5>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="transaction-icon-container me-3">
                                                <i class="fas fa-${type === 'depo' ? 'arrow-circle-down text-success' : 'arrow-circle-up text-warning'} transaction-icon"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Tipe Transaksi</div>
                                                <div class="transaction-type fw-bold">
                                                    <span class="badge ${type === 'depo' ? 'bg-success' : 'bg-warning text-dark'}">
                                                        ${type === 'depo' ? 'Masuk' : 'Keluar'}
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
                                                <div class="text-muted small">Jumlah</div>
                                                <div class="transaction-quantity fw-bold">${quantity || '0'}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="transaction-icon-container me-3">
                                                <i class="fas fa-calendar-alt transaction-icon"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Tanggal Transaksi</div>
                                                <div class="transaction-date fw-bold">${date || 'Tidak diketahui'}</div>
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
                                                <div class="transaction-user fw-bold">${user || 'Tidak diketahui'}</div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="transaction-icon-container me-3">
                                                <i class="fas fa-map-marker-alt transaction-icon"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Lokasi</div>
                                                <div class="transaction-location fw-bold">${location || 'Tidak diketahui'}</div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-3">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="transaction-icon-container me-3">
                                                <i class="fas fa-clipboard-check transaction-icon"></i>
                                            </div>
                                            <div>
                                                <div class="text-muted small">Status</div>
                                                <div class="transaction-status fw-bold">${statusBadge}</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                ${itemsHtml}
                                
                                ${nama || kasus || bb ? `
                                <div class="additional-info mt-4">
                                    <h6 class="fw-bold">Informasi Tambahan:</h6>
                                    <ul class="list-group">
                                        ${nama ? `<li class="list-group-item"><strong>Nama:</strong> ${nama}</li>` : ''}
                                        ${kasus ? `<li class="list-group-item"><strong>Kasus:</strong> ${kasus}</li>` : ''}
                                        ${bb ? `<li class="list-group-item"><strong>BB:</strong><pre class="mb-0 mt-2" style="white-space: pre-wrap; word-wrap: break-word; font-family: inherit;">${bb}</pre></li>` : ''}
                                    </ul>
                                </div>
                                ` : ''}
                            </div>
                        </div>
                    `;
                    
                    // Update view full details link
                    modal.querySelector('.transaction-view-link').href = `/transactions/${transactionId}`;
                    
                    // Add approval buttons if transaction is pending and user is admin/superadmin
                    if (status === 'pending') {
                        // Check if user is admin or superadmin
                        const userIsAdmin = {{ auth()->user()->hasAnyRole(['admin', 'superadmin']) ? 'true' : 'false' }};
                        
                        if (userIsAdmin) {
                            approvalActionsDiv.innerHTML = `
                                <button type="button" class="btn btn-success show-approve-form">
                                    <i class="fas fa-check-circle me-1"></i> Setujui
                                </button>
                                <button type="button" class="btn btn-danger show-reject-form">
                                    <i class="fas fa-times-circle me-1"></i> Tolak
                                </button>
                            `;
                            
                            // Set up form action URLs
                            const approveUrl = "{{ route('approvals.approve', ':id') }}".replace(':id', transactionId);
                            const rejectUrl = "{{ route('approvals.reject', ':id') }}".replace(':id', transactionId);
                            
                            modal.querySelector('.approve-transaction-form').action = approveUrl;
                            modal.querySelector('.reject-transaction-form').action = rejectUrl;
                            
                            // Set up event listeners for approval/rejection forms
                            modal.querySelector('.show-approve-form').addEventListener('click', function() {
                                approvalForms.style.display = 'block';
                                approveForm.style.display = 'block';
                                rejectForm.style.display = 'none';
                            });
                            
                            modal.querySelector('.show-reject-form').addEventListener('click', function() {
                                approvalForms.style.display = 'block';
                                approveForm.style.display = 'none';
                                rejectForm.style.display = 'block';
                            });
                            
                            // Cancel form buttons
                            document.querySelectorAll('.cancel-approval-form').forEach(button => {
                                button.addEventListener('click', function() {
                                    approvalForms.style.display = 'none';
                                });
                            });
                        }
                    }
                })
                .catch(error => {
                    modalBody.innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Gagal memuat detail transaksi: ${error.message}
                        </div>
                    `;
                });
        }
        
        // Handle details button click
        document.querySelectorAll('.show-transaction-details').forEach(button => {
            button.addEventListener('click', function() {
                const transactionId = this.getAttribute('data-transaction-id');
                showTransactionDetails(transactionId);
            });
        });
    });
</script>

<style>
    .transaction-icon-container {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        background-color: #f8f9fa;
        border-radius: 50%;
    }
    
    .transaction-icon {
        font-size: 1.2rem;
        color: #6c757d;
    }
    
    /* Approval form styles */
    #approveForm, #rejectForm {
        display: none;
    }
</style>
@endsection 