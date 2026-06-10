<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // Mengizinkan pengisian data massal (Mass Assignment) untuk penugasan dari Editor
    protected $guarded = [];

    // Relasi kembali ke Artikel yang sedang di-review
    public function article()
    {
        return $this->belongsTo(Article::class);
    }

    // Relasi ke User (dalam hal ini sebagai Reviewer)
    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }
}