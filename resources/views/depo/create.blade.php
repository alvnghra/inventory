@extends('layouts.app')

@section('title', 'Deposit Barang - Brankas Satba')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-arrow-circle-down me-2 text-success"></i>Deposit Barang</h2>
        <a href="{{ route('depo.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-header py-3 bg-white">
                    <h6 class="m-0 fw-bold text-success"><i class="fas fa-plus-circle me-2"></i>Form Deposit Barang</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('depo.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="depo_type" value="multi">

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-map-marker-alt me-2"></i>Location Information</h5>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group mb-3">
                                                    <label for="location_id" class="form-label fw-medium">Lokasi <span class="text-danger">*</span></label>
                                                    <select class="form-select form-select-lg @error('location_id') is-invalid @enderror" id="location_id" name="location_id" required>
                                <option value="">Pilih Lokasi</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location->id }}" {{ old('location_id') == $location->id ? 'selected' : '' }}>
                                        {{ $location->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location_id')
                                <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                            @enderror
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
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h5 class="card-title text-primary mb-0"><i class="fas fa-boxes me-2"></i>Item Information</h5>
                                            <button type="button" onclick="addRow()" class="btn btn-sm btn-success">
                                                <i class="fas fa-plus me-1"></i> Tambah Barang
                                            </button>
                                        </div>
                                        
                                        <div id="barang-container">
                                            <div class="item-row mb-3 p-3 border rounded bg-white shadow-sm">
                                                <div class="row">
                                                    <div class="col-md-6 mb-3">
                                                        <label class="form-label fw-medium">Pilih Barang <span class="text-danger">*</span></label>
                                                        <select name="item_id[]" class="form-select @error('item_id.*') is-invalid @enderror" required>
                                                            <option value="" disabled selected>Pilih Barang</option>
                                                            @foreach($items as $item)
                                                                <option value="{{ $item->id }}" {{ (old('item_id.0') == $item->id) ? 'selected' : '' }}>{{ $item->name }}</option>
                                                            @endforeach
                                                        </select>
                                                        @error('item_id.*')
                                                            <div class="invalid-feedback" style="display:block;">{{ $message }}</div>
                                                        @enderror
                                                    </div>
                                                    <div class="col-md-5 mb-3">
                                                        <label class="form-label fw-medium">Jumlah <span class="text-danger">*</span></label>
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-light"><i class="fas fa-hashtag"></i></span>
                                                            <input type="number" name="quantity[]" placeholder="Jumlah" value="{{ old('quantity.0') }}" class="form-control @error('quantity.*') is-invalid @enderror" min="1" required>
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
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-user me-2"></i>Suspect Information</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="nama" class="form-label fw-medium">Nama Suspect <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-user"></i></span>
                                                    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" required>
                                                </div>
                                                @error('nama')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            
                                            <div class="col-md-6 mb-3">
                                                <label for="kasus" class="form-label fw-medium">Kasus <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-folder-open"></i></span>
                                                    <input type="text" class="form-control @error('kasus') is-invalid @enderror" id="kasus" name="kasus" value="{{ old('kasus') }}" required>
                                                </div>
                                                @error('kasus')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label for="bb" class="form-label fw-medium">BB (Barang Bukti) <span class="text-danger">*</span></label>
                                            <textarea class="form-control @error('bb') is-invalid @enderror" id="bb" name="bb" rows="3" placeholder="Enter details (e.g., 2,503X KECUBUNG, 65X MICIN, 1X KUNCI INGGRIS)" required>{{ old('bb') }}</textarea>
                                            <div class="form-text">Deskripsi detail tentang barang bukti yang disita.</div>
                                            @error('bb')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="card bg-light border-0">
                                    <div class="card-body">
                                        <h5 class="card-title mb-3 text-primary"><i class="fas fa-hashtag me-2"></i>Reference Information</h5>
                                        
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label for="reference_number" class="form-label fw-medium">Nomor Referensi <span class="text-danger">*</span></label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-file-alt"></i></span>
                                                    <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ old('reference_number') }}" placeholder="Enter reference number or leave blank for auto-generation">
                                                </div>
                                                <div class="form-text">Masukkan nomor referensi untuk transaksi ini (opsional)</div>
                                                @error('reference_number')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <div class="col-md-6 mb-3">
                                                <label for="is_strike" class="form-label fw-medium d-block">STRIKE</label>
                                                <div class="form-check custom-strike-check mt-2">
                                                    <input class="form-check-input me-2" type="checkbox" id="is_strike" name="is_strike" value="1" {{ old('is_strike') ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="is_strike">
                                                        <div class="d-flex align-items-center">
                                                            <span class="badge bg-danger rounded-pill px-3 py-2 me-2" style="box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                                                                <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                                            </span>
                                                            <span>JIKA SUSPECT MEMILIKI BARANG DI ATAS >168 / >14</span>
                                                        </div>
                                                    </label>
                                                </div>
                                                <div class="form-text mt-1">Centang jika transaksi ini bagian dari operasi penyitaan STRIKE</div>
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
                                                    <input type="url" class="form-control @error('suspect_photo') is-invalid @enderror" id="suspect_photo" name="suspect_photo" placeholder="Enter suspect photo URL" value="{{ old('suspect_photo') }}">
                            </div>
                                                <div class="form-text">Masukkan link foto Suspect (opsional)</div>
                                                @error('suspect_photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                            <div class="col-md-6 mb-3">
                                                <label for="bb_photo" class="form-label fw-medium">Foto BB</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-light"><i class="fas fa-image"></i></span>
                                                    <input type="url" class="form-control @error('bb_photo') is-invalid @enderror" id="bb_photo" name="bb_photo" placeholder="Enter Barang Bukti photo URL" value="{{ old('bb_photo') }}">
                                                </div>
                                                <div class="form-text">Masukkan link foto Barang Bukti (opsional)</div>
                                                @error('bb_photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="form-group d-flex justify-content-center gap-3 mt-4">
                            <a href="{{ route('depo.index') }}" class="btn btn-outline-secondary btn-lg px-5">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="fas fa-save me-2"></i> Submit Depo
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
    function addRow() {
        const container = document.getElementById('barang-container');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);
        
        // Reset values
        newRow.querySelectorAll('select, input').forEach(el => el.value = '');
        
        // Show remove button
        const removeButton = newRow.querySelector('button');
        removeButton.style.display = 'block';
        
        container.appendChild(newRow);
        
        // Add animation effect
        newRow.classList.add('fade-in');
        setTimeout(() => {
            newRow.classList.remove('fade-in');
        }, 500);
    }

    function removeRow(button) {
        // Prevent removing the last row
        const container = document.getElementById('barang-container');
        if (container.children.length > 1) {
            const row = button.closest('.item-row');
            
            // Add animation effect
            row.classList.add('fade-out');
            setTimeout(() => {
                row.remove();
            }, 300);
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        // If we have old data, show the remove buttons for any additional rows
        const rows = document.querySelectorAll('#barang-container > .item-row');
        if (rows.length > 1) {
            for (let i = 1; i < rows.length; i++) {
                rows[i].querySelector('button').style.display = 'block';
            }
        }
        
        // Handling untuk checkbox STRIKE
        const strikeCheckbox = document.getElementById('is_strike');
        if (strikeCheckbox) {
            strikeCheckbox.addEventListener('change', function() {
                const label = document.querySelector('label[for="is_strike"]');
                if (this.checked) {
                    label.classList.add('text-danger', 'fw-bold');
                } else {
                    label.classList.remove('text-danger', 'fw-bold');
                }
            });
            
            // Trigger event saat halaman dimuat jika checkbox sudah dicentang
            if (strikeCheckbox.checked) {
                const label = document.querySelector('label[for="is_strike"]');
                label.classList.add('text-danger', 'fw-bold');
            }
        }
    });
</script>

<style>
    .item-row {
        transition: all 0.3s ease;
    }
    .fade-in {
        animation: fadeIn 0.5s;
    }
    .fade-out {
        opacity: 0;
        transform: translateY(-10px);
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    /* Perbaikan untuk checkbox STRIKE */
    .form-check-input[type="checkbox"] {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0.15rem;
        cursor: pointer;
        border-color: #adb5bd;
    }
    
    .form-check-label {
        cursor: pointer;
        display: flex;
        align-items: center;
        font-weight: 500;
    }
    
    .form-check {
        padding-left: 0.5rem;
    }
    
    .form-check-input:checked {
        background-color: #dc3545;
        border-color: #dc3545;
    }
    
    /* Custom STRIKE checkbox styling */
    .custom-strike-check {
        background-color: #f8f9fa;
        border-radius: 6px;
        padding: 10px 15px;
        border: 1px solid #dee2e6;
    }
    
    .custom-strike-check .form-check-input:checked ~ .form-check-label {
        color: #dc3545;
    }
</style>
@endsection 