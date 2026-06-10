<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', 'Beranda') | Open Journal Portal</title>
    
    <meta name="description" content="@yield('meta_description', 'Portal jurnal ilmiah terpadu dan akses terbuka yang mendiseminasikan hasil penelitian berkualitas.')">
    <meta name="keywords" content="@yield('meta_keywords', 'jurnal ilmiah, open access, publikasi, penelitian')">
    <meta name="author" content="@yield('meta_author', 'Editorial Team OJS Portal')">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'Beranda') | Open Journal Portal">
    <meta property="og:description" content="@yield('meta_description', 'Portal jurnal ilmiah terpadu dan akses terbuka yang mendiseminasikan hasil penelitian berkualitas.')">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="Open Journal Portal">
    @yield('og_image')

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', 'Beranda') | Open Journal Portal">
    <meta name="twitter:description" content="@yield('meta_description', 'Portal jurnal ilmiah terpadu dan akses terbuka yang mendiseminasikan hasil penelitian berkualitas.')">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased flex flex-col min-h-screen">

    <!-- NAVBAR PUBLIK -->
    <header x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                
                <div class="flex items-center space-x-2 flex-shrink-0">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-gray-900 tracking-tight">OJS<span class="text-blue-600">Portal</span></a>
                </div>

                <nav class="hidden lg:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Beranda</a>
                    <a href="{{ route('archive') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Arsip/Edisi</a>
                    <a href="{{ route('about') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Tentang Jurnal</a>
                    <a href="{{ route('guidelines') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Pedoman Penulis</a>
                    <a href="{{ route('editorial') }}" class="text-sm font-medium text-gray-700 hover:text-blue-600 transition">Tim Editorial</a>
                </nav>

                <div class="hidden lg:flex items-center space-x-4">
                    <form action="{{ route('search') }}" method="GET" class="relative">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari artikel..." 
                            class="w-48 pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </form>

                    <div class="flex items-center space-x-3 border-l border-gray-200 pl-4">
                        @auth
                            <a href="{{ url('/login') }}" class="text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-800 px-4 py-2 rounded-lg transition">Dashboard</a>
                        @else
                            <a href="{{ route('login') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700 transition">Masuk</a>
                            <a href="{{ route('register') }}" class="text-sm font-semibold bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition shadow-sm">Daftar</a>
                        @endauth
                    </div>
                </div>

                <div class="flex items-center lg:hidden">
                    <button @click="open = !open" class="text-gray-500 hover:text-blue-600 focus:outline-none">
                        <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path x-show="!open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
                            <path x-show="open" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" style="display: none;" />
                        </svg>
                    </button>
                </div>
                
            </div>
        </div>

        <div x-show="open" x-transition class="lg:hidden bg-white border-t border-gray-100 px-4 pt-2 pb-6 shadow-lg" style="display: none;">
            
            <form action="{{ route('search') }}" method="GET" class="mb-4 pt-2">
                <input type="text" name="q" placeholder="Cari artikel..." class="w-full px-4 py-2 text-sm border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500">
            </form>
            
            <nav class="space-y-1">
                <a href="{{ route('home') }}" class="block text-base font-medium text-gray-700 py-2 hover:text-blue-600">Beranda</a>
                <a href="{{ route('archive') }}" class="block text-base font-medium text-gray-700 py-2 hover:text-blue-600">Arsip/Edisi</a>
                <a href="{{ route('about') }}" class="block text-base font-medium text-gray-700 py-2 hover:text-blue-600">Tentang Jurnal</a>
                <a href="{{ route('guidelines') }}" class="block text-base font-medium text-gray-700 py-2 hover:text-blue-600">Pedoman Penulis</a>
                <a href="{{ route('editorial') }}" class="block text-base font-medium text-gray-700 py-2 hover:text-blue-600">Tim Editorial</a>
            </nav>
            
            <div class="mt-4 pt-4 border-t border-gray-100 flex flex-col space-y-3">
                @auth
                    <a href="{{ url('/login') }}" class="text-center bg-gray-100 text-gray-800 py-2 rounded-lg font-semibold">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-center text-blue-600 py-2 font-semibold border border-blue-600 rounded-lg">Masuk</a>
                    <a href="{{ route('register') }}" class="text-center bg-blue-600 text-white py-2 rounded-lg font-semibold shadow-sm">Daftar</a>
                @endauth
            </div>
        </div>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-slate-900 text-slate-300 py-10 mt-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <h3 class="text-lg font-bold text-white mb-4">OJS Portal</h3>
                <p class="text-sm leading-relaxed text-slate-400">Sistem penerbitan jurnal akses terbuka yang didedikasikan untuk mendiseminasikan hasil penelitian berkualitas ke seluruh dunia.</p>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white mb-4">Tautan Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('editorial') }}" class="hover:text-white transition">Editorial Team</a></li>
                    <li><a href="{{ route('focus-scope') }}" class="hover:text-white transition">Focus & Scope</a></li>
                    <li><a href="{{ route('publication-ethics') }}" class="hover:text-white transition">Publication Ethics</a></li>
                </ul>
            </div>
            <div>
                <h3 class="text-lg font-bold text-white mb-4">Kontak Kami</h3>
                <p class="text-sm text-slate-400">Gedung Rektorat Lt. 2<br>Jalan Akademik No. 123<br>Email: contact@ojsportal.ac.id</p>
            </div>
        </div>
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-8 pt-8 border-t border-slate-800 text-sm text-slate-500 text-center">
            &copy; {{ date('Y') }} Open Journal Portal. All rights reserved.
        </div>
    </footer>

</body>
</html>