@extends('layouts.dashboard')

@section('title', 'Daftar Naskah Masuk')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
    <div class="mb-6 border-b border-gray-100 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">Naskah Masuk (Submissions)</h1>
        <p class="text-sm text-gray-500 mt-1">Kelola dan pantau seluruh naskah yang dikirim oleh Author.</p>
    </div>

    <div id="tabel-naskah" class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs font-semibold uppercase border-b border-gray-200">
                    <th class="py-3 px-4">Penulis</th>
                    <th class="py-3 px-4">Judul Artikel</th>
                    <th class="py-3 px-4">Tanggal Masuk</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($articles as $article)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 font-medium text-gray-900">{{ $article->author->name }}</td>
                        <td class="py-4 px-4 text-gray-700 max-w-xs truncate" title="{{ $article->title }}">{{ $article->title }}</td>
                        <td class="py-4 px-4 text-gray-500 whitespace-nowrap">{{ $article->created_at->format('d M Y') }}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($article->status === 'pending')
                                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Pending</span>
                            @elseif($article->status === 'in_review')
                                <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">In Review</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">{{ $article->status }}</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <a href="{{ route('editor.submissions.show', $article->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400">Belum ada naskah yang masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection