@extends('layouts.dashboard')

@section('title', 'Submit Artikel Baru')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('author.history') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 flex items-center space-x-1">
            <span>&larr; Kembali ke Riwayat</span>
        </a>
        <h1 class="text-2xl font-bold text-gray-900 mt-2">Kirim Manuskrip Baru</h1>
        <p class="text-sm text-gray-500">Pastikan naskah Anda telah sesuai dengan pedoman penulisan (Author Guidelines) sebelum dikirim.</p>
    </div>

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
        <form method="POST" action="{{ route('author.submit') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Judul Artikel *</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    placeholder="Masukkan judul lengkap artikel ilmiah Anda...">
                @error('title') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="abstract" class="block text-sm font-semibold text-gray-700 mb-1">Abstrak (Bahasa Indonesia / English) *</label>
                <textarea id="abstract" name="abstract" rows="6" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none placeholder-gray-400"
                    placeholder="Tuliskan atau tempelkan abstrak artikel Anda di sini tanpa sitasi..."></textarea>
                @error('abstract') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="keywords" class="block text-sm font-semibold text-gray-700 mb-1">Kata Kunci (Keywords) *</label>
                <input type="text" id="keywords" name="keywords" value="{{ old('keywords') }}" required
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none"
                    placeholder="Contoh: Kecerdasan Buatan, Pendidikan, Web Kustom (pisahkan dengan koma)">
                @error('keywords') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Topik/Bidang Ilmu</label>
                <select name="topic" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="" disabled selected>-- Pilih Kategori Jurnal --</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic->name }}">{{ $topic->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="pt-4 border-t border-gray-100">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Unggah File Manuskrip (Format PDF) *</label>
                <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-lg hover:border-blue-400 transition-colors duration-150 relative">
                    <div class="space-y-1 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20a4 4 0 004 4h24a4 4 0 004-4V20L28 8z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M28 8v12h12" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <div class="flex text-sm text-gray-600 justify-center">
                            <label for="file" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                <span>Pilih dokumen PDF</span>
                                <input id="file" name="file" type="file" accept="application/pdf" class="sr-only" required 
                                    onchange="document.getElementById('file-name').innerHTML = 'File siap dikirim: <span class=\'text-blue-600 font-bold\'>' + this.files[0].name + '</span>'">
                            </label>
                        </div>
                        <p class="text-xs text-gray-500">Hanya menerima file berkstensi .pdf dengan ukuran maksimal 10MB</p>
                        
                        <p id="file-name" class="text-sm text-gray-700 mt-3 bg-gray-50 inline-block px-3 py-1 rounded"></p>
                    </div>
                </div>
                @error('file') <p class="text-xs text-red-600 mt-2 font-semibold">{{ $message }}</p> @enderror
            </div>

            <div class="flex justify-end pt-4 border-t border-gray-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2.5 rounded-lg shadow-sm transition duration-150">
                    Kirim Artikel Jurnal
                </button>
            </div>
        </form>
    </div>
</div>
@endsection