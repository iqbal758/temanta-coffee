<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir.index');
    }

    public function store(Request $request)
    {
        $items = $request->items;
        $subtotal = 0;

        foreach ($items as $item) {
            $subtotal += $item['qty'] * $item['price'];
        }

        $invoice = 'INV-' . time();

        $order = Order::create([
            'invoice_no' => $invoice,
            'subtotal' => $subtotal,
            'tax' => 0,
            'total' => $subtotal,
            'payment_method' => 'Tunai'
        ]);

        foreach ($items as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'name' => $item['name'],
                'qty' => $item['qty'],
                'price' => $item['price'],
                'total' => $item['qty'] * $item['price']
            ]);
        }

        return redirect()->route('kasir.receipt', $order->id);
    }

    public function receipt(Order $order)
    {
        $order->load('items');
        return view('kasir.kasir.receipt', compact('order'));
    }
}
