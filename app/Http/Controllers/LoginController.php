<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    //register
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        // Simpan user baru ke database
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login')->with('success', 'Akun berhasil dibuat! Silakan login.');
    }

    //logout
     public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
    
    //login
    public function view() {
        return view('auth.login');
    }

    public function login(Request $request) {
        //validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);
        $credentials = ['email' => $request->email, 'password' => $request->password];

        if (Auth::attempt($credentials)) {
            // login sukses
            $request->session()->regenerate();
            $user = Auth::user();

            // arahkan berdasarkan role
            if (isset($user->role) && $user->role === 'admin') {
                return redirect('/admin');
            }
            if (isset($user->role) && $user->role === 'kasir') {
                return redirect('/kasir');
            }
            if (isset($user->role) && $user->role === 'user') {
                return redirect('/user');
            }

            // default: ke halaman utama
            return redirect()->intended('/');
        }

        // kembalikan pesan yang sesuai supaya view dapat menampilkannya
        return back()->withErrors(['email' => 'email atau password salah.'])->with('loginError', 'Email atau password salah.');
    }
}
