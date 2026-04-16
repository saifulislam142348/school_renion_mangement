<!DOCTYPE html>
<html lang="bn">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>এডমিন প্যানেল - {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body { background: #f1f5f9; display: flex; min-height: 100vh; flex-direction: row; }
        .sidebar { width: 260px; background: var(--dark); color: white; padding: 2rem 1rem; position: fixed; height: 100vh; display: flex; flex-direction: column; overflow-y: auto; z-index: 1000;}
        .main-content { margin-left: 260px; flex: 1; padding: 2rem; width: calc(100% - 260px); }
        .sidebar-header { padding: 0 1rem 2rem; font-size: 1.2rem; font-weight: 800; border-bottom: 1px solid #334155; margin-bottom: 2rem; }
        .sidebar-menu { display: flex; flex-direction: column; flex: 1; }
        .sidebar-link { display: flex; align-items: center; padding: 1rem; color: #cbd5e1; text-decoration: none; border-radius: 10px; margin-bottom: 0.5rem; transition: 0.3s; white-space: nowrap; }
        .sidebar-link:hover, .sidebar-link.active { background: var(--primary); color: white; }
        .sidebar-link i { width: 25px; margin-right: 10px; }
        .logout-container { margin-top: 2rem; margin-bottom: 1rem; }
        .stat-card { background: white; padding: 1.5rem; border-radius: 20px; box-shadow: var(--shadow); display: flex; align-items: center; }
        .stat-icon { width: 60px; height: 60px; border-radius: 15px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; margin-right: 1.5rem; flex-shrink: 0; }
        
        .table-responsive { width: 100%; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        table { width: 100%; border-collapse: collapse; overflow: hidden; }
        th, td { padding: 1.2rem; text-align: left; border-bottom: 1px solid #f1f5f9; white-space: nowrap; }
        th { background: #f8fafc; color: var(--gray); font-weight: 600; }
        .badge { padding: 0.4rem 0.8rem; border-radius: 20px; font-size: 0.8rem; font-weight: 600; display: inline-block; }
        .badge-success { background: rgba(16, 185, 129, 0.1); color: var(--success); }
        
        .top-bar { display: flex; justify-content: space-between; align-items: center; margin-bottom: 2rem; flex-wrap: wrap; gap: 1rem; }
        .top-actions { display: flex; align-items: center; gap: 1rem; flex-wrap: wrap; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: static; padding: 1rem; justify-content: flex-start; }
            .sidebar-header { padding: 0.5rem 1rem; margin-bottom: 1rem; text-align: center; border-bottom: none; }
            .sidebar-menu { flex-direction: row; overflow-x: auto; padding-bottom: 0.5rem; gap: 0.5rem; -webkit-overflow-scrolling: touch; }
            .sidebar-menu::-webkit-scrollbar { height: 6px; }
            .sidebar-menu::-webkit-scrollbar-track { background: rgba(255,255,255,0.1); border-radius: 10px; }
            .sidebar-menu::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.3); border-radius: 10px; }
            .sidebar-link { margin-bottom: 0; padding: 0.8rem 1.2rem; flex: 0 0 auto; }
            .logout-container { margin-top: 0; margin-left: 0.5rem; }
            .main-content { margin-left: 0; padding: 1rem; width: 100%; }
            .stat-card { padding: 1.2rem; }
            .card { padding: 1rem !important; }
            .top-bar { flex-direction: column; align-items: flex-start; }
            .top-actions { justify-content: flex-start; width: 100%; }
            th, td { padding: 0.8rem; }
        }
    </style>
    @yield('styles')
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            এডমিন ড্যাশবোর্ড
        </div>
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="fas fa-chart-line"></i> ড্যাশবোর্ড
            </a>
            <a href="{{ route('admin.donations.index') }}" class="sidebar-link {{ request()->routeIs('admin.donations.*') ? 'active' : '' }}">
                <i class="fas fa-hand-holding-heart"></i> ডোনার লিস্ট
            </a>
            <a href="{{ route('admin.expenses.index') }}" class="sidebar-link {{ request()->routeIs('admin.expenses.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice-dollar"></i> খরচ সমূহ
            </a>
            <a href="{{ route('admin.categories.index') }}" class="sidebar-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">
                <i class="fas fa-tags"></i> খরচের ক্যাটাগরি
            </a>
            <a href="{{ route('admin.sponsors.index') }}" class="sidebar-link {{ request()->routeIs('admin.sponsors.*') ? 'active' : '' }}">
                <i class="fas fa-award"></i> স্পন্সর ম্যানেজমেন্ট
            </a>
            <a href="{{ route('admin.posts.index') }}" class="sidebar-link {{ request()->routeIs('admin.posts.*') ? 'active' : '' }}">
                <i class="fas fa-bullhorn"></i> ঘোষণা সমূহ
            </a>
            <div class="logout-container">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="sidebar-link" style="background: none; border: none; cursor: pointer;">
                        <i class="fas fa-sign-out-alt"></i> লগআউট
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="main-content">
        <div class="top-bar">
            <h2>@yield('title')</h2>
            <div class="top-actions">
                <span style="color: var(--gray);">স্বাগতম, {{ Auth::user()->name }}</span>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-secondary" style="padding: 0.5rem 1rem;">সাইট ভিজিট করুন</a>
            </div>
        </div>

        @if(session('success'))
            <div style="background: var(--success); color: white; padding: 1rem; border-radius: 10px; margin-bottom: 1.5rem;">
                {{ session('success') }}
            </div>
        @endif

        @yield('admin_content')
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Automatically wrap tables in .table-responsive for mobile scrolling
            const tables = document.querySelectorAll('.main-content table');
            tables.forEach(table => {
                if (!table.parentElement.classList.contains('table-responsive')) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'table-responsive';
                    table.parentNode.insertBefore(wrapper, table);
                    wrapper.appendChild(table);
                }
            });
        });
    </script>
</body>
</html>
