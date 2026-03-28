@extends('layouts.app')

@section('navbar')
    <style>
        body {
            color: #e2e8f0;
            background:
                radial-gradient(1200px 600px at 10% 10%, rgba(14, 165, 233, 0.18), transparent 70%),
                radial-gradient(900px 500px at 90% 0%, rgba(245, 158, 11, 0.14), transparent 60%),
                linear-gradient(135deg, #0f172a, #1e293b);
            background-attachment: fixed;
        }

        main {
            min-height: 100vh;
            padding: 22px 0 40px;
        }

        main .container,
        main .container-fluid {
            width: min(1180px, calc(100% - 24px));
        }

        .sbill-navbar {
            position: relative;
            z-index: 1100;
            margin: 14px auto 0;
            width: min(1180px, calc(100% - 24px));
            padding: 14px 20px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 24px;
            background: rgba(17, 24, 39, 0.78);
            box-shadow: 0 20px 40px rgba(2, 6, 23, 0.35);
            backdrop-filter: blur(18px);
            overflow: visible;
        }

        .sbill-navbar .container-fluid {
            width: 100%;
            padding: 0;
        }

        .sbill-navbar .navbar-brand {
            color: #f8fafc;
            font-weight: 700;
            letter-spacing: 0.3px;
        }

        .sbill-navbar .navbar-brand:hover {
            color: #22d3ee;
        }

        .sbill-navbar .navbar-toggler {
            border: 1px solid rgba(148, 163, 184, 0.2);
            background: rgba(15, 23, 42, 0.72);
        }

        .sbill-navbar .navbar-toggler:focus {
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.2);
        }

        .sbill-navbar .navbar-toggler-icon {
            filter: invert(1);
        }

        .sbill-navbar .nav-link,
        .sbill-navbar .dropdown-item {
            color: #cbd5e1;
            font-weight: 600;
        }

        .sbill-navbar .nav-link:hover,
        .sbill-navbar .nav-link:focus,
        .sbill-navbar .dropdown-item:hover,
        .sbill-navbar .dropdown-item:focus {
            color: #22d3ee;
            background: transparent;
        }

        .sbill-navbar .dropdown-menu {
            position: absolute;
            z-index: 1200;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 18px;
            background: rgba(15, 23, 42, 0.96);
            box-shadow: 0 16px 34px rgba(2, 6, 23, 0.38);
            min-width: 220px;
        }

        .sbill-navbar .dropdown,
        .sbill-navbar .navbar-collapse,
        .sbill-navbar .navbar-nav {
            position: relative;
            overflow: visible;
        }

        .sbill-navbar .dropdown-item {
            border-radius: 12px;
            padding: 10px 12px;
        }

        .sbill-navbar .nav-item {
            margin-right: 6px;
        }

        .sbill-navbar .nav-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 20px;
            margin-right: 6px;
            color: #22d3ee;
            font-size: 13px;
        }

        .sbill-user-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            border: 1px solid rgba(148, 163, 184, 0.18);
            background: rgba(15, 23, 42, 0.72);
            color: #cbd5e1;
            font-weight: 600;
        }

        .sbill-logout-pill {
            padding: 8px 14px;
            border-radius: 999px;
            border: none;
            background: linear-gradient(135deg, #fb7185, #ef4444);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(239, 68, 68, 0.2);
        }

        .sbill-logout-pill:hover {
            color: #fff;
            filter: brightness(1.03);
        }

        main .container > .card,
        main .container .card,
        main .container-fluid .card {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 22px;
            background: rgba(17, 24, 39, 0.78);
            box-shadow: 0 20px 40px rgba(2, 6, 23, 0.28);
            overflow: hidden;
        }

        .card-header {
            padding: 18px 22px;
            color: #f8fafc;
            background: rgba(15, 23, 42, 0.84);
            border-bottom: 1px solid rgba(148, 163, 184, 0.12);
        }

        .card-body {
            padding: 22px;
            color: #e2e8f0;
        }

        .table {
            margin-bottom: 0;
            color: #e2e8f0;
        }

        .table thead th,
        .table-light th {
            color: #cbd5e1;
            background: rgba(15, 23, 42, 0.9) !important;
            border-color: rgba(148, 163, 184, 0.12) !important;
        }

        .table td,
        .table th {
            vertical-align: middle;
            border-color: rgba(148, 163, 184, 0.1) !important;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background: rgba(255, 255, 255, 0.02);
        }

        .table-bordered {
            border-color: rgba(148, 163, 184, 0.1);
        }

        .table tbody tr:hover {
            background: rgba(34, 211, 238, 0.05);
        }

        .form-control,
        .form-select,
        select.form-control,
        textarea.form-control {
            min-height: 44px;
            border: 1px solid rgba(148, 163, 184, 0.22);
            border-radius: 14px;
            background: rgba(15, 23, 42, 0.8);
            color: #e2e8f0;
        }

        .form-control:focus,
        .form-select:focus,
        select.form-control:focus,
        textarea.form-control:focus {
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.9);
            border-color: #22d3ee;
            box-shadow: 0 0 0 3px rgba(34, 211, 238, 0.16);
        }

        .form-control::placeholder,
        textarea.form-control::placeholder {
            color: #94a3b8;
        }

        label,
        .form-label {
            margin-bottom: 8px;
            color: #cbd5e1;
            font-weight: 600;
        }

        .alert {
            border: 1px solid rgba(148, 163, 184, 0.16);
            border-radius: 16px;
        }

        .alert-success {
            color: #bbf7d0;
            background: rgba(34, 197, 94, 0.12);
            border-color: rgba(34, 197, 94, 0.24);
        }

        .alert-danger {
            color: #fecaca;
            background: rgba(239, 68, 68, 0.12);
            border-color: rgba(239, 68, 68, 0.24);
        }

        .btn {
            border-radius: 14px;
            font-weight: 700;
            border: none;
        }

        .btn-primary {
            background: linear-gradient(135deg, #22d3ee, #0ea5e9);
            color: #0b1120;
        }

        .btn-primary:hover,
        .btn-primary:focus {
            color: #0b1120;
            background: linear-gradient(135deg, #30def5, #38bdf8);
        }

        .btn-secondary,
        .btn-light {
            background: rgba(15, 23, 42, 0.82);
            color: #e2e8f0;
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .btn-secondary:hover,
        .btn-secondary:focus,
        .btn-light:hover,
        .btn-light:focus {
            color: #f8fafc;
            background: rgba(30, 41, 59, 0.96);
        }

        .btn-info {
            background: linear-gradient(135deg, #38bdf8, #0ea5e9);
            color: #082f49;
        }

        .btn-info:hover,
        .btn-info:focus {
            color: #082f49;
        }

        .btn-danger {
            background: linear-gradient(135deg, #fb7185, #ef4444);
            color: #fff;
        }

        .btn-danger:hover,
        .btn-danger:focus {
            color: #fff;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 999px;
            font-weight: 700;
        }

        h1, h2, h3, h4, h5, h6 {
            color: #f8fafc;
        }

        .text-muted,
        small,
        .small {
            color: #94a3b8 !important;
        }

        .pagination {
            gap: 8px;
        }

        .page-link {
            border: 1px solid rgba(148, 163, 184, 0.18);
            border-radius: 12px !important;
            background: rgba(15, 23, 42, 0.78);
            color: #e2e8f0;
        }

        .page-link:hover {
            color: #22d3ee;
            background: rgba(15, 23, 42, 0.92);
        }

        .page-item.active .page-link {
            color: #0b1120;
            background: linear-gradient(135deg, #22d3ee, #0ea5e9);
            border-color: transparent;
        }

        @media (max-width: 991px) {
            .sbill-navbar {
                padding: 14px 16px;
            }

            .sbill-navbar .navbar-collapse {
                padding-top: 14px;
            }

            .sbill-navbar .nav-item {
                margin-right: 0;
            }

            .sbill-navbar .d-flex.align-items-center.gap-2 {
                margin-top: 12px;
                flex-direction: column;
                align-items: stretch !important;
            }
        }
    </style>

    <nav class="navbar navbar-expand-lg sbill-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ route('dashboard') }}">My Inventory</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="masterDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">M</span> Master
                        </a>
                        <div class="dropdown-menu" aria-labelledby="masterDropdown">
                            <a class="dropdown-item" href="{{ route('vehicles.index') }}">Vehicles</a>
                            <a class="dropdown-item" href="{{ route('suppliers.index') }}">Suppliers</a>
                            <a class="dropdown-item" href="{{ route('categories.index') }}">Categories</a>
                            <a class="dropdown-item" href="{{ route('sub_categories.index') }}">Sub-Categories</a>
                            <a class="dropdown-item" href="{{ route('units.index') }}">Units</a>
                            <a class="dropdown-item" href="{{ route('vehicle_service_jobs.index') }}">Vehicle service jobs</a>
                            <a class="dropdown-item" href="{{ route('technicians.index') }}">Technician Entry</a>
                            @if (Route::has('products.index'))
                                <a class="dropdown-item" href="{{ route('products.index') }}">Product</a>
                            @else
                                <a class="dropdown-item" href="#">Product</a>
                            @endif
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="transactionDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">J</span> Job card
                        </a>
                        <div class="dropdown-menu" aria-labelledby="transactionDropdown">
                            <a class="dropdown-item" href="{{ route('vehicle_jobcards.index') }}">Job card Entry</a>
                            <a class="dropdown-item" href="{{ route('vehicle-inspections.index') }}">Inspection & Estimate</a>
                        </div>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="returnDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">S</span> Service
                        </a>
                        <div class="dropdown-menu" aria-labelledby="returnDropdown">
                            <a class="dropdown-item" href="{{ route('technician-assignments.index') }}">Assign Technician</a>
                        </div>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle" href="#" id="paymentsDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">P</span> Spares
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle" href="#" id="receiptsDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">R</span> Reports
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link dropdown-toggle" href="#" id="userMgmtDropdown" role="button"
                            data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="nav-icon">U</span> User Management
                        </a>
                    </li>
                </ul>

                @php
                    $user = auth()->user();
                    $displayName = $user?->name ?: ($user?->username ?: $user?->email);
                @endphp
                <div class="d-flex align-items-center gap-2">
                    @if ($displayName)
                        <span class="sbill-user-pill"><span class="nav-icon">A</span> {{ $displayName }}</span>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="sbill-logout-pill">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
@endsection
