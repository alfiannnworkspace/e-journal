<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // Menampilkan daftar seluruh pengguna
    public function index()
    {
        // Mengurutkan berdasarkan role agar rapi (Admin -> Editor -> Reviewer -> Author)
        $users = User::orderBy('role')->get();
        return view('admin.users.index', compact('users'));
    }

    // Menyimpan akun pengurus/pengguna baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'affiliation' => 'required|string|max:255',
            'role' => 'required|in:admin,editor,reviewer,author',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'affiliation' => $request->affiliation,
            'role' => $request->role,
        ]);

        return back()->with('success', 'Akun ' . ucfirst($request->role) . ' baru berhasil ditambahkan ke dalam sistem.');
    }
}