@extends('layouts.app')

@section('title', 'Edit Brangkas - Brankas Satba')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0 text-gray-800">Edit Brangkas</h1>
                <a href="{{ route('items.index') }}" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Form Edit Brangkas</h6>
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
                    
                    <form action="{{ route('items.update', $item->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name">Nama Brangkas <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $item->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="min_stock">Minimal Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('min_stock') is-invalid @enderror" id="min_stock" name="min_stock" value="{{ old('min_stock', $item->min_stock) }}" min="0" required>
                                    @error('min_stock')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="code">Kode Barang <span class="text-primary">(Untuk referensi nomor transaksi)</span></label>
                                    <div class="input-group">
                                        <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code', $item->code) }}" placeholder="Misalnya: KCB untuk Kecubung" maxlength="10">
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
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi</label>
                            <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3">{{ old('description', $item->description) }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="current_stock">Stok Saat Ini</label>
                                    <input type="number" class="form-control" id="current_stock" value="{{ $item->getStockQuantity() }}" disabled readonly>
                                    <small class="text-muted">Stok saat ini tidak dapat diubah secara langsung. Gunakan fitur transaksi untuk mengubah stok.</small>
                                </div>
                            </div>
                        </div>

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
        // Handle generate code button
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
        
        // Form validation
        const form = document.querySelector('form');
        form.addEventListener('submit', function(event) {
            let valid = true;
            
            const name = document.getElementById('name');
            if (!name.value.trim()) {
                name.classList.add('is-invalid');
                valid = false;
            } else {
                name.classList.remove('is-invalid');
            }
            
            const min_stock = document.getElementById('min_stock');
            if (!min_stock.value) {
                min_stock.classList.add('is-invalid');
                valid = false;
            } else {
                min_stock.classList.remove('is-invalid');
            }
            
            if (!valid) {
                event.preventDefault();
            }
        });
    });
</script>
@endsection 