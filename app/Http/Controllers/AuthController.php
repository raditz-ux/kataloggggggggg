<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function login()
    {
        return view('login');
    }

    // Memproses data login
    public function loginProses(Request $request)
    {
        // Validasi input dasar
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        // Cek apakah user ada dan password cocok
        if ($user && Hash::check($request->password, $user->password)) {
            
            // Debugging: Munculkan data role di layar (Hapus baris ini jika sudah fix)
            // dd($user->role); 

            // Simpan data user ke dalam Session manual
            Session::put('user', $user);

            // Redirect berdasarkan role
            if ($user->role == 'admin') {
                return redirect('/admin');
            } else {
                return redirect('/');
            }
        }

        // Jika gagal, kembali ke login dengan pesan error
        return back()->with('error', 'Email atau password salah');
    }

    // Menampilkan halaman register
    public function register()
    {
        return view('register');
    }

    // Memproses pendaftaran user baru
    public function registerProses(Request $request)
    {
        // Validasi input
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'user' // Default role saat mendaftar
        ]);

        return redirect('/login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // Memproses logout
    public function logout()
    {
        // Hapus session user
        Session::forget('user');
        return redirect('/login');
    }
}