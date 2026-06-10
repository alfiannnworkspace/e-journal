<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Open Journal System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800 font-sans antialiased">
    <div class="min-h-screen flex">
        
        <div class="hidden lg:flex lg:w-1/2 bg-blue-900 justify-center items-center flex-col text-white p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-full opacity-10 bg-[url('https://www.transparenttextures.com/patterns/stardust.png')]"></div>
            
            <div class="relative z-10 text-center">
                <svg class="w-20 h-20 mx-auto mb-6 text-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                <h1 class="text-4xl font-bold mb-4">E-Journal Portal</h1>
                <p class="text-lg text-blue-200 max-w-md mx-auto">Sistem manajemen publikasi karya ilmiah yang profesional, transparan, dan terintegrasi.</p>
            </div>
        </div>

        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12">
            <div class="w-full max-w-md bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
                
                <div class="text-center mb-8 lg:hidden">
                    <h2 class="text-3xl font-bold text-blue-900">E-Journal Portal</h2>
                </div>

                <div class="mb-8">
                    <h2 class="text-2xl font-bold text-gray-900">Selamat Datang</h2>
                    <p class="text-sm text-gray-500 mt-2">Silakan masuk ke akun Anda untuk melanjutkan.</p>
                </div>

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    @error('email')
                        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-4 rounded-md">
                            <p class="text-sm text-red-700">{{ $message }}</p>
                        </div>
                    @enderror

                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-200"
                            placeholder="nama@instansi.ac.id">
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                            <a href="#" class="text-sm font-medium text-blue-600 hover:text-blue-500">Lupa Sandi?</a>
                        </div>
                        <input type="password" id="password" name="password" required
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all duration-200"
                            placeholder="••••••••">
                    </div>

                    <div>
                        <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-4 rounded-lg shadow-sm hover:shadow-md transition-all duration-200">
                            Masuk ke Sistem
                        </button>
                    </div>
                </form>

                <div class="mt-8 text-center text-sm text-gray-600">
                    Belum memiliki akun? 
                    <a href="#" class="font-medium text-blue-600 hover:text-blue-500">Daftar sebagai Author</a>
                </div>

            </div>
        </div>
        
    </div>
</body>
</html>