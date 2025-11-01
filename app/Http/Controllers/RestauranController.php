<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\User;

class RestauranController extends Controller
{
    // Halaman welcome
    public function index()
    {
        return view('auth.login');
    }

    // Halaman order (form saja)
    public function order()
    {
        return view('order'); // hanya form
    }

    // Simpan data dan redirect ke tabel pesanan
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'menu' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:2048',
            'note' => 'nullable|string|max:500',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('penjualan', 'public');
        }

        Penjualan::create([
            'name' => $request->name,
            'email' => $request->email,
            'menu' => $request->menu,
            'quantity' => $request->quantity,
            'note' => $request->note,
            'photo' => $photoPath,
        ]);

        // redirect ke halaman tabel pesanan
        return redirect('/orders')->with('success', 'Pesanan berhasil dikirim!');
    }

    // Halaman tabel semua pesanan
    public function ordersTable()
    {
        $data = Penjualan::all();
        return view('orders_table', compact('data'));
    }

    // Halaman kasir: tampilkan tabel penjualan (readonly) dan form tambah
    public function kasir()
    {
        $items = Penjualan::all();
        return view('kasir', compact('items'));
    }

    // Simpan dari halaman kasir
    public function storeKasir(Request $request)
    {
        $request->validate([
            'menu' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'payment' => 'required|numeric|min:0',
        ]);

        $penjualan = Penjualan::create([
            'name' => $request->user()?->name ?? 'Kasir',
            'email' => $request->user()?->email ?? 'kasir@local',
            'menu' => $request->menu,
            'quantity' => $request->quantity,
            'note' => $request->note ?? null,
            'photo' => null,
            'price' => $request->price,
            'payment' => $request->payment,
        ]);
        return redirect()->route('kasir.receipt', $penjualan->id);
    }

    // Tampilkan receipt untuk pesanan kasir (menggunakan id penjualan)
    public function kasirReceipt($id)
    {
        $item = Penjualan::findOrFail($id);
        return view('kasir.kasir_receipt', compact('item'));
    }

    // Hapus data
    public function destroy($id)
    {
        $item = Penjualan::findOrFail($id);

        // hapus file foto jika ada
        if($item->photo){
            \Storage::delete('public/'.$item->photo);
        }

        $item->delete();
        return redirect('/orders')->with('success', 'Data berhasil dihapus!');
    }

    // Tampilkan form edit
    public function edit($id)
    {
        $item = Penjualan::findOrFail($id);
        return view('order-edit', compact('item'));
    }

    // Update data
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'menu' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'photo' => 'nullable|image|max:2048',
            'note' => 'nullable|string|max:500',
        ]);

        $item = Penjualan::findOrFail($id);

        if ($request->hasFile('photo')) {
            // hapus foto lama dulu
            if($item->photo){
                \Storage::delete('public/'.$item->photo);
            }
            $item->photo = $request->file('photo')->store('penjualan', 'public');
        }

        $item->update([
            'name' => $request->name,
            'email' => $request->email,
            'menu' => $request->menu,
            'quantity' => $request->quantity,
            'note' => $request->note,
        ]);

        return redirect('/orders')->with('success', 'Data berhasil diupdate!');
    }

    // Halaman Tentang Kami
    public function about()
    {
        return view('about'); // resources/views/about.blade.php
    }

    // Halaman Contact
public function contact()
{
    return view('contact'); // resources/views/contact.blade.php
}

    // Dashboard admin: tampilkan daftar user (admin, kasir, user)
    public function admin()
    {
        $users = User::orderBy('id','desc')->get();
        return view('admin.admin', compact('users'));
    }

    public function user()
    {
        return view('welcome');
    }
}
