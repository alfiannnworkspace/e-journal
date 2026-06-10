<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Topic; // Tambahkan ini
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung statistik asli dari database
        $totalUsers = User::count();
        $publishedArticles = Article::where('status', 'published')->count();
        $totalSubmissions = Article::count();
        $pendingReviews = Article::where('status', 'in_review')->count();

        // Ambil daftar topik untuk ditampilkan di tabel Admin
        $topics = Topic::all();

        // Mengirim data ke halaman view
        return view('admin.dashboard', compact('totalUsers', 'publishedArticles', 'totalSubmissions', 'pendingReviews', 'topics'));    
    }

    // Fungsi untuk memproses penambahan topik baru dari form UI
    public function storeTopic(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:topics,name'
        ]);

        Topic::create(['name' => $request->name]);

        return back()->with('success', 'Kategori/Topik jurnal baru berhasil ditambahkan!');
    }
}