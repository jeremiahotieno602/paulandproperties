<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') - Real Estate Manager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary: #2c5f7c;
            --secondary: #e8813c;
            --light-bg: #f8f9fa;
            --sidebar-width: 260px;
        }
        body {
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--light-bg);
        }
        .sidebar {
            height: 100vh;
            width: var(--sidebar-width);
            position: fixed;
            top: 0;
            left: 0;
            background: var(--primary);
            color: white;
            padding-top: 2rem;
        }
        .sidebar .nav-link {
            color: rgba(255,255,255,0.9);
        }
        .sidebar .nav-link.active,
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }
        .sidebar .brand {
            font-size: 1.4rem;
            font-weight: 700;
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
        }
        .sidebar .brand i {
            margin-right: 0.5rem;
            color: var(--secondary);
        }
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 2rem 2.5rem;
        }
        .topbar {
            height: 60px;
            background: white;
            border-bottom: 1px solid #e0e0e0;
            padding: 0 2.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1000;
            margin-left: var(--sidebar-width);
        }
        .topbar .user-info {
            display: flex;
            align-items: center;
        }
        .topbar .user-info i {
            font-size: 1.2rem;
            margin-right: 0.5rem;
            color: var(--primary);
        }
        .card-stats {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            padding: 1.5rem;
        }
        .card-stats .icon {
            font-size: 2rem;
            color: var(--secondary);
        }
        .card-stats h3 {
            margin: 0;
            font-size: 1.5rem;
            color: var(--primary);
            font-weight: 700;
        }
        .card-stats p {
            margin: 0;
            color: #666;
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="bi bi-building"></i> REM</div>
        <nav class="nav flex-column">
            <a class="nav-link @if(request()->routeIs('properties.*')) active @endif" href="{{ route('properties.index') }}"><i class="bi bi-houses"></i> Properties</a>
            <a class="nav-link @if(request()->routeIs('units.*')) active @endif" href="{{ route('units.index') }}"><i class="bi bi-grid-1x2"></i> Units</a>
            <a class="nav-link @if(request()->routeIs('tenants.*')) active @endif" href="{{ route('tenants.index') }}"><i class="bi bi-people"></i> Tenants</a>
            <a class="nav-link @if(request()->routeIs('payments.*')) active @endif" href="{{ route('payments.index') }}"><i class="bi bi-cash-stack"></i> Payments</a>
            <!-- future links could go here -->
        </nav>
    </div>
    <div class="topbar">
        <div class="d-flex align-items-center">
            <button class="btn btn-light d-lg-none me-2" id="toggleSidebar"><i class="bi bi-list"></i></button>
            <h5 class="mb-0">@yield('page-heading')</h5>
        </div>
        <div class="user-info">
            <i class="bi bi-person-circle"></i> <span>Admin</span>
        </div>
    </div>
    <div class="main-content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('toggleSidebar')?.addEventListener('click', function(){
            const sb = document.querySelector('.sidebar');
            sb.style.width = sb.style.width === '0px' ? 'var(--sidebar-width)' : '0px';
        });
    </script>
    @stack('scripts')
</body>
</html>
