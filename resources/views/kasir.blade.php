<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Kasir</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-4 bg-light">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2>Kasir</h2>
      <a href="{{ route('home') }}" class="btn btn-secondary">logout</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row">
      <div class="col-md-7">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Daftar Item (readonly)</h5>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Menu</th>
                  <th>Harga</th>
                  <th>Jumlah</th>
                  <th>Total</th>
                  <th>Pembayaran</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $i => $it)
                <tr>
                  <td>{{ $it->menu }}</td>
                  <td>{{ number_format($it->price,0,',','.') }}</td>
                  <td>{{ $it->quantity }}</td>
                  <td>{{ number_format($it->price * $it->quantity,0,',','.') }}</td>
                  <td>{{ $it->Pembayaran }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <div class="col-md-5">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Tambah Item</h5>
            <form method="POST" action="{{ route('kasir.store') }}">
              @csrf
               <div class="mb-3">
                <label class="form-label">Menu</label>
                <select name="menu" class="form-select" required>
                  <option value="">-- Pilih Menu --</option>
                  <option value="Americano" {{ old('menu')=='Americano' ? 'selected' : '' }}>Americano</option>
                  <option value="Temanta Coffee" {{ old('menu')=='Temanta Coffee' ? 'selected' : '' }}>Temanta Coffee</option>
                  <option value="Coffe Latte" {{ old('menu')=='Coffee  Latte' ? 'selected' : '' }}>Coffee Latte</option>
                  <option value="Hazelnat" {{ old('menu')=='Hazelnat' ? 'selected' : '' }}>Hazelnat</option>
                  <option value="Taro Milk" {{ old('menu')=='Taro Milk' ? 'selected' : '' }}>Taro Milk</option>
                  <option value="Macha" {{ old('menu')=='Macha' ? 'selected' : '' }}>Macha</option>
                  <option value="dessert" {{ old('menu')=='Dessert' ? 'selected' : '' }}>Dessert</option>
                  <option value="Katsu" {{ old('menu')=='Katsu' ? 'selected' : '' }}>Katsu</option>
                  <option value="Mie Goreng" {{ old('menu')=='Mie Goreng' ? 'selected' : '' }}>Mie Goreng</option>
                  <option value="Nasi Goreng" {{ old('menu')=='Nasi Goreng' ? 'selected' : '' }}>Nasi Goreng</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Harga</label>
                <input name="price" type="number" step="0.01" class="form-control" min="0" value="{{ old('price') }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input name="quantity" type="number" class="form-control" min="1" value="{{ old('quantity', 1) }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Pembayaran</label>
                <input name="payment" type="number" step="0.01" class="form-control" min="0" value="{{ old('payment') }}" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Catatan (opsional)</label>
                <textarea name="note" class="form-control">{{ old('note') }}</textarea>
              </div>

                <button class="btn btn-primary w-100">Tambah</button>
              </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
