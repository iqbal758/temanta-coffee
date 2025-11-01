<!DOCTYPE html>
<html>
<head>
    <title>Struk Kasir</title>
    <style>
        body { font-family: monospace; font-size: 12px; }
        .receipt { width: 280px; margin: auto; }
        .center { text-align: center; }
        table { width: 100%; }
        td { padding: 2px 0; }
        hr { border-top: 1px dashed #000; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
<div class="receipt">
    <div class="center">
        <h3>Temanta Coffee</h3>
        <p>Jl. Jeruk Manis 3</p>
        <hr>
    </div>

    <p>Invoice: {{ $order->invoice_no }}</p>
    <p>Tanggal: {{ $order->created_at->format('d-m-Y H:i') }}</p>
    <hr>

    <table>
        @foreach($order->items as $item)
            <tr>
                <td>{{ $item->name }}</td>
                <td>{{ $item->qty }}x</td>
                <td style="text-align:right">{{ number_format($item->total,2) }}</td>
            </tr>
        @endforeach
    </table>

    <hr>
    <p style="text-align:right">Total: <strong>{{ number_format($order->total,2) }}</strong></p>

    <div class="center">
        <p>Terima kasih!</p>
    </div>

    <div class="no-print center">
        <button onclick="window.print()">Cetak Struk</button>
        <a href="{{ route('kasir.index') }}">Kembali</a>
    </div>
</div>
</body>
</html>
