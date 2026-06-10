<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewTaskController extends Controller
{
    // Menampilkan daftar naskah yang ditugaskan ke reviewer ini
    public function index()
    {
        $reviews = Review::with('article')
                    ->where('reviewer_id', Auth::id())
                    ->orderBy('created_at', 'desc')
                    ->get();
                    
        return view('reviewer.tasks.index', compact('reviews'));
    }

    // Menampilkan detail penugasan dan form penilaian
    public function show(Review $review)
    {
        // Pastikan reviewer hanya bisa membuka tugasnya sendiri
        if ($review->reviewer_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        // Ubah status menjadi in_progress jika baru pertama kali dibuka
        if ($review->status === 'assigned') {
            $review->update(['status' => 'in_progress']);
        }

        return view('reviewer.tasks.show', compact('review'));
    }

    // Menyimpan hasil review
    public function submitReview(Request $request, Review $review)
    {
        if ($review->reviewer_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'recommendation' => 'required|in:accept,revision,resubmit,reject',
            'notes_to_author' => 'required|string',
            'notes_to_editor' => 'nullable|string',
            'reviewer_file' => 'nullable|mimes:pdf|max:10240',
        ]);

        $filePath = $review->reviewer_file_path;

        // Jika reviewer mengunggah file revisi/corat-coret
        if ($request->hasFile('reviewer_file')) {
            $file = $request->file('reviewer_file');
            $filename = time() . '_review_' . $review->article_id . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('reviews', $filename, 'public');
        }

        $review->update([
            'recommendation' => $request->recommendation,
            'notes_to_author' => $request->notes_to_author,
            'notes_to_editor' => $request->notes_to_editor,
            'reviewer_file_path' => $filePath,
            'status' => 'completed',
        ]);

        // 🔥 TEMBAKKAN SINYAL REAL-TIME KE MEJA EDITOR!
        event(new \App\Events\ReviewSubmitted($review));

        return redirect()->route('reviewer.tasks.index')->with('success', 'Hasil penilaian berhasil dikirim ke Editor.');
    }
}