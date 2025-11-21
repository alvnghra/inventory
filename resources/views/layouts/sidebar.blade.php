<?php
$currentUser = auth()->user();
$isSuperAdmin = $currentUser ? $currentUser->isSuperAdmin() : false;
$isAdmin = $currentUser ? $currentUser->hasRole('admin') : false;
$isAdminOrHigher = $currentUser ? $currentUser->hasAnyRole(['admin', 'superadmin']) : false;
?>

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="{{ route('dashboard') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-box"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Brankas Satba</div>
    </a>

    <!-- Divider -->
    <hr class="sidebar-divider my-0">

    <!-- Nav Item - Dashboard -->
    <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('dashboard') }}">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Brangkas
    </div>

    <!-- Nav Item - Items -->
    <li class="nav-item {{ request()->routeIs('items.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('items.index') }}">
            <i class="fas fa-fw fa-box"></i>
            <span>Brangkas</span>
        </a>
    </li>

    <!-- Nav Item - Depo (Deposit) -->
    <li class="nav-item {{ request()->routeIs('depo.*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseDepo" aria-expanded="false" aria-controls="collapseDepo">
            <i class="fas fa-fw fa-arrow-circle-down"></i>
            <span>Deposit Barang</span>
        </a>
        <div id="collapseDepo" class="collapse {{ request()->routeIs('depo.*') ? 'show' : '' }}" aria-labelledby="headingDepo" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kelola Deposit:</h6>
                <a class="collapse-item {{ request()->routeIs('depo.index') ? 'active' : '' }}" href="{{ route('depo.index') }}">
                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                    Daftar Deposit
                </a>
                <a class="collapse-item {{ request()->routeIs('depo.create') ? 'active' : '' }}" href="{{ route('depo.create') }}">
                    <i class="fas fa-plus fa-sm fa-fw mr-2 text-gray-400"></i>
                    Tambah Deposit
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Withdraw -->
    <li class="nav-item {{ request()->routeIs('withdraw.*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseWithdraw" aria-expanded="false" aria-controls="collapseWithdraw">
            <i class="fas fa-fw fa-arrow-circle-up"></i>
            <span>Pengambilan Barang</span>
        </a>
        <div id="collapseWithdraw" class="collapse {{ request()->routeIs('withdraw.*') ? 'show' : '' }}" aria-labelledby="headingWithdraw" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kelola Pengambilan:</h6>
                <a class="collapse-item {{ request()->routeIs('withdraw.index') ? 'active' : '' }}" href="{{ route('withdraw.index') }}">
                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                    Daftar Pengambilan
                </a>
                <a class="collapse-item {{ request()->routeIs('withdraw.create') ? 'active' : '' }}" href="{{ route('withdraw.create') }}">
                    <i class="fas fa-plus fa-sm fa-fw mr-2 text-gray-400"></i>
                    Tambah Pengambilan
                </a>
            </div>
        </div>
    </li>

    <!-- Nav Item - Transactions -->
    <li class="nav-item {{ request()->routeIs('transactions.*') ? 'active' : '' }}">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTransactions" aria-expanded="false" aria-controls="collapseTransactions">
            <i class="fas fa-fw fa-exchange-alt"></i>
            <span>Transaksi</span>
        </a>
        <div id="collapseTransactions" class="collapse {{ request()->routeIs('transactions.*') ? 'show' : '' }}" aria-labelledby="headingTransactions" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <h6 class="collapse-header">Kelola Transaksi:</h6>
                @if($isAdminOrHigher)
                <a class="collapse-item {{ request()->routeIs('transactions.index') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                    <i class="fas fa-list fa-sm fa-fw mr-2 text-gray-400"></i>
                    Daftar Transaksi
                </a>
                <a class="collapse-item {{ request()->routeIs('transactions.create') ? 'active' : '' }}" href="{{ route('transactions.create') }}">
                    <i class="fas fa-plus fa-sm fa-fw mr-2 text-gray-400"></i>
                    Tambah Transaksi
                </a>
                <a class="collapse-item {{ request()->routeIs('transactions.report') ? 'active' : '' }}" href="{{ route('transactions.report') }}">
                    <i class="fas fa-file-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                    Laporan Transaksi
                </a>
                @endif
                <a class="collapse-item {{ request()->routeIs('transactions.history') ? 'active' : '' }}" href="{{ route('transactions.history') }}">
                    <i class="fas fa-history fa-sm fa-fw mr-2 text-gray-400"></i>
                    Riwayat Transaksi
                </a>
            </div>
        </div>
    </li>

    @if($isAdminOrHigher)
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Admin Area
    </div>

    <!-- Nav Item - Users -->
    <li class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('users.index') }}">
            <i class="fas fa-fw fa-users"></i>
            <span>Manajemen Pengguna</span>
        </a>
    </li>
    
    <!-- Nav Item - Locations -->
    <li class="nav-item {{ request()->routeIs('locations.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('locations.index') }}">
            <i class="fas fa-fw fa-map-marker-alt"></i>
            <span>Manajemen Lokasi</span>
        </a>
    </li>
    @endif
    
    @if($isSuperAdmin)
    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Heading -->
    <div class="sidebar-heading">
        Super Admin Area
    </div>

    <!-- Nav Item - System Settings -->
    <li class="nav-item {{ request()->routeIs('system.settings') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('system.settings') }}">
            <i class="fas fa-fw fa-cogs"></i>
            <span>Pengaturan Sistem</span>
        </a>
    </li>
    
    <!-- Nav Item - Role Management -->
    <li class="nav-item {{ request()->routeIs('roles.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('roles.index') }}">
            <i class="fas fa-fw fa-user-tag"></i>
            <span>Manajemen Role</span>
        </a>
    </li>
    
    <!-- Nav Item - Activity Logs -->
    <li class="nav-item {{ request()->routeIs('activity.logs') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('activity.logs') }}">
            <i class="fas fa-fw fa-history"></i>
            <span>Log Aktivitas</span>
        </a>
    </li>
    @endif

    <!-- Divider -->
    <hr class="sidebar-divider">

    <!-- Nav Item - Profile -->
    <li class="nav-item {{ request()->routeIs('profile.*') ? 'active' : '' }}">
        <a class="nav-link" href="{{ route('profile.show') }}">
            <i class="fas fa-fw fa-user"></i>
            <span>Profil Saya</span>
        </a>
    </li>

    <!-- Nav Item - Logout -->
    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <!-- Divider -->
    <hr class="sidebar-divider d-none d-md-block">

    <!-- Sidebar Toggler (Sidebar) -->
    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
<!-- End of Sidebar --> 