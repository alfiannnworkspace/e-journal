<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\Models\Topic;
use App\Events\ArticleSubmitted;  

class ArticleController extends Controller
{
    // Menampilkan riwayat artikel milik Author yang sedang login
    public function index()
    {
        $articles = Article::where('author_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->get();

        return view('author.history', compact('articles'));
    }

    // Menampilkan form submission artikel baru
    public function create()
    {
        $topics = Topic::all(); // Ambil semua topik dari database
        return view('author.submit', compact('topics'));
    }

    // Memproses penyimpanan artikel baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'abstract' => 'required|string',
            'keywords' => 'required|string|max:255',
            'file' => 'required|mimes:pdf|max:10240', // Maksimal 10MB dan harus PDF
        ]);

        // Penanganan file upload PDF
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            // Membuat nama unik file: timestamp_slug-judul.pdf
            $filename = time() . '_' . Str::slug(Str::words($request->title, 5)) . '.' . $file->getClientOriginalExtension();
            // Menyimpan file ke folder storage/app/public/manuscripts
            $filePath = $file->storeAs('manuscripts', $filename, 'public');
        }

        // Simpan data ke tabel articles
        $article = Article::create([
            'author_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . rand(1000, 9999), // Slug unik untuk SEO URL
            'abstract' => $request->abstract,
            'keywords' => $request->keywords,
            'file_path' => $filePath,
            'status' => 'pending', // Status awal masuk ke sistem
        ]);

        // Pemicu Real-Time: Siarkan bahwa ada artikel baru!
        event(new ArticleSubmitted($article));
        
        return redirect()->route('author.history')->with('success', 'Artikel berhasil dikirim dan sedang menunggu pemeriksaan editor.');
    }
}