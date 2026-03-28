@extends('headerfooter')

@section('content')
@php
    $user = auth()->user();
    $displayName = $user?->name ?: ($user?->username ?: $user?->email);
    $role = strtolower((string) session('managed_user_role_name', $user?->role));
    $isAdmin = $role === 'admin';
    $quickLinks = [
        ['title' => 'Vehicles', 'description' => 'Track vehicle entries and service-ready records.', 'route' => 'vehicles.index', 'accent' => 'cyan'],
        ['title' => 'Suppliers', 'description' => 'Manage vendor records and supplier contact data.', 'route' => 'suppliers.index', 'accent' => 'amber'],
        ['title' => 'Job Cards', 'description' => 'Open job cards and follow workshop progress.', 'route' => 'vehicle_jobcards.index', 'accent' => 'rose'],
        ['title' => 'Inspection & Estimate', 'description' => 'Review inspections, estimates, and approvals.', 'route' => 'vehicle-inspections.index', 'accent' => 'emerald'],
    ];

    if ($isAdmin) {
        $quickLinks[] = ['title' => 'User Management', 'description' => 'Control users, roles, and account access.', 'route' => 'admin.users', 'accent' => 'violet'];
    }
@endphp

<style>
    .dashboard-shell {
        min-height: calc(100vh - 72px);
        padding: 32px 16px 48px;
        color: #e2e8f0;
        background:
            radial-gradient(1200px 600px at 10% 10%, rgba(14, 165, 233, 0.18), transparent 70%),
            radial-gradient(900px 500px at 90% 0%, rgba(245, 158, 11, 0.16), transparent 60%),
            linear-gradient(135deg, #0f172a, #1e293b);
    }

    .dashboard-wrap {
        width: min(1180px, 100%);
        margin: 0 auto;
    }

    .dashboard-hero {
        display: grid;
        grid-template-columns: 1.3fr 0.9fr;
        gap: 24px;
        margin-bottom: 24px;
    }

    .dashboard-panel {
        background: rgba(17, 24, 39, 0.78);
        border: 1px solid rgba(148, 163, 184, 0.16);
        border-radius: 24px;
        box-shadow: 0 20px 40px rgba(2, 6, 23, 0.35);
        backdrop-filter: blur(18px);
    }

    .dashboard-intro {
        padding: 32px;
    }

    .dashboard-kicker {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 8px 14px;
        border-radius: 999px;
        background: rgba(15, 23, 42, 0.75);
        border: 1px solid rgba(148, 163, 184, 0.2);
        color: #94a3b8;
        font-size: 13px;
        font-weight: 600;
    }

    .dashboard-kicker span {
        color: #22d3ee;
    }

    .dashboard-title {
        margin: 22px 0 12px;
        font-size: clamp(30px, 4vw, 44px);
        line-height: 1.05;
        color: #f8fafc;
    }

    .dashboard-subtitle {
        max-width: 58ch;
        margin: 0;
        color: #94a3b8;
        font-size: 15px;
    }

    .dashboard-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
        margin-top: 26px;
    }

    .dashboard-action {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 180px;
        padding: 12px 18px;
        border-radius: 14px;
        text-decoration: none;
        font-weight: 700;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-action-primary {
        background: linear-gradient(135deg, #22d3ee, #0ea5e9);
        color: #0b1120;
    }

    .dashboard-action-secondary {
        border: 1px solid rgba(148, 163, 184, 0.2);
        background: rgba(15, 23, 42, 0.7);
        color: #e2e8f0;
    }

    .dashboard-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(15, 23, 42, 0.3);
        color: inherit;
        text-decoration: none;
    }

    .dashboard-aside {
        padding: 26px;
        display: grid;
        gap: 16px;
        align-content: start;
    }

    .dashboard-stat {
        padding: 18px;
        border-radius: 18px;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(148, 163, 184, 0.16);
    }

    .dashboard-stat-label {
        display: block;
        margin-bottom: 8px;
        color: #94a3b8;
        font-size: 13px;
    }

    .dashboard-stat-value {
        display: block;
        color: #f8fafc;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.1;
    }

    .dashboard-stat-note {
        display: block;
        margin-top: 6px;
        color: #94a3b8;
        font-size: 13px;
    }

    .dashboard-status {
        margin-top: 14px;
        padding: 12px 14px;
        border-radius: 14px;
        background: rgba(34, 197, 94, 0.12);
        border: 1px solid rgba(34, 197, 94, 0.2);
        color: #bbf7d0;
        font-size: 13px;
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 20px;
    }

    .dashboard-card {
        padding: 24px;
    }

    .dashboard-card h3 {
        margin: 0 0 8px;
        color: #f8fafc;
        font-size: 20px;
    }

    .dashboard-card p {
        margin: 0;
        color: #94a3b8;
        font-size: 14px;
    }

    .dashboard-link-grid {
        display: grid;
        gap: 14px;
        margin-top: 20px;
    }

    .dashboard-link {
        display: block;
        padding: 18px;
        border-radius: 18px;
        text-decoration: none;
        background: rgba(15, 23, 42, 0.78);
        border: 1px solid rgba(148, 163, 184, 0.16);
        transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .dashboard-link:hover {
        transform: translateY(-2px);
        text-decoration: none;
        border-color: rgba(34, 211, 238, 0.28);
        box-shadow: 0 12px 28px rgba(15, 23, 42, 0.28);
    }

    .dashboard-link strong,
    .dashboard-link span {
        display: block;
    }

    .dashboard-link strong {
        margin-bottom: 8px;
        color: #f8fafc;
        font-size: 16px;
    }

    .dashboard-link span {
        color: #94a3b8;
        font-size: 13px;
    }

    .dashboard-link-cyan { border-left: 4px solid #22d3ee; }
    .dashboard-link-amber { border-left: 4px solid #f59e0b; }
    .dashboard-link-rose { border-left: 4px solid #fb7185; }
    .dashboard-link-emerald { border-left: 4px solid #34d399; }
    .dashboard-link-violet { border-left: 4px solid #a78bfa; }

    .dashboard-list {
        display: grid;
        gap: 14px;
        margin-top: 18px;
    }

    .dashboard-list-item {
        padding: 16px 18px;
        border-radius: 16px;
        background: rgba(15, 23, 42, 0.7);
        border: 1px solid rgba(148, 163, 184, 0.14);
    }

    .dashboard-list-item strong,
    .dashboard-list-item span {
        display: block;
    }

    .dashboard-list-item strong {
        margin-bottom: 6px;
        color: #f8fafc;
        font-size: 15px;
    }

    .dashboard-list-item span {
        color: #94a3b8;
        font-size: 13px;
    }

    @media (max-width: 991px) {
        .dashboard-hero,
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 576px) {
        .dashboard-intro,
        .dashboard-aside,
        .dashboard-card {
            padding: 20px;
        }

        .dashboard-actions {
            flex-direction: column;
        }

        .dashboard-action {
            width: 100%;
        }
    }
</style>

<div class="dashboard-shell">
    <div class="dashboard-wrap">
        <section class="dashboard-hero">
            <div class="dashboard-panel dashboard-intro">
                <div class="dashboard-kicker">Signed in as <span>{{ ucfirst($role ?: 'user') }}</span></div>
                <h1 class="dashboard-title">Welcome back{{ $displayName ? ', ' . $displayName : '' }}.</h1>
                <p class="dashboard-subtitle">
                    Your workspace now follows the same visual style as the auth screens, with a cleaner command area for billing, service tracking, and admin work.
                </p>

                <div class="dashboard-actions">
                    <a class="dashboard-action dashboard-action-primary" href="{{ route('vehicle_jobcards.index') }}">Open Job Cards</a>
                    <a class="dashboard-action dashboard-action-secondary" href="{{ $isAdmin ? route('admin.users') : route('vehicles.index') }}">
                        {{ $isAdmin ? 'Manage Users' : 'View Vehicles' }}
                    </a>
                </div>

                @if (session('success'))
                    <div class="dashboard-status">{{ session('success') }}</div>
                @endif
            </div>

            <aside class="dashboard-panel dashboard-aside">
                <div class="dashboard-stat">
                    <span class="dashboard-stat-label">Workspace role</span>
                    <span class="dashboard-stat-value">{{ ucfirst($role ?: 'User') }}</span>
                    <span class="dashboard-stat-note">{{ $isAdmin ? 'Full system controls are available.' : 'Standard workspace access is active.' }}</span>
                </div>
                <div class="dashboard-stat">
                    <span class="dashboard-stat-label">Primary focus</span>
                    <span class="dashboard-stat-value">{{ $isAdmin ? 'System Control' : 'Daily Operations' }}</span>
                    <span class="dashboard-stat-note">{{ $isAdmin ? 'Users, approvals, and setup modules.' : 'Vehicles, job cards, and service workflow.' }}</span>
                </div>
                <div class="dashboard-stat">
                    <span class="dashboard-stat-label">Session status</span>
                    <span class="dashboard-stat-value">Active</span>
                    <span class="dashboard-stat-note">Use the navigation above to move through modules quickly.</span>
                </div>
            </aside>
        </section>

        <section class="dashboard-grid">
            <div class="dashboard-panel dashboard-card">
                <h3>Quick access</h3>
                <p>Jump straight into the most-used modules from one place.</p>

                <div class="dashboard-link-grid">
                    @foreach ($quickLinks as $link)
                        <a class="dashboard-link dashboard-link-{{ $link['accent'] }}" href="{{ route($link['route']) }}">
                            <strong>{{ $link['title'] }}</strong>
                            <span>{{ $link['description'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>

            <div class="dashboard-panel dashboard-card">
                <h3>{{ $isAdmin ? 'Admin highlights' : 'Workspace highlights' }}</h3>
                <p>{{ $isAdmin ? 'A few recommended admin areas to review first.' : 'A simple starting path for normal daily work.' }}</p>

                <div class="dashboard-list">
                    <div class="dashboard-list-item">
                        <strong>{{ $isAdmin ? 'Review access and roles' : 'Start with job card flow' }}</strong>
                        <span>{{ $isAdmin ? 'Open User Management to create, update, or monitor staff accounts.' : 'Create or update job cards before moving into inspections and technician assignment.' }}</span>
                    </div>
                    <div class="dashboard-list-item">
                        <strong>{{ $isAdmin ? 'Keep master data clean' : 'Keep master data ready' }}</strong>
                        <span>{{ $isAdmin ? 'Verify vehicles, suppliers, categories, and units are ready for the team.' : 'Use Vehicles and Suppliers to keep intake and workshop data organized.' }}</span>
                    </div>
                    <div class="dashboard-list-item">
                        <strong>{{ $isAdmin ? 'Monitor workshop movement' : 'Move into inspections' }}</strong>
                        <span>{{ $isAdmin ? 'Track job cards, inspections, and technician assignments from the main navigation.' : 'After job cards, continue into Inspection & Estimate and technician allocation.' }}</span>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>
@endsection
