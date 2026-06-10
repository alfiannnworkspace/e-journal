@extends('layouts.public')

@section('title', 'Tim Editorial & Manajemen Jurnal')

@section('content')
<div class="bg-gray-50 py-12 min-h-screen">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center mb-12">
            <h1 class="text-3xl font-extrabold text-gray-900 mb-4">Tim Editorial & Manajemen Jurnal</h1>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">Kami didukung oleh jajaran akademisi dan praktisi profesional yang berdedikasi menjaga kualitas publikasi ilmiah di Open Journal Portal.</p>
        </div>

        <div class="space-y-8">
            
            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200 border-t-4 border-t-blue-600">
                <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-3">Editor-in-Chief (Ketua Redaksi)</h2>
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center text-blue-600 font-bold text-xl shrink-0">B</div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Dr. Budi Santoso, M.Kom.</h3>
                        <p class="text-sm font-medium text-blue-600 mb-2">Universitas Gadjah Mada, Indonesia</p>
                        <p class="text-sm text-gray-600">Pakar di bidang Sistem Informasi Geografis dan Rekayasa Perangkat Lunak. Mengarahkan kebijakan redaksional dan standar kualitas artikel secara keseluruhan.</p>
                    </div>
                </div>
            </div>

            <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
                <h2 class="text-xl font-bold text-gray-900 mb-6 border-b border-gray-100 pb-3">Managing Editor & Secretariat</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Siti Aminah, M.Pd.</h3>
                        <p class="text-xs font-medium text-blue-600 mb-1">Universitas Negeri Malang</p>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Managing Editor</p>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-gray-900">Andi Susanto, S.Pd.</h3>
                        <p class="text-xs font-medium text-blue-600 mb-1">SMKN 1 Pacitan</p>
                        <p class="text-xs text-gray-500 uppercase font-semibold">Sekretaris Redaksi</p>
                    </div>
                </div>
            </div>

            <div class="bg-slate-900 p-8 rounded-2xl shadow-sm text-white border-b-4 border-b-emerald-500">
                <h2 class="text-xl font-bold text-slate-100 mb-6 border-b border-slate-700 pb-3">IT Support & System Administrator</h2>
                <div class="flex items-start space-x-4">
                    <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center text-emerald-400 font-bold text-xl shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-emerald-400">Muhammad Alfian Firdaus</h3>
                        <p class="text-sm text-slate-400 mb-2">STKIP PGRI Pacitan, Indonesia</p>
                        <p class="text-sm text-slate-300">Bertanggung jawab atas pemeliharaan server, pengelolaan Hak Akses (Super Admin), dan pemecahan masalah teknis website jurnal.</p>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection