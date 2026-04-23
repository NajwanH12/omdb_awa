<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Services\AuthService;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    protected $authService;

    // Constructor untuk menghubungkan Controller dengan AuthService
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    // Menampilkan halaman Login
    public function index()
    {
        return view('auth.login');
    }

    // Menampilkan halaman Register
    public function register()
    {
        return view('auth.register');
    }

    // Proses Registrasi User Baru
    public function register_process(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->letters()
            ]
        ]);

        try {
            $response = $this->authService->register($validated);

            if (!$response) {
                return redirect()->back()->with('error', 'Registrasi gagal, coba lagi.');
            }

            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');

        } catch (\Throwable $th) {
            Log::error('Register Error: ' . $th->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan pada sistem.');
        }
    }

    // Proses Login User
    public function login_process(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('dashboard')->with('success', 'Selamat datang kembali!');
        }

        return redirect()->back()->with('error', 'Email atau password salah.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('success', 'Berhasil logout.');
    }
}