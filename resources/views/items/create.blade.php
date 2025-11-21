@extends('layouts.app')

@section('title', 'Tambah Barang - Brankas Satba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Tambah Barang</h1>
                <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Tambah Barang</h6>
                </div>
                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    <form action="{{ route('items.store') }}" method="POST">
                        @csrf

                        <div class="form-group">
                            <label for="name">Nama Barang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="code">Kode Barang <span class="text-primary">(Untuk referensi nomor transaksi)</span></label>
                            <div class="input-group">
                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" placeholder="Misalnya: KCB untuk Kecubung" maxlength="10">
                                <div class="input-group-append">
                                    <button type="button" class="btn btn-outline-secondary generate-code">Generate Kode</button>
                                </div>
                            </div>
                            <small class="form-text text-muted">
                                Kode ini akan digunakan untuk nomor referensi transaksi (contoh: KCB 010001 untuk deposit, KCB 020001 untuk withdraw)
                            </small>
                            @error('code')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="min_stock">Minimal Stok <span class="text-danger">*</span></label>
                            <input type="number" class="form-control @error('min_stock') is-invalid @enderror" id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}" min="0" required>
                            @error('min_stock')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <h4 class="mt-4 mb-3">Initial Stock</h4>
                        
                        <div id="location-stocks-container">
                            @if(old('locations'))
                                @foreach(old('locations') as $index => $locationId)
                                    <div class="location-stock-row mb-3 d-flex align-items-center">
                                        <select name="locations[]" class="form-control me-2">
                                            <option value="">Select Location</option>
                                            @foreach($locations as $location)
                                                <option value="{{ $location->id }}" {{ $locationId == $location->id ? 'selected' : '' }}>
                                                    {{ $location->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="quantities[]" placeholder="Initial Quantity" class="form-control me-2" min="0" value="{{ old('quantities')[$index] ?? 0 }}">
                                        <button type="button" class="btn btn-danger remove-location-stock" {{ $index == 0 ? 'style=display:none;' : '' }}>Remove</button>
                                    </div>
                                @endforeach
                            @else
                                <div class="location-stock-row mb-3 d-flex align-items-center">
                                    <select name="locations[]" class="form-control me-2">
                                        <option value="">Select Location</option>
                                        @foreach($locations as $location)
                                            <option value="{{ $location->id }}" {{ strtolower($location->name) == 'federal' ? 'selected' : '' }}>
                                                {{ $location->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="number" name="quantities[]" placeholder="Initial Quantity" class="form-control me-2" min="0" value="0">
                                    <button type="button" class="btn btn-danger remove-location-stock" style="display:none;">Remove</button>
                                </div>
                            @endif
                        </div>
                        
                        <button type="button" id="add-location-stock" class="btn btn-success mb-3">
                            <i class="fas fa-plus"></i> Add Location Stock
                        </button>

                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan
                            </button>
                            <a href="{{ route('items.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> Batal
                            </a>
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
        const container = document.getElementById('location-stocks-container');
        const addButton = document.getElementById('add-location-stock');
        const generateCodeButton = document.querySelector('.generate-code');
        const nameInput = document.getElementById('name');
        const codeInput = document.getElementById('code');

        // Function to generate a code from the item name
        function generateCodeFromName(name) {
            const words = name.trim().toUpperCase().split(/\s+/);
            let code = '';
            
            if (words.length > 1) {
                // Multiple words - use first letter of each word (up to 3)
                for (let i = 0; i < Math.min(words.length, 3); i++) {
                    if (words[i]) {
                        code += words[i].charAt(0);
                    }
                }
            } else if (words.length === 1 && words[0]) {
                // Single word - use first 3 letters
                code = words[0].substring(0, 3);
            }
            
            return code;
        }

        // Add click event for the generate code button
        generateCodeButton.addEventListener('click', function() {
            const name = nameInput.value;
            if (name) {
                codeInput.value = generateCodeFromName(name);
            } else {
                alert('Harap masukkan nama barang terlebih dahulu');
            }
        });

        function updateRemoveButtons() {
            const rows = container.querySelectorAll('.location-stock-row');
            rows.forEach(row => {
                const removeButton = row.querySelector('.remove-location-stock');
                removeButton.style.display = rows.length > 1 ? 'block' : 'none';
            });
        }

        addButton.addEventListener('click', function() {
            const firstRow = container.querySelector('.location-stock-row').cloneNode(true);
            firstRow.querySelectorAll('select, input').forEach(el => el.value = '');
            container.appendChild(firstRow);
            
            const removeButton = firstRow.querySelector('.remove-location-stock');
            removeButton.style.display = 'block';
            removeButton.addEventListener('click', function() {
                container.removeChild(firstRow);
                updateRemoveButtons();
            });

            updateRemoveButtons();
        });

        // Add event listeners to existing remove buttons
        document.querySelectorAll('.remove-location-stock').forEach(button => {
            button.addEventListener('click', function() {
                if (container.querySelectorAll('.location-stock-row').length > 1) {
                    this.closest('.location-stock-row').remove();
                    updateRemoveButtons();
                }
            });
        });
    });
</script>
@endsection 