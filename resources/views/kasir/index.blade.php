    <!DOCTYPE html>
    <html>
    <head>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Halaman Kasir</title>
        <style>
            /* ====== STYLE UTAMA ====== */
            body {
                font-family: 'Poppins', Arial, sans-serif;
                background-color: #f2f6fc;
                margin: 0;
                padding: 0;
            }

            h2 {
                text-align: center;
                background: linear-gradient(90deg, #2b7cff, #00b4ff);
                color: white;
                padding: 20px;
                margin: 0;
                font-size: 26px;
                box-shadow: 0 3px 8px rgba(0,0,0,0.1);
            }

            /* ====== KONTENER ====== */
            .container {
                max-width: 900px;
                margin: 30px auto;
                background: white;
                padding: 25px 30px;
                border-radius: 12px;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            }

            /* ====== FORM INPUT ====== */
            .form-input {
                display: flex;
                flex-wrap: wrap;
                gap: 10px;
                justify-content: center;
                margin-bottom: 20px;
            }

            .form-input input {
                padding: 10px;
                border: 1px solid #d0d0d0;
                border-radius: 6px;
                width: 180px;
                transition: all 0.2s;
            }

            .form-input input:focus {
                border-color: #2b7cff;
                box-shadow: 0 0 5px rgba(43,124,255,0.3);
                outline: none;
            }

            .form-input button {
                background-color: #2b7cff;
                color: white;
                border: none;
                padding: 10px 18px;
                border-radius: 6px;
                cursor: pointer;
                font-weight: bold;
                transition: 0.2s;
            }

            .form-input button:hover {
                background-color: #1e5edb;
            }

            /* ====== TABEL KERANJANG ====== */
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
                overflow: hidden;
                border-radius: 10px;
            }

            th, td {
                padding: 12px 15px;
                text-align: center;
            }

            th {
                background: #2b7cff;
                color: white;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                font-size: 14px;
            }

            tr:nth-child(even) {
                background-color: #f8f9fc;
            }

            tr:hover {
                background-color: #ebf3ff;
            }

            td button {
                background-color: #ff4b4b;
                color: white;
                border: none;
                padding: 6px 12px;
                border-radius: 5px;
                cursor: pointer;
                transition: 0.2s;
            }

            td button:hover {
                background-color: #d62828;
            }

            /* ====== SUBTOTAL ====== */
            .subtotal {
                text-align: right;
                font-size: 18px;
                margin-top: 25px;
                color: #333;
            }

            .subtotal span {
                font-weight: bold;
                color: #2b7cff;
            }

            /* ====== TOMBOL SIMPAN ====== */
            .btn-submit {
                display: block;
                margin: 25px auto 0 auto;
                background-color: #28a745;
                color: white;
                font-size: 16px;
                font-weight: bold;
                border: none;
                padding: 12px 25px;
                border-radius: 8px;
                cursor: pointer;
                transition: background 0.2s;
            }

            .btn-submit:hover {
                background-color: #218838;
            }

            /* ====== RESPONSIF ====== */
            @media (max-width: 768px) {
                .form-input {
                    flex-direction: column;
                    align-items: center;
                }

                .form-input input {
                    width: 80%;
                }

                table th, table td {
                    font-size: 13px;
                    padding: 10px;
                }

                .btn-submit {
                    width: 80%;
                }
            }
        </style>
    </head>
    <body>

        <h2>Kasir Coffee Temanta</h2>
    
        <div class="container">

            <div class="form-input">
                <input id="name" type="text" placeholder="Nama Barang">
                <input id="qty" type="number" value="1" min="1" placeholder="Qty">
                <input id="price" type="number" value="0" min="0" placeholder="Harga">
                <button onclick="addItem()">+ Tambah</button>
            </div>

            <table id="cart">
                <thead>
                    <tr>
                        <th>Nama Barang</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>

            <h3 class="subtotal">Subtotal: Rp <span id="subtotal">0</span></h3>

            <button class="btn-submit" onclick="submitOrder()">💾 Simpan & Cetak Struk</button>
        </div>

        <script>
            let items = [];

            function render() {
                const tbody = document.querySelector('#cart tbody');
                tbody.innerHTML = '';
                let subtotal = 0;

                items.forEach((item, i) => {
                    const total = item.qty * item.price;
                    subtotal += total;
                    tbody.innerHTML += `
                        <tr>
                            <td>${item.name}</td>
                            <td>${item.qty}</td>
                            <td>Rp ${item.price.toLocaleString()}</td>
                            <td>Rp ${(total).toLocaleString()}</td>
                            <td><button onclick="removeItem(${i})">Hapus</button></td>
                        </tr>`;
                });

                document.getElementById('subtotal').innerText = subtotal.toLocaleString();
            }

            function addItem() {
                const name = document.getElementById('name').value;
                const qty = parseInt(document.getElementById('qty').value);
                const price = parseFloat(document.getElementById('price').value);

                if (name === '' || qty <= 0 || price <= 0) {
                    alert('Masukkan data barang dengan benar!');
                    return;
                }

                items.push({name, qty, price});
                render();

                // Reset input
                document.getElementById('name').value = '';
                document.getElementById('qty').value = 1;
                document.getElementById('price').value = 0;
            }

            function removeItem(i) {
                if (confirm('Hapus item ini?')) {
                    items.splice(i, 1);
                    render();
                }
            }

            function submitOrder() {
                if (items.length === 0) return alert('Keranjang masih kosong!');

                fetch('{{ route('kasir.store') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({items})
                }).then(res => {
                    if (res.redirected) {
                        window.location = res.url;
                    }
                });
            }
        </script>
        <button onclick="window.location.href='{{ url('/') }}'" style="position: fixed; top: 20px; right: 20px; padding: 10px 15px; background: #ff0000ff; color: white; border: none; border-radius: 5px; cursor: pointer;">Kembali</button>

    </body>
    </html>
