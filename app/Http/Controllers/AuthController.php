<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // =========================================
    // 1. MENAMPILKAN HALAMAN REGISTER
    // =========================================
    public function showRegister()
    {
        return view('auth.register');
    }


    // =========================================
    // 2. MEMPROSES PENDAFTARAN PENGGUNA
    // =========================================
    public function register(Request $request)
    {
        // Validasi data
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|unique:users,username',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Menyimpan data pengguna
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'operator',
        ]);

        // Kembali ke halaman Register
        return redirect('/register')
            ->with('success', 'Registrasi berhasil. Silakan Login.');
    }


    // =========================================
    // 3. MENAMPILKAN HALAMAN LOGIN
    // =========================================
    public function showLogin()
    {
        return view('auth.login');
    }


    // =========================================
    // 4. MEMPROSES LOGIN PENGGUNA
    // =========================================
    public function login(Request $request)
    {
        // Validasi input Login
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        // Memeriksa username dan password
        if (Auth::attempt($credentials)) {

            // Memperbarui session
            $request->session()->regenerate();

            // Mengarahkan pengguna ke Dashboard
            return redirect('/');
        }

        // Jika Login gagal
        return back()->withErrors([
            'username' => 'Username atau password salah.',
        ])->onlyInput('username');
    }


    // =========================================
    // 5. MEMPROSES LOGOUT PENGGUNA
    // =========================================
    public function logout(Request $request)
    {
        // Mengakhiri autentikasi pengguna
        Auth::logout();

        // Menghapus session
        $request->session()->invalidate();

        // Membuat token session baru
        $request->session()->regenerateToken();

        // Mengarahkan pengguna ke halaman Login
        return redirect('/login');
    }

}
