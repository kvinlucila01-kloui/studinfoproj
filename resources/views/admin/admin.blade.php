<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Portal')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('scripts')
    @stack('styles')

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        :root {
            --sidebar-width: 260px;
            --sidebar-collapsed: 75px;
            --header-height: 70px;
            --primary-blue: #667eea;
            --primary-blue-dark: #5568d3;
            --bg-main: #f5f7fa;
            --bg-card: #ffffff;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --border-color: #e2e8f0;
            --sidebar-bg: #ffffff;
            --sidebar-hover: #f8fafc;
            --sidebar-active: #eef2ff;
            --sidebar-active-border: #667eea;
            --shadow-sm: 0 1px 3px rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px rgba(0, 0, 0, 0.07);
            --shadow-lg: 0 10px 15px rgba(0, 0, 0, 0.1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: var(--bg-main);
            color: var(--text-primary);
            font-family: 'Inter', 'Segoe UI', -apple-system, BlinkMacSystemFont, Roboto, sans-serif;
            font-size: 15px;
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }

        /* Logo Section */
        .sidebar-logo {
            padding: 1.5rem 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.875rem;
            border-bottom: 1px solid var(--border-color);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            min-height: var(--header-height);
        }

        .sidebar-logo-icon {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            backdrop-filter: blur(10px);
        }

        .sidebar-logo-icon i {
            font-size: 1.5rem;
            color: white;
        }

        .sidebar-logo-text {
            font-size: 1.125rem;
            font-weight: 700;
            white-space: nowrap;
            transition: opacity 0.2s ease, transform 0.2s ease;
            letter-spacing: -0.01em;
        }

        .sidebar.collapsed .sidebar-logo-text {
            opacity: 0;
            transform: translateX(-10px);
            pointer-events: none;
        }

        /* Navigation Menu */
        .sidebar-nav {
            padding: 1.25rem 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }

        .nav-item-custom {
            display: flex;
            align-items: center;
            gap: 0.875rem;
            padding: 0.75rem 1.25rem;
            margin: 0.25rem 0.75rem;
            color: var(--text-secondary);
            text-decoration: none;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9375rem;
            transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .nav-item-custom i {
            font-size: 1.25rem;
            width: 24px;
            text-align: center;
            flex-shrink: 0;
            transition: transform 0.2s ease;
        }

        .nav-item-custom span {
            transition: opacity 0.2s ease, transform 0.2s ease;
            white-space: nowrap;
        }

        .nav-item-custom:hover {
            background: var(--sidebar-hover);
            color: var(--text-primary);
            transform: translateX(3px);
        }

        .nav-item-custom:hover i {
            transform: scale(1.1);
        }

        .nav-item-custom.active {
            background: var(--sidebar-active);
            color: var(--primary-blue);
            font-weight: 600;
        }

        .nav-item-custom.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 15%;
            bottom: 15%;
            width: 3px;
            background: var(--sidebar-active-border);
            border-radius: 0 3px 3px 0;
        }

        .sidebar.collapsed .nav-item-custom {
            justify-content: center;
            padding: 0.75rem;
            margin: 0.25rem 0.5rem;
        }

        .sidebar.collapsed .nav-item-custom span {
            opacity: 0;
            transform: translateX(-10px);
            position: absolute;
            pointer-events: none;
        }

        /* Logout Button */
        .logout-form {
            margin: 0;
        }

        .header-logout-btn {
            background: transparent;
            border: 1px solid var(--border-color);
            padding: 0.5rem 1rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            color: #ef4444;
            font-weight: 500;
            font-size: 0.9375rem;
        }

        .header-logout-btn:hover {
            background: #fef2f2;
            border-color: #ef4444;
            transform: translateY(-1px);
        }

        .header-logout-btn i {
            font-size: 1.125rem;
        }

        /* Profile Box */
        .profile-box {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 0.875rem;
            background: var(--sidebar-hover);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .profile-box:hover {
            background: var(--sidebar-active);
        }

        .profile-box .avatar {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--primary-blue-dark) 100%);
            color: white;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.125rem;
            flex-shrink: 0;
            box-shadow: 0 2px 8px rgba(102, 126, 234, 0.3);
        }

        .profile-box-text {
            transition: opacity 0.2s ease, transform 0.2s ease;
            min-width: 0;
        }

        .profile-box-text .fw-bold {
            font-size: 0.9375rem;
            font-weight: 600;
            color: var(--text-primary);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .profile-box-text .text-muted {
            color: var(--text-secondary);
            font-size: 0.8125rem;
        }

        .sidebar.collapsed .profile-box {
            justify-content: center;
            padding: 1rem 0.5rem;
        }

        .sidebar.collapsed .profile-box-text {
            opacity: 0;
            transform: translateX(-10px);
            position: absolute;
            pointer-events: none;
        }

        /* HEADER */
        .header {
            height: var(--header-height);
            position: fixed;
            left: var(--sidebar-width);
            right: 0;
            top: 0;
            background: var(--bg-card);
            border-bottom: 1px solid var(--border-color);
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 900;
            box-shadow: var(--shadow-sm);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
        }

        .header.expanded {
            left: var(--sidebar-collapsed);
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }

        .collapse-btn {
            background: var(--sidebar-hover);
            border: 1px solid var(--border-color);
            width: 42px;
            height: 42px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.2s ease;
            color: var(--text-secondary);
        }

        .collapse-btn:hover {
            background: var(--sidebar-active);
            color: var(--primary-blue);
            transform: scale(1.05);
        }

        .collapse-btn i {
            font-size: 1.375rem;
            transition: transform 0.2s ease;
        }

        .collapse-btn:hover i {
            transform: scale(1.1);
        }

        .header-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            letter-spacing: -0.02em;
        }

        /* MAIN CONTENT */
        .content {
            margin-left: var(--sidebar-width);
            margin-top: 20px;
            padding: 2rem;
            transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: calc(100vh - var(--header-height));
        }

        .content.expanded {
            margin-left: var(--sidebar-collapsed);
        }

        /* Smooth Animations */
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content > * {
            animation: slideIn 0.4s ease-out;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .header {
                left: 0;
            }

            .content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }

            .collapse-btn {
                width: 38px;
                height: 38px;
            }

            .header-brand {
                font-size: 1.25rem;
            }
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--bg-main);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--border-color);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--text-secondary);
        }

        /* Loading State */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }

        .loading-overlay.active {
            display: flex;
        }
    </style>
</head>

<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>

<!-- SIDEBAR -->
<aside id="sidebar" class="sidebar">

    <div class="sidebar-logo">
        <div class="sidebar-logo-icon">
            <i class="bi bi-shield-fill-check"></i>
        </div>
        <div class="sidebar-logo-text">Admin Portal</div>
    </div>

    <nav class="sidebar-nav">

        <a href="{{ route('admin.home') }}"
           class="nav-item-custom {{ request()->is('admin/home') ? 'active' : '' }}">
            <i class="bi bi-house-door-fill"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.students') }}"
           class="nav-item-custom {{ request()->is('admin/students') ? 'active' : '' }}">
            <i class="bi bi-people-fill"></i>
            <span>Manage Students</span>
        </a>
        
        <a href="{{ route('admin.courses') }}"
           class="nav-item-custom {{ request()->is('admin/courses') ? 'active' : '' }}">
            <i class="bi bi-book-fill"></i>
            <span>Manage Courses</span>
        </a>

        <a href="{{ route('admin.schedule') }}"
           class="nav-item-custom {{ request()->is('admin/schedule') ? 'active' : '' }}">
            <i class="bi bi-calendar-event-fill"></i>
            <span>Schedule</span>
        </a>

    </nav>

    <!-- PROFILE BOX -->
    <div class="profile-box">
        <div class="avatar">
            {{ strtoupper(substr(Auth::user()->student->first_name ?? 'A', 0, 1)) }}
        </div>

        <div class="profile-box-text">
            <div class="fw-bold">
                {{ Auth::user()->student->first_name ?? 'Admin' }}
                {{ Auth::user()->student->last_name ?? '' }}
            </div>
            <div class="text-muted">Administrator</div>
        </div>
    </div>

</aside>

<!-- HEADER -->
<header id="header" class="header">
    <div class="header-left">
        <button class="collapse-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <div class="header-brand">
            @yield('page-title', 'Dashboard')
        </div>
    </div>

    <form action="/logout" method="POST" class="logout-form">
        @csrf
        <button type="submit" class="header-logout-btn">
            <i class="bi bi-box-arrow-right"></i>
            <span>Logout</span>
        </button>
    </form>
</header>

<!-- MAIN CONTENT -->
<div id="content" class="content">
    @yield('content')
</div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        const header = document.getElementById("header");
        const content = document.getElementById("content");

        sidebar.classList.toggle("collapsed");
        header.classList.toggle("expanded");
        content.classList.toggle("expanded");

        localStorage.setItem("adminSidebarCollapsed",
            sidebar.classList.contains("collapsed")
        );
    }

    // Mobile sidebar toggle
    function toggleMobileSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("mobile-open");
    }

    // Restore sidebar state
    document.addEventListener("DOMContentLoaded", () => {
        if (localStorage.getItem("adminSidebarCollapsed") === "true") {
            toggleSidebar();
        }

        // Add smooth scroll behavior
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        // Close mobile sidebar on navigation
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.nav-item-custom').forEach(item => {
                item.addEventListener('click', () => {
                    document.getElementById('sidebar').classList.remove('mobile-open');
                });
            });
        }
    });

    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', () => {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(() => {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('mobile-open');
            }
        }, 250);
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>