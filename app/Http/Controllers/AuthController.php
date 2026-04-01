<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --- AUTH UMUM (Login & Register Peminjam) ---

    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            
            if (in_array($user->role, ['administrator', 'petugas'])) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('peminjam.dashboard');
        }

        return back()->withErrors(['username' => 'Username atau password salah.']);
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $request->validate([
            'username'    => 'required|unique:users,username',
            'password'    => 'required|min:5',
            'email'       => 'required|email|unique:users,email',
            'namaLengkap' => 'required',
            'alamat'      => 'required',
        ]);

        User::create([
            'username'    => $request->username,
            'password'    => Hash::make($request->password),
            'email'       => $request->email,
            'namaLengkap' => $request->namaLengkap,
            'alamat'      => $request->alamat,
            'role'        => 'peminjam', 
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    public function logout(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // --- FITUR MANAJEMEN USER (KHUSUS ADMINISTRATOR) ---

    // Arahkan "Kelola Pengguna" langsung ke halaman form register
    public function indexUser() {
        if (Auth::user()->role !== 'administrator') {
            abort(403);
        }
        return redirect()->route('admin.users.create');
    }

    // Tampilkan view register yang sama untuk Admin
    public function showRegisterPetugas() {
        if (Auth::user()->role !== 'administrator') {
            abort(403);
        }
        return view('auth.register'); 
    }

    // Simpan data Petugas/Admin lalu balik ke Dashboard
    public function storePetugas(Request $request) {
        if (Auth::user()->role !== 'administrator') {
            abort(403);
        }

        $request->validate([
            'username'    => 'required|unique:users,username',
            'password'    => 'required|min:5',
            'email'       => 'required|email|unique:users,email',
            'namaLengkap' => 'required',
            'alamat'      => 'required',
            'role'        => 'required|in:administrator,petugas',
        ]);

        User::create([
            'username'    => $request->username,
            'password'    => Hash::make($request->password),
            'email'       => $request->email,
            'namaLengkap' => $request->namaLengkap,
            'alamat'      => $request->alamat,
            'role'        => $request->role,
        ]);

        // Setelah simpan, balik lagi ke Dashboard Admin
        return redirect()->route('admin.dashboard')->with('success', 'Akun ' . $request->role . ' berhasil dibuat!');
    }
}