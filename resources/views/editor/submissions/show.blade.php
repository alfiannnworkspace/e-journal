@extends('layouts.dashboard')

@section('title', 'Detail Naskah')

@section('content')
<div class="mb-4">
    <a href="{{ route('editor.submissions.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke Daftar Naskah</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <div class="flex items-center justify-between mb-4">
                <span class="bg-amber-100 text-amber-800 text-xs font-bold px-3 py-1 rounded-full uppercase">{{ $article->status }}</span>
                <span class="text-sm text-gray-500">Disubmit pada: {{ $article->created_at->format('d F Y, H:i') }} WIB</span>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ $article->title }}</h1>
            <p class="text-sm font-medium text-blue-600 mb-6">Oleh: {{ $article->author->name }} ({{ $article->author->affiliation }})</p>
            
            <h3 class="text-md font-bold text-gray-900 mb-2">Abstrak</h3>
            <p class="text-gray-700 text-sm leading-relaxed text-justify mb-6">{{ $article->abstract }}</p>
            
            <h3 class="text-md font-bold text-gray-900 mb-2">Kata Kunci</h3>
            <p class="text-gray-700 text-sm mb-6">{{ $article->keywords }}</p>

            <div class="pt-4 border-t border-gray-100">
                <a href="{{ Storage::url($article->file_path) }}" target="_blank" class="inline-flex items-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold px-5 py-2.5 rounded-lg transition text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    <span>Unduh File Manuskrip Asli (PDF)</span>
                </a>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Tugaskan Reviewer</h2>
            
            @if(session('success'))
                <div class="bg-emerald-50 text-emerald-700 text-xs p-3 rounded-lg mb-4">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="bg-red-50 text-red-700 text-xs p-3 rounded-lg mb-4">{{ session('error') }}</div>
            @endif

            <form action="{{ route('editor.submissions.assign', $article->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Reviewer</label>
                    <select name="reviewer_id" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 focus:border-blue-500 outline-none">
                        <option value="">-- Pilih Reviewer Tersedia --</option>
                        @foreach($reviewers as $reviewer)
                            <option value="{{ $reviewer->id }}">{{ $reviewer->name }} ({{ $reviewer->affiliation }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-lg text-sm transition">
                    + Assign Reviewer
                </button>
            </form>
        </div>

        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Status Review</h2>
            @forelse($reviews as $review)
                <div class="mb-3 p-3 border border-gray-100 rounded-lg bg-gray-50">
                    <p class="text-sm font-bold text-gray-800">{{ $review->reviewer->name }}</p>
                    <p class="text-xs text-gray-500 mb-2">Round {{ $review->round }} &bull; Status: <span class="uppercase font-semibold text-blue-600">{{ $review->status }}</span></p>
                    @if($review->recommendation)
                        <p class="text-xs font-semibold text-emerald-600">Rekomendasi: {{ strtoupper($review->recommendation) }}</p>
                    @else
                        <p class="text-xs text-amber-600 italic">Belum ada penilaian masuk.</p>
                    @endif
                </div>
            @empty
                <p class="text-xs text-gray-500 text-center py-2">Belum ada reviewer yang ditugaskan untuk naskah ini.</p>
            @endforelse
        </div>
        <!-- Panel Keputusan Akhir -->
        @if($article->status === 'in_review' || $article->status === 'revision_required')
        <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200 border-t-4 border-t-blue-600">
            <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Keputusan Akhir Editor</h2>
            
            <form action="{{ route('editor.submissions.decision', $article->id) }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Keputusan</label>
                    <select name="decision" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none">
                        <option value="">-- Tentukan Keputusan --</option>
                        <option value="accepted">Terima & Publikasikan (Accept)</option>
                        <option value="rejected">Tolak (Reject)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Pilih Edisi (Jika Diterima)</label>
                    <select name="issue_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none">
                        <option value="">-- Pilih Volume/Edisi --</option>
                        @foreach($issues as $issue)
                            <option value="{{ $issue->id }}">Volume {{ $issue->volume }} No. {{ $issue->number }} ({{ $issue->year }})</option>
                        @endforeach
                    </select>
                    <span class="text-xs text-gray-500">Wajib diisi jika Anda memilih keputusan Terima & Publikasikan.</span>
                </div>

                <button type="submit" onclick="return confirm('Anda yakin dengan keputusan ini? Tindakan ini akan mengubah status naskah secara final.')" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Eksekusi Keputusan
                </button>
            </form>
        </div>
        @endif
    </div>
</div>
@endsection