<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin</title>
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f1f2f6;
      margin: 0;
      padding: 0;
    }

    .navbar {
      background: #6c5ce7;
      color: white;
      padding: 15px 30px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .logout-btn {
      background: #d63031;
      color: white;
      border: none;
      padding: 6px 15px;
      border-radius: 5px;
      cursor: pointer;
    }

    .container {
      max-width: 900px;
      margin: 30px auto;
      background: white;
      border-radius: 10px;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      padding: 30px;
    }

    h2, h3 {
      color: #2d3436;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    th, td {
      border: 1px solid #ddd;
      padding: 10px;
      text-align: left;
    }

    th {
      background-color: #a29bfe;
      color: white;
    }

    .add-btn, .delete-btn {
      padding: 7px 12px;
      border: none;
      border-radius: 5px;
      color: white;
      cursor: pointer;
    }

    .add-btn {
      background: #00b894;
    }

    .delete-btn {
      background: #d63031;
    }

    .form-input {
      margin-top: 20px;
      display: flex;
      gap: 10px;
    }

    .form-input input {
      padding: 8px;
      border-radius: 5px;
      border: 1px solid #ccc;
      flex: 1;
    }
  </style>
</head>
<body>
  <div class="navbar">
    <h2>👑 Dashboard Admin</h2>
     <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                @csrf
                <button type="submit" style="red;">Logout</button>
            </form>
  </div>

  <div class="container">
    <h3>Daftar Pengguna</h3>
    <table id="usersTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Nama</th>
          <th>Email</th>
          <th>Role</th>
          <th>Dibuat</th>
        </tr>
      </thead>
      <tbody>
        @foreach($users as $i => $u)
        <tr>
          <td>{{ $i+1 }}</td>
          <td>{{ $u->name }}</td>
          <td>{{ $u->email }}</td>
          <td>{{ $u->role }}</td>
          <td>{{ $u->created_at->format('Y-m-d') }}</td>
        </tr>
        @endforeach
      </tbody>
    </table>
  </div>

  <script>
    const produkTable = document.getElementById("produkTable");
    let produk = [
      { nama: "Latte Coffee", harga: 5000 },
      { nama: "Americano", harga: 10000 },
      { nama: "Matcha", harga: 8000 },
    ];

    function tampilkanProduk() {
      produkTable.innerHTML = `
        <tr>
          <th>Nama Produk</th>
          <th>Harga</th>
          <th>Aksi</th>
        </tr>`;
      produk.forEach((p, i) => {
        produkTable.innerHTML += `
          <tr>
            <td>${p.nama}</td>
            <td>Rp ${p.harga.toLocaleString()}</td>
            <td><button class="delete-btn" onclick="hapusProduk(${i})">Hapus</button></td>
          </tr>`;
      });
    }

    function tambahProduk() {
      const nama = document.getElementById("nama").value.trim();
      const harga = document.getElementById("harga").value;
      if (!nama || !harga) {
        alert("Isi nama dan harga dulu!");
        return;
      }
      produk.push({ nama, harga: parseInt(harga) });
      tampilkanProduk();
      document.getElementById("nama").value = "";
      document.getElementById("harga").value = "";
    }

    function hapusProduk(index) {
      if (confirm("Yakin hapus produk ini?")) {
        produk.splice(index, 1);
        tampilkanProduk();
      }
    }

    function logout() {
      window.location.href = "login.html";
    }

    tampilkanProduk();

  
  </script>
</body>
</html>
