<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') | E-Journal</title>
    <meta name="user-id" content="{{ Auth::check() ? Auth::id() : '' }}">
    <meta name="user-role" content="{{ Auth::check() ? Auth::user()->role : '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-800 font-sans antialiased">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <aside class="w-full md:w-64 bg-slate-900 text-white flex flex-col shadow-xl">
            <div class="p-5 border-b border-slate-800 flex items-center space-x-3">
                <svg class="w-8 h-8 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <span class="font-bold text-lg tracking-wider">E-JOURNAL</span>
            </div>

            <nav class="flex-1 p-4 space-y-1">
                @if(Auth::user()->role === 'admin')
                    <p class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Admin Kontrol</p>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Dashboard Utama</span>
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.users.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Manajemen Pengguna</span>
                    </a>
                @endif

                @if(Auth::user()->role === 'editor')
                    <p class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Editor Navigasi</p>
                    <a href="{{ route('editor.submissions.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('editor.submissions.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Submission Masuk</span>
                    </a>
                    <a href="{{ route('editor.issues.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('editor.issues.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Kelola Volume & Edisi</span>
                    </a>
                @endif

                @if(Auth::user()->role === 'reviewer')
                    <p class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Reviewer Navigasi</p>
                    <a href="{{ route('reviewer.tasks.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('reviewer.tasks.*') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Tugas Review Artikel</span>
                    </a>
                @endif

                @if(Auth::user()->role === 'author')
                    <p class="text-xs font-semibold text-slate-500 uppercase px-3 mb-2">Author Navigasi</p>
                    <a href="{{ route('author.submit') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('author.submit') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Submit Artikel Baru</span>
                    </a>
                    <a href="{{ route('author.history') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-lg {{ request()->routeIs('author.history') ? 'bg-blue-600 text-white' : 'text-slate-400 hover:bg-slate-800 hover:text-white' }} transition duration-200">
                        <span class="text-sm">Riwayat Artikel Saya</span>
                    </a>
                @endif
            </nav>

            <div class="p-4 border-t border-slate-800 bg-slate-950 flex flex-col">
                <span class="text-sm font-semibold truncate">{{ Auth::user()->name }}</span>
                <span class="text-xs text-slate-400 capitalize">Akses: {{ Auth::user()->role }}</span>
            </div>
        </aside>

        <div class="flex-1 flex flex-col">
            
            <header class="bg-white border-b border-gray-200 h-16 flex items-center justify-between px-6 shadow-sm">
                <div class="text-sm font-medium text-gray-500">
                    {{ Auth::user()->affiliation ?? 'No Affiliation' }}
                </div>
                
                <div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700 bg-red-50 hover:bg-red-100 px-4 py-2 rounded-lg transition duration-200">
                            Keluar Sistem
                        </button>
                    </form>
                </div>
            </header>

            <main class="p-6 flex-1">
                @yield('content')
            </main>

        </div>
    </div>

    @if(Auth::check())
    <div id="realtime-toast" class="fixed bottom-5 right-5 bg-blue-600 text-white px-6 py-4 rounded-xl shadow-2xl transform translate-y-20 opacity-0 transition-all duration-500 z-50 flex items-center space-x-3">
        <svg class="w-6 h-6 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
        <div>
            <p class="font-bold text-sm">Naskah Baru Masuk!</p>
            <p id="toast-message" class="text-xs text-blue-100"></p>
        </div>
    </div>
    @endif

</body>
</html>