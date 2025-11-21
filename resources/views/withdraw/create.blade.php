@extends('layouts.app')

@section('title', 'Withdraw Barang - Brankas Satba')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-arrow-circle-up me-2 text-warning"></i>Withdraw Barang</h2>
        <a href="{{ route('withdraw.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 fw-bold text-warning"><i class="fas fa-minus-circle me-2"></i>Form Withdraw Barang</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('withdraw.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-map-marker-alt me-2"></i>Location Selection</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="location_id" class="form-label fw-medium">Lokasi <span class="text-danger">*</span></label>
                                                <select class="form-select form-select-lg @error('location_id') is-invalid @enderror" id="location_id" name="location_id" required>
                                                    <option value="">Choose location...</option>
                                                    @foreach($locations as $location)
                                                        <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                                            {{ $location->name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                                @error('location_id')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title text-primary mb-0"><i class="fas fa-boxes me-2"></i>Item Information</h5>
                                            <button type="button" onclick="addRow()" class="btn btn-sm btn-warning">
                                                <i class="fas fa-plus me-1"></i> Tambah Item
                                            </button>
                                        </div>
                                        
                                        <div id="barang-container">
                                            <div class="item-row mb-3 p-3 border rounded bg-white shadow-sm">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label fw-medium">Pilih Barang <span class="text-danger">*</span></label>
                                                        <select name="item_id[]" class="form-select item-select @error('item_id.*') is-invalid @enderror" required>
                                                            <option value="">Choose item...</option>
                                                        </select>
                                                        <div class="mt-2 stock-info-container">
                                                            <span class="stock-info badge bg-primary text-white">
                                                                <i class="fas fa-info-circle me-1"></i> Available stock will be shown after selecting location and item
                                                            </span>
                                                        </div>
                                                        @error('item_id.*')
                                                            <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-5 mb-3">
                                                        <label class="form-label fw-medium">Jumlah <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-light"><i class="fas fa-hashtag"></i></span>
                                                            <input type="number" name="quantity[]" placeholder="Jumlah" class="form-control quantity-input @error('quantity.*') is-invalid @enderror" min="1" value="1" required>
                                                        </div>
                                                        @error('quantity.*')
                                                            <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end mb-3">
                                                        <button type="button" onclick="removeRow(this)" class="btn btn-outline-danger" style="display:none;">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-info-circle me-2"></i>Withdrawal Reason</h5>
                                        
                                        <div class="mb-3">
                                            <label for="bb" class="form-label fw-medium">Reason <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('bb') is-invalid @enderror" id="bb" name="bb" rows="3" placeholder="Enter details (e.g., Pembelian Medis, Proses Mentahan)" required>{{ old('bb') }}</textarea>
                                            <div class="form-text">Berikan alasan mengapa barang ini diambil dari penyimpanan.</div>
                                            @error('bb')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="reference_number" class="form-label fw-medium">Reference Number</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-hashtag"></i></span>
                                                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="Enter reference number or leave blank for auto-generation">
                                                </div>
                                                <div class="form-text">Optional. A unique identifier for this transaction.</div>
                                                @error('reference_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-images me-2"></i>Photo Documentation</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="suspect_photo" class="form-label fw-medium">Foto Suspect</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-camera"></i></span>
                                                    <input type="url" class="form-control @error('suspect_photo') is-invalid @enderror" id="suspect_photo" name="suspect_photo" placeholder="Masukkan link foto barang yang diambil" value="{{ old('suspect_photo') }}">
                                                </div>
                                                <div class="form-text">Masukkan link foto barang yang diambil (opsional)</div>
                                                @error('suspect_photo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>

                                            {{-- <div class="col-md-6 mb-3">
                                                <label for="bb_photo" class="form-label fw-medium">Foto BB</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                                    <input type="url" class="form-control @error('bb_photo') is-invalid @enderror" id="bb_photo" name="bb_photo" placeholder="Enter Barang Bukti photo URL" value="{{ old('bb_photo') }}">
                                                </div>
                                                <div class="form-text">Masukkan link foto Barang Bukti (opsional)</div>
                                                @error('bb_photo')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div> --}}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-flex justify-content-center gap-3 mt-4">
                            <a href="{{ route('withdraw.index') }}" class="btn btn-outline-secondary btn-lg px-5">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-warning btn-lg px-5" id="submit-btn">
                                <i class="fas fa-save me-2"></i> Withdraw Barang
                            </button>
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
    document.addEventListener('DOMContentLoaded', function() {
        // Store location stocks for items
        let locationStocks = {};
        let itemsData = {};
        
        // Update available items when location changes
        $('#location_id').change(function() {
            var locationId = $(this).val();
            clearItems();
            
            if (!locationId) return;
            
            // Show loading indicator for the first item select
            const firstItemSelect = document.querySelector('.item-select');
            firstItemSelect.innerHTML = '<option value="">Loading items...</option>';
            
            // Fetch items with stock for this location
            fetch('/api/test/items-by-location/' + locationId)
                .then(response => response.json())
                .then(data => {
                    if (data.count > 0) {
                        locationStocks[locationId] = {};
                        itemsData = data.items;
                        
                        // Update all item selects
                        updateAllItemSelects();
                    } else {
                        clearItems('No items with stock at this location');
                    }
                })
                .catch(error => {
                    console.error("Error fetching items:", error);
                    clearItems('Error loading items');
                });
        });
        
        function clearItems(message = 'Choose location first') {
            const itemSelects = document.querySelectorAll('.item-select');
            itemSelects.forEach(select => {
                select.innerHTML = '';
                select.innerHTML = `<option value="">${message}</option>`;
            });
            
            const stockInfos = document.querySelectorAll('.stock-info');
            stockInfos.forEach(info => {
                info.innerHTML = '<i class="fas fa-info-circle me-1"></i> Select location first';
                info.className = 'stock-info badge bg-primary text-white';
            });
        }
        
        function updateAllItemSelects() {
            const itemSelects = document.querySelectorAll('.item-select');
            
            itemSelects.forEach(select => {
                // Store currently selected value if any
                const currentValue = select.value;
                
                // Clear and add default option
                select.innerHTML = '';
                select.innerHTML = '<option value="">Choose item...</option>';
                
                // Add all items
                if (itemsData && itemsData.length > 0) {
                    itemsData.forEach(item => {
                        const option = document.createElement('option');
                        option.value = item.id;
                        option.textContent = `${item.name} (Stock: ${item.current_stock || 0})`;
                        option.dataset.stock = item.current_stock || 0;
                        select.appendChild(option);
                    });
                    
                    // Restore previously selected value if still available
                    if (currentValue) {
                        select.value = currentValue;
                    }
                    
                    // Trigger change event to update stock info
                    $(select).trigger('change');
                }
            });
        }
        
        // Event delegation for item select changes
        $(document).on('change', '.item-select', function() {
            const rowElement = $(this).closest('.item-row');
            const stockInfo = rowElement.find('.stock-info');
            const quantityInput = rowElement.find('.quantity-input');
            
            if (!this.value) {
                stockInfo.html('<i class="fas fa-info-circle me-1"></i> Please select an item');
                stockInfo.removeClass('bg-success bg-danger').addClass('bg-primary');
                return;
            }
            
            const selectedOption = $(this).find('option:selected');
            const stock = selectedOption.data('stock') || 0;
            
            // Update stock info
            stockInfo.html(`<i class="fas fa-boxes me-1"></i> Available stock: <strong>${stock}</strong>`);
            stockInfo.removeClass('bg-primary bg-danger').addClass('bg-success');
            
            // Check quantity against stock
            checkQuantity(rowElement);
        });
        
        // Event delegation for quantity input changes
        $(document).on('input', '.quantity-input', function() {
            const rowElement = $(this).closest('.item-row');
            checkQuantity(rowElement);
        });
        
        function checkQuantity(rowElement) {
            const itemSelect = rowElement.find('.item-select');
            const quantityInput = rowElement.find('.quantity-input');
            const stockInfo = rowElement.find('.stock-info');
            
            if (!itemSelect.val()) return;
            
            const selectedOption = itemSelect.find('option:selected');
            const stock = selectedOption.data('stock') || 0;
            const quantity = parseInt(quantityInput.val()) || 0;
            
            if (quantity > stock) {
                stockInfo.html(`<i class="fas fa-exclamation-triangle me-1"></i> Insufficient stock! Available: ${stock}`);
                stockInfo.removeClass('bg-primary bg-success').addClass('bg-danger');
                quantityInput.addClass('is-invalid');
            } else if (quantity <= 0) {
                stockInfo.html(`<i class="fas fa-exclamation-triangle me-1"></i> Quantity must be greater than zero`);
                stockInfo.removeClass('bg-primary bg-success').addClass('bg-danger');
                quantityInput.addClass('is-invalid');
            } else {
                stockInfo.html(`<i class="fas fa-boxes me-1"></i> Available stock: <strong>${stock}</strong>`);
                stockInfo.removeClass('bg-primary bg-danger').addClass('bg-success');
                quantityInput.removeClass('is-invalid');
            }
            
            // Check all rows to enable/disable submit button
            checkAllRows();
        }
        
        function checkAllRows() {
            const rows = document.querySelectorAll('.item-row');
            let hasError = false;
            
            rows.forEach(row => {
                const itemSelect = row.querySelector('.item-select');
                const quantityInput = row.querySelector('.quantity-input');
                
                if (itemSelect.value) {
                    const selectedOption = itemSelect.options[itemSelect.selectedIndex];
                    const stock = selectedOption.dataset.stock || 0;
                    const quantity = parseInt(quantityInput.value) || 0;
                    
                    if (quantity > parseInt(stock) || quantity <= 0) {
                        hasError = true;
                    }
                }
            });
            
            document.getElementById('submit-btn').disabled = hasError;
        }
    });
    
    function addRow() {
        const container = document.getElementById('barang-container');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        
        // Reset values
        newRow.querySelectorAll('select, input').forEach(el => {
            if (el.tagName === 'SELECT') {
                // Preserve the options but reset the selection
                el.selectedIndex = 0;
            } else {
                el.value = el.type === 'number' ? '1' : '';
            }
        });
        
        // Reset stock info
        const stockInfo = newRow.querySelector('.stock-info');
        stockInfo.textContent = 'Select an item';
        stockInfo.className = 'stock-info badge bg-primary text-white';
        
        // Show remove button
        const removeButton = newRow.querySelector('button');
        removeButton.style.display = 'block';
        
        container.appendChild(newRow);
        
        // If location is already selected, populate items for this new row
        const locationId = document.getElementById('location_id').value;
        if (locationId) {
            const itemSelect = newRow.querySelector('.item-select');
            const firstItemSelect = container.querySelector('.item-select');
            
            // Copy options from the first item select
            itemSelect.innerHTML = firstItemSelect.innerHTML;
        }
    }
    
    function removeRow(button) {
        const row = button.closest('.item-row');
        const container = document.getElementById('barang-container');
        
        // Don't remove if it's the last row
        if (container.querySelectorAll('.item-row').length > 1) {
            row.remove();
            
            // Check remaining rows
            const itemRows = document.querySelectorAll('.item-row');
            checkAllRows();
        }
    }
    
    function checkAllRows() {
        const rows = document.querySelectorAll('.item-row');
        let hasError = false;
        
        rows.forEach(row => {
            const itemSelect = row.querySelector('.item-select');
            const quantityInput = row.querySelector('.quantity-input');
            
            if (itemSelect.value) {
                const selectedOption = itemSelect.options[itemSelect.selectedIndex];
                const stock = selectedOption.dataset.stock || 0;
                const quantity = parseInt(quantityInput.value) || 0;
                
                if (quantity > parseInt(stock) || quantity <= 0) {
                    hasError = true;
                }
            }
        });
        
        document.getElementById('submit-btn').disabled = hasError;
    }
</script>

<style>
    .stock-info-container {
        min-height: 32px;
    }
    
    .stock-info {
        padding: 0.35rem 0.75rem;
        font-weight: normal;
        font-size: 0.875rem;
        transition: all 0.3s ease;
    }
    
    #item_id, #location_id {
        transition: all 0.3s ease;
    }
    
    .form-select:focus, .form-control:focus {
        box-shadow: 0 0 0 0.25rem rgba(255, 190, 11, 0.25);
    }
</style>
@endsection 