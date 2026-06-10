@extends('layouts.dashboard')

@section('title', 'Riwayat Artikel Saya')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between pb-5 border-b border-gray-100 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Riwayat Manuskrip Jurnal</h1>
            <p class="text-sm text-gray-500 mt-0.5">Daftar semua karya ilmiah yang telah Anda submit ke dalam sistem portal ini.</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('author.submit') }}" class="inline-flex bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition duration-150 shadow-sm">
                + Submit Artikel Baru
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 border-l-4 border-emerald-500 p-4 mb-6 rounded-r-lg">
            <p class="text-sm text-emerald-700 font-medium">{{ session('success') }}</p>
        </div>
    @endif

    <div id="tabel-riwayat-author" class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs font-semibold uppercase border-b border-gray-200">
                    <th class="py-3 px-4">Tanggal Submit</th>
                    <th class="py-3 px-4">Judul Artikel</th>
                    <th class="py-3 px-4">Kata Kunci</th>
                    <th class="py-3 px-4 text-center">Status Alur Kerja</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($articles as $article)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 text-gray-500 whitespace-nowrap">{{ $article->created_at->format('d M Y, H:i') }} WIB</td>
                        <td class="py-4 px-4 font-medium text-gray-900 max-w-md">{{ $article->title }}</td>
                        <td class="py-4 px-4 text-gray-600">{{ $article->keywords }}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($article->status === 'pending')
                                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Pending</span>
                            @elseif($article->status === 'in_review')
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Dalam Review</span>
                            @elseif($article->status === 'accepted')
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Diterima</span>
                            @else
                                <span class="bg-red-100 text-red-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">{{ $article->status }}</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">Anda belum pernah mengirimkan artikel manuskrip apa pun.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection