<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Login - LaundryMahasiswa</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap');

body{
    margin:0;
    font-family:'Poppins',sans-serif;
}

/* 🔥 WRAPPER FULL BG */
.wrapper{
    display:flex;
    height:100vh;

    background:
    linear-gradient(
        rgba(0,91,234,0.85),
        rgba(63,140,255,0.85)
    ),
    url('bg-login.png');

    background-size:cover;
    background-position:center;
}

/* 🔥 LEFT (TRANSPARENT) */
.left{
    flex:1;
    color:white;
    padding:80px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

/* TEXT */
.left h1{
    font-size:52px;
    font-weight:700;
}

.left p{
    margin-top:15px;
    opacity:0.9;
}

/* FEATURE */
.feature-box{
    display:flex;
    align-items:center;
    margin-top:20px;
}

.feature-icon{
    width:45px;
    height:45px;
    background:rgba(255,255,255,0.2);
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    margin-right:15px;
}

/* 🔥 RIGHT */
.right{
    flex:1;
    display:flex;
    justify-content:center;
    align-items:center;
}

/* 🔥 CARD LOGIN */
.login-card{
    width:100%;
    max-width:420px;
    background:rgba(255,255,255,0.95);
    padding:40px;
    border-radius:30px;
    box-shadow:0 20px 60px rgba(0,0,0,0.2);
    backdrop-filter:blur(10px);
    text-align:center;
}

/* ICON */
.login-icon{
    width:80px;
    height:80px;
    background:#f0f4ff;
    border-radius:50%;
    display:flex;
    align-items:center;
    justify-content:center;
    margin:0 auto 20px;
    font-size:30px;
    color:#005bea;
}

/* 🔥 INPUT (FIX HOVER + FOCUS) */
.form-control{
    border-radius:50px;
    padding:14px;

    /* 🔥 lebih terang */
    background:#ffffff;

    /* 🔥 kasih border jelas */
    border:2px solid #dbe4f3;

    color:#333;
    font-weight:500;

    transition:0.3s;
}

/* HOVER */
.form-control:hover{
    border-color:#3f8cff;
    background:#f9fbff;
}

/* FOCUS (INI YANG BIKIN KEREN 🔥) */
.form-control:focus{
    outline:none;
    border:2px solid #005bea;
    background:#ffffff;

    box-shadow:0 0 0 4px rgba(0,91,234,0.2);
}

/* BUTTON */
.btn-modern{
    background:linear-gradient(45deg,#005bea,#3f8cff);
    border:none;
    border-radius:50px;
    padding:14px;
    color:white;
    font-weight:500;
    transition:0.3s;
}

.btn-modern:hover{
    transform:scale(1.03);
    box-shadow:0 5px 20px rgba(0,91,234,0.4);
}

/* LINK */
a{
    text-decoration:none;
}

</style>

</head>

<body>

<div class="wrapper">

<!-- LEFT -->
<div class="left">

<h1>
Laundry Antar <br>
Jemput Modern 🚀
</h1>

<p>
Solusi laundry mahasiswa dengan tracking realtime,
cepat, bersih, dan praktis.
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

<!-- RIGHT -->
<div class="right">

<div class="login-card">

<div class="login-icon">
<i class="bi bi-box-arrow-in-right"></i>
</div>

<h2 class="fw-bold">Login</h2>
<p class="text-muted mb-4">
Selamat datang kembali!
</p>

@if(session('error'))
<div class="alert alert-danger">
{{ session('error') }}
</div>
@endif

<form method="POST" action="/login">
@csrf

<input type="email" name="email"
class="form-control mb-3"
placeholder="Email">

<input type="password" name="password"
class="form-control mb-3"
placeholder="Password">

<div class="d-flex justify-content-between mb-3">

<div>
<input type="checkbox"> Ingat saya
</div>

<a href="#">Lupa password?</a>

</div>

<button class="btn-modern w-100">
Login
</button>

</form>

<p class="mt-3">
Belum punya akun?
<a href="/register">Daftar sekarang</a>
</p>

</div>

</div>

</div>

</body>
</html>