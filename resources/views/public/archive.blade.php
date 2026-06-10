@extends('layouts.public')
@section('title', 'Arsip dan Edisi')
@section('content')
<div class="max-w-6xl mx-auto px-4 py-12">
    <h1 class="text-3xl font-bold mb-6">Arsip Terbitan</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($issues as $issue)
            <div class="bg-white p-6 border border-gray-200 rounded-xl shadow-sm">
                <h3 class="text-xl font-bold">Volume {{ $issue->volume }}, Nomor {{ $issue->number }}</h3>
                <p class="text-gray-500 mb-4">Tahun Terbit: {{ $issue->year }}</p>
                <p class="text-sm font-medium text-blue-600">{{ $issue->articles_count }} Artikel Terpublikasi</p>
            </div>
        @endforeach
    </div>
</div>
@endsection