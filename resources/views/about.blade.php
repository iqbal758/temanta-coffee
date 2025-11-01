<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Temanta</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background:#fdf6f0; color:#333; margin:0; padding:0;}
        nav{display:flex;justify-content:space-between;align-items:center;padding:20px 60px;background:linear-gradient(135deg,#ffecd2,#fcb69f);}
        nav .logo{font-weight:700;font-size:1.8rem;color:#333;}
        nav ul{list-style:none;display:flex;gap:35px;}
        nav ul li a{text-decoration:none;color:#333;font-weight:600;padding:5px 10px;border-radius:5px;transition:0.3s;}
        nav ul li a:hover{background:rgba(255,255,255,0.5);}
        .about-section{padding:80px 60px;max-width:900px;margin:0 auto;}
        h1{color:#ff7e5f;text-align:center;margin-bottom:20px;}
        p{line-height:1.6;margin-bottom:15px;}
        footer{text-align:center;padding:35px;background:linear-gradient(135deg,#ffecd2,#fcb69f);margin-top:50px;font-weight:600;}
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

<section class="about-section">
    <h1>Tentang Kami</h1>
    <p>Temanta hadir dengan coffee yang premium dan berkualitas serta makan makanan yang enak, dan tempat yang estetik, nyaman, dan pemandangan alam yang syahdu dan tenang</p>
    <p>Visi kami adalah menjadi Caffe pilihan utama yang mengutamakan kualitas, kreativitas, dan kepuasan pelanggan.</p>
</section>

<footer>
    &copy; 2025 Temantac. All rights reserved.
</footer>

</body>
</html>
