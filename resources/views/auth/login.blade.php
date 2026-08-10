<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - e-Konseling Kanwil Kemenkumham Jabar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased h-screen overflow-hidden">
    
    <div class="flex min-h-screen w-full">
        <!-- Left Side: Branding / Hero -->
        <div class="hidden lg:flex lg:w-1/2 relative bg-[#0f2a5b] text-white flex-col justify-center px-16 xl:px-24 overflow-hidden">
            <!-- Decorative background elements -->
            <div class="absolute inset-0 opacity-10">
                <svg class="absolute w-full h-full" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M 40 0 L 0 0 0 40" fill="none" stroke="white" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#grid)" />
                </svg>
            </div>
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-blue-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>
            <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-emerald-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30"></div>

            <div class="relative z-10 max-w-lg">
                <div class="mb-10 inline-flex items-center justify-center p-3 bg-white/10 rounded-2xl backdrop-blur-sm border border-white/20">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h1 class="text-4xl xl:text-5xl font-bold leading-tight mb-6">Layanan e-Konseling<br><span class="text-blue-300">Pemasyarakatan</span></h1>
                <p class="text-lg text-blue-100 mb-8 leading-relaxed">Kanwil Kemenkumham Jawa Barat hadir untuk memberikan pendampingan psikologis, pengaduan, dan konsultasi secara profesional, rahasia, dan mudah diakses.</p>
                
                <div class="flex items-center space-x-4">
                    <div class="flex -space-x-4">
                        <img class="w-10 h-10 rounded-full border-2 border-[#0f2a5b]" src="https://ui-avatars.com/api/?name=Petugas&background=random" alt="Petugas">
                        <img class="w-10 h-10 rounded-full border-2 border-[#0f2a5b]" src="https://ui-avatars.com/api/?name=Warga&background=random" alt="Warga">
                        <img class="w-10 h-10 rounded-full border-2 border-[#0f2a5b]" src="https://ui-avatars.com/api/?name=Konselor&background=random" alt="Konselor">
                    </div>
                    <p class="text-sm text-blue-200 font-medium">Telah membantu 10,000+ sesi konsultasi.</p>
                </div>
            </div>
        </div>

        <!-- Right Side: Form -->
        <div class="w-full lg:w-1/2 flex items-center justify-center p-8 sm:p-12 md:p-16 bg-white overflow-y-auto">
            <div class="w-full max-w-md">
                
                <div class="text-center lg:text-left mb-10">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Selamat Datang Kembali</h2>
                    <p class="text-gray-500">Silakan masuk menggunakan akun e-Konseling Anda.</p>
                </div>

                @if(session('status'))
                    <div class="mb-6 p-4 rounded-lg bg-green-50 border border-green-200 text-green-700 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <div>
                        <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocomplete="username" 
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent transition-all outline-none bg-gray-50 focus:bg-white @error('username') border-red-500 @enderror">
                        @error('username')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-500 transition-colors">Lupa Password?</a>
                            @endif
                        </div>
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                               class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent transition-all outline-none bg-gray-50 focus:bg-white @error('password') border-red-500 @enderror">
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-[#0f2a5b] focus:ring-[#0f2a5b] border-gray-300 rounded cursor-pointer">
                        <label for="remember_me" class="ml-2 block text-sm text-gray-700 cursor-pointer">Ingat Saya</label>
                    </div>

                    <button type="submit" class="w-full flex justify-center py-3.5 px-4 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#0f2a5b] hover:bg-[#1a3a75] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f2a5b] transition-colors">
                        Masuk / Log In
                    </button>
                </form>

                <div class="mt-8 text-center text-sm text-gray-600">
                    Belum punya akun? 
                    <a href="{{ route('register') }}" class="font-bold text-[#0f2a5b] hover:text-blue-700 transition-colors">Daftar Sekarang</a>
                </div>
                
                <div class="mt-12 pt-8 border-t border-gray-100 flex items-center justify-center lg:justify-start space-x-3">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/e/e1/Kementerian_Hukum_dan_Hak_Asasi_Manusia_Republik_Indonesia_Logo.png" alt="Logo Kemenkumham" class="h-8 grayscale opacity-50">
                    <span class="text-xs text-gray-400 font-medium border-l border-gray-200 pl-3">Kanwil Kemenkumham Jabar &copy; {{ date('Y') }}</span>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
