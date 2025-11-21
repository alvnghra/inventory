<div>
    <!-- Search and Filter Form -->
    <div class="mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control border-start-0" placeholder="Cari transaksi withdraw...">
                </div>
            </div>
            <div class="col-md-8">
                <div class="float-end">
                    <div class="btn-group">
                        <button wire:click="clearFilters" class="btn btn-outline-secondary {{ empty($status) ? 'active' : '' }}">
                            <i class="fas fa-list me-1"></i> Semua
                        </button>
                        <button wire:click="setStatus('pending')" class="btn btn-outline-warning {{ $status === 'pending' ? 'active' : '' }}">
                            <i class="fas fa-clock me-1"></i> Pending
                        </button>
                        <button wire:click="setStatus('approved')" class="btn btn-outline-success {{ $status === 'approved' ? 'active' : '' }}">
                            <i class="fas fa-check me-1"></i> Approved
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading indicator -->
    <div wire:loading class="mb-3">
        <div class="d-flex justify-content-center align-items-center">
            <div class="spinner-border text-warning" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <span class="ms-2">Loading data...</span>
        </div>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Date</th>
                    <th>Tipe</th>
                    <th>Item</th>
                    <th>Quantity</th>
                    <th>Location</th>
                    <th>Dibuat Oleh</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-light text-dark border me-2">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            {{ $transaction->transaction_date ? $transaction->transaction_date->format('d M Y H:i') . ' WIB' : $transaction->created_at->format('d M Y H:i') . ' WIB' }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-warning text-dark px-3 py-2" style="font-size: 0.85rem; min-width: 80px;">
                            <i class="fas fa-arrow-circle-up me-1"></i>
                            Keluar
                        </span>
                    </td>
                    <td class="fw-medium">
                        @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                            @foreach($transaction->transactionItems as $item)
                                <div class="d-flex align-items-center mb-1">
                                    <span class="me-2">{{ $item->item->name }}</span>
                                    <span class="badge bg-warning text-dark rounded-pill">
                                        <i class="fas fa-minus me-1"></i> {{ $item->quantity }}
                                    </span>
                                </div>
                            @endforeach
                        @else
                            Unknown Item
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-warning text-dark rounded-pill">
                            <i class="fas fa-minus me-1"></i> 
                            @if($transaction->transactionItems && $transaction->transactionItems->count() > 0)
                                {{ $transaction->transactionItems->sum('quantity') }}
                            @elseif(isset($transaction->quantity))
                                {{ $transaction->quantity }}
                            @else
                                0
                            @endif
                        </span>
                    </td>
                    <td>
                        <span class="badge bg-info text-dark">
                            <i class="fas fa-map-marker-alt me-1"></i> 
                            @if($transaction->sourceLocation)
                                {{ $transaction->sourceLocation->name }}
                            @elseif($transaction->destinationLocation)
                                {{ $transaction->destinationLocation->name }}
                            @else
                                Unknown
                            @endif
                        </span>
                    </td>
                    <td>
                        <span>{{ optional($transaction->createdBy)->full_name ?? 'Unknown' }}</span>
                    </td>
                    <td class="text-center">
                        <div class="btn-group btn-group-sm">
                            <a href="{{ route('withdraw.show', $transaction->id) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($transaction->status === 'pending' && auth()->user()->hasRole(['admin', 'manager']))
                            <a href="{{ route('withdraw.approve', $transaction->id) }}" class="btn btn-success">
                                <i class="fas fa-check"></i>
                            </a>
                            @endif
                            @if(auth()->user()->hasRole(['admin', 'manager']))
                            <button onclick="if(confirm('Are you sure you want to delete this transaction?')) { @this.emit('deleteWithdraw', {{ $transaction->id }}); }" class="btn btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox mb-3" style="font-size: 2.5rem;"></i>
                            <p>No withdrawal transactions found</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <!-- Pagination Links -->
    <div class="mt-3">
        {{ $transactions->links() }}
    </div>
    
    <!-- JavaScript for tooltips -->
    <script>
        document.addEventListener('livewire:initialized', function() {
            initTooltips();
            
            Livewire.hook('morph.updated', () => {
                initTooltips();
            });
        });
        
        function initTooltips() {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        }
    </script>
</div>
