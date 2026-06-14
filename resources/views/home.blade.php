<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LaundryMahasiswa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icon -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS ANIMATION -->
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f4f7fe;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .navbar-brand {
            font-weight: bold;
            color: #005bea !important;
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(rgba(0, 91, 234, 0.85), rgba(63, 140, 255, 0.85)),
                url('https://images.unsplash.com/photo-1521656693074-0ef32e80a5d5?q=80&w=2070&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            color: white;
            padding-top: 80px;
            /* Mencegah konten tertutup navbar fixed */
        }

        .hero h1 {
            font-size: 60px;
            font-weight: bold;
        }

        .hero p {
            font-size: 20px;
            opacity: 0.9;
        }

        .btn-main {
            background: white;
            color: #005bea;
            border-radius: 50px;
            padding: 12px 30px;
            font-weight: bold;
            border: none;
            transition: 0.3s;
        }

        .btn-main:hover {
            background: #f1f1f1;
            transform: translateY(-2px);
        }

        /* CARD LAYANAN */
        .service-card {
            border: none;
            border-radius: 20px;
            transition: 0.3s;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0, 91, 234, 0.1);
        }

        .service-icon {
            font-size: 50px;
            color: #005bea;
        }

        /* ==================== CARD ARTIKEL (BARU & MODERN) ==================== */
        .article-card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: white;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.02);
            transition: all 0.3s ease-in-out;
            height: 100%;
        }

        /* Efek Hover Card Artikel */
        .article-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 30px rgba(0, 91, 234, 0.08);
        }

        /* Pembungkus gambar untuk efek zoom */
        .article-img-wrapper {
            overflow: hidden;
            position: relative;
            height: 220px;
        }

        .article-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .article-card:hover img {
            transform: scale(1.1);
        }

        /* Kategori Badge di atas gambar */
        .category-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(0, 91, 234, 0.9);
            color: white;
            padding: 5px 15px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 600;
        }

        .article-title {
            font-size: 18px;
            font-weight: 700;
            color: #2c3e50;
            line-height: 1.4;
            transition: 0.3s;
        }

        .article-card:hover .article-title {
            color: #005bea;
        }

        .article-meta {
            font-size: 13px;
            color: #a0aec0;
        }

        /* ====================================================================== */

        /* SECTION GLOBAL */
        section {
            padding: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 50px;
        }

        .section-title h2 {
            font-weight: bold;
            color: #005bea;
        }

        /* CTA */
        .cta {
            background: linear-gradient(45deg, #005bea, #3f8cff);
            border-radius: 30px;
            color: white;
            padding: 60px;
        }

        /* FOOTER */
        footer {
            background: #005bea;
            color: white;
            padding: 40px;
            text-align: center;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-water me-2"></i>LaundryMahasiswa
            </a>
            <div>
                <a href="/login" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    Login
                </a>
                <a href="/register" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    Daftar
                </a>
            </div>
        </div>
    </nav>

    <!-- HERO -->
    <section class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6" data-aos="fade-right">
                    <h1>Laundry Antar Jemput Modern </h1>
                    <p class="mt-4">
                        Solusi laundry mahasiswa dengan tracking realtime, cepat, bersih, dan praktis.
                    </p>
                    <div class="mt-4">
                        <a href="/register" class="btn btn-main me-2 shadow">
                            Daftar Sekarang
                        </a>
                        <a href="/login" class="btn btn-outline-light rounded-pill px-4">
                            Login
                        </a>
                    </div>
                </div>
                <div class="col-md-6 text-center" data-aos="fade-left">
                    <img src="{{ asset('LaundryMahasiswa.png') }}" class="img-fluid" width="450" alt="Hero Image">
                </div>
            </div>
        </div>
    </section>

    <!-- FITUR -->
    <section>
        <div class="container">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p class="text-muted">Praktis dan modern seperti aplikasi laundry profesional</p>
            </div>

            <div class="row g-4">
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="card service-card p-4 text-center h-100">
                        <i class="bi bi-truck service-icon"></i>
                        <h5 class="mt-3 fw-bold">Antar Jemput</h5>
                        <p class="text-muted small">Kurir menjemput dan mengantar laundry langsung ke lokasi.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="card service-card p-4 text-center h-100">
                        <i class="bi bi-geo-alt-fill service-icon"></i>
                        <h5 class="mt-3 fw-bold">Tracking Realtime</h5>
                        <p class="text-muted small">Pantau posisi kurir secara realtime seperti Gojek.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card service-card p-4 text-center h-100">
                        <i class="bi bi-cash-coin service-icon"></i>
                        <h5 class="mt-3 fw-bold">Cashless</h5>
                        <p class="text-muted small">Pembayaran praktis dan aman tanpa uang tunai.</p>
                    </div>
                </div>
                <div class="col-md-3" data-aos="zoom-in" data-aos-delay="400">
                    <div class="card service-card p-4 text-center h-100">
                        <i class="bi bi-speedometer2 service-icon"></i>
                        <h5 class="mt-3 fw-bold">Express</h5>
                        <p class="text-muted small">Laundry cepat dengan kualitas premium.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== SECTION ARTIKEL (BARU) ==================== -->
    <section class="bg-light">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Tips & Artikel</h2>
                <p class="text-muted">Informasi dan tips seputar perawatan pakaian khusus untuk mahasiswa</p>
            </div>

            <div class="row g-4">
                <!-- Artikel 1 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="card article-card">
                        <div class="article-img-wrapper">
                            <span class="category-badge">Tips & Trik</span>
                            <img src="https://images.unsplash.com/photo-1521656693074-0ef32e80a5d5?q=80&w=800&auto=format&fit=crop"
                                alt="Tips Laundry" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 22 Mei 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Admin
                            </div>
                            <h4 class="article-title">5 Cara Mencuci Jas Almamater Agar Tidak Gampang Rusak</h4>
                            <p class="text-muted small mt-2">Jangan asal gilas! Jas almamater punya bahan khusus yang
                                butuh perawatan ekstra agar warnanya tetap awet...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Artikel 2 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="card article-card">
                        <div class="article-img-wrapper">
                            <span class="category-badge">Gaya Hidup</span>
                            <img src="https://images.unsplash.com/photo-1517677208171-0bc6725a3e60?q=80&w=2070&auto=format&fit=crop"
                                alt="Baju Wangi">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 20 Mei 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Admin
                            </div>
                            <h4 class="article-title">Rahasia Baju Laundry Tetap Wangi Seharian di Kampus</h4>
                            <p class="text-muted small mt-2">Sering heran kenapa baju habis di-laundry wanginya awet
                                banget? Yuk, intip trik penyimpanan pakaian berikut ini...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Artikel 3 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="card article-card">
                        <div class="article-img-wrapper">
                            <span class="category-badge">Mahasiswa Hemat</span>
                            <img src="https://images.unsplash.com/photo-1610557892470-55d9e80c0bce?q=80&w=2070&auto=format&fit=crop"
                                alt="Hemat Laundry">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 18 Mei 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Kurir Baik
                            </div>
                            <h4 class="article-title">Tips Manajemen Baju Kotor Biar Pengeluaran Laundry Gak Membengkak
                            </h4>
                            <p class="text-muted small mt-2">Sebagai mahasiswa, hemat adalah jalan ninja. Ini trik
                                mengelompokkan baju agar kuota kiloan laundry-mu maksimal...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Artikel 4 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="card article-card">
                        <div class="article-img-wrapper">
                            <span class="category-badge" style="background: #f59e0b;">Produktif</span>
                            <img src="https://images.unsplash.com/photo-1506784365847-bbad939e9335?q=80&w=2070&auto=format&fit=crop"
                                alt="Mahasiswa Belajar">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 15 Mei 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Admin
                            </div>
                            <h4 class="article-title">Delegasikan Urusan Cucian, Fokus Kejar Deadline Tugasmu!</h4>
                            <p class="text-muted small mt-2">Waktu mahasiswa sangat berharga. Jangan biarkan tumpukan
                                baju kotor menghambat produktivitas belajarmu...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Artikel 5: Manajemen Waktu -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="500">
                    <div class="card article-card h-100">
                        <div class="article-img-wrapper">
                            <span class="category-badge" style="background: #0d6efd;">Manajemen</span>
                            <!-- Menggunakan gambar jam/kalender yang sangat stabil -->
                            <img src="https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=800&auto=format&fit=crop"
                                alt="Manajemen Waktu" style="width: 100%; height: 100%; object-fit: cover;">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 1 Juni 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Admin
                            </div>
                            <h4 class="article-title">Tips Atur Jadwal Kuliah Agar Tidak Keteteran Laundry</h4>
                            <p class="text-muted small mt-2">Sering lupa ambil cucian karena jadwal kuliah padat? Ini
                                cara mengatur waktu agar urusan pakaian tetap beres meski tugas menumpuk...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Artikel 6 -->
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="600">
                    <div class="card article-card">
                        <div class="article-img-wrapper">
                            <span class="category-badge" style="background: #198754;">Darurat</span>
                            <img src="https://images.unsplash.com/photo-1507133750040-4a8f57021571?q=80&w=2070&auto=format&fit=crop"
                                alt="Noda Kopi">
                        </div>
                        <div class="card-body p-4">
                            <div class="article-meta mb-2">
                                <i class="bi bi-calendar3 me-1"></i> 10 Mei 2026 &nbsp;|&nbsp; <i
                                    class="bi bi-person me-1"></i> Admin
                            </div>
                            <h4 class="article-title">Pertolongan Pertama Noda Kopi di Kemeja Kuliah</h4>
                            <p class="text-muted small mt-2">Kemeja terkena tumpahan kopi saat presentasi? Jangan
                                panik, lakukan trik ini agar noda segera hilang...</p>
                            <a href="#" class="btn btn-link text-decoration-none p-0 fw-bold mt-2"
                                style="color: #005bea;">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>



            </div>
        </div>
    </section>
    <!-- ====================================================================== */ -->

    <!-- CTA -->
    <section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="cta p-5 p-md-5 rounded-5 shadow-lg border-0 position-relative overflow-hidden" 
                     style="background: #0f172a;" 
                     data-aos="fade-up">
                    
                    <div class="position-absolute top-0 end-0 p-5 opacity-10">
                        <i class="bi bi-stars" style="font-size: 10rem; color: #69f469;"></i>
                    </div>

                    <div class="text-center text-white position-relative">
                        <span class="text-uppercase tracking-widest fw-bold" style="color: #2f7fff; letter-spacing: 2px; font-size: 0.9rem;">
                            Laundry Premium & Higienis
                        </span>
                        <h2 class="display-5 fw-bold mt-3 mb-4">Hidup Lebih Ringan, <br>Pakaian Lebih Menawan.</h2>
                        <p class="fs-5 mb-5 opacity-75">
                            Bebaskan dirimu dari urusan cucian yang melelahkan. Kami hadir memberikan standar kebersihan 
                            tingkat tinggi—seperti rawatan di rumah sendiri.
                        </p>

                        <div class="d-flex justify-content-center align-items-center gap-3 flex-wrap">
                            <a href="/register" class="btn btn-lg rounded-pill px-5 py-3 fw-bold shadow-lg" 
                               style="background: #69f469; color: #0f172a; border: none; transition: 0.3s;">
                                Rasakan Bedanya Sekarang
                            </a>
                        </div>

                        <div class="mt-5 pt-4 border-top border-secondary border-opacity-25 d-flex justify-content-center gap-4 text-white opacity-50">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-patch-check-fill me-2 text-info"></i> 100% Higienis
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-truck-flatbed me-2 text-info"></i> Layanan Prioritas
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-shield-check me-2 text-info"></i> Garansi Kepuasan
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

    <!-- FOOTER -->
    <footer class="text-white pt-5 pb-3" style="background: #0f172a;">
    <div class="container">
        <div class="row g-4 align-items-center">
            
            <!-- Branding & Trust -->
            <div class="col-lg-5 text-center text-lg-start">
                <h3 class="fw-bold mb-3">Laundry<span style="color: #2f7fff;">Mahasiswa</span></h3>
                <p class="opacity-75 mb-4">Solusi kebersihan pakaian premium. Menjamin setiap helai pakaian Anda dirawat dengan standar higienis terbaik dan penuh ketelitian.</p>
                
                <!-- Trust Badges -->
                <div class="d-flex justify-content-center justify-content-lg-start gap-3">
                    <div class="px-3 py-2 rounded border border-light border-opacity-25 text-center">
                        <i class="bi bi-shield-check" style="color: #2f7fff; font-size: 1.5rem;"></i>
                        <small class="d-block mt-1">Garansi 100%</small>
                    </div>
                    <div class="px-3 py-2 rounded border border-light border-opacity-25 text-center">
                        <i class="bi bi-droplet-half" style="color: #2f7fff; font-size: 1.5rem;"></i>
                        <small class="d-block mt-1">Eco-Friendly</small>
                    </div>
                </div>
            </div>

            <!-- Navigasi -->
            <div class="col-lg-3">
                <h6 class="text-uppercase mb-3" style="color: #2f7fff; letter-spacing: 1px;">Navigasi</h6>
                <ul class="list-unstyled opacity-75">
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Beranda</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Layanan Kami</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Daftar Harga</a></li>
                    <li class="mb-2"><a href="#" class="text-white text-decoration-none">Tentang Kami</a></li>
                </ul>
            </div>

            <!-- Jam Operasional (Sebagai pengganti kontak) -->
            <div class="col-lg-4 text-center text-lg-end">
                <h6 class="text-uppercase mb-3" style="color: #2f7fff; letter-spacing: 1px;">Jam Operasional</h6>
                <div class="d-flex flex-column align-items-center align-items-lg-end gap-2 opacity-75">
                    <span>Senin - Jumat: 08.00 - 20.00</span>
                    <span>Sabtu: 09.00 - 17.00</span>
                    <span class="text-info fw-bold">Minggu: Libur</span>
                </div>
                <div class="mt-4">
                    <a href="/register" class="btn rounded-pill px-4 py-2" 
                       style="background: #2f7fff; color: #0f172a; font-weight: 600;">
                       Daftar Member Sekarang
                    </a>
                </div>
            </div>
        </div>

        <hr class="border-light border-opacity-25 my-5">
        
        <div class="text-center opacity-50 small">
            &copy; 2026 LaundryNama. All Rights Reserved.
        </div>
    </div>
</footer>

    <!-- JS -->
    <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true /* Animasi hanya berjalan 1 kali saat di-scroll */
        });
    </script>

</body>

</html>
