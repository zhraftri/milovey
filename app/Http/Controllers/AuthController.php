<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    // ===== VIEW =====
    public function showLoginSiswa() {
        return view('pages.auth.login-siswa');
    }

    public function showLoginAdmin() {
        return view('pages.auth.login-admin');
    }

    public function showRegister() {
        return view('pages.auth.register');
    }

    // ===== REDIRECT SESUAI ROLE =====
    private function redirectByRole()
    {
        $user = Auth::user();

        return match ($user->role) {
            'siswa' => redirect()->route('dashboard.siswa'),
            'admin' => redirect()->route('dashboard.admin'),
            'super_admin' => redirect()->route('dashboard.super'),
            default => abort(403),
        };
    }

    // ===== LOGIN SISWA =====
    public function loginSiswa(Request $request)
    {
        $request->validate([
            'login' => 'required', // email atau nisn
            'password' => 'required',
        ]);

        $login = $request->input('login');

        $credentials = [
            filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'nisn' => $login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->filled('remember'))) {

            if (auth()->user()->role !== 'siswa') {
                Auth::logout();
                return back()->withErrors([
                    'login' => 'Akun ini bukan siswa'
                ]);
            }

            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()->withErrors([
            'login' => 'Data login tidak tersedia.'
        ]);
    }

    // ===== LOGIN ADMIN =====
    public function loginAdmin(Request $request)
    {
        $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        if (Auth::attempt([
            'username' => $request->username,
            'password' => $request->password,
        ])) {

            if (!in_array(auth()->user()->role, ['admin', 'super_admin'])) {
                Auth::logout();
                return back()->withErrors([
                    'username' => 'Bukan akun admin'
                ]);
            }

            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return back()->withErrors([
            'username' => 'Username atau password salah'
        ]);
    }

    // ===== REGISTER SISWA =====
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'nisn' => 'required|unique:users,nisn',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'nisn' => $request->nisn,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        return redirect('/login-siswa')->with('success','Akun berhasil dibuat');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}