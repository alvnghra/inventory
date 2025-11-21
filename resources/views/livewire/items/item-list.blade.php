<div>
    <!-- Search Form -->
    <div class="mb-4">
        <div class="row g-2">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0">
                        <i class="fas fa-search text-muted"></i>
                    </span>
                    <input type="text" wire:model.debounce.300ms="search" class="form-control border-start-0" placeholder="Search items...">
                </div>
            </div>
            <div class="col-md-8">
                <div class="float-end">
                    <div class="btn-group">
                        <button wire:click="clearFilters" class="btn btn-outline-secondary {{ empty($filter) ? 'active' : '' }}">
                            <i class="fas fa-list me-1"></i> All Items
                        </button>
                        <button wire:click="setFilter('low_stock')" class="btn btn-outline-warning {{ $filter === 'low_stock' ? 'active' : '' }}">
                            <i class="fas fa-exclamation-circle me-1"></i> Low Stock
                        </button>
                        <button wire:click="setFilter('active')" class="btn btn-outline-success {{ $filter === 'active' ? 'active' : '' }}">
                            <i class="fas fa-check me-1"></i> Active
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:loading.delay class="text-center my-3">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <p class="mt-2 text-muted">Loading items...</p>
    </div>

    <div wire:loading.remove class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Location Stocks</th>
                    <th>Min. Stock</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($items as $item)
                <tr>
                    <td><span class="badge bg-secondary">{{ $item->id }}</span></td>
                    <td class="fw-medium">{{ $item->name }}</td>
                    <td>{{ Str::limit($item->description, 50) }}</td>
                    <td>
                        @if(isset($stockLevels[$item->id]))
                            @foreach($locations as $location)
                                @php
                                    $stockLevel = $stockLevels[$item->id]->where('location_id', $location->id)->first();
                                    $quantity = $stockLevel ? $stockLevel->quantity : 0;
                                    $stockStatusClass = $quantity <= $item->min_stock ? ($quantity <= 5 ? 'danger' : 'warning') : 'success';
                                @endphp
                                <div class="d-flex align-items-center mb-1">
                                    <span class="me-2 text-muted small">{{ $location->name }}:</span>
                                    <div class="d-flex align-items-center">
                                        <div class="progress me-2" style="width: 60px; height: 6px;">
                                            <div class="progress-bar bg-{{ $stockStatusClass }}" 
                                                 role="progressbar" 
                                                 style="width: {{ min(($quantity / max($item->min_stock * 2, 20)) * 100, 100) }}%" 
                                                 aria-valuenow="{{ $quantity }}" 
                                                 aria-valuemin="0" 
                                                 aria-valuemax="{{ max($item->min_stock * 2, 20) }}"></div>
                                        </div>
                                        <span class="badge bg-{{ $stockStatusClass }} rounded-pill">{{ $quantity }}</span>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <span class="badge bg-light text-dark border">No stock</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-info rounded-pill">{{ $item->min_stock }}</span>
                    </td>
                    <td>
                        <div class="d-flex justify-content-center gap-1">
                            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="View Details">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if(!auth()->user()->hasRole('staff'))
                            <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Edit Item">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button
                               class="btn btn-sm btn-danger" 
                               onclick="confirmDelete({{ $item->id }}, '{{ $item->name }}')" 
                               title="Delete Item">
                                <i class="fas fa-trash"></i>
                            </button>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-box-open mb-3" style="font-size: 2.5rem;"></i>
                            <p>No items found in the inventory</p>
                            @if(!auth()->user()->hasRole('staff'))
                            <a href="{{ route('items.create') }}" class="btn btn-sm btn-primary mt-2">Add First Item</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $items->links() }}
    </div>

    <!-- Delete Confirmation Script -->
    @push('scripts')
    <script>
        function confirmDelete(itemId, itemName) {
            if (confirm('Apakah Anda yakin ingin menghapus item ' + itemName + '?')) {
                Livewire.dispatch('deleteItem', { itemId: itemId });
            }
        }
        
        // Re-initialize tooltips after Livewire updates
        document.addEventListener('livewire:initialized', () => {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function(tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });
    </script>
    @endpush
</div>
