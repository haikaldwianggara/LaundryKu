<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') | LaundryMahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f8f9fa;
            font-family: sans-serif;
        }

        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
    </style>
</head>

<body>

    {{-- NAVBAR INI YANG TADI MUNGKIN TERLEWAT --}}
    <nav class="navbar sticky-top py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center fw-bold text-dark" href="#">
                <div class="bg-primary text-white d-flex align-items-center justify-content-center rounded-3 me-2"
                    style="width: 40px; height: 40px;">
                    <i class="bi bi-water"></i>
                </div>
                <div>
                    <div style="line-height: 1; font-size: 1.1rem;">LaundryMahasiswa</div>
                    <div class="text-primary"
                        style="font-size: 0.7rem; letter-spacing: 1px; text-transform: uppercase;">Kurir</div>
                </div>
            </a>
            <div class="d-flex align-items-center gap-3">
                <span class="text-secondary small fw-medium">{{ session('name', 'Kurir') }}</span>
                <a href="/logout" class="btn btn-outline-danger btn-sm rounded-circle">
                    <i class="bi bi-box-arrow-right"></i>
                </a>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="container py-4">
        <header class="mb-4">
            <h2 class="fw-bold">@yield('title')</h2>
            <p class="text-muted">@yield('subtitle')</p>
        </header>

        @yield('content')
    </main>

</body>

</html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var riwayatCollapse = document.getElementById('riwayatKurir');
            if (riwayatCollapse) {
                riwayatCollapse.addEventListener('shown.bs.collapse', function () {
                    this.scrollIntoView({ behavior: 'smooth', block: 'start' });
                });
            }
        });
    </script>
<style>
    :root {
        --bg-dark: #0f172a;
        --card-bg: rgba(30, 41, 59, 0.85); /* Sedikit transparan agar bg-image terlihat */
        --text-main: #000000;  /* Putih bersih untuk teks utama */
        --text-muted: #94a3b8; /* Abu-abu untuk teks pendukung */
        --accent-blue: #38bdf8; /* Biru cerah untuk aksen */
    }

    body {
        background-color: var(--bg-dark) !important;
        background-image: url("{{ asset('bg2-kurir.png') }}");
        background-size: cover;
        background-attachment: fixed;
        color: var(--text-main) !important;
        font-family: 'Segoe UI', sans-serif;
    }

    /* Styling Kartu */
    .card {
        background-color: var(--card-bg) !important;
        backdrop-filter: blur(8px); /* Efek kaca modern */
        border: 1px solid rgba(255, 255, 255, 0.1) !important;
        border-radius: 20px !important;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.4) !important;
    }

    /* Paksa semua teks agar serasi */
    h1, h2, h3, h4, h5, h6, strong, p, span, div { 
        color: var(--text-main) !important; 
    }
    
    /* Teks pendukung lebih lembut */
    .text-muted, small { 
        color: var(--text-muted) !important; 
    }

    /* Aksen Biru untuk elemen info */
    .text-info, .text-primary { 
        color: var(--accent-blue) !important; 
    }

    /* Tombol Hapus */
    .btn-outline-danger {
        border-color: #ef4444 !important;
        color: #ef4444 !important;
    }
    .btn-outline-danger:hover {
        background-color: #ef4444 !important;
        color: white !important;
    }

    /* Badge */
    .badge.bg-success { background-color: #10b981 !important; color: #ffffff !important; }
</style>