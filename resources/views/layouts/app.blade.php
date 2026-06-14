<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

    
            body {
                margin: 0;
                background: #dedada;
                background-image: url("{{ asset('bg2-kurir.png') }}");
                font-family: 'Poppins', sans-serif;
            }

            /* SIDEBAR */
            .sidebar {
                width: 260px;
                height: 100vh;
                position: fixed;
                background: linear-gradient(180deg, #005bea, #0041b3);
                color: rgb(241, 236, 236);
                padding: 25px;
                display: flex;
                flex-direction: column;
            }

            /* LOGO */
            .logo {
                text-align: center;
                margin-bottom: 30px;
            }

            .logo img {
                width: 100px;
            }

            /* MENU */
            .sidebar a {
                display: flex;
                align-items: center;
                gap: 10px;
                color: rgb(28, 27, 27);
                text-decoration: none;
                padding: 12px 15px;
                border-radius: 12px;
                margin-bottom: 10px;
                transition: 0.3s;
            }

            .sidebar a:hover {
                background: rgba(255, 255, 255, 0.2);
            }

            /* ACTIVE */
            .sidebar a.active {
                background: white;
                color: #005bea;
                font-weight: 600;
            }

            /* MAIN */
            .main {
                margin-left: 260px;
                padding: 30px;
                background: white;
                background-image: url("{{ asset('bg2-kurir.png') }}");
            }

            /* TOPBAR */
            .topbar {
                background: rgb(245, 243, 243);
                border-radius: 20px;
                padding: 20px 30px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            }

            /* CARD */
            .card-modern {
                border: none;
                border-radius: 25px;
                box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            }

            /* STAT */
            .stat-card {
                transition: transform 0.2s;
                background: white;
            }

            .stat-blue {
                background: linear-gradient(45deg, #005bea, #3f8cff);
            }

            .stat-green {
                background: linear-gradient(45deg, #00b09b, #96c93d);
            }

            .stat-orange {
                background: linear-gradient(45deg, #ff9966, #ff5e62);
            }

            .stat-cyan {
                background: linear-gradient(45deg, #00c6ff, #0072ff);
            }

            .stat-card:hover {
                transform: translateY(-5px);
            }

            .stat-icon {
                font-size: 1.5rem;
                opacity: 0.5;
            }
    </style>

</head>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <div class="logo">
            <img src="{{ asset('LaundryMahasiswa.png') }}" width="200" alt="Logo">
            <h5>Laundry Mahasiswa</h5>
        </div>

        <a href="/admin" class="{{ request()->is('admin') ? 'active' : '' }}">
            <i class="bi bi-grid"></i> Dashboard
        </a>

        <a href="/admin/laundry" class="{{ request()->is('admin/laundry*') ? 'active' : '' }}">
            <i class="bi bi-basket"></i> Laundry
        </a>

        {{-- <a href="#" class="{{ request()->is('#*') ? 'active' : '' }}">
<i class="bi bi-people"></i> Pelanggan
</a> --}}

        <a href="/admin/kurir" class="{{ request()->is('admin/kurir*') ? 'active' : '' }}">
            <i class="bi bi-truck"></i> Kurir
        </a>

        <a href="/admin/laporan" class="{{ request()->is('admin/laporan*') ? 'active' : '' }}">
            <i class="bi bi-graph-up"></i> Laporan
        </a>

        <div class="mt-auto">
            <a href="/logout" class="text-danger">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </div>

    </div>

    <!-- MAIN -->
    <div class="main">

        <!-- TOPBAR -->
        <div class="topbar mb-4">
            <div>
                <h4 class="fw-bold mb-0">@yield('title')</h4>
                <small class="text-muted">@yield('subtitle')</small>
            </div>

            <div class="d-flex align-items-center">
                <div class="me-3 text-end">
                    <div class="fw-bold">Admin</div>
                    <small class="text-muted">Online</small>
                </div>
                <img src="/admin.png" width="75" class="rounded-circle">
            </div>
        </div>

        <!-- CONTENT -->
        @yield('content')

    </div>

    @stack('scripts')

</body>

</html>
