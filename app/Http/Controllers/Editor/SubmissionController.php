<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\User;
use App\Models\Issue;
use App\Models\Review;
use Illuminate\Http\Request;

class SubmissionController extends Controller
{
    // Menampilkan semua artikel yang masuk
    public function index()
    {
        $articles = Article::with('author')->orderBy('created_at', 'desc')->get();
        return view('editor.submissions.index', compact('articles'));
    }

    // Menampilkan detail artikel dan form untuk assign reviewer
    public function show(Article $article)
    {
        $reviewers = User::where('role', 'reviewer')->get();
        $reviews = Review::with('reviewer')->where('article_id', $article->id)->get();
        
        // Ambil data Issue untuk pilihan saat publish
        $issues = Issue::orderBy('year', 'desc')->orderBy('volume', 'desc')->get();

        return view('editor.submissions.show', compact('article', 'reviewers', 'reviews', 'issues'));
    }

    // Fungsi Utama Eksekusi Keputusan Editor yang terhubung ke Form
    public function finalDecision(Request $request, Article $article)
    {
        $request->validate([
            'decision' => 'required|in:accepted,rejected',
            'issue_id' => 'required_if:decision,accepted|nullable|exists:issues,id',
        ]);

        if ($request->decision === 'accepted') {
            $article->update([
                'status' => 'published', // Mengubah status menjadi published sesuai alur asli Anda
                'issue_id' => $request->issue_id
            ]);
            $pesan = 'Artikel berhasil DIPUBLIKASIKAN ke dalam edisi yang dipilih.';
        } else {
            $article->update([
                'status' => 'rejected'
            ]);
            $pesan = 'Artikel telah DITOLAK (Rejected).';
        }

        // 🔥 SEKARANG SINYAL SUDAH DITANAM DI SINI! KABARKAN AUTHOR SECARA REAL-TIME!
        event(new \App\Events\ArticleDecisionMade($article));

        return back()->with('success', $pesan);
    }

    // Memproses penugasan Reviewer
    public function assignReviewer(Request $request, Article $article)
    {
        $request->validate([
            'reviewer_id' => 'required|exists:users,id',
        ]);

        // Cek apakah reviewer ini sudah ditugaskan untuk artikel yang sama
        $exists = Review::where('article_id', $article->id)
                        ->where('reviewer_id', $request->reviewer_id)
                        ->exists();

        if ($exists) {
            return back()->with('error', 'Reviewer tersebut sudah ditugaskan untuk artikel ini.');
        }

        // Buat record di tabel reviews
        $review = Review::create([
            'article_id' => $article->id,
            'reviewer_id' => $request->reviewer_id,
            'status' => 'assigned',
            'round' => 1,
        ]);

        // 🔥 TEMBAKKAN SINYAL REAL-TIME KE REVIEWER TERPILIH!
        event(new \App\Events\ReviewAssigned($review));

        // Ubah status artikel menjadi 'in_review' jika sebelumnya 'pending'
        if ($article->status === 'pending') {
            $article->update(['status' => 'in_review']);
        }

        return back()->with('success', 'Reviewer berhasil ditugaskan. Status artikel kini menjadi In Review.');
    }
}