@extends('layouts.dashboard')

@section('title', 'Dashboard Admin')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
    <h1 class="text-2xl font-bold text-gray-900 mb-2">Selamat Datang di Panel Administrator</h1>
    <p class="text-gray-600">Melalui halaman ini, Anda memiliki kendali penuh untuk mengelola konfigurasi jurnal, menyunting informasi halaman statis publik, serta mengelola hak akses pengguna sistem.</p>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-8">
        <div class="bg-blue-50 p-5 rounded-xl border border-blue-100">
            <span class="text-sm font-medium text-blue-600 block mb-1">Total Pengguna</span>
            <span class="text-3xl font-bold text-slate-900">{{ $totalUsers }}</span>
        </div>
        <div class="bg-emerald-50 p-5 rounded-xl border border-emerald-100">
            <span class="text-sm font-medium text-emerald-600 block mb-1">Halaman Informasi</span>
            <span class="text-3xl font-bold text-slate-900">5 Halaman</span>
        </div>
        <div class="bg-purple-50 p-5 rounded-xl border border-purple-100">
            <span class="text-sm font-medium text-purple-600 block mb-1">Total Artikel Terbit</span>
            <span class="text-3xl font-bold text-slate-900">{{ $publishedArticles }}</span>
        </div>
    </div>
    
    
    <div class="mt-8 bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4">Manajemen Topik / Kategori Jurnal</h2>
        
        <form action="{{ route('admin.topics.store') }}" method="POST" class="flex gap-4 items-end mb-6">
            @csrf
            <div class="flex-1">
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Topik Baru</label>
                <input type="text" name="name" placeholder="Contoh: Rekayasa Perangkat Lunak" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
            </div>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded-lg transition">Tambah Topik</button>
        </form>

        <div class="flex flex-wrap gap-2">
            @foreach($topics as $topic)
                <span class="bg-gray-100 text-gray-700 border border-gray-200 text-sm px-3 py-1 rounded-full font-medium">
                    {{ $topic->name }}
                </span>
            @endforeach
        </div>
    </div>

</div>
@endsection