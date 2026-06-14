<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'LaundryMahasiswa')</title>
    <link rel="icon" href="{{ asset('LaundryMahasiswa.png') }}" type="image/png">

    <!-- Google Fonts & Bootstrap -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f4f7fe;
            color: #333;
        }

        /* SIDEBAR STYLES */
        .sidebar {
            width: 260px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #005bea, #3f8cff);
            color: white;
            padding: 25px;
            z-index: 1000;
            transition: all 0.3s ease;
        }

        .sidebar .brand-title {
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding-left: 20px;
        }

        .sidebar a.active {
            background: white;
            color: #005bea;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* MAIN CONTENT STYLES */
        .main {
            margin-left: 260px;
            padding: 30px;
            min-height: 100vh;
            transition: all 0.3s ease;
        }

        /* TOPBAR STYLES */
        .topbar {
            background: white;
            padding: 15px 25px;
            border-radius: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        }

        /* CARD MODERN */
        .card-modern {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.04);
            border: none;
            margin-bottom: 25px;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 991.98px) {
            .sidebar {
                left: -260px;
            }

            .sidebar.active {
                left: 0;
            }

            .main {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
    @yield('styles')
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar" id="sidebar">
        <div class="brand-title mb-4 text-center text-md-start">
            <img src="{{ asset('LaundryMahasiswa.png') }}" alt="Logo" style="width: 200px; height: auto;"
                class="me-2">
        </div>
        <hr class="text-white-50 mb-4">

        <a href="/pelanggan" class="{{ request()->is('pelanggan*') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2-fill"></i> Dashboard
        </a>
        {{-- <a href="/pelanggan" class="{{ request()->is('tracking*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt-fill"></i> Tracking Live
        </a>
        <a href="/pelanggan" class="{{ request()->is('laporan*') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-bar-graph-fill"></i> Riwayat Transaksi
        </a> --}}

        <div class="position-absolute bottom-0 start-0 w-100 padding p-4">
            <a href="/logout" class="text-white bg-danger bg-opacity-20 hover:bg-opacity-30 justify-content-center m-0">
                <i class="bi bi-box-arrow-left"></i> Keluar
            </a>
        </div>
    </div>

    <!-- MAIN -->
    <div class="main">
        <!-- TOPBAR -->
        <div class="topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn d-lg-none p-0 border-0 fs-3" id="menu-toggle">
                    <i class="bi bi-list"></i>
                </button>
                <div class="row mb-4">
                    <div class="col-12">
                        <div class="mb-3">
                            <span class="text-muted" style="font-size: 1.50rem; font-family: 'Poppins', sans-serif;">
                                Halo, <b class="text-dark">{{ session('name') }} 👋</b>
                                <p class="fw-bold text-dark mb-0" style="font-size: 1.25rem;">
                                        Selamat Datang di LaundryMahasiswa
                                    </p>

                                    <p class="text-muted mb-0" style="font-size: 0.95rem;">
                                        Solusi laundry praktis untuk kebutuhan sehari-hari mahasiswa.
                                    </p>
                                <div class="card-modern">
                    
                                </div>
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-1 rounded-pill fw-semibold"
                style="font-size: 1rem; font-family: 'Poppins', sans-serif;">
                <i class="bi bi-person-badge me-1"></i> Pelanggan
            </span>
        </div>


        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const menuToggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
            });
        }
    </script>
    @yield('scripts')
</body>

</html>
