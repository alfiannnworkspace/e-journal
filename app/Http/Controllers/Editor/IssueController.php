<?php

namespace App\Http\Controllers\Editor;

use App\Http\Controllers\Controller;
use App\Models\Issue;
use Illuminate\Http\Request;

class IssueController extends Controller
{
    // Menampilkan daftar Issue / Edisi
    public function index()
    {
        $issues = Issue::orderBy('year', 'desc')->orderBy('volume', 'desc')->orderBy('number', 'desc')->get();
        return view('editor.issues.index', compact('issues'));
    }

    // Menyimpan Issue baru
    public function store(Request $request)
    {
        $request->validate([
            'volume' => 'required|integer',
            'number' => 'required|integer',
            'year' => 'required|integer|digits:4',
        ]);

        Issue::create([
            'volume' => $request->volume,
            'number' => $request->number,
            'year' => $request->year,
            'is_published' => true, // Langsung kita set true untuk penyederhanaan
        ]);

        return back()->with('success', 'Edisi/Volume baru berhasil ditambahkan.');
    }
}