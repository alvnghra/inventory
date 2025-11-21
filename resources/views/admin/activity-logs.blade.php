@extends('layouts.app')

@section('title', 'Log Aktivitas Sistem')

@section('content')
<!-- Page Heading -->
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Log Aktivitas Sistem</h1>
</div>

<div class="card shadow mb-4">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary">Riwayat Aktivitas Pengguna</h6>
    </div>
    <div class="card-body">
        <div class="alert alert-info">
            <i class="fas fa-info-circle"></i> Halaman ini hanya tersedia untuk Super Admin.
        </div>
        
        @if($logs->isEmpty())
            <div class="text-center py-5">
                <i class="fas fa-history fa-3x text-gray-400 mb-3"></i>
                <p class="text-gray-500">Belum ada log aktivitas yang direkam.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Tanggal & Waktu</th>
                            <th>Pengguna</th>
                            <th>Aktivitas</th>
                            <th>Modul</th>
                            <th>IP Address</th>
                            <th>Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                            <td>{{ $log->user->username ?? 'System' }}</td>
                            <td>{{ $log->activity_type }}</td>
                            <td>{{ $log->module }}</td>
                            <td>{{ $log->ip_address }}</td>
                            <td>
                                <button class="btn btn-sm btn-info" data-toggle="modal" data-target="#logModal{{ $log->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <!-- Modal for log details -->
                                <div class="modal fade" id="logModal{{ $log->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Log Aktivitas</h5>
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">Tanggal & Waktu:</div>
                                                    <div class="col-md-8">{{ $log->created_at->format('d/m/Y H:i:s') }}</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">Pengguna:</div>
                                                    <div class="col-md-8">{{ $log->user->full_name ?? 'System' }} ({{ $log->user->username ?? 'system' }})</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">Aktivitas:</div>
                                                    <div class="col-md-8">{{ $log->activity_type }}</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">Modul:</div>
                                                    <div class="col-md-8">{{ $log->module }}</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">IP Address:</div>
                                                    <div class="col-md-8">{{ $log->ip_address }}</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">User Agent:</div>
                                                    <div class="col-md-8">{{ $log->user_agent }}</div>
                                                </div>
                                                <div class="row mb-3">
                                                    <div class="col-md-4 font-weight-bold">Detail:</div>
                                                    <div class="col-md-8">
                                                        <pre class="bg-light p-3">{{ json_encode(json_decode($log->properties), JSON_PRETTY_PRINT) }}</pre>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-4">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        $('#dataTable').DataTable({
            "order": [[ 0, "desc" ]],
            "pageLength": 25,
            "language": {
                "url": "//cdn.datatables.net/plug-ins/1.10.24/i18n/Indonesian.json"
            }
        });
    });
</script>
@endsection 