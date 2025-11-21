@extends('layouts.app')

@section('title', 'Item Management')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Item Management</h1>
        @if(auth()->user()->hasRole('admin'))
        <a href="{{ route('items.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Add New Item
        </a>
        @endif
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Item List</h6>
        </div>
        <div class="card-body">
            @livewire('items.item-list')
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Any additional scripts if needed
</script>
@endsection 