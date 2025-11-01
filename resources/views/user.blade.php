<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Temanta Coffee</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fdf6f0;
            color: #333;
        }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 60px;
            background: linear-gradient(135deg, #ffecd2, #fcb69f);
            position: sticky;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }

        nav .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #333;
        }

        nav ul {
            list-style: none;
            display: flex;
            gap: 35px;
        }

        nav ul li a {
            text-decoration: none;
            color: #333;
            font-weight: 600;
            transition: 0.3s;
            padding: 5px 10px;
            border-radius: 5px;
        }

        nav ul li a:hover {
            background: rgba(255,255,255,0.5);
        }

        /* Hero Section */
        .hero {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 85vh;
            background: url('img/tempat.jpg') center/cover no-repeat;   
            position: relative;
            border-radius: 0 0 50px 50px;
            overflow: hidden;
        }

        .hero::after {
            content: "";
            position: absolute;
            inset: 0;
            background: rgba(0,0,0,0.25);
        }

        .hero-text {
            position: relative;
            color: #fff;
            text-align: center;
            max-width: 650px;
        }

        .hero-text h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            letter-spacing: 2px;
        }

        .hero-text p {
            font-size: 1.2rem;
            margin-bottom: 25px;
            line-height: 1.5;
        }

        .hero-text a {
            text-decoration: none;
            padding: 12px 30px;
            background: #fcb69f;
            color: #fff;
            font-weight: 600;
            border-radius: 30px;
            transition: 0.3s;
        }

        .hero-text a:hover {
            background: #ffecd2;
            color: #333;
        }

        /* Menu Section */
        .menu {
            padding: 80px 60px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 40px;
        }

        .menu-card {
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.08);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 25px rgba(0,0,0,0.12);
        }

        .menu-card img {
            width: 100%;
            height: 220px;
            object-fit: cover;
        }

        .menu-card .content {
            padding: 25px;
            text-align: center;
        }

        .menu-card .content h3 {
            margin-bottom: 12px;
            font-size: 1.4rem;
            color: #ff7e5f;
        }

        .menu-card .content p {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.4;
        }

        .menu-card .content span {
            display: block;
            margin-top: 18px;
            font-weight: 700;
            font-size: 1.1rem;
            color: #c26903ff;
        }

        /* Footer */
        footer {
            text-align: center;
            padding: 35px;
            background: linear-gradient(135deg, #ffecd2, #c97800ff);
            color: #333;
            font-weight: 600;
        }

        @media(max-width:768px){
            nav {
                flex-direction: column;
                gap: 15px;
            }
            .hero-text h1{
                font-size:2.2rem;
            }
            .hero-text p{
                font-size:1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
    <div class="logo">Temanta</div>
    <ul>
        <li><a href="{{ url('/order') }}">Order</a></li>
        <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
        <li><a href="{{ url('/orders') }}">Pesanan</a></li>
        @auth
        <li>
            <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="background:none;border:none;color:#333;font-weight:600;cursor:pointer;">Logout</button>
            </form>
        </li>
        @endauth
    </ul>
</nav>

    <!-- Hero Section -->
    <section class="hero" id="home">
        <div class="hero-text">
            <h1>Selamat Datang di Temanta Coffee</h1>
            <p>Rasakan pengalaman bersantai dengan suasana alam, nyaman, dan penuh estetik.</p>
        </div>
    </section>

    <!-- Menu Section -->
   <section class="menu" id="menu">
        <div class="menu">
            <h1 style="color: black; text-align: center;">
                Selamat Datang Di Menu Kami.
            </h1>
        </div>
    </section> 

    </section>
    <section class="menu" id="menu">
        <a href="{{ url('/order?menu=americano') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/americano.jpg" alt="">
            <div class="content">
                <h3>Americano</h3>
                <p>Coffee strong yang memiliki rasa yang pahit dengan biji kopi lokal yang berkualitas .</p>
                <span>Rp 16.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=Coffee gula aren') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/coffee gula aren.jpg" alt="">
            <div class="content">
                <h3>Temanta coffee</h3>
                <p>coffee yang di padukan dengan gula aren serta sedikit cremer.</p>
                <span>Rp 25.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=hazelnat coffee') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/hazelnat coffee.jpg" alt="">
            <div class="content">
                <h3>hazelnat</h3>
                <p>kopi yang di padukan coklat yang pahit serta di iringi rasa coffee yang sangat bust di bagian tenggorokan.</p>
                <span>Rp 30.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=latte') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/latte.jpg" alt="">
            <div class="content">
                <h3>Coffee Latte</h3>
                <p>coffee Robusta yang diberikan fresh milk .</p>
                <span>Rp 28.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=taro milk') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/taro milk.jpg" alt="">
            <div class="content">
                <h3>Taro milk</h3>
                <p>Minuman yang memiliki rasa premium serta susu yang segar.</p>
                <span>Rp 27.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=macha milk') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/macha milk.jpg" alt="">
            <div class="content">
                <h3>Macha</h3>
                <p>Japanase drink serta di padukan dengan Fresh Milk yang Cremy.</p>
                <span>Rp 30.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=dessert') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/dessert.jpg" alt="">
            <div class="content">
                <h3>Dessert</h3>
                <p>Dessert yang memiliki rasa yang manis serta di padukan dengan kopi.</p>
                <span>Rp 30.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=katsu') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/katsu.jpg" alt="">
            <div class="content">
                <h3>Katsu</h3>
                <p>makanan yang memiliki rasa yang gurih serta di padukan dengan nasi hangat.</p>
                <span>Rp 30.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=mie goreng') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/mie goreng.jpg" alt="">
            <div class="content">
                <h3>Mie Goreng</h3>
                <p>Mie goreng yang memiliki rasa yang enak serta di padukan dengan telur mata sapi.</p>
                <span>Rp 28.000</span>
            </div>
        </div>
        </a>
        <a href="{{ url('/order?menu=nasi goreng') }}" style="text-decoration:none;color:inherit;">
        <div class="menu-card">
            <img src="img/nasi goreng.jpg" alt="">
            <div class="content">
                <h3>Nasi Goreng</h3>
                <p>Nasi goreng yang memiliki rasa yang enak serta di padukan dengan telur mata sapi.</p>
                <span>Rp 32.000</span>
            </div>
        </div>
        </a>
    </section>

    <!-- Footer -->
    <footer id="contact">
        &copy; 2025 Coffee shop. All rights reserved.
    </footer>

</body>
</html>
