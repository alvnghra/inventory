@extends('layouts.app')

@section('title', 'Detail Transaksi Depo - Brankas Satba')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-12">
            <div class="card shadow-sm border-0">
                <div class="card-header d-flex justify-content-between align-items-center bg-white">
                    <h3 class="card-title mb-0">Detail Transaksi Depo</h3>
                    <div class="card-tools">
                        <a href="{{ route('depo.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <!-- Transaction Status -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2">Status Transaksi</h5>
                            <div class="mt-2">
                                <span class="badge {{ $transaction->status === 'approved' ? 'bg-success' : ($transaction->status === 'pending' ? 'bg-warning' : 'bg-danger') }} px-3 py-2">
                                    {{ ucfirst($transaction->status) }}
                                </span>
                                @if($transaction->is_strike)
                                    <span class="badge bg-danger px-3 py-2 ms-2">
                                        <i class="fas fa-exclamation-triangle me-1"></i> STRIKE
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Transaction Info -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2">Informasi Transaksi</h5>
                            <table class="table table-sm table-borderless mt-2">
                                <tr>
                                    <td style="width: 150px">No. Referensi</td>
                                    <td style="width: 10px">:</td>
                                    <td>{{ $transaction->reference_number }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal</td>
                                    <td>:</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <span class="badge bg-light text-dark border me-2" style="box-shadow: 0 2px 4px rgba(0,0,0,0.05);">
                                                <i class="fas fa-calendar-alt"></i>
                                            </span>
                                            {{ $transaction->transaction_date->format('d M Y H:i') }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td>Lokasi</td>
                                    <td>:</td>
                                    <td>{{ optional($transaction->destinationLocation)->name }}</td>
                                </tr>
                                <tr>
                                    <td>Unit/Satuan</td>
                                    <td>:</td>
                                    <td>SATBA</td>
                                </tr>
                                <tr>
                                    <td>Petugas Pencatat</td>
                                    <td>:</td>
                                    <td>{{ optional($transaction->createdBy)->full_name }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="border-bottom pb-2">Informasi Tersangka</h5>
                            @php
                                $notes = $transaction->notes;
                                $namaMatch = [];
                                $kasusMatch = [];
                                $bbMatch = [];
                                preg_match('/Nama: (.+?)(?=\n|$)/', $notes, $namaMatch);
                                preg_match('/Kasus: (.+?)(?=\n|$)/', $notes, $kasusMatch);
                                preg_match('/BB: ([\s\S]+?)(?=\nFoto Suspect:|$)/', $notes, $bbMatch);
                                
                                $suspectName = isset($namaMatch[1]) ? $namaMatch[1] : '-';
                                $kasus = isset($kasusMatch[1]) ? $kasusMatch[1] : '-';
                                $bb = isset($bbMatch[1]) ? $bbMatch[1] : '-';
                            @endphp
                            <table class="table table-sm table-borderless mt-2">
                                <tr>
                                    <td style="width: 150px">Nama</td>
                                    <td style="width: 10px">:</td>
                                    <td><strong class="text-danger">{{ $suspectName }}</strong></td>
                                </tr>
                                <tr>
                                    <td>Kasus</td>
                                    <td>:</td>
                                    <td>{{ $kasus }}</td>
                                </tr>
                                <tr>
                                    <td>Barang Bukti</td>
                                    <td>:</td>
                                    <td><pre class="mb-0" style="white-space: pre-wrap; word-wrap: break-word; font-family: inherit;">{{ $bb }}</pre></td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2">Daftar Barang</h5>
                            <div class="table-responsive mt-2">
                                <table class="table table-hover align-middle">
                                    <thead class="table-light">
                                        <tr>
                                            <th class="text-center" style="width: 60px">No.</th>
                                            <th>Nama Barang</th>
                                            <th class="text-center" style="width: 120px">Jumlah</th>
                                            <th>Keterangan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($transaction->transactionItems as $index => $item)
                                        <tr>
                                            <td class="text-center">{{ $index + 1 }}</td>
                                            <td>{{ optional($item->item)->name }}</td>
                                            <td class="text-center">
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
                                            </td>
                                            <td>{{ $item->notes ?: '-' }}</td>
                                        </tr>
                                        @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                <div class="py-4">
                                                    <i class="fas fa-inbox mb-3" style="font-size: 2.5rem;"></i>
                                                    <p class="mb-0">Tidak ada data barang</p>
                                                </div>
                                            </td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Photos -->
                    @php
                        $suspectPhotoMatch = [];
                        $bbPhotoMatch = [];
                        preg_match('/Foto Suspect: (.+?)(?=\n|$)/', $notes, $suspectPhotoMatch);
                        preg_match('/Foto BB: (.+?)(?=\n|$)/', $notes, $bbPhotoMatch);
                        
                        $suspectPhoto = isset($suspectPhotoMatch[1]) ? $suspectPhotoMatch[1] : null;
                        $bbPhoto = isset($bbPhotoMatch[1]) ? $bbPhotoMatch[1] : null;
                    @endphp
                    @if($suspectPhoto || $bbPhoto)
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2">Foto</h5>
                        </div>
                        @if($suspectPhoto)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Foto Tersangka</h6>
                                </div>
                                <div class="card-body text-center p-2">
                                    <img src="{{ $suspectPhoto }}" alt="Foto Tersangka" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;">
                                </div>
                            </div>
                        </div>
                        @endif
                        @if($bbPhoto)
                        <div class="col-md-6 mb-3">
                            <div class="card">
                                <div class="card-header bg-light">
                                    <h6 class="mb-0">Foto Barang Bukti</h6>
                                </div>
                                <div class="card-body text-center p-2">
                                    <img src="{{ $bbPhoto }}" alt="Foto Barang Bukti" class="img-fluid rounded" style="max-height: 300px; object-fit: contain;">
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endif

                    <!-- Approval Info -->
                    @if($transaction->approval)
                    <div class="row">
                        <div class="col-md-12">
                            <h5 class="border-bottom pb-2">Informasi Persetujuan</h5>
                            <table class="table table-sm table-borderless mt-2">
                                <tr>
                                    <td style="width: 150px">Status</td>
                                    <td style="width: 10px">:</td>
                                    <td>
                                        <span class="badge {{ $transaction->approval->status === 'approved' ? 'bg-success' : ($transaction->approval->status === 'pending' ? 'bg-warning' : 'bg-danger') }} px-3 py-2">
                                            {{ ucfirst($transaction->approval->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @if($transaction->approval->approved_by)
                                <tr>
                                    <td>Disetujui Oleh</td>
                                    <td>:</td>
                                    <td>{{ optional($transaction->approval->approver)->full_name }}</td>
                                </tr>
                                <tr>
                                    <td>Tanggal Persetujuan</td>
                                    <td>:</td>
                                    <td>{{ optional($transaction->approval->approved_at)->format('d M Y H:i') }}</td>
                                </tr>
                                @endif
                                @if($transaction->approval->notes)
                                <tr>
                                    <td>Catatan</td>
                                    <td>:</td>
                                    <td>{{ $transaction->approval->notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .table-sm td {
        padding: 0.5rem;
        vertical-align: middle;
    }
    .badge {
        font-weight: 500;
        font-size: 0.9rem;
    }
    .card-header h6 {
        font-size: 0.95rem;
        font-weight: 500;
    }
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,.075);
    }
    .table-light {
        --bs-table-bg: #f8f9fa;
    }
    .align-middle {
        vertical-align: middle !important;
    }
    .table > :not(caption) > * > * {
        padding: 0.75rem;
    }
</style>
@endpush
@endsection 