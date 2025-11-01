<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Pesanan - Temanta</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#fdf6f0;color:#333;}
nav{display:flex;justify-content:space-between;align-items:center;padding:20px 60px;background:linear-gradient(135deg,#ffecd2,#fcb69f);position:sticky;top:0;z-index:1000;border-bottom:1px solid rgba(0,0,0,0.1);box-shadow:0 2px 6px rgba(0,0,0,0.05);}
nav .logo{font-size:1.8rem;font-weight:700;color:#333;}
nav ul{list-style:none;display:flex;gap:35px;}
nav ul li a{text-decoration:none;color:#333;font-weight:600;transition:0.3s;padding:5px 10px;border-radius:5px;}
nav ul li a:hover{background:rgba(255,255,255,0.5);}
.edit-section{padding:80px 60px;display:flex;justify-content:center;}
.edit-form{background:#fff;padding:40px 50px;border-radius:25px;box-shadow:0 15px 25px rgba(0,0,0,0.1);max-width:500px;width:100%;position:relative;}
.edit-form h2{text-align:center;margin-bottom:30px;color:#ff7e5f;}
.edit-form label{display:block;margin-bottom:5px;font-weight:600;color:#555;}
.edit-form input, .edit-form select, .edit-form textarea{
    width:100%;padding:12px 15px;margin-bottom:20px;border-radius:12px;border:1px solid #ddd;outline:none;transition:0.3s;
}
.edit-form input:focus, .edit-form select:focus, .edit-form textarea:focus{
    border-color:#ff7e5f;
    box-shadow:0 0 8px rgba(255,126,95,0.2);
}
.edit-form button{
    width:100%;padding:15px;background:#ff7e5f;color:#fff;font-weight:600;border:none;border-radius:25px;font-size:1rem;cursor:pointer;transition:0.3s;
}
.edit-form button:hover{background:#fcb69f;color:#333;}
#photo-preview{max-width:100%;margin-top:-10px;margin-bottom:15px;border-radius:15px;}
.alert-success{
    position:absolute;top:-60px;left:50%;transform:translateX(-50%);
    background:#4CAF50;color:#fff;padding:12px 25px;border-radius:20px;display:none;
}
footer{text-align:center;padding:35px;background:linear-gradient(135deg,#ffecd2,#fcb69f);color:#333;font-weight:600;margin-top:50px;}
</style>
</head>
<body>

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

<section class="edit-section">
    <form class="edit-form" action="{{ url('/order/update/'.$item->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="alert-success" id="success-alert">
            Data berhasil diupdate!
        </div>

        <h2>Edit Pesanan</h2>

        <label for="name">Nama Lengkap</label>
        <input type="text" name="name" id="name" value="{{ $item->name }}" required>

        <label for="email">Email</label>
        <input type="email" name="email" id="email" value="{{ $item->email }}" required>

        <label for="menu">Pilih Menu</label>
        <select name="menu" id="menu" required>
            <option value="spaghetti" {{ $item->menu == 'spaghetti' ? 'selected' : '' }}>Spaghetti Carbonara</option>
            <option value="salmon" {{ $item->menu == 'salmon' ? 'selected' : '' }}>Grilled Salmon</option>
            <option value="avocado" {{ $item->menu == 'avocado' ? 'selected' : '' }}>Avocado Toast</option>
        </select>

        <label for="quantity">Jumlah</label>
        <input type="number" name="quantity" id="quantity" min="1" value="{{ $item->quantity }}" required>

        <label for="note">Catatan (opsional)</label>
        <textarea name="note" id="note">{{ $item->note }}</textarea>

        <label for="photo">Upload Foto (opsional)</label>
        <input type="file" name="photo" id="photo" accept="image/*">
        @if($item->photo)
            <img id="photo-preview" src="{{ asset('storage/'.$item->photo) }}" alt="Preview Foto">
        @else
            <img id="photo-preview" style="display:none;" src="#" alt="Preview Foto">
        @endif

        <button type="submit">Update Pesanan</button>
    </form>
</section>

<footer id="contact">
    &copy; 2025 Temanta. All rights reserved.
</footer>

<script>
// Preview Foto sebelum submit
document.getElementById('photo').addEventListener('change', function(event){
    const [file] = this.files;
    if(file){
        const preview = document.getElementById('photo-preview');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
});

// Alert sukses setelah submit (dari session Laravel)
@if(session('success'))
    const alertBox = document.getElementById('success-alert');
    alertBox.style.display = 'block';
    setTimeout(()=>{ alertBox.style.display='none'; }, 3000);
@endif
</script>

</body>
</html>
