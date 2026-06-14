<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Invoice Laundry</title>

<style>
body{
    font-family: Arial, sans-serif;
    padding:30px;
    background:#f4f4f4;
}

.card{
    background:#fff;
    border-radius:12px;
    padding:25px;
    max-width:600px;
    margin:auto;
    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    border-bottom:2px solid #eee;
    padding-bottom:10px;
    margin-bottom:15px;
}

.logo{
    height:50px;
}

.title{
    text-align:right;
}

.title h2{
    margin:0;
}

.section{
    margin-bottom:15px;
}

.row{
    display:flex;
    justify-content:space-between;
    margin-bottom:6px;
}

.line{
    border-top:1px dashed #aaa;
    margin:15px 0;
}

.total{
    font-size:20px;
    font-weight:bold;
    color:#2c7be5;
}

.note{
    margin-top:20px;
    font-size:13px;
    color:#555;
    background:#f8f9fa;
    padding:10px;
    border-radius:8px;
}

.footer{
    text-align:center;
    margin-top:25px;
    font-size:12px;
    color:#888;
}
</style>

</head>

<body>

<div class="card">

{{-- HEADER --}}
<div class="header">

<div style="display:flex; align-items:center; gap:10px;">
<img src="{{ public_path('logo.png') }}" style="height:50px;">
<div>
<b>LaundryMahasiswa</b><br>
<small>Kami hadir untuk memberikan layanan laundry cepat, bersih, dan terpercaya khusus untuk mahasiswa yang aktif dan dinamis.  
Dengan proses pencucian yang higienis dan pewangi premium, kami memastikan pakaian Anda selalu nyaman digunakan setiap hari.</small>
</div>
</div>

<div class="title">
<h2>INVOICE</h2>
<small>No: INV-{{ substr($l->id,0,6) }}</small><br>
<small>{{ date('d M Y') }}</small>
</div>

</div>

{{-- CUSTOMER --}}
<div class="section">
<div class="row">
<span>Nama</span>
<span>{{ $l->customer_name }}</span>
</div>

<div class="row">
<span>No HP</span>
<span>{{ $l->phone }}</span>
</div>

<div class="row">
<span>Layanan</span>
<span>{{ $l->service_type }}</span>
</div>
</div>

<div class="line"></div>

{{-- DETAIL --}}
<div class="section">
<div class="row">
<span>Berat</span>
<span>{{ $l->weight }} Kg</span>
</div>

<div class="row">
<span>Harga / Kg</span>
<span>Rp {{ number_format($l->price) }}</span>
</div>
</div>

<div class="line"></div>

{{-- TOTAL --}}
<div class="row total">
<span>Total</span>
<span>Rp {{ number_format($total) }}</span>
</div>

{{-- NOTE / ARTIKEL --}}
<div class="note">
     <b>Tips Perawatan Pakaian:</b><br>
Pisahkan pakaian putih dan berwarna untuk menjaga kualitas warna tetap awet.
Gunakan layanan setrika kami agar pakaian lebih rapi dan wangi lebih lama.
</div>

{{-- FOOTER --}}
<div class="footer">
Terima kasih telah menggunakan LaundryMahasiswa <br>
Kepuasan Anda adalah prioritas kami
</div>

</div>

</body>
</html>