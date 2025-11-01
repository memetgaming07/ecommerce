<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #1e1e2d;
            color: #f1f1f1;
            font-family: 'Segoe UI', sans-serif;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }

        /* === Sidebar === */
        .sidebar {
            width: 240px;
            background-color: #2a2a40;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
            transition: all 0.3s ease;
        }

        .sidebar h4 {
            text-align: center;
            color: #fff;
            font-weight: 600;
            margin-bottom: 30px;
        }

        .sidebar a {
            color: #cfcfea;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
            transition: 0.2s;
            border-left: 4px solid transparent;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: #3b3b55;
            border-left: 4px solid #007bff;
            color: #fff;
        }

        /* === Collapsed sidebar === */
        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar.collapsed h4 {
            font-size: 0;
            margin: 0;
        }

        .sidebar.collapsed a {
            text-align: center;
            padding: 12px 0;
        }

        .sidebar.collapsed a i {
            font-size: 1.2rem;
        }

        .sidebar.collapsed a span {
            display: none;
        }

        /* === Content Area === */
        .content {
            flex: 1;
            background-color: #1e1e2d;
            padding: 0;
            overflow-y: auto;
            transition: margin-left 0.3s;
        }

        /* === Navbar === */
        .navbar {
            background-color: #2a2a40;
            color: #fff;
            border-bottom: 1px solid #444;
            padding: 10px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .navbar .toggle-btn {
            background: none;
            border: none;
            color: #fff;
            font-size: 1.5rem;
            margin-right: 10px;
        }

        .navbar .user {
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 500;
        }

        .navbar .user i {
            font-size: 1.3rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: fixed;
                height: 100vh;
                z-index: 1000;
                left: -240px;
            }

            .sidebar.show {
                left: 0;
            }

            .content {
                padding: 0;
            }
        }
    </style>
</head>

<body>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h4><i class="bi bi-shop me-2"></i><span>Admin Panel</span></h4>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2 me-2"></i><span>Dashboard</span>
        </a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->is('admin/products*') ? 'active' : '' }}">
            <i class="bi bi-box-seam me-2"></i><span>Products</span>
        </a>
        <a href="{{ route('admin.products.index') }}">
            <i class="bi bi-receipt-cutoff me-2"></i><span>Orders</span>
        </a>
        <a href="{{ route('admin.products.index') }}">
            <i class="bi bi-people me-2"></i><span>Users</span>
        </a>
        <a href="#">
            <i class="bi bi-gear me-2"></i><span>Settings</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="navbar">
            <div class="d-flex align-items-center">
                <button class="toggle-btn" id="toggleSidebar"><i class="bi bi-list"></i></button>
                <div><i class="bi bi-grid me-2"></i>@yield('title')</div>
            </div>
            <div class="user">
                <i class="bi bi-person-circle"></i> Admin
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-light ms-2">
                        <i class="bi bi-box-arrow-right"></i> Logout
                    </button>
                </form>
            </div>
        </div>



        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const toggleBtn = document.getElementById('toggleSidebar');
        const sidebar = document.getElementById('sidebar');

        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('show'); // versi HP
            } else {
                sidebar.classList.toggle('collapsed'); // versi desktop
            }
        });
    </script>

</body>

</html>
