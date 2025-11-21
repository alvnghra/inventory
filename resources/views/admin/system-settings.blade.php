@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Pengaturan Sistem</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Pengaturan Aplikasi</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Halaman ini hanya tersedia untuk Super Admin.
        </div>
        
        <!-- Settings Form -->
        <form method="POST" action="{{ route('system.settings.update') }}">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="app_name">Nama Aplikasi</label>
                <input type="text" class="form-control" id="app_name" name="app_name" value="{{ config('app.name') }}">
            </div>
            
            <div class="form-group">
                <label for="company_name">Nama Perusahaan</label>
                <input type="text" class="form-control" id="company_name" name="company_name" value="{{ config('app.company_name', 'Brankas Satba') }}">
            </div>
            
            <div class="form-group">
                <label for="timezone">Zona Waktu</label>
                <select class="form-control" id="timezone" name="timezone">
                    <option value="Asia/Jakarta" {{ config('app.timezone') == 'Asia/Jakarta' ? 'selected' : '' }}>Asia/Jakarta (WIB)</option>
                    <option value="Asia/Makassar" {{ config('app.timezone') == 'Asia/Makassar' ? 'selected' : '' }}>Asia/Makassar (WITA)</option>
                    <option value="Asia/Jayapura" {{ config('app.timezone') == 'Asia/Jayapura' ? 'selected' : '' }}>Asia/Jayapura (WIT)</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="items_per_page">Item Per Halaman</label>
                <input type="number" class="form-control" id="items_per_page" name="items_per_page" value="{{ config('app.items_per_page', 15) }}">
                <small class="form-text text-muted">Jumlah item yang ditampilkan per halaman pada tabel.</small>
            </div>
            
            <button type="submit" class="btn btn-primary">Simpan Pengaturan</button>
        </form>
    </div>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Informasi Sistem</h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                    <tr>
                        <th style="width: 30%">Versi Aplikasi</th>
                        <td>{{ config('app.version', '1.0.0') }}</td>
                    </tr>
                    <tr>
                        <th>Versi PHP</th>
                        <td>{{ phpversion() }}</td>
                    </tr>
                    <tr>
                        <th>Versi Laravel</th>
                        <td>{{ app()->version() }}</td>
                    </tr>
                    <tr>
                        <th>Environment</th>
                        <td>{{ config('app.env') }}</td>
                    </tr>
                    <tr>
                        <th>Debug Mode</th>
                        <td>{{ config('app.debug') ? 'Enabled' : 'Disabled' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection 