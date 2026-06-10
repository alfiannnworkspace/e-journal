@extends('layouts.public')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<div class="bg-blue-900 py-16 sm:py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')] opacity-20"></div>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        <h1 class="text-3xl sm:text-5xl font-extrabold text-white mb-6 tracking-tight">Menjelajahi Batas Ilmu Pengetahuan</h1>
        <p class="text-lg text-blue-200 max-w-2xl mx-auto mb-8 leading-relaxed">Jurnal ilmiah akses terbuka peer-reviewed yang menerbitkan artikel penelitian komprehensif di bidang teknologi, pendidikan, dan sains multidisiplin.</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('author.submit') }}" class="bg-white text-blue-900 font-bold px-6 py-3 rounded-lg shadow-lg hover:bg-gray-50 transition">Kirim Naskah</a>
            <a href="{{ route('archive') }}" class="border border-blue-400 text-white font-bold px-6 py-3 rounded-lg hover:bg-blue-800 transition">Lihat Edisi Terkini</a>
        </div>
    </div>
</div>

<!-- Daftar Artikel Terbaru -->
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h2 class="text-2xl font-bold text-gray-900 mb-8 border-b border-gray-200 pb-4">Terbitan Artikel Terbaru</h2>

    <div class="space-y-8">
        @forelse($latestArticles as $article)
            <article class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-200">
                <div class="flex flex-col sm:flex-row sm:justify-between sm:items-start mb-2">
                    @if($article->issue)
                        <span class="text-xs font-bold text-blue-600 bg-blue-50 px-2 py-1 rounded">Vol. {{ $article->issue->volume }} No. {{ $article->issue->number }} ({{ $article->issue->year }})</span>
                    @endif
                    <span class="text-xs text-gray-500 mt-2 sm:mt-0">{{ $article->updated_at->format('d M Y') }}</span>
                </div>
                
                <h3 class="text-xl font-bold text-gray-900 mt-2 mb-1">
                    <!-- Link menuju ke halaman detail artikel berdasarkan slug -->
                    <a href="{{ route('article.show', $article->slug) }}" class="hover:text-blue-600 transition">{{ $article->title }}</a>
                </h3>
                
                <p class="text-sm font-medium text-gray-700 mb-3">{{ $article->author->name }} <span class="text-gray-400 font-normal">({{ $article->author->affiliation }})</span></p>
                
                <p class="text-sm text-gray-600 line-clamp-3 leading-relaxed mb-4">{{ $article->abstract }}</p>
                
                <div class="flex items-center justify-between border-t border-gray-50 pt-4 mt-2">
                    <div class="flex space-x-3 text-xs text-gray-500 font-medium">
                        <span>👁 {{ $article->views }} Views</span>
                        <span>⬇ {{ $article->downloads }} Downloads</span>
                    </div>
                    <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Baca Selengkapnya &rarr;</a>
                </div>
            </article>
        @empty
            <div class="text-center py-12 bg-white rounded-2xl border border-gray-100">
                <svg class="w-12 h-12 text-gray-300 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10l6 6v10a2 2 0 01-2 2z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M14 4v5h5M10 12h4m-4 4h2"></path></svg>
                <h3 class="text-lg font-medium text-gray-900">Belum Ada Artikel</h3>
                <p class="text-sm text-gray-500 mt-1">Belum ada artikel yang diterbitkan untuk saat ini.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection