@extends('layouts.dashboard')

@section('title', 'Tugas Review Artikel')

@section('content')
<div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
    <div class="mb-6 border-b border-gray-100 pb-4">
        <h1 class="text-2xl font-bold text-gray-900">Tugas Review Anda</h1>
        <p class="text-sm text-gray-500 mt-1">Daftar naskah yang menunggu penilaian dan rekomendasi dari Anda.</p>
    </div>

    @if(session('success'))
        <div class="bg-emerald-50 text-emerald-700 text-sm p-4 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <div id="tabel-tugas" class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 text-gray-600 text-xs font-semibold uppercase border-b border-gray-200">
                    <th class="py-3 px-4">Judul Artikel</th>
                    <th class="py-3 px-4 text-center">Putaran</th>
                    <th class="py-3 px-4 text-center">Status</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-sm divide-y divide-gray-100">
                @forelse($reviews as $review)
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 font-medium text-gray-900 max-w-md truncate" title="{{ $review->article->title }}">
                            {{ $review->article->title }}
                        </td>
                        <td class="py-4 px-4 text-center">Round {{ $review->round }}</td>
                        <td class="py-4 px-4 text-center whitespace-nowrap">
                            @if($review->status === 'completed')
                                <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Selesai</span>
                            @else
                                <span class="bg-amber-100 text-amber-800 text-xs font-semibold px-2.5 py-1 rounded-full uppercase">Perlu Tindakan</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-center">
                            <a href="{{ route('reviewer.tasks.show', $review->id) }}" class="text-blue-600 hover:text-blue-800 font-medium text-xs bg-blue-50 hover:bg-blue-100 px-3 py-1.5 rounded-lg transition">Buka Form</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400">Belum ada tugas review yang ditugaskan kepada Anda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection