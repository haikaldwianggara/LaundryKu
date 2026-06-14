<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register - LaundryMahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

        body {
            margin: 0;
            font-family: 'Poppins', sans-serif;
        }

        /* 🔥 WRAPPER FULL */
        .wrapper {
            display: flex;
            height: 100vh;

            background:
                linear-gradient(rgba(0, 91, 234, 0.85),
                    rgba(63, 140, 255, 0.85)),
                url('bg-login.png');

            background-size: cover;
            background-position: center;
        }

        /* 🔥 LEFT (ARTIKEL) */
        .left {
            flex: 1;
            color: white;
            padding: 80px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        /* TEXT */
        .left h1 {
            font-size: 50px;
            font-weight: 700;
        }

        .left p {
            margin-top: 15px;
            opacity: 0.9;
        }

        /* FEATURE */
        .feature-box {
            display: flex;
            align-items: center;
            margin-top: 20px;
        }

        .feature-icon {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 15px;
        }

        /* 🔥 RIGHT */
        .right {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* 🔥 CARD */
        .register-card {
            width: 100%;
            max-width: 420px;

            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(15px);

            padding: 40px;
            border-radius: 30px;

            box-shadow:
                0 20px 60px rgba(0, 0, 0, 0.2),
                0 0 40px rgba(63, 140, 255, 0.3);

            text-align: center;
        }

        /* ICON */
        .register-icon {
            width: 90px;
            height: 90px;
            background: linear-gradient(45deg, #005bea, #3f8cff);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 35px;
        }

        /* INPUT */
        .form-control {
            border-radius: 50px;
            padding: 14px;
            background: #f1f5fb;
            border: 2px solid #dbe4f3;
            transition: 0.3s;
        }

        .form-control:hover {
            border-color: #3f8cff;
            background: #eaf2ff;
        }

        .form-control:focus {
            border-color: #005bea;
            background: white;
            box-shadow: 0 0 0 4px rgba(0, 91, 234, 0.2);
            outline: none;
        }

        /* BUTTON */
        .btn-modern {
            background: linear-gradient(45deg, #005bea, #3f8cff);
            border: none;
            border-radius: 50px;
            padding: 14px;
            color: white;
            font-weight: 600;
        }

        .btn-modern:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 30px rgba(0, 91, 234, 0.5);
        }
    </style>

</head>

<body>

    <div class="wrapper">

        <!-- 🔥 LEFT -->
        <div class="left">

            <h1>
                Laundry Antar <br>
                Jemput Modern 🚀
            </h1>

            <p>
                Daftar sekarang dan nikmati layanan laundry
                antar jemput dengan tracking realtime.
            </p>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="bi bi-truck"></i>
                </div>
                Antar Jemput
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="bi bi-geo-alt"></i>
                </div>
                Tracking Realtime
            </div>

            <div class="feature-box">
                <div class="feature-icon">
                    <i class="bi bi-shield-check"></i>
                </div>
                Aman & Terpercaya
            </div>

        </div>

        <!-- 🔥 RIGHT -->
        <div class="right">

            <div class="register-card">

                <div class="register-icon">
                    <i class="bi bi-person-plus"></i>
                </div>

                <h2 class="fw-bold">Register</h2>
                <p class="text-muted mb-4">Buat akun baru</p>

                <form method="POST" action="/register">
                    @csrf

                    <input type="text" name="name" class="form-control mb-3" placeholder="Nama">

                    <input type="email" name="email" class="form-control mb-3" placeholder="Email">

                    <input type="password" name="password" class="form-control mb-3" placeholder="Password">

                    <input type="text" name="phone" class="form-control mb-3" placeholder="No. Telepon">

                    <input type="text" name="address" class="form-control mb-3" placeholder="Alamat">

                    <select name="role" class="form-control mb-3">
                        <option value="pelanggan">Pelanggan</option>
                        <option value="kurir">Kurir</option>
                    </select>

                    <button class="btn-modern w-100">
                        Daftar
                    </button>

                </form>

                <p class="mt-3">
                    Sudah punya akun?
                    <a href="/login">Login</a>
                </p>

            </div>

        </div>

    </div>

</body>

</html>
