<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // --------------------------------------------------------
    // FUNGSI HELPER: Penentu Arah Halaman Berdasarkan Jabatan
    // --------------------------------------------------------
    private function redirectUserBasedOnRole($role)
    {
        return match($role) {
            'admin' => redirect()->route('admin.dashboard'),       // Admin langsung ke Kelola Pengguna
            'editor' => redirect()->route('editor.submissions.index'), // Editor ke Daftar Naskah
            'reviewer' => redirect()->route('reviewer.tasks.index'),   // Reviewer ke Tugas Penilaian
            'author' => redirect()->route('author.history'),           // Author ke Riwayat Naskah
            default => redirect()->route('home'),
        };
    }

    // --------------------------------------------------------
    // LOGIKA LOGIN
    // --------------------------------------------------------
    public function showLoginForm()
    {
        // Cegah user yang sudah login untuk membuka halaman login lagi
        if (Auth::check()) {
            return $this->redirectUserBasedOnRole(Auth::user()->role);
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            // Arahkan ke rute spesifik menggunakan fungsi helper
            return $this->redirectUserBasedOnRole(Auth::user()->role);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // --------------------------------------------------------
    // LOGIKA REGISTRASI (KHUSUS AUTHOR)
    // --------------------------------------------------------
    public function showRegisterForm()
    {
        // Cegah user yang sudah login untuk membuka form registrasi
        if (Auth::check()) {
            return $this->redirectUserBasedOnRole(Auth::user()->role);
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'affiliation' => 'required|string|max:255',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'affiliation' => $request->affiliation,
            'role' => 'author', // Otomatis menjadi Author
        ]);

        // Langsung loginkan user setelah berhasil mendaftar
        Auth::login($user);

        // Arahkan otomatis ke halaman author
        return $this->redirectUserBasedOnRole($user->role)->with('success', 'Registrasi berhasil. Selamat datang!');
    }

    // --------------------------------------------------------
    // LOGIKA LOGOUT
    // --------------------------------------------------------
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/login');
    }
}