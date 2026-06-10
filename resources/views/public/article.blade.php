@extends('layouts.public')

@section('title', $article->title)

@section('meta_description', Str::limit(strip_tags($article->abstract), 155))
@section('meta_keywords', $article->keywords)
@section('meta_author', $article->author->name)
@section('og_type', 'article')

@section('og_image')
    @if($article->issue && $article->issue->cover_image)
        <meta property="og:image" content="{{ asset('storage/' . $article->issue->cover_image) }}">
        <meta name="twitter:image" content="{{ asset('storage/' . $article->issue->cover_image) }}">
    @else
        <meta property="og:image" content="{{ asset('images/default-share-cover.jpg') }}">
        <meta name="twitter:image" content="{{ asset('images/default-share-cover.jpg') }}">
    @endif
@endsection

@section('content')
<div class="bg-gray-50 py-10 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <nav class="mb-6 text-sm">
            <ol class="list-none p-0 inline-flex text-gray-500">
                <li class="flex items-center">
                    <a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a>
                    <svg class="w-3 h-3 mx-2" fill="currentColor" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/></svg>
                </li>
                <li class="flex items-center">
                    <a href="#" class="hover:text-blue-600">Artikel</a>
                    <svg class="w-3 h-3 mx-2" fill="currentColor" viewBox="0 0 320 512"><path d="M285.476 272.971L91.132 467.314c-9.373 9.373-24.569 9.373-33.941 0l-22.667-22.667c-9.357-9.357-9.375-24.522-.04-33.901L188.505 256 34.484 101.255c-9.335-9.379-9.317-24.544.04-33.901l22.667-22.667c9.373-9.373 24.569-9.373 33.941 0L285.475 239.03c9.373 9.372 9.373 24.568.001 33.941z"/></svg>
                </li>
                <li class="text-gray-800 font-semibold truncate w-48 sm:w-auto" title="{{ $article->title }}">
                    {{ $article->title }}
                </li>
            </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                <article class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-4">{{ $article->title }}</h1>
                    
                    <div class="mb-8 pb-6 border-b border-gray-100">
                        <p class="text-lg font-medium text-blue-700">{{ $article->author->name }}</p>
                        <p class="text-sm text-gray-500">{{ $article->author->affiliation }}</p>
                    </div>

                    <h3 class="text-lg font-bold text-gray-900 mb-3">Abstrak</h3>
                    <div class="prose max-w-none text-gray-700 text-justify leading-relaxed mb-8">
                        <p>{{ $article->abstract }}</p>
                    </div>

                    <h3 class="text-md font-bold text-gray-900 mb-2">Kata Kunci</h3>
                    <div class="flex flex-wrap gap-2">
                        @foreach(explode(',', $article->keywords) as $keyword)
                            <span class="bg-gray-100 text-gray-700 px-3 py-1 rounded-full text-xs font-medium">{{ trim($keyword) }}</span>
                        @endforeach
                    </div>
                </article>
            </div>

            <div class="space-y-6">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 border-t-4 border-t-blue-600">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4">Unduh Dokumen</h3>
                    <p class="text-xs text-gray-500 mb-4">Akses teks lengkap artikel dalam format PDF secara gratis (Open Access).</p>
                    
                    <a href="{{ route('article.download', $article->slug) }}" class="flex items-center justify-center space-x-2 w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-xl shadow-sm hover:shadow-md transition duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span>Download PDF</span>
                    </a>
                </div>

                <div class="mt-8 bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h3 class="text-sm font-bold text-gray-900 mb-3">Cara Mengutip Artikel Ini (APA Style):</h3>
                    <div class="p-4 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 font-mono">
                        {{ $article->author->name }}. ({{ $article->issue ? $article->issue->year : date('Y') }}). {{ $article->title }}. <i>Open Journal Portal, {{ $article->issue ? $article->issue->volume : '' }}</i>({{ $article->issue ? $article->issue->number : '' }}).
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 border-b border-gray-100 pb-2">Informasi Artikel</h3>
                    
                    <dl class="space-y-4 text-sm">
                        <div>
                            <dt class="text-gray-500 text-xs">Diterbitkan pada</dt>
                            <dd class="font-medium text-gray-900">{{ $article->updated_at->format('d F Y') }}</dd>
                        </div>
                        
                        @if($article->issue)
                        <div>
                            <dt class="text-gray-500 text-xs">Bagian Dari</dt>
                            <dd class="font-medium text-blue-600">
                                <a href="#" class="hover:underline">Volume {{ $article->issue->volume }} No. {{ $article->issue->number }} ({{ $article->issue->year }})</a>
                            </dd>
                        </div>
                        @endif

                        @if($article->doi)
                        <div>
                            <dt class="text-gray-500 text-xs">DOI (Digital Object Identifier)</dt>
                            <dd class="font-medium text-blue-600">
                                <a href="https://doi.org/{{ $article->doi }}" target="_blank" class="hover:underline">{{ $article->doi }}</a>
                            </dd>
                        </div>
                        @endif
                    </dl>
                </div>

                <div class="bg-slate-900 p-6 rounded-2xl shadow-sm text-white">
                    <h3 class="text-sm font-bold text-slate-300 uppercase tracking-wider mb-4 border-b border-slate-700 pb-2">Metrik Akses</h3>
                    <div class="grid grid-cols-2 gap-4 text-center">
                        <div>
                            <span class="block text-2xl font-bold text-blue-400">{{ $article->views }}</span>
                            <span class="text-xs text-slate-400">Kali Dilihat</span>
                        </div>
                        <div>
                            <span class="block text-2xl font-bold text-emerald-400">{{ $article->downloads }}</span>
                            <span class="text-xs text-slate-400">Kali Diunduh</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection