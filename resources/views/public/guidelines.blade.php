@extends('layouts.public')

@section('title', 'Pedoman Penulis')

@section('content')
<div class="max-w-4xl mx-auto px-4 py-12">
    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
        <h1 class="text-3xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-3">Pedoman Penulis (Author Guidelines)</h1>
        
        <div class="prose max-w-none text-gray-700 leading-relaxed text-justify">
            <p class="mb-4">
                Penulis yang bermaksud mengirimkan naskah harus memastikan bahwa artikel tersebut belum pernah dipublikasikan sebelumnya dan tidak sedang dalam proses pertimbangan di jurnal lain.
            </p>
            
            <h3 class="text-lg font-bold text-gray-900 mt-6 mb-2">Struktur Manuskrip</h3>
            <ul class="list-disc pl-5 space-y-2 mb-6">
                <li><strong>Judul:</strong> Singkat, padat, dan jelas. Tidak lebih dari 15 kata.</li>
                <li><strong>Abstrak:</strong> Ditulis dalam Bahasa Indonesia dan Bahasa Inggris, maksimal 250 kata, mencakup latar belakang, tujuan, metode, hasil, dan kesimpulan singkat.</li>
                <li><strong>Pendahuluan:</strong> Memuat latar belakang masalah dan tinjauan literatur (State of the Art).</li>
                <li><strong>Metode:</strong> Menjelaskan secara rinci pendekatan, desain, sampel, instrumen, dan prosedur analisis yang digunakan.</li>
                <li><strong>Hasil dan Pembahasan:</strong> Disajikan dengan jelas dan didukung oleh teori yang relevan.</li>
                <li><strong>Kesimpulan:</strong> Menjawab tujuan penelitian secara langsung tanpa pengulangan hasil.</li>
                <li><strong>Daftar Pustaka:</strong> Menggunakan format APA (*American Psychological Association*) 7th Edition.</li>
            </ul>

            <h3 class="text-lg font-bold text-gray-900 mt-6 mb-2">Format Berkas</h3>
            <p>
                Naskah harus dikirimkan melalui sistem OJS Portal ini dalam format berkas <strong>.PDF</strong> dengan ukuran maksimal 10MB. Pastikan seluruh identitas penulis telah dicantumkan di dalam naskah sebelum diunggah.
            </p>
        </div>
    </div>
</div>
@endsection