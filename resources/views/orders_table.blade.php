<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Data Pesanan - RestoAesth</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fdf6f0;color:#333;}
nav{display:flex;justify-content:space-between;align-items:center;padding:20px 60px;background:linear-gradient(135deg,#ffecd2,#fcb69f);position:sticky;top:0;z-index:1000;border-bottom:1px solid rgba(0,0,0,0.1);box-shadow:0 2px 6px rgba(0,0,0,0.05);}
nav .logo{font-size:1.8rem;font-weight:700;color:#333;}
nav ul{list-style:none;display:flex;gap:35px;}
nav ul li a{text-decoration:none;color:#333;font-weight:600;transition:0.3s;padding:5px 10px;border-radius:5px;}
nav ul li a:hover{background:rgba(255,255,255,0.5);}
.table-section{padding:80px 60px;}
table{width:100%;border-collapse:collapse;background:#fff;border-radius:15px;overflow:hidden;box-shadow:0 10px 20px rgba(0,0,0,0.1);}
table th, table td{padding:15px;text-align:center;border-bottom:1px solid #eee;}
table th{background:linear-gradient(135deg,#ffecd2,#fcb69f);color:#333;font-weight:600;}
table tr:last-child td{border-bottom:none;}
button{padding:8px 15px;border:none;border-radius:10px;font-weight:600;cursor:pointer;transition:0.3s;}
.edit-btn{background:#ff7e5f;color:#fff;}
.edit-btn:hover{background:#fcb69f;color:#333;}
.delete-btn{background:#f44336;color:#fff;}
.delete-btn:hover{background:#e57373;color:#fff;}
#success-alert{
    background:#4CAF50;color:#fff;padding:12px 25px;border-radius:20px;margin-bottom:20px;display:none;text-align:center;
}
img.photo-thumb{width:60px;height:60px;border-radius:10px;object-fit:cover;}
footer{text-align:center;padding:35px;background:linear-gradient(135deg,#ffecd2,#fcb69f);color:#333;font-weight:600;margin-top:50px;}
</style>
</head>
<body>

<nav>
    <div class="logo">RestoAesth</div>
    <ul>
        <li><a href="{{ url('/order') }}">Order</a></li>
        <li><a href="{{ url('/orders') }}">Pesanan</a></li>
        <li><a href="{{ url('/user') }}">Home</a></li>
        <li><a href="{{ url('/contact') }}">Contact</a></li>
        <li><a href="{{ url('/about') }}">Tentang Kami</a></li>
    </ul>
</nav>

<section class="table-section">
    @if(session('success'))
        <div id="success-alert">{{ session('success') }}</div>
    @endif

    <h2 style="text-align:center;margin-bottom:20px;color:#ff7e5f;">Data Pesanan</h2>

    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Catatan</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $index => $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->email }}</td>
                <td>{{ ucfirst($item->menu) }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->note }}</td>
                <td>
                    @if($item->photo)
                        <img src="{{ asset('storage/'.$item->photo) }}" class="photo-thumb" alt="Foto">
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ url('/order/edit/'.$item->id) }}"><button class="edit-btn">Edit</button></a>
                    <form action="{{ url('/order/delete/'.$item->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="delete-btn" onclick="return confirm('Yakin mau dihapus?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</section>

<footer id="contact">
    &copy; 2025 RestoAesth. All rights reserved.
</footer>

<script>
window.onload = () => {
    const alertBox = document.getElementById('success-alert');
    if(alertBox) setTimeout(()=>{ alertBox.style.display='none'; }, 3000);
};
</script>

</body>
</html>
