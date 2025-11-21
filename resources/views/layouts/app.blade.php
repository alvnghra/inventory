<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Brankas Satba')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- DataTables CSS -->
    <link href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <!-- Livewire Styles -->
    @livewireStyles
    <!-- Custom CSS -->
    <style>
        :root {
            /* Light Theme Variables */
            --primary-color: #3a86ff;
            --secondary-color: #8338ec;
            --accent-color: #ff006e;
            --success-color: #38b000;
            --warning-color: #ffbe0b;
            --danger-color: #ff5a5f;
            --dark-color: #1a1a2e;
            --light-color: #f8f9fa;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 80px;
            --topbar-height: 60px;
            
            /* Theme Colors - Light Mode Defaults */
            --bg-color: #f5f7fa;
            --text-color: #333;
            --text-muted: #6c757d;
            --card-bg: #fff;
            --input-bg: #fff;
            --border-color: #e9ecef;
            --sidebar-bg: var(--dark-color);
            --sidebar-text: rgba(255, 255, 255, 0.7);
            --sidebar-active: var(--primary-color);
            --topbar-bg: #fff;
            --topbar-text: #6c757d;
            --hover-bg: rgba(0, 0, 0, 0.03);
            --table-header-bg: #f8f9fa;
            --table-hover-bg: rgba(58, 134, 255, 0.05);
            --dropdown-bg: #fff;
            --dropdown-text: #212529;
            --shadow-color: rgba(0, 0, 0, 0.05);
            --shadow-color-hover: rgba(0, 0, 0, 0.1);
            --form-label: #495057;
            --alert-success-bg: rgba(56, 176, 0, 0.1);
            --alert-success-text: #2a6817;
            --alert-danger-bg: rgba(255, 90, 95, 0.1);
            --alert-danger-text: #b81c22;
        }
        
        /* Dark Theme */
        [data-theme="dark"] {
            --bg-color: #121212;
            --text-color: #e0e0e0;
            --text-muted: #adb5bd;
            --card-bg: #1e1e1e;
            --input-bg: #2d2d2d;
            --border-color: #444;
            --sidebar-bg: #0f0f1a;
            --sidebar-text: rgba(255, 255, 255, 0.7);
            --sidebar-active: var(--primary-color);
            --topbar-bg: #1e1e1e;
            --topbar-text: #e0e0e0;
            --hover-bg: rgba(255, 255, 255, 0.05);
            --table-header-bg: #2d2d2d;
            --table-hover-bg: rgba(58, 134, 255, 0.1);
            --dropdown-bg: #2d2d2d;
            --dropdown-text: #e0e0e0;
            --shadow-color: rgba(0, 0, 0, 0.2);
            --shadow-color-hover: rgba(0, 0, 0, 0.3);
            --form-label: #c0c0c0;
            --alert-success-bg: rgba(56, 176, 0, 0.15);
            --alert-success-text: #9be36d;
            --alert-danger-bg: rgba(255, 90, 95, 0.15);
            --alert-danger-text: #ff8a8f;
        }
        
        /* Apply theme variables */
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg-color);
            color: var(--text-color);
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            transition: background-color 0.3s ease, color 0.3s ease;
        }
        
        /* Pagination Fixes */
        .pagination {
            justify-content: center;
        }
        
        .pagination .page-item .page-link {
            color: var(--primary-color);
            background-color: var(--card-bg);
            border-color: var(--border-color);
            padding: 0.375rem 0.75rem;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        .pagination .page-item .page-link:hover {
            background-color: var(--hover-bg);
            border-color: var(--border-color);
        }
        
        .pagination .page-item .page-link:focus {
            box-shadow: 0 0 0 0.25rem rgba(58, 134, 255, 0.25);
        }
        
        /* Fix for pagination arrow size */
        .pagination .page-item .page-link span[aria-hidden="true"] {
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        /* Additional fixes for SVG arrows in pagination */
        .pagination svg {
            width: 20px !important;
            height: 20px !important;
            vertical-align: middle;
        }
        
        /* Fix for SVG path in pagination arrows */
        .pagination svg path {
            stroke-width: 2;
            stroke: currentColor;
        }
        
        /* Ensure pagination container is properly sized */
        .card-footer .pagination {
            margin-bottom: 0;
        }
        
        /* Sidebar Styles */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
            min-height: 100vh;
        }
        
        #sidebar {
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 999;
            background: var(--sidebar-bg);
            color: #fff;
            transition: all 0.3s;
            box-shadow: 3px 0 10px var(--shadow-color);
            display: flex;
            flex-direction: column;
        }
        
        #sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        #sidebar .sidebar-header {
            padding: 15px;
            background: rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            height: var(--topbar-height);
        }
        
        #sidebar.collapsed .sidebar-header span,
        #sidebar.collapsed .nav-text {
            display: none;
        }
        
        #sidebar .sidebar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: #fff;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        
        #content {
            width: calc(100% - var(--sidebar-width));
            min-height: 100vh;
            position: absolute;
            top: 0;
            right: 0;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }
        
        #content.expanded {
            width: calc(100% - var(--sidebar-collapsed-width));
        }
        
        #topbar {
            height: var(--topbar-height);
            background: var(--topbar-bg);
            box-shadow: 0 2px 5px var(--shadow-color);
            padding: 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 998;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .sidebar-nav {
            flex-grow: 1;
            padding: 1rem 0;
            overflow-y: auto;
        }
        
        .sidebar-nav::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.3);
            border-radius: 10px;
        }
        
        .sidebar-nav .nav-item {
            margin: 0.25rem 0.8rem;
        }
        
        .sidebar-nav .nav-link {
            color: var(--sidebar-text);
            padding: 0.8rem 1rem;
            border-radius: 6px;
            display: flex;
            align-items: center;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff;
        }
        
        .sidebar-nav .nav-link.active {
            background-color: var(--sidebar-active);
            box-shadow: 0 4px 8px var(--shadow-color);
        }
        
        .sidebar-nav .nav-icon {
            font-size: 1.25rem;
            width: 30px;
            text-align: center;
            margin-right: 10px;
            opacity: 0.85;
        }
        
        #sidebar.collapsed .nav-icon {
            margin-right: 0;
            margin-left: 0;
            width: 100%;
            text-align: center;
        }
        
        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 1rem 1rem;
        }
        
        .toggle-sidebar-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--topbar-text);
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            border-radius: 4px;
            transition: all 0.2s;
        }
        
        .toggle-sidebar-btn:hover {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        .theme-toggle-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: var(--topbar-text);
            padding: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            border-radius: 4px;
            margin-right: 0.5rem;
            transition: all 0.2s;
        }
        
        .theme-toggle-btn:hover {
            background-color: var(--hover-bg);
            color: var(--text-color);
        }
        
        .main-content {
            padding: 1.5rem;
            flex-grow: 1;
        }
        
        .sidebar-footer {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }
        
        .sidebar-footer .user-avatar {
            width: 36px;
            height: 36px;
            background-color: var(--primary-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            color: white;
            font-weight: 600;
        }
        
        #sidebar.collapsed .user-info {
            justify-content: center;
        }
        
        #sidebar.collapsed .user-avatar {
            margin-right: 0;
        }
        
        #sidebar.collapsed .user-info span,
        #sidebar.collapsed .sidebar-footer .dropdown-menu {
            display: none;
        }
        
        /* Card styles */
        .card {
            border: none;
            border-radius: 8px;
            background-color: var(--card-bg);
            box-shadow: 0 4px 6px var(--shadow-color);
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.3s ease;
            overflow: hidden;
        }
        
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 15px var(--shadow-color-hover);
        }
        
        .card-header {
            font-weight: 600;
            padding: 1rem 1.5rem;
            background-color: var(--card-bg);
            border-bottom: 1px solid var(--border-color);
        }
        
        /* Button styles */
        .btn {
            border-radius: 5px;
            padding: 0.5rem 1.5rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #2a75e6;
            border-color: #2a75e6;
            color: white !important;
        }
        
        .btn-success {
            background-color: var(--success-color);
            border-color: var(--success-color);
        }
        
        .btn-success:hover {
            color: white !important;
        }
        
        [data-theme="dark"] .btn-outline-secondary {
            color: #adb5bd;
            border-color: #6c757d;
        }
        
        [data-theme="dark"] .btn-outline-secondary:hover {
            background-color: #495057;
            color: #e0e0e0;
            border-color: #6c757d;
        }
        
        [data-theme="dark"] .text-secondary {
            color: #adb5bd !important;
        }
        
        /* Form styles */
        [data-theme="dark"] label {
            color: var(--form-label);
        }
        
        [data-theme="dark"] .form-check-input {
            background-color: #2d2d2d;
            border-color: #495057;
        }
        
        [data-theme="dark"] .form-select {
            background-color: var(--input-bg);
            color: var(--text-color);
            border-color: var(--border-color);
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23adb5bd' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e");
        }
        
        /* Form fixes for deposit, withdrawal and item forms */
        [data-theme="dark"] .item-row,
        [data-theme="dark"] .card.bg-light,
        [data-theme="dark"] .card .bg-white {
            background-color: var(--card-bg) !important;
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .input-group-text.bg-light {
            background-color: #252525 !important;
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] #barang-container .item-row {
            background-color: #252525 !important;
        }
        
        [data-theme="dark"] .form-text {
            color: #adb5bd !important;
        }
        
        [data-theme="dark"] .card-title.text-primary,
        [data-theme="dark"] .card-title.text-success,
        [data-theme="dark"] .card-title.text-danger {
            color: #e0e0e0 !important;
        }
        
        [data-theme="dark"] .card-title.text-primary i,
        [data-theme="dark"] .card-title.text-success i,
        [data-theme="dark"] .card-title.text-danger i {
            color: inherit;
        }
        
        [data-theme="dark"] .card-title.text-primary i {
            color: var(--primary-color) !important;
        }
        
        [data-theme="dark"] .card-title.text-success i {
            color: var(--success-color) !important;
        }
        
        [data-theme="dark"] .card-title.text-danger i {
            color: var(--danger-color) !important;
        }
        
        [data-theme="dark"] .form-control::placeholder {
            color: #666 !important;
            opacity: 1;
        }
        
        [data-theme="dark"] .text-muted {
            color: var(--text-muted) !important;
        }
        
        /* Form icons */
        [data-theme="dark"] .input-group-text i.fas,
        [data-theme="dark"] .input-group-text i.far {
            color: #adb5bd;
        }
        
        /* Form focus improvements */
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(58, 134, 255, 0.25);
            background-color: #2a2a2a;
        }
        
        /* Nested cards in forms */
        [data-theme="dark"] .card .card {
            background-color: #252525;
            border-color: #444;
        }
        
        /* Alert styles */
        .alert {
            border-radius: 6px;
            border-left: 4px solid;
            padding: 1rem;
            margin-bottom: 1.5rem;
            animation: fadeInDown 0.3s ease-out;
        }
        
        .alert-success {
            border-left-color: var(--success-color);
            background-color: var(--alert-success-bg);
            color: var(--alert-success-text);
        }
        
        .alert-danger {
            border-left-color: var(--danger-color);
            background-color: var(--alert-danger-bg);
            color: var(--alert-danger-text);
        }
        
        /* Table styles */
        .table {
            border-collapse: separate;
            border-spacing: 0;
            border-radius: 8px;
            overflow: hidden;
            color: var(--text-color);
        }
        
        .table th {
            background-color: var(--table-header-bg);
            font-weight: 600;
        }
        
        .table-hover tbody tr:hover {
            background-color: var(--table-hover-bg);
        }

        /* Fix for dark mode table text color */
        [data-theme="dark"] .table,
        [data-theme="dark"] .table th,
        [data-theme="dark"] .table td,
        [data-theme="dark"] .table tr,
        [data-theme="dark"] .table tbody,
        [data-theme="dark"] table .text-dark {
            color: var(--text-color) !important;
        }

        /* Ensure consistent text color on hover for table rows */
        [data-theme="dark"] .table tr:hover,
        [data-theme="dark"] .table tr:hover td,
        [data-theme="dark"] .table tr:hover th,
        [data-theme="dark"] .table tr:hover * {
            color: var(--text-color) !important;
        }

        /* Ensure table text and items in tables have correct color */
        [data-theme="dark"] table tr td,
        [data-theme="dark"] .table * {
            color: var(--text-color) !important;
        }

        /* Special case for specific text elements in tables */
        [data-theme="dark"] .table td a,
        [data-theme="dark"] .table td span:not(.badge),
        [data-theme="dark"] .table td div,
        [data-theme="dark"] .table td p,
        [data-theme="dark"] .table td strong,
        [data-theme="dark"] .table td b,
        [data-theme="dark"] .table td h1,
        [data-theme="dark"] .table td h2,
        [data-theme="dark"] .table td h3,
        [data-theme="dark"] .table td h4,
        [data-theme="dark"] .table td h5,
        [data-theme="dark"] .table td h6 {
            color: var(--text-color) !important;
        }
        
        /* Badge styles */
        .badge {
            font-weight: 500;
            padding: 0.5em 0.8em;
            border-radius: 6px;
        }
        
        /* Fix for specific badge types in dark mode */
        [data-theme="dark"] .badge.bg-success {
            background-color: var(--success-color) !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-info {
            background-color: #0dcaf0 !important;
            color: #000 !important;
        }
        
        [data-theme="dark"] .badge.bg-light {
            background-color: #444 !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.text-dark {
            color: #fff !important;
        }
        
        [data-theme="dark"] .badge.bg-info.text-dark {
            color: #000 !important;
        }
        
        [data-theme="dark"] span.avatar.bg-light {
            background-color: #333 !important;
            color: #fff !important;
        }
        
        /* Button styles adjustments */
        [data-theme="dark"] .btn-light {
            background-color: #2d2d2d;
            border-color: #444;
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .btn-light:hover {
            background-color: #3a3a3a;
            border-color: #555;
            color: #fff;
        }
        
        [data-theme="dark"] .btn-outline-secondary {
            color: #adb5bd;
            border-color: #6c757d;
        }
        
        [data-theme="dark"] .btn-outline-success {
            color: #75d069;
            border-color: var(--success-color);
        }
        
        [data-theme="dark"] .btn-outline-success:hover {
            background-color: var(--success-color);
            color: #fff;
        }
        
        /* Card header background fix */
        [data-theme="dark"] .card-header.bg-white {
            background-color: #252525 !important;
        }
        
        [data-theme="dark"] .modal-header.bg-primary {
            background-color: #2952a3 !important;
        }
        
        /* Fix for text colors in header and other elements */
        [data-theme="dark"] .text-dark {
            color: #e0e0e0 !important;
        }
        
        [data-theme="dark"] .text-success {
            color: #75d069 !important;
        }
        
        [data-theme="dark"] .text-primary {
            color: #6ea8fe !important;
        }
        
        [data-theme="dark"] .text-warning {
            color: #ffda6a !important;
        }
        
        [data-theme="dark"] .text-danger {
            color: #ea868f !important;
        }
        
        /* DataTables specific fixes */
        [data-theme="dark"] .dataTables_filter input {
            background-color: var(--input-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .dataTables_wrapper .dataTables_length,
        [data-theme="dark"] .dataTables_wrapper .dataTables_filter,
        [data-theme="dark"] .dataTables_wrapper .dataTables_info,
        [data-theme="dark"] .dataTables_wrapper .dataTables_processing,
        [data-theme="dark"] .dataTables_wrapper .dataTables_paginate {
            color: var(--text-color) !important;
        }
        
        /* Fix for border colors */
        [data-theme="dark"] .border {
            border-color: var(--border-color) !important;
        }
        
        /* Depo/Withdraw quantity badge fixes */
        [data-theme="dark"] .rounded-pill.bg-success {
            background-color: var(--success-color) !important;
            color: white !important;
        }
        
        [data-theme="dark"] .rounded-pill.bg-warning {
            background-color: var(--warning-color) !important;
            color: black !important;
        }
        
        /* Fix for empty state text */
        [data-theme="dark"] .text-muted i.fas {
            color: #6c757d !important;
        }
        
        /* Additional transaction table specific fixes */
        [data-theme="dark"] table td .btn-success,
        [data-theme="dark"] table td .bg-success,
        [data-theme="dark"] table td button.bg-success,
        [data-theme="dark"] table td a.bg-success,
        [data-theme="dark"] table td .badge.bg-success,
        [data-theme="dark"] table td span.bg-success {
            background-color: var(--success-color) !important;
            color: white !important;
        }
        
        /* Fix color issues on hover for transaction rows */
        [data-theme="dark"] table tr:hover td .badge,
        [data-theme="dark"] table tr:hover td .btn,
        [data-theme="dark"] table tr:hover td a.btn,
        [data-theme="dark"] table tr:hover td button {
            color: white !important;
        }
        
        /* Ensure transaction type buttons maintain their color on hover */
        [data-theme="dark"] table tr:hover td .bg-success,
        [data-theme="dark"] table tr:hover td .btn-success,
        [data-theme="dark"] table tr:hover td .badge.bg-success {
            background-color: var(--success-color) !important;
        }
        
        /* Style for "Deposit" label specifically */
        [data-theme="dark"] .bg-success,
        [data-theme="dark"] button.bg-success,
        [data-theme="dark"] a.bg-success,
        [data-theme="dark"] div.bg-success,
        [data-theme="dark"] span.bg-success {
            background-color: var(--success-color) !important;
            color: white !important;
        }
        
        /* Footer styles */
        .footer {
            margin-top: auto;
            padding: 1.5rem 0;
            background-color: var(--card-bg);
            border-top: 1px solid var(--border-color);
            transition: background-color 0.3s ease;
        }
        
        /* Form element styles */
        .form-control {
            border-radius: 5px;
            padding: 0.6rem 1rem;
            border: 1px solid var(--border-color);
            background-color: var(--input-bg);
            color: var(--text-color);
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(58, 134, 255, 0.25);
        }
        
        [data-theme="dark"] .form-control::placeholder {
            color: #6c757d;
        }
        
        /* Modal styles for dark mode */
        .modal-content {
            background-color: var(--card-bg);
            color: var(--text-color);
            border-color: var(--border-color);
        }
        
        .modal-header, .modal-footer {
            border-color: var(--border-color);
        }
        
        /* Dropdown styles for dark mode */
        .dropdown-menu {
            background-color: var(--dropdown-bg);
            border-color: var(--border-color);
        }
        
        .dropdown-item {
            color: var(--dropdown-text);
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        
        .dropdown-item:hover, .dropdown-item:focus {
            background-color: var(--hover-bg);
            color: var(--dropdown-text);
        }
        
        /* Fix hover color issue by ensuring text remains visible on hover */
        .dropdown-item:hover {
            color: var(--dropdown-text) !important;
        }
        
        [data-theme="dark"] .dropdown-menu-dark {
            background-color: #2d2d2d;
        }
        
        [data-theme="dark"] .dropdown-menu-dark .dropdown-item {
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .dropdown-menu-dark .dropdown-item:hover,
        [data-theme="dark"] .dropdown-menu-dark .dropdown-item:focus {
            background-color: rgba(255, 255, 255, 0.15);
            color: #fff !important;
        }
        
        [data-theme="dark"] .dropdown-menu-dark .dropdown-divider {
            border-color: #444;
        }

        /* Fix for mobile dropdown */
        [data-theme="dark"] .dropdown-menu-end .dropdown-item:hover,
        [data-theme="dark"] .dropdown-menu-end .dropdown-item:focus {
            color: var(--text-color) !important;
        }
        
        /* Fix for user dropdown in sidebar */
        [data-theme="dark"] #userDropdown:hover {
            color: #fff !important;
        }
        
        /* Fix for mobileUserDropdown hover */
        [data-theme="dark"] #mobileUserDropdown:hover {
            color: var(--text-color) !important;
        }
        
        /* Fix for sidebar hover states */
        .sidebar-nav .nav-link:hover,
        .sidebar-nav .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: #fff !important;
        }

        .sidebar-nav .nav-link:hover .nav-icon,
        .sidebar-nav .nav-link.active .nav-icon {
            opacity: 1;
        }
        
        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            #sidebar {
                width: 240px;
                left: -240px;
            }
            
            #sidebar.mobile-shown {
                left: 0;
            }
            
            #content, #content.expanded {
                width: 100%;
            }
            
            .backdrop {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 998;
                display: none;
            }
            
            .backdrop.shown {
                display: block;
            }
        }
        
        [data-theme="dark"] .table {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .table td, 
        [data-theme="dark"] .table th {
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(255, 255, 255, 0.02);
        }
        
        [data-theme="dark"] .table-bordered td, 
        [data-theme="dark"] .table-bordered th {
            border: 1px solid var(--border-color);
        }
        
        /* Card styles adjustment for dark mode */
        [data-theme="dark"] .card-text {
            color: #d0d0d0;
        }
        
        [data-theme="dark"] .card-title {
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .card-subtitle {
            color: #adb5bd;
        }
        
        /* Code blocks and pre in dark mode */
        [data-theme="dark"] code, 
        [data-theme="dark"] pre {
            background-color: #2d2d2d;
            color: #e0e0e0;
            border-color: #444;
        }
        
        /* Pagination in dark mode */
        [data-theme="dark"] .page-link {
            background-color: #2d2d2d;
            border-color: #444;
            color: #e0e0e0;
        }
        
        [data-theme="dark"] .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }
        
        [data-theme="dark"] .page-item.disabled .page-link {
            background-color: #1e1e1e;
            border-color: #444;
            color: #6c757d;
        }
        
        /* Additional styles for better contrast in dark mode */
        [data-theme="dark"] .border {
            border-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-top {
            border-top-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-bottom {
            border-bottom-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-left {
            border-left-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] .border-right {
            border-right-color: var(--border-color) !important;
        }
        
        [data-theme="dark"] hr {
            border-color: var(--border-color);
        }
        
        [data-theme="dark"] .modal-backdrop {
            background-color: #000;
        }
        
        [data-theme="dark"] .close {
            color: #e0e0e0;
        }
        
        /* Button fix for dropdown toggle */
        [data-theme="dark"] .btn-link.text-secondary {
            color: var(--text-muted) !important;
        }
        
        [data-theme="dark"] .dropdown-item {
            color: var(--dropdown-text);
        }
        
        [data-theme="dark"] .dropdown-item:hover, 
        [data-theme="dark"] .dropdown-item:focus {
            background-color: rgba(255, 255, 255, 0.05);
            color: var(--dropdown-text);
        }
        
        /* Dark mode fixes for dashboard elements */
        [data-theme="dark"] .text-dark {
            color: #e0e0e0 !important;
        }
        
        /* Dashboard stat cards in dark mode */
        [data-theme="dark"] .card[style*="background: linear-gradient"] {
            opacity: 0.85;
        }
        
        /* Low stock items in dark mode */
        [data-theme="dark"] .list-group-item {
            background-color: var(--card-bg);
            border-color: var(--border-color);
            color: var(--text-color);
        }
        
        [data-theme="dark"] .list-group-item-action:hover {
            background-color: #252525;
        }
        
        /* Fix hover behavior for list items in dark mode */
        [data-theme="dark"] .list-group-item-action:hover,
        [data-theme="dark"] .list-group-item-action:hover *,
        [data-theme="dark"] .list-group-item-action:focus,
        [data-theme="dark"] .list-group-item-action:focus * {
            color: var(--text-color) !important;
            background-color: #252525;
        }

        /* Ensure consistent text colors on hover for all low-stock items */
        [data-theme="dark"] .list-group-item:hover,
        [data-theme="dark"] .list-group-item:hover *,
        [data-theme="dark"] .list-group-item:focus,
        [data-theme="dark"] .list-group-item:focus * {
            color: var(--text-color) !important;
        }
        
        /* Fix for item names in dark mode - especially in Low Stock Items section */
        [data-theme="dark"] .list-group-item h5,
        [data-theme="dark"] .list-group-item h6,
        [data-theme="dark"] .list-group-item .fw-bold,
        [data-theme="dark"] .list-group-item strong,
        [data-theme="dark"] .list-group .list-group-item-action {
            color: var(--text-color) !important;
        }

        /* Fix for all item names throughout the application */
        [data-theme="dark"] .item-name,
        [data-theme="dark"] .item-title,
        [data-theme="dark"] h5.mb-0,
        [data-theme="dark"] h6.mb-0,
        [data-theme="dark"] .list-group-item .d-flex .flex-grow-1 {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .progress {
            background-color: #333;
        }
        
        [data-theme="dark"] .progress-bar.bg-danger {
            background-color: #dc3545 !important;
        }
        
        [data-theme="dark"] .progress-bar.bg-warning {
            background-color: #ffc107 !important;
        }
        
        [data-theme="dark"] .progress-bar.bg-success {
            background-color: var(--success-color) !important; 
        }
        
        [data-theme="dark"] .text-muted {
            color: #adb5bd !important;
        }
        
        [data-theme="dark"] .badge.bg-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }
        
        [data-theme="dark"] .badge.bg-warning {
            background-color: #ffc107 !important;
            color: black !important;
        }
        
        /* Dashboard quick action buttons */
        [data-theme="dark"] .card[style*="background-color: #343a40"] {
            background-color: #252525 !important;
        }
        
        [data-theme="dark"] .list-group-item-action {
            color: var(--text-color);
        }
        
        /* Fix hover color on list items in dark mode */
        [data-theme="dark"] .list-group-item-action:hover,
        [data-theme="dark"] .list-group-item-action:focus {
            background-color: #2d2d2d;
            color: var(--text-color) !important;
        }

        /* Fix for Btn-light hover in dark mode */
        [data-theme="dark"] .btn-light:hover {
            background-color: #3a3a3a;
            border-color: #555;
            color: #fff !important;
        }

        /* Fix for link hover states in dark mode */
        [data-theme="dark"] a:hover:not(.btn):not(.nav-link):not(.dropdown-item):not(.page-link) {
            color: #8bb9fe !important;
        }
        
        /* Location badges in low stock items */
        [data-theme="dark"] p.small.text-muted i.fas {
            color: #adb5bd !important;
        }
        
        /* Fix table styles for dashboard */
        [data-theme="dark"] .table-dark, 
        [data-theme="dark"] .table-dark>td, 
        [data-theme="dark"] .table-dark>th {
            background-color: #212529 !important;
        }
        
        [data-theme="dark"] .table-dark {
            color: #e0e0e0 !important;
        }
        
        /* Fix bg- utility classes in badges and alerts */
        [data-theme="dark"] .bg-danger {
            background-color: #dc3545 !important;
        }
        
        [data-theme="dark"] .bg-warning {
            background-color: #ffc107 !important;
        }
        
        [data-theme="dark"] .bg-primary {
            background-color: #0d6efd !important;
        }
        
        [data-theme="dark"] .bg-info {
            background-color: #0dcaf0 !important;
        }
        
        [data-theme="dark"] .bg-success {
            background-color: #198754 !important;
        }
        
        /* Quick action cards in dashboard */
        [data-theme="dark"] .card {
            background-color: var(--card-bg);
        }
        
        /* Icons in dashboard */
        [data-theme="dark"] .fa-box-open,
        [data-theme="dark"] .fa-inbox {
            color: #444 !important;
        }
        
        /* Stat numbers in dashboard cards */
        [data-theme="dark"] .display-4 {
            color: #fff;
        }
        
        /* Additional form fixes for dark mode - addressing specific form issues */
        [data-theme="dark"] .card-header.py-3.bg-white,
        [data-theme="dark"] .card-header.bg-white,
        [data-theme="dark"] .bg-white {
            background-color: var(--card-bg) !important;
        }
        
        [data-theme="dark"] .shadow-sm {
            box-shadow: 0 .125rem .25rem rgba(0,0,0,.25) !important;
        }
        
        /* Deposit/Withdraw form styles */
        [data-theme="dark"] select option {
            background-color: #2d2d2d;
            color: var(--text-color);
        }
        
        [data-theme="dark"] .border.rounded,
        [data-theme="dark"] .rounded.bg-white {
            background-color: #252525 !important;
            border-color: #444 !important;
        }
        
        [data-theme="dark"] .fw-medium,
        [data-theme="dark"] .fw-bold {
            color: var(--text-color);
        }
        
        [data-theme="dark"] .text-danger {
            color: #ff8088 !important;
        }
        
        /* Fix for Icons in form cards */
        [data-theme="dark"] .card-title i.fas.fa-map-marker-alt {
            color: #2c99ff !important;
        }
        
        [data-theme="dark"] .card-title i.fas.fa-box {
            color: #30db4d !important;
        }
        
        [data-theme="dark"] .card-title i.fas.fa-user {
            color: #ff925b !important;
        }
        
        /* Add/Remove row buttons in forms */
        [data-theme="dark"] .btn-danger.remove-row {
            background-color: #ae2c33;
            border-color: #ae2c33;
        }
        
        [data-theme="dark"] .btn-danger.remove-row:hover {
            background-color: #c82333;
            border-color: #bd2130;
        }
        
        /* Required field indicator */
        [data-theme="dark"] span.text-danger {
            color: #ff6b6b !important;
        }

        /* Fix for transaction badges/buttons in tables */
        [data-theme="dark"] table .btn-success,
        [data-theme="dark"] .btn.bg-success,
        [data-theme="dark"] button.bg-success {
            color: #fff !important;
        }
        
        [data-theme="dark"] table .bg-success {
            background-color: var(--success-color) !important;
            color: #fff !important;
        }
        
        [data-theme="dark"] table .btn-danger,
        [data-theme="dark"] .btn.bg-danger,
        [data-theme="dark"] button.bg-danger {
            color: #fff !important;
        }
        
        [data-theme="dark"] .btn.btn-sm {
            color: #fff !important;
        }
        
        /* Specific fix for Deposit and Withdraw buttons */
        [data-theme="dark"] .btn-success.btn-sm,
        [data-theme="dark"] a.btn-success,
        [data-theme="dark"] button.btn-success {
            color: #fff !important;
        }
        
        [data-theme="dark"] .btn-warning.btn-sm,
        [data-theme="dark"] a.btn-warning,
        [data-theme="dark"] button.btn-warning {
            color: #000 !important;
        }
        
        /* Dashboard low stock items specific fixes */
        [data-theme="dark"] .card-header h5,
        [data-theme="dark"] .card-title {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .card-body h5,
        [data-theme="dark"] .card-body h6,
        [data-theme="dark"] .card-body span:not(.badge),
        [data-theme="dark"] .card-body p {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .card .list-group-item {
            color: var(--text-color) !important;
        }
        
        /* Fix for item names in low stock listing */
        [data-theme="dark"] .low-stock-item,
        [data-theme="dark"] .card h5,
        [data-theme="dark"] .card-body .list-group-item > div {
            color: var(--text-color) !important;
        }

        /* Fix hover behavior for cards and their children */
        [data-theme="dark"] .card:hover,
        [data-theme="dark"] .card:hover *:not(.badge):not(.btn),
        [data-theme="dark"] .card:hover .card-title,
        [data-theme="dark"] .card:hover .card-header,
        [data-theme="dark"] .card:hover .card-body,
        [data-theme="dark"] .card:hover h5,
        [data-theme="dark"] .card:hover h6,
        [data-theme="dark"] .card:hover p,
        [data-theme="dark"] .card:hover span:not(.badge) {
            color: var(--text-color) !important;
        }

        /* Fix for hover on list-group-items within cards */
        [data-theme="dark"] .card .list-group-item:hover,
        [data-theme="dark"] .card .list-group-item:hover *:not(.badge) {
            color: var(--text-color) !important;
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Extra specific hover fix for item links */
        [data-theme="dark"] a.list-group-item:hover,
        [data-theme="dark"] a.list-group-item:hover *,
        [data-theme="dark"] a.list-group-item:focus,
        [data-theme="dark"] a.list-group-item:focus * {
            color: var(--text-color) !important;
        }

        /* Extra specific selectors for dashboard items */
        [data-theme="dark"] div.card-body .list-group .list-group-item,
        [data-theme="dark"] div.card-body .list-group-item * {
            color: var(--text-color) !important;
        }

        /* Super specific selectors for any text in dashboard */
        [data-theme="dark"] [class*="text-"],
        [data-theme="dark"] .text-black,
        [data-theme="dark"] .text-body {
            color: var(--text-color) !important;
        }

        /* Exception for specific text colors we want to preserve */
        [data-theme="dark"] .text-primary,
        [data-theme="dark"] .text-success,
        [data-theme="dark"] .text-warning,
        [data-theme="dark"] .text-danger,
        [data-theme="dark"] .text-info,
        [data-theme="dark"] .text-white,
        [data-theme="dark"] .text-muted {
            /* Keep their specific colors defined elsewhere */
        }

        /* Force correct text colors on badges that should have specific colors */
        [data-theme="dark"] .badge.bg-success,
        [data-theme="dark"] .btn.btn-success {
            color: white !important;
        }

        [data-theme="dark"] .badge.bg-danger,
        [data-theme="dark"] .btn.btn-danger {
            color: white !important;
        }

        [data-theme="dark"] .badge.bg-warning,
        [data-theme="dark"] .btn.btn-warning {
            color: black !important;
        }
        
        [data-theme="dark"] span.avatar.bg-light {
            background-color: #333 !important;
            color: #fff !important;
        }
        
        /* Fix for inconsistent hover behavior in transaction tables */
        [data-theme="dark"] tr:hover td a,
        [data-theme="dark"] table tbody tr:hover td a {
            color: var(--text-color) !important;
        }
        
        /* Fix to make transactions table hover consistent for all rows */
        [data-theme="dark"] table tr:hover,
        [data-theme="dark"] table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }
        
        [data-theme="dark"] table tr:hover td,
        [data-theme="dark"] table tbody tr:hover td,
        [data-theme="dark"] table tr:hover th,
        [data-theme="dark"] table tbody tr:hover th {
            color: var(--text-color) !important;
        }
        
        /* Item names in transaction table on hover */
        [data-theme="dark"] table tr:hover td:first-child,
        [data-theme="dark"] table tbody tr:hover td:first-child {
            color: var(--text-color) !important;
        }
        
        /* Make sure links don't change color in transaction tables */
        [data-theme="dark"] table a:hover,
        [data-theme="dark"] table a:focus,
        [data-theme="dark"] table tbody tr:hover a,
        [data-theme="dark"] table tbody tr:hover a:hover {
            color: var(--text-color) !important;
        }
        
        /* Extra specific rules to catch any elements that might be getting missed */
        [data-theme="dark"] table.table-hover tbody tr:hover,
        [data-theme="dark"] table.table-hover tbody tr:hover *:not(.badge):not(.btn) {
            color: var(--text-color) !important;
        }

        [data-theme="dark"] .table-light, 
        [data-theme="dark"] .table-light>td, 
        [data-theme="dark"] .table-light>th {
            background-color: #2d2d2d !important;
            color: #e0e0e0 !important;
            border-color: var(--border-color);
        }

        /* Fix hover issues for dashboard cards and buttons */
        [data-theme="dark"] .card:hover,
        [data-theme="dark"] .list-group-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        /* Fix button hover effects */
        [data-theme="dark"] .btn-primary:hover {
            background-color: #4e73df;
            border-color: #4e73df;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-success:hover {
            background-color: #1cc88a;
            border-color: #1cc88a;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-info:hover {
            background-color: #36b9cc;
            border-color: #36b9cc;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-warning:hover {
            background-color: #f6c23e;
            border-color: #f6c23e;
            color: #fff !important;
        }

        [data-theme="dark"] .btn-danger:hover {
            background-color: #e74a3b;
            border-color: #e74a3b;
            color: #fff !important;
        }

        /* Fix hover colors for text in dashboard item cards */
        [data-theme="dark"] .card a:hover,
        [data-theme="dark"] .card button:hover,
        [data-theme="dark"] .card .btn:hover {
            color: #fff !important;
        }

        /* Ensure text remains visible when hovering over elements in dark mode */
        [data-theme="dark"] .btn:hover *,
        [data-theme="dark"] .card:hover .card-title,
        [data-theme="dark"] .card:hover h5,
        [data-theme="dark"] .card:hover h6,
        [data-theme="dark"] .card:hover .text-dark {
            color: inherit !important;
        }

        /* Fix hover for low stock items section */
        [data-theme="dark"] .low-stock-item:hover,
        [data-theme="dark"] .low-stock-item .card-body:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        [data-theme="dark"] .low-stock-item:hover .text-dark,
        [data-theme="dark"] .low-stock-item:hover .badge:not(.bg-danger):not(.bg-success) {
            color: var(--text-color) !important;
        }

        /* Make sure buttons in dashboard items have proper hover colors */
        [data-theme="dark"] .btn-primary:hover i, 
        [data-theme="dark"] .btn-success:hover i, 
        [data-theme="dark"] .btn-info:hover i, 
        [data-theme="dark"] .btn-warning:hover i, 
        [data-theme="dark"] .btn-danger:hover i {
            color: #fff !important;
        }

        /* More specific fixes for the low stock items in the dashboard */
        [data-theme="dark"] .low-stock-item {
            transition: background-color 0.2s ease;
        }

        [data-theme="dark"] .low-stock-item:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }

        [data-theme="dark"] .low-stock-action {
            transition: all 0.2s ease;
        }

        [data-theme="dark"] .low-stock-action:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        [data-theme="dark"] .low-stock-action.btn-info:hover {
            background-color: #36b9cc;
            border-color: #36b9cc;
        }

        [data-theme="dark"] .low-stock-action.btn-info:hover * {
            color: #fff !important;
        }

        [data-theme="dark"] .low-stock-action.btn-success:hover {
            background-color: #1cc88a;
            border-color: #1cc88a;
        }

        [data-theme="dark"] .low-stock-action.btn-success:hover * {
            color: #fff !important;
        }

        [data-theme="dark"] .low-stock-action.btn-warning:hover {
            background-color: #f6c23e;
            border-color: #f6c23e;
        }

        [data-theme="dark"] .low-stock-action.btn-warning:hover * {
            color: #212529 !important;
        }

        /* Fix badge colors in dark mode */
        [data-theme="dark"] .badge.bg-danger {
            background-color: #e74a3b !important;
            color: #fff !important;
        }

        [data-theme="dark"] .badge.bg-warning {
            background-color: #f6c23e !important;
            color: #212529 !important;
        }

        [data-theme="dark"] .badge.bg-success {
            background-color: #1cc88a !important;
            color: #fff !important;
        }

        /* Ensure that text in dashboard items is properly colored */
        [data-theme="dark"] .list-group-item-action {
            color: var(--text-color);
        }

        [data-theme="dark"] .list-group-item-action:hover {
            color: var(--text-color);
        }

        [data-theme="dark"] .list-group-item-action:hover .text-muted {
            color: #858796 !important;
        }
        
        /* New Stock Item Cards Styling */
        .stock-item-card {
            padding: 1rem;
            background-color: var(--card-bg);
            border-radius: 0.5rem;
            border: 1px solid var(--border-color);
            transition: all 0.25s ease;
            margin-bottom: 0.75rem;
        }
        
        .stock-item-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background-color: var(--hover-bg);
        }
        
        [data-theme="dark"] .stock-item-card {
            border-color: rgba(255, 255, 255, 0.1);
        }
        
        [data-theme="dark"] .stock-item-card:hover {
            background-color: rgba(255, 255, 255, 0.05);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.3);
        }
        
        .stock-item-name {
            color: var(--text-color);
            font-weight: 600;
            margin-bottom: 0.25rem;
            transition: color 0.2s ease;
        }
        
        .stock-item-location {
            color: var(--text-muted);
            font-size: 0.85rem;
        }
        
        [data-theme="dark"] .stock-item-name {
            color: var(--text-color) !important;
        }
        
        [data-theme="dark"] .stock-item-card:hover .stock-item-name {
            color: var(--text-color) !important;
        }
        
        .stock-item-quantity {
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.25rem 0.6rem;
            border-radius: 50rem;
        }
        
        .stock-item-progress {
            height: 5px !important;
            background-color: rgba(0, 0, 0, 0.05);
            border-radius: 1rem;
        }
        
        [data-theme="dark"] .stock-item-progress {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .stock-action-btn {
            transition: all 0.2s ease;
            font-weight: 500;
            border-radius: 0.4rem;
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            border: none;
        }
        
        .stock-action-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.15);
        }
        
        .view-btn {
            background-color: #0dcaf0;
            color: #fff;
            border-color: #0dcaf0;
        }
        
        .view-btn:hover {
            background-color: #09b6d9;
            color: #fff !important;
        }
        
        .deposit-btn {
            background-color: #20c997;
            color: #fff;
            border-color: #20c997;
        }
        
        .deposit-btn:hover {
            background-color: #16a87b;
            color: #fff !important;
        }
        
        .withdraw-btn {
            background-color: #ffc107;
            color: #212529;
            border-color: #ffc107;
        }
        
        .withdraw-btn:hover {
            background-color: #e6af06;
            color: #212529 !important;
        }
        
        [data-theme="dark"] .view-btn, 
        [data-theme="dark"] .deposit-btn,
        [data-theme="dark"] .withdraw-btn {
            opacity: 0.9;
        }
        
        [data-theme="dark"] .view-btn:hover, 
        [data-theme="dark"] .deposit-btn:hover {
            opacity: 1;
            color: white !important;
        }
        
        [data-theme="dark"] .withdraw-btn:hover {
            opacity: 1;
            color: #212529 !important;
        }
        
        [data-theme="dark"] .view-btn:hover i, 
        [data-theme="dark"] .deposit-btn:hover i {
            color: white !important;
        }
        
        [data-theme="dark"] .withdraw-btn:hover i {
            color: #212529 !important;
        }
        
        /* Quick Actions Styling */
        .action-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        .action-card {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s ease;
            background-color: var(--card-bg);
            border: 1px solid var(--border-color);
            height: 100%;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
        }

        .action-link {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: var(--text-color);
            padding: 2rem 1.5rem;
            width: 100%;
            height: 100%;
            transition: all 0.3s ease;
        }

        .action-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }

        .action-card:hover .action-icon {
            transform: scale(1.2);
        }

        .action-text {
            font-weight: 600;
            font-size: 1.1rem;
            text-align: center;
            transition: color 0.3s ease;
        }

        /* Action card specific colors */
        .add-item .action-icon {
            color: var(--primary-color);
        }

        .add-deposit .action-icon {
            color: var(--success-color);
        }

        .add-withdrawal .action-icon {
            color: var(--warning-color);
        }

        .check-inventory .action-icon {
            color: var(--secondary-color);
        }

        /* Dark mode specific adjustments */
        [data-theme="dark"] .action-card {
            background-color: rgba(255, 255, 255, 0.05);
            border-color: rgba(255, 255, 255, 0.1);
        }

        [data-theme="dark"] .action-card:hover {
            background-color: rgba(255, 255, 255, 0.1);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
        }
        
        [data-theme="dark"] .action-link {
            color: var(--text-color);
        }

        [data-theme="dark"] .action-card:hover .action-text {
            color: #fff;
        }

        /* Responsive adjustments */
        @media (max-width: 1199px) {
            .action-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .action-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Fix transaction history table hover effects */
        [data-theme="dark"] .card-body .table.table-bordered tr:hover,
        [data-theme="dark"] .card-body .table.table-hover tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        /* Ensure transaction type badges remain properly colored on hover */
        [data-theme="dark"] .table tr:hover .badge.bg-success,
        .table tr:hover .badge.bg-success {
            background-color: var(--success-color) !important;
            color: white !important;
        }

        [data-theme="dark"] .table tr:hover .badge.bg-danger,
        .table tr:hover .badge.bg-danger {
            background-color: #dc3545 !important;
            color: white !important;
        }

        /* Fix text color in transaction rows during hover */
        [data-theme="dark"] .table.table-bordered tr:hover td,
        [data-theme="dark"] .table.table-hover tr:hover td {
            color: var(--text-color) !important;
        }

        /* Fix for Riwayat Transaksi table specifically */
        #transactionsTable tr:hover td {
            color: var(--text-color) !important;
        }

        #transactionsTable tr:hover .badge {
            color: inherit !important;
        }

        /* Transaction Details Modal Styling */
        .transaction-icon-container {
            width: 40px;
            height: 40px;
            background-color: rgba(var(--bs-primary-rgb), 0.1);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .transaction-image {
            transition: all 0.3s ease;
            border: 3px solid #fff;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        
        .transaction-image:hover {
            transform: scale(1.03);
        }
        
        [data-theme="dark"] .transaction-icon-container {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        [data-theme="dark"] .transaction-image {
            border-color: var(--dark-card-bg);
        }
        
        /* Modal Styling */
        .modal-content {
            border-radius: 0.5rem;
            overflow: hidden;
            background-color: #fff;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
        }
        
        .modal-backdrop {
            background-color: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(4px);
        }
        
        .modal-backdrop.show {
            opacity: 1;
        }
        
        .modal-header {
            padding: 1rem 1.5rem;
        }
        
        .modal-body {
            padding: 1.5rem;
        }
        
        .modal-footer {
            padding: 1rem 1.5rem;
        }
        
        [data-theme="dark"] .modal-content {
            background-color: var(--dark-card-bg);
            border: 1px solid rgba(255, 255, 255, 0.125);
        }
        
        [data-theme="dark"] .modal-footer {
            border-top-color: rgba(255, 255, 255, 0.1);
        }
    </style>
    @yield('head')
</head>
<body>
    @auth
    <div class="wrapper" id="wrapper">
        <!-- Sidebar -->
        <nav id="sidebar">
            <div class="sidebar-header">
                <a href="{{ route('dashboard') }}" class="sidebar-brand">
                    <img src="{{ asset('favicon.ico') }}" alt="Logo" width="36" height="36" class="me-2">
                    <span>Brangkas Satba</span>
                </a>
            </div>
            
            <div class="sidebar-nav">
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                            <i class="fas fa-home nav-icon"></i>
                            <span class="nav-text">Dashboard</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('items.*') ? 'active' : '' }}" href="{{ route('items.index') }}">
                            <i class="fas fa-box nav-icon"></i>
                            <span class="nav-text">Brangkas</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('depo.*') ? 'active' : '' }}" href="{{ route('depo.index') }}">
                            <i class="fas fa-arrow-circle-down nav-icon"></i>
                            <span class="nav-text">Depo Barang</span>
                        </a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('withdraw.*') ? 'active' : '' }}" href="{{ route('withdraw.index') }}">
                            <i class="fas fa-arrow-circle-up nav-icon"></i>
                            <span class="nav-text">Withdraw Barang</span>
                        </a>
                    </li>
                    
                    @if(auth()->user()->hasAnyRole(['admin', 'superadmin']))
                    <div class="sidebar-divider"></div>
                    
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                            <i class="fas fa-users nav-icon"></i>
                            <span class="nav-text">User Management</span>
                        </a>
                    </li>
                    
                    <!-- Transaction Management (Admin Only) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.index') || request()->routeIs('transactions.create') || request()->routeIs('transactions.report') ? 'active' : '' }}" href="{{ route('transactions.index') }}">
                            <i class="fas fa-exchange-alt nav-icon"></i>
                            <span class="nav-text">Manajemen Transaksi</span>
                        </a>
                    </li>
                    
                    <!-- Pending Approvals (Admin & Superadmin) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('approvals.*') ? 'active' : '' }}" href="{{ route('approvals.index') }}">
                            <i class="fas fa-clipboard-check nav-icon"></i>
                            <span class="nav-text">Persetujuan Transaksi</span>
                        </a>
                    </li>
                    @endif
                    
                    <!-- Transaction History (All Users) -->
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('transactions.history') ? 'active' : '' }}" href="{{ route('transactions.history') }}">
                            <i class="fas fa-history nav-icon"></i>
                            <span class="nav-text">Riwayat Transaksi</span>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="sidebar-footer">
                <div class="user-info dropdown">
                    <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle text-white" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="user-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <span>{{ auth()->user()->username }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="userDropdown">
                        <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
        
        <!-- Backdrop for mobile -->
        <div class="backdrop" id="backdrop"></div>
        
        <!-- Page Content -->
        <div id="content">
            <nav id="topbar">
                <button class="toggle-sidebar-btn" id="toggle-sidebar-btn">
                    <i class="fas fa-bars"></i>
                </button>
                
                <div class="d-flex align-items-center">
                    <button class="theme-toggle-btn" id="theme-toggle-btn">
                        <i class="fas fa-moon" id="theme-icon"></i>
                    </button>
                </div>
            </nav>
            
            <div class="main-content">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>
            
            <footer class="footer">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="mb-0">&copy; {{ date('Y') }} SateBabi. All rights reserved.</p>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <p class="mb-0">Version 1.0.6</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>
    @else
    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>
    @endauth

    <!-- Livewire Scripts -->
    @livewireScripts
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Bootstrap JS Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap5.min.js"></script>
    <!-- Custom Scripts -->
    <script>
        // ... existing scripts ...
    </script>
    @yield('scripts')
</body>
</html> 