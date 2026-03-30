<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Christian Aid')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('css/image-placeholders.css') }}" rel="stylesheet">
    <link href="{{ asset('css/mobile-responsive.css') }}" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }

        /* Top navbar */
        .admin-topbar {
            background: #1a1a2e;
            padding: 0.6rem 1rem;
            position: sticky;
            top: 0;
            z-index: 1030;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        .admin-topbar .navbar-brand {
            color: white;
            font-weight: 700;
            font-size: 1.1rem;
            text-decoration: none;
        }
        .admin-topbar .navbar-brand i { color: #dc3545; margin-right: 6px; }
        .admin-topbar .welcome-text { color: rgba(255,255,255,0.7); font-size: 0.85rem; }

        /* Sidebar */
        .admin-sidebar {
            background: #1a1a2e;
            min-height: calc(100vh - 56px);
            padding: 1rem 0;
            position: sticky;
            top: 56px;
            height: calc(100vh - 56px);
            overflow-y: auto;
        }
        .admin-sidebar .nav-link {
            color: rgba(255,255,255,0.7);
            padding: 0.65rem 1.25rem;
            font-size: 0.9rem;
            border-radius: 0;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            color: white;
            background: rgba(220,53,69,0.2);
            border-left: 3px solid #dc3545;
            padding-left: calc(1.25rem - 3px);
        }
        .admin-sidebar .nav-link i { width: 18px; text-align: center; }

        /* Main content */
        .admin-main { padding: 1.5rem; min-height: calc(100vh - 56px); }

        /* Mobile sidebar overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 1025;
        }
        .sidebar-overlay.show { display: block; }

        /* Mobile sidebar drawer */
        @media (max-width: 767px) {
            .admin-sidebar {
                position: fixed;
                top: 0; left: -260px;
                width: 260px;
                height: 100vh;
                z-index: 1026;
                transition: left 0.3s ease;
                min-height: 100vh;
            }
            .admin-sidebar.open { left: 0; }
            .admin-main { padding: 1rem 0.75rem; }
            .admin-topbar .navbar-brand { font-size: 0.95rem; }
        }

        @media (min-width: 768px) {
            .sidebar-toggle { display: none !important; }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Top Navbar -->
    <nav class="admin-topbar d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-sm btn-outline-light sidebar-toggle" id="sidebarToggle">
                <i class="fas fa-bars"></i>
            </button>
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-hands-helping"></i> Christian Aid Admin
            </a>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="welcome-text d-none d-sm-inline">{{ Auth::guard('admin')->user()->username }}</span>
            <a href="{{ route('admin.logout') }}" class="btn btn-outline-danger btn-sm">
                <i class="fas fa-sign-out-alt"></i> <span class="d-none d-sm-inline">Logout</span>
            </a>
        </div>
    </nav>

    <!-- Sidebar Overlay (mobile) -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="d-flex">
        <!-- Sidebar -->
        <nav class="admin-sidebar" id="adminSidebar">
            <ul class="nav flex-column pt-2">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.donors*') ? 'active' : '' }}" href="{{ route('admin.donors') }}">
                        <i class="fas fa-users"></i> Donors
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.projects*') ? 'active' : '' }}" href="{{ route('admin.projects.index') }}">
                        <i class="fas fa-project-diagram"></i> Projects
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.posts*') ? 'active' : '' }}" href="{{ route('admin.posts.index') }}">
                        <i class="fas fa-newspaper"></i> Posts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.contacts*') ? 'active' : '' }}" href="{{ route('admin.contacts') }}">
                        <i class="fas fa-envelope"></i> Contacts
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.newsletters*') ? 'active' : '' }}" href="{{ route('admin.newsletters') }}">
                        <i class="fas fa-mail-bulk"></i> Newsletters
                    </a>
                </li>
                <li class="nav-item mt-3 px-3">
                    <a href="{{ route('home') }}" class="btn btn-outline-danger btn-sm w-100" target="_blank">
                        <i class="fas fa-external-link-alt"></i> View Site
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Main Content -->
        <main class="admin-main flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebarToggle = document.getElementById('sidebarToggle');
        const adminSidebar = document.getElementById('adminSidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        sidebarToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('open');
            sidebarOverlay.classList.toggle('show');
        });

        sidebarOverlay.addEventListener('click', function() {
            adminSidebar.classList.remove('open');
            sidebarOverlay.classList.remove('show');
        });

        // Close sidebar on nav link click (mobile)
        adminSidebar.querySelectorAll('.nav-link').forEach(function(link) {
            link.addEventListener('click', function() {
                if (window.innerWidth < 768) {
                    adminSidebar.classList.remove('open');
                    sidebarOverlay.classList.remove('show');
                }
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
