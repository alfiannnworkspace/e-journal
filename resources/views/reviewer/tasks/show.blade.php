@extends('layouts.dashboard')

@section('title', 'Form Penilaian Manuskrip')

@section('content')
<div class="mb-4">
    <a href="{{ route('reviewer.tasks.index') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700">&larr; Kembali ke Daftar Tugas</a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Informasi Manuskrip</h2>
        
        <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $review->article->title }}</h3>
        
        <h4 class="text-sm font-bold text-gray-900 mb-1">Abstrak</h4>
        <p class="text-gray-700 text-sm leading-relaxed text-justify mb-4">{{ $review->article->abstract }}</p>
        
        <div class="pt-4 mt-4 border-t border-gray-100">
            <a href="{{ Storage::url($review->article->file_path) }}" target="_blank" class="inline-flex items-center space-x-2 bg-slate-900 hover:bg-slate-800 text-white font-semibold px-4 py-2 rounded-lg transition text-sm">
                <span>Unduh File Manuskrip (PDF)</span>
            </a>
        </div>
    </div>

    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-200">
        <h2 class="text-lg font-bold text-gray-900 mb-4 border-b border-gray-100 pb-2">Formulir Penilaian (Round {{ $review->round }})</h2>
        
        @if($review->status === 'completed')
            <div class="bg-emerald-50 text-emerald-800 p-4 rounded-lg text-sm mb-4">
                <strong>Penilaian Selesai.</strong> Anda telah memberikan rekomendasi: <span class="uppercase">{{ $review->recommendation }}</span>
            </div>
        @else
            <form action="{{ route('reviewer.tasks.submit', $review->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rekomendasi Keputusan *</label>
                    <select name="recommendation" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none">
                        <option value="">-- Pilih Rekomendasi --</option>
                        <option value="accept">Accept Submission (Diterima tanpa revisi)</option>
                        <option value="revision">Revisions Required (Diterima dengan revisi ringan)</option>
                        <option value="resubmit">Resubmit for Review (Revisi mayor dan di-review ulang)</option>
                        <option value="reject">Decline Submission (Ditolak)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan untuk Penulis (Author) *</label>
                    <textarea name="notes_to_author" rows="4" required class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none" placeholder="Masukan dan kritik membangun untuk penulis..."></textarea>
                    <span class="text-xs text-gray-500">Catatan ini akan diteruskan ke penulis.</span>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Catatan Rahasia untuk Editor (Opsional)</label>
                    <textarea name="notes_to_editor" rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-blue-500 outline-none" placeholder="Catatan internal yang tidak akan dilihat oleh penulis..."></textarea>
                </div>

                <div class="pt-3 border-t border-gray-100">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Unggah Dokumen Beranotasi (Opsional)</label>
                    <input type="file" name="reviewer_file" accept="application/pdf" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                    <p class="text-xs text-gray-500 mt-1">Unggah PDF jika Anda memiliki coretan revisi langsung di dalam dokumen.</p>
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg text-sm transition">
                    Kirim Hasil Penilaian
                </button>
            </form>
        @endif
    </div>
</div>
@endsection