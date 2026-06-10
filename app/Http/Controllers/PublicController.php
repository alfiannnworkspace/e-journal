<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Issue;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Menampilkan Halaman Utama (Home)
    public function index()
    {
        // Mengambil 5 artikel terbaru yang sudah berstatus 'published'
        $latestArticles = Article::with(['author', 'issue'])
                            ->where('status', 'published')
                            ->orderBy('created_at', 'desc')
                            ->take(5)
                            ->get();

        return view('public.home', compact('latestArticles'));
    }

    // Menampilkan Halaman Detail Artikel
    public function showArticle($slug)
    {
        // Mencari artikel berdasarkan slug SEO-friendly
        $article = Article::with(['author', 'issue'])
                    ->where('slug', $slug)
                    ->where('status', 'published')
                    ->firstOrFail();

        // Menambah jumlah views (dilihat) setiap kali halaman dibuka
        $article->increment('views');

        return view('public.article', compact('article'));
    }

    // Menangani proses unduh file dan menghitung metrik
    public function downloadArticle($slug)
    {
        $article = Article::where('slug', $slug)
                    ->where('status', 'published')
                    ->firstOrFail();

        // Tambah jumlah hitungan unduhan
        $article->increment('downloads');

        // Mengatur nama file saat diunduh pengguna agar lebih rapi (SEO friendly)
        $downloadName = $article->slug . '.pdf';

        // Mengembalikan respons file untuk diunduh dari folder storage/app/public
        return response()->download(storage_path('app/public/' . $article->file_path), $downloadName);
    }

    // Menangani fitur pencarian artikel
    public function search(Request $request)
    {
        $query = $request->input('q');

        // Memulai query builder untuk artikel yang sudah rilis
        $articlesQuery = Article::with(['author', 'issue'])->where('status', 'published');

        if ($query) {
            // Logika pencarian multi-kolom dan relasi
            $articlesQuery->where(function ($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('abstract', 'like', "%{$query}%")
                  ->orWhere('keywords', 'like', "%{$query}%")
                  // Mencari berdasarkan nama penulis di tabel relasi users
                  ->orWhereHas('author', function ($authorQuery) use ($query) {
                      $authorQuery->where('name', 'like', "%{$query}%");
                  });
            });
        }

        // Menampilkan 10 hasil per halaman
        $articles = $articlesQuery->orderBy('created_at', 'desc')->paginate(10);

        // Menambahkan parameter query ke link pagination agar tidak hilang saat pindah halaman
        $articles->appends(['q' => $query]);

        return view('public.search', compact('articles', 'query'));
    }

    public function archive()
    {
        $issues = Issue::withCount(['articles' => function ($query) {
            $query->where('status', 'published');
        }])->orderBy('year', 'desc')->orderBy('volume', 'desc')->orderBy('number', 'desc')->get();
        
        return view('public.archive', compact('issues'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function guidelines()
    {
        return view('public.guidelines');
    }

    public function focusScope()
    {
        return view('public.focus_scope');
    }

    public function publicationEthics()
    {
        return view('public.ethics');
    }
}