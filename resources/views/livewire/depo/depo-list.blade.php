<div>
    <!-- Search and Filter Form -->
    <div class="mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input wire:model.live.debounce.300ms="search" type="text" class="form-control border-start-0" placeholder="Cari nama tersangka...">
                </div>
            </div>
            <div class="col-md-8">
                <div class="float-end">
                    <div class="btn-group">
                        <button wire:click="clearFilters" class="btn btn-outline-secondary {{ empty($status) && !$isStrike ? 'active' : '' }}">
                            <i class="fas fa-list me-1"></i> Semua
                        </button>
                        <button wire:click="setStatus('pending')" class="btn btn-outline-warning {{ $status === 'pending' ? 'active' : '' }}">
                            <i class="fas fa-clock me-1"></i> Pending
                        </button>
                        <button wire:click="setStatus('approved')" class="btn btn-outline-success {{ $status === 'approved' ? 'active' : '' }}">
                            <i class="fas fa-check me-1"></i> Approved
                        </button>
                        <button wire:click="setStrike({{ !$isStrike }})" class="btn btn-outline-danger {{ $isStrike ? 'active' : '' }}">
                            <i class="fas fa-exclamation-triangle me-1"></i> Strike
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading indicator -->
    <div wire:loading class="mb-3">
        <div class="d-flex justify-content-center align-items-center">
            <div class="spinner-border text-primary" role="status">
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
                    <th>No. Referensi</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Status</th>
                    <th>Detail</th>
                    <th>Strike</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions as $transaction)
                @php
                    $notes = $transaction->notes;
                    $namaMatch = [];
                    preg_match('/Nama: (.+?)(?=\n|$)/', $notes, $namaMatch);
                    $suspectName = isset($namaMatch[1]) ? $namaMatch[1] : null;
                @endphp
                <tr>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                <i class="fas fa-hashtag"></i>
                            </span>
                            {{ $transaction->reference_number }}
                        </div>
                    </td>
                    <td>
                        <div class="d-flex align-items-center">
                            <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                <i class="fas fa-calendar-alt"></i>
                            </span>
                            {{ $transaction->transaction_date->format('d M Y H:i') }}
                        </div>
                    </td>
                    <td>
                        <span class="badge bg-light text-dark">
                            <i class="fas fa-map-marker-alt me-1"></i>
                            {{ optional($transaction->destinationLocation)->name }}
                        </span>
                    </td>
                    <td>
                        <span class="badge {{ $transaction->status === 'approved' ? 'bg-success' : ($transaction->status === 'pending' ? 'bg-warning' : 'bg-danger') }} px-3 py-2">
                            {{ ucfirst($transaction->status) }}
                        </span>
                    </td>
                    <td>
                        @if($suspectName)
                            <strong class="text-danger d-block mb-1">{{ $suspectName }}</strong>
                        @endif
                        @foreach($transaction->transactionItems as $item)
                            <div class="d-flex align-items-center mb-1">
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
                                    <i class="fas fa-plus me-1"></i> {{ $item->quantity }}
                                </span>
                                <span class="ms-2">{{ $item->item->name }}</span>
                            </div>
                        @endforeach
                    </td>
                    <td>
                        @if($transaction->is_strike)
                            <span class="badge bg-danger px-3 py-2">
                                <i class="fas fa-exclamation-triangle me-1"></i> Strike
                            </span>
                        @else
                            <span class="badge bg-secondary px-3 py-2">No Strike</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <a href="{{ route('depo.show', $transaction->id) }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($transaction->status === 'pending' && auth()->user()->hasRole(['admin', 'manager']))
                        <a href="{{ route('depo.approve', $transaction->id) }}" class="btn btn-sm btn-success">
                            <i class="fas fa-check"></i>
                        </a>
                        @endif
                        @if(auth()->user()->hasRole(['admin', 'manager']))
                        <button onclick="if(confirm('Are you sure you want to delete this transaction?')) { @this.emit('deleteDepo', {{ $transaction->id }}); }" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash"></i>
                        </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox mb-3" style="font-size: 2.5rem;"></i>
                            <p>No deposit transactions found</p>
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
