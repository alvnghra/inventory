@extends('layouts.app')

@section('title', 'Detail Lokasi - Brankas Satba')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Detail Lokasi</h1>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-map-marker-alt me-1"></i>
            Informasi Lokasi
        </div>
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Nama Lokasi:</div>
                <div class="col-md-9">{{ $location->name }}</div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Deskripsi:</div>
                <div class="col-md-9">{{ $location->description ?? '-' }}</div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Status:</div>
                <div class="col-md-9">
                    @if($location->is_active)
                        <span class="badge bg-success">Aktif</span>
                    @else
                        <span class="badge bg-danger">Tidak Aktif</span>
                    @endif
                </div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Tanggal Dibuat:</div>
                <div class="col-md-9">{{ $location->created_at->format('d/m/Y H:i') }}</div>
            </div>
            
            <div class="row mb-3">
                <div class="col-md-3 fw-bold">Terakhir Diperbarui:</div>
                <div class="col-md-9">{{ $location->updated_at->format('d/m/Y H:i') }}</div>
            </div>
            
            <div class="d-flex justify-content-between">
                <a href="{{ route('locations.index') }}" class="btn btn-secondary">Kembali</a>
                <div>
                    <a href="{{ route('locations.edit', $location) }}" class="btn btn-warning">Edit</a>
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                        Hapus
                    </button>
                </div>
            </div>
            
            <!-- Delete Modal -->
            <div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="deleteModalLabel">Konfirmasi Hapus</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            Apakah Anda yakin ingin menghapus lokasi <strong>{{ $location->name }}</strong>?
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <form action="{{ route('locations.destroy', $location) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-boxes me-1"></i>
            Daftar Barang di Lokasi Ini
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="itemsTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Nama Barang</th>
                            <th>Deskripsi</th>
                            <th>Stok Saat Ini</th>
                            <th>Stok Minimal</th>
                            <th>Status Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $item)
                            @php
                                $currentStock = $item->getStockQuantity();
                                $stockStatus = 'Kosong';
                                $statusClass = 'bg-danger';
                                
                                if ($currentStock > 0) {
                                    if ($currentStock <= $item->min_stock) {
                                        $stockStatus = 'Rendah';
                                        $statusClass = 'bg-warning text-dark';
                                    } else {
                                        $stockStatus = 'Normal';
                                        $statusClass = 'bg-success';
                                    }
                                }
                            @endphp
                            <tr>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->description ?? '-' }}</td>
                                <td>{{ $currentStock }}</td>
                                <td>{{ $item->min_stock }}</td>
                                <td><span class="badge {{ $statusClass }}">{{ $stockStatus }}</span></td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-info">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('items.edit', $item) }}" class="btn btn-sm btn-warning">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">Tidak ada barang di lokasi ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#itemsTable').DataTable({
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Indonesian.json"
            }
        });
    });
</script>
@endsection 