<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Resto Aesthetic - Contact</title>
<!-- Google Fonts -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fdf6f0;color:#333;}
nav{display:flex;justify-content:space-between;align-items:center;padding:20px 60px;background:linear-gradient(135deg,#ffecd2,#fcb69f);position:sticky;top:0;z-index:1000;border-bottom:1px solid rgba(0,0,0,0.1);box-shadow:0 2px 6px rgba(0,0,0,0.05);}
nav .logo{font-size:1.8rem;font-weight:700;color:#333;}
nav ul{list-style:none;display:flex;gap:35px;}
nav ul li a{text-decoration:none;color:#333;font-weight:600;transition:0.3s;padding:5px 10px;border-radius:5px;}
nav ul li a:hover{background:rgba(255,255,255,0.5);}
.contact-section{padding:80px 60px;display:flex;justify-content:center;align-items:center;flex-direction:column;gap:20px;}
.contact-card{background:#fff;padding:30px 40px;border-radius:25px;box-shadow:0 15px 25px rgba(0,0,0,0.1);max-width:500px;width:100%;text-align:center;}
.contact-card h2{color:#ff7e5f;margin-bottom:15px;}
.contact-card p{margin-bottom:10px;font-weight:500;color:#555;}
.contact-card a{color:#ff7e5f;text-decoration:none;font-weight:600;}
.contact-card a:hover{text-decoration:underline;}
footer{text-align:center;padding:35px;background:linear-gradient(135deg,#ffecd2,#fcb69f);color:#333;font-weight:600;margin-top:50px;}
</style>
</head>
<body>

<!-- Navbar -->
<nav>
    <div class="logo">Temanta</div>
    <ul>
        <li><a href="{{ url('/order') }}">Order</a></li>
        <li><a href="{{ url('/orders') }}">Pesanan</a></li>
        <li><a href="{{ url('/user') }}">Home</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
        <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
    </ul>
</nav>

<!-- Contact Section -->
<section class="contact-section">
    <div class="contact-card">
        <h2>Kontak Admin</h2>
        <p><strong>Nama:</strong> Iqbal Fairuz</p>
        <p><strong>Email:</strong> <a href="mailto:iqbalfairuz@gmail.com">iqbalfairuz32@gmail.com</a></p>
        <p><strong>Instagram:</strong> <a href="https://iqbal__fc/.com">iqbal__fc/.com</a></p>
        <p><strong>WhatsApp:</strong> <a href="https://wa.me/088214266871">088214266871</a></p>
    </div>
</section>

<!-- Footer -->
<footer>
    &copy; 2025 Coffee shop. All rights reserved.
</footer>

</body>
</html>
