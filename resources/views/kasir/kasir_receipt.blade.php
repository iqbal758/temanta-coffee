<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Struk</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4">
  <div class="container">
    <h3>Struk Pembayaran</h3>
    <table class="table">
      <tr><th>Menu</th><td>{{ $item->menu }}</td></tr>
      <tr><th>Harga</th><td>Rp {{ number_format($item->price ?? 0,0,',','.') }}</td></tr>
      <tr><th>Jumlah</th><td>{{ $item->quantity }}</td></tr>
      <tr><th>Total</th><td>Rp {{ number_format(($item->price ?? 0) * $item->quantity,0,',','.') }}</td></tr>
      <tr><th>Pembayaran</th><td>Rp {{ number_format($item->payment ?? 0,0,',','.') }}</td></tr>
      <tr><th>Nama</th><td>{{ $item->name }}</td></tr>
      <tr><th>Email</th><td>{{ $item->email }}</td></tr>
    </table>
    <a href="{{ route('kasir') }}" class="btn btn-secondary">Kembali</a>
    <button class="btn btn-primary" onclick="window.print()">Cetak</button>
  </div>
</body>
</html>