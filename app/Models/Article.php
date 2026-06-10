<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    use HasFactory;

    // Mengizinkan pengisian data massal (Mass Assignment)
    protected $guarded = []; 

    // Relasi ke User (Penulis)
    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    // Relasi ke Issue (Edisi Publikasi)
    public function issue()
    {
        return $this->belongsTo(Issue::class);
    }
}