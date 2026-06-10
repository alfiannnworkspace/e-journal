@extends('layouts.public')

@section('title', $query ? 'Hasil Pencarian: ' . $query : 'Semua Artikel')

@section('content')
<div class="bg-gray-50 py-10 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 mb-2">Eksplorasi Jurnal</h1>
            @if($query)
                <p class="text-gray-600">Menampilkan hasil pencarian untuk kata kunci: <span class="font-bold text-blue-600">"{{ $query }}"</span></p>
                <p class="text-sm text-gray-500 mt-1">Ditemukan {{ $articles->total() }} artikel relevan.</p>
            @else
                <p class="text-gray-600">Menampilkan seluruh arsip artikel yang telah dipublikasikan.</p>
            @endif
        </div>

        <div class="space-y-6">
            @forelse($articles as $article)
                <article class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 hover:shadow-md transition duration-200">
                    <h2 class="text-xl font-bold text-gray-900 mb-2">
                        <a href="{{ route('article.show', $article->slug) }}" class="hover:text-blue-600 transition">{{ $article->title }}</a>
                    </h2>
                    
                    <p class="text-sm font-medium text-gray-700 mb-3">{{ $article->author->name }} <span class="text-gray-400 font-normal">({{ $article->author->affiliation }})</span></p>
                    
                    <p class="text-sm text-gray-600 line-clamp-2 leading-relaxed mb-4">{{ $article->abstract }}</p>
                    
                    <div class="flex flex-wrap gap-2 mb-4">
                        @foreach(array_slice(explode(',', $article->keywords), 0, 3) as $keyword)
                            <span class="bg-blue-50 text-blue-700 px-2 py-0.5 rounded text-xs font-medium">{{ trim($keyword) }}</span>
                        @endforeach
                        @if(count(explode(',', $article->keywords)) > 3)
                            <span class="text-xs text-gray-400">...</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-50 pt-4">
                        <div class="text-xs text-gray-500">
                            @if($article->issue)
                                Vol. {{ $article->issue->volume }} No. {{ $article->issue->number }} ({{ $article->issue->year }})
                            @endif
                        </div>
                        <a href="{{ route('article.show', $article->slug) }}" class="text-sm font-semibold text-blue-600 hover:text-blue-800">Lihat Detail &rarr;</a>
                    </div>
                </article>
            @empty
                <div class="text-center py-16 bg-white rounded-2xl border border-gray-100">
                    <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <h3 class="text-lg font-medium text-gray-900">Artikel Tidak Ditemukan</h3>
                    <p class="text-sm text-gray-500 mt-1">Coba gunakan kata kunci lain atau periksa ejaan Anda.</p>
                    <a href="{{ route('search') }}" class="mt-4 inline-block text-sm font-medium text-blue-600 hover:text-blue-700">Tampilkan semua artikel</a>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>

    </div>
</div>
@endsection