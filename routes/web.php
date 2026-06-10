<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Author\ArticleController;
use App\Http\Controllers\Editor\SubmissionController;
use App\Http\Controllers\Reviewer\ReviewTaskController;
use App\Http\Controllers\Editor\IssueController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController;
use App\Events\ArticleSubmitted;
use App\Models\Article;

// Rute Halaman Publik & Navigasi Utama
Route::get('/', [PublicController::class, 'index'])->name('home');
Route::get('/search', [PublicController::class, 'search'])->name('search');
Route::get('/archive', [PublicController::class, 'archive'])->name('archive');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/guidelines', [PublicController::class, 'guidelines'])->name('guidelines');
Route::get('/editorial-team', function () { return view('public.editorial'); })->name('editorial');

// Tambahkan dua rute baru ini untuk mengatasi error navigasi
Route::get('/focus-and-scope', [PublicController::class, 'focusScope'])->name('focus-scope');
Route::get('/publication-ethics', [PublicController::class, 'publicationEthics'])->name('publication-ethics');

Route::get('/article/{slug}', [PublicController::class, 'showArticle'])->name('article.show');
Route::get('/article/{slug}/download', [PublicController::class, 'downloadArticle'])->name('article.download');


// Rute Autentikasi (Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    
    // Tambahan Rute Registrasi
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- GRUP RUTE DASHBOARD MULTI-ROLE ---

// 1. Admin Area
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/dashboard/topics', [DashboardController::class, 'storeTopic'])->name('admin.topics.store');

    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
});

// 2. Editor Area
Route::middleware(['auth', 'role:editor'])->prefix('editor')->group(function () {
    Route::get('/dashboard', function () {
        return 'editor.submissions.index';
    });
    Route::get('/submissions', [SubmissionController::class, 'index'])->name('editor.submissions.index');
    Route::get('/submissions/{article}', [SubmissionController::class, 'show'])->name('editor.submissions.show');
    Route::post('/submissions/{article}/assign', [SubmissionController::class, 'assignReviewer'])->name('editor.submissions.assign');

    Route::get('/issues', [IssueController::class, 'index'])->name('editor.issues.index');
    Route::post('/issues', [IssueController::class, 'store'])->name('editor.issues.store');
    Route::post('/submissions/{article}/decision', [SubmissionController::class, 'finalDecision'])->name('editor.submissions.decision');

    // Pastikan ini berada di dalam grup middleware auth dan peran editor
    Route::post('/editor/submissions/{article}/assign', [App\Http\Controllers\Editor\SubmissionController::class, 'assignReviewer'])->name('editor.submissions.assign');

    // Rute untuk keputusan akhir (accept/reject) artikel
    Route::post('/editor/submissions/{article}/decision', [App\Http\Controllers\Editor\SubmissionController::class, 'finalDecision'])->name('editor.submissions.decision');
});

// 3. Reviewer Area
Route::middleware(['auth', 'role:reviewer'])->prefix('reviewer')->group(function () {
    Route::get('/dashboard', function () {
        return 'reviewer.tasks.index';
    });
    Route::get('/tasks', [ReviewTaskController::class, 'index'])->name('reviewer.tasks.index');
    Route::get('/tasks/{review}', [ReviewTaskController::class, 'show'])->name('reviewer.tasks.show');
    Route::post('/tasks/{review}', [ReviewTaskController::class, 'submitReview'])->name('reviewer.tasks.submit');
});

// 4. Author Area
Route::middleware(['auth', 'role:author'])->prefix('author')->group(function () {
    Route::get('/dashboard', function () {
        return 'author.history';
    });
    Route::get('/articles', [ArticleController::class, 'index'])->name('author.history');
    Route::get('/articles/submit', [ArticleController::class, 'create'])->name('author.submit');
    Route::post('/articles/submit', [ArticleController::class, 'store']);
});
