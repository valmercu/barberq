<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $credentials = [
            'email' => strtolower(trim($request->email)),
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'Email atau password salah.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->merge([
            'email' => strtolower(trim($request->email)),
            'kode_akses' => strtoupper(trim((string) $request->input('kode_akses'))),

        ]);

        $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'regex:/^[a-zA-Z\s\.\'-]+$/'],
            'email' => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6|confirmed',
            'kode_akses' => 'required|in:BARBERQ2026', // Kode rahasia khusus admin
            
        ], [
            'email.unique' => 'Email ini sudah terdaftar sebagai admin.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'kode_akses.in' => 'Kode akses admin salah!',
        ]);

        $admin = Admin::create([
            'nama' => trim($request->name),
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        // Otomatis login dan masuk ke dashboard admin setelah berhasil daftar
        Auth::login($admin);
        $request->session()->regenerate();

        return redirect()
            ->route('admin.dashboard')
            ->with('success', 'Registrasi admin berhasil! Selamat datang, ' . $admin->nama);
    }
}