<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Warga - e-Konseling</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#f8f9fa] text-gray-800 h-screen flex overflow-hidden" x-data="{ activeTab: new URLSearchParams(location.search).get('tab') || 'dashboard', selectedCounselor: null }">

    <!-- Sidebar -->
    <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between hidden md:flex shrink-0 h-full">
        <div>
            <!-- Logo Area -->
            <div class="flex flex-col items-center justify-center pt-8 pb-6">
                <div class="w-16 h-16 rounded-full border-2 border-blue-100 flex items-center justify-center mb-3">
                    <!-- Placeholder Logo -->
                    <svg class="w-10 h-10 text-blue-800" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 17.93c-3.95-.49-7-3.85-7-7.93 0-.62.08-1.21.21-1.79L9 15v1c0 1.1.9 2 2 2v1.93zm6.9-2.54c-.26-.81-1-1.39-1.9-1.39h-1v-3c0-.55-.45-1-1-1H8v-2h2c.55 0 1-.45 1-1V7h2c1.1 0 2-.9 2-2v-.41c2.93 1.19 5 4.06 5 7.41 0 2.08-.8 3.97-2.1 5.39z"/></svg>
                </div>
                <h1 class="text-xl font-bold text-[#0f2a5b]">e-Konseling</h1>
                <p class="text-xs text-gray-500">Layanan Warga</p>
            </div>

            <div class="px-4 mb-6">
                <button class="w-full bg-[#0f2a5b] hover:bg-[#1a3a75] text-white font-medium py-2.5 px-4 rounded-lg flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                    Konsultasi Baru
                </button>
            </div>

            <!-- Navigation Links -->
            <nav class="px-3 space-y-1">
                <a href="#" @click.prevent="activeTab = 'dashboard'" :class="activeTab === 'dashboard' ? 'bg-[#6ee7b7] text-[#065f46]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'" class="flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-3" :class="activeTab === 'dashboard' ? '' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    Dashboard
                </a>
                <a href="#" @click.prevent="activeTab = 'konsultasi'" :class="activeTab === 'konsultasi' ? 'bg-[#6ee7b7] text-[#065f46]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'" class="flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-3" :class="activeTab === 'konsultasi' ? '' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    Konsultasi
                </a>
                <a href="#" @click.prevent="activeTab = 'jadwal'" :class="activeTab === 'jadwal' ? 'bg-[#6ee7b7] text-[#065f46]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'" class="flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-3" :class="activeTab === 'jadwal' ? '' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                    Jadwal
                </a>
                <a href="#" @click.prevent="activeTab = 'artikel'" :class="activeTab === 'artikel' ? 'bg-[#6ee7b7] text-[#065f46]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'" class="flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-3" :class="activeTab === 'artikel' ? '' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"></path></svg>
                    Artikel
                </a>
                <a href="#" @click.prevent="activeTab = 'bantuan'" :class="activeTab === 'bantuan' ? 'bg-[#6ee7b7] text-[#065f46]' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'" class="flex items-center px-4 py-3 rounded-lg font-medium transition-colors">
                    <svg class="w-5 h-5 mr-3" :class="activeTab === 'bantuan' ? '' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    Bantuan
                </a>
            </nav>
        </div>

        <div class="px-3 pb-8">
            <div class="border-t border-gray-200 pt-4 mb-2"></div>
            @auth
            <a href="#" @click.prevent="activeTab = 'pengaturan'" class="flex items-center px-4 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg font-medium transition-colors">
                <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                Pengaturan
            </a>
            <!-- Using Laravel Form for Logout -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center px-4 py-2.5 text-gray-600 hover:bg-gray-50 hover:text-gray-900 rounded-lg font-medium transition-colors text-left">
                    <svg class="w-5 h-5 mr-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    Keluar
                </button>
            </form>
            @endauth

            @guest
            <a href="{{ route('login') }}" class="w-full flex items-center px-4 py-2.5 text-blue-600 hover:bg-blue-50 rounded-lg font-medium transition-colors mb-2">
                <svg class="w-5 h-5 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                Masuk / Login
            </a>
            <a href="{{ route('register') }}" class="w-full flex items-center px-4 py-2.5 bg-blue-600 text-white hover:bg-blue-700 rounded-lg font-medium transition-colors">
                <svg class="w-5 h-5 mr-3 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                Daftar Akun
            </a>
            @endguest
        </div>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col h-full overflow-hidden">
        
        <!-- Header -->
        <header class="bg-white border-b border-gray-200 h-20 px-8 flex items-center justify-between shrink-0">
            <!-- Search -->
            <div class="relative w-96">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                </div>
                <input type="text" class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" placeholder="Cari konselor, artikel...">
            </div>

            <!-- Profile & Notifications -->
            <div class="flex items-center space-x-6">
                <button class="text-gray-400 hover:text-gray-500 relative">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path></svg>
                    <!-- Notification Dot -->
                    <span class="absolute top-0 right-0 block h-2 w-2 rounded-full bg-red-400 ring-2 ring-white"></span>
                </button>
                
                <div class="flex items-center border-l border-gray-200 pl-6">
                    @auth
                    <a href="#" @click.prevent="activeTab = 'pengaturan'" class="flex items-center hover:bg-gray-50 rounded-full p-1 transition-colors cursor-pointer" title="Pengaturan Profil">
                        <img class="h-10 w-10 rounded-full object-cover border border-gray-200" src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->nama_lengkap ?? 'User') }}&background=random" alt="{{ Auth::user()->nama_lengkap ?? 'User' }}">
                        <div class="ml-3">
                            <p class="text-sm font-semibold text-gray-700">{{ Auth::user()->nama_lengkap ?? 'User' }}</p>
                            <p class="text-xs text-blue-600 font-medium">Pengaturan Akun</p>
                        </div>
                    </a>
                    @else
                    <div class="h-10 w-10 rounded-full bg-gray-200 border border-gray-300 flex items-center justify-center text-gray-500">
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-semibold text-gray-700">Tamu</p>
                        <p class="text-xs text-gray-500">Belum Login</p>
                    </div>
                    @endauth
                </div>
            </div>
        </header>

        <!-- Scrollable Content Area -->
        <div class="flex-1 overflow-hidden p-4 md:p-6 relative">
            
            <!-- Dashboard Tab -->
            <div x-show="activeTab === 'dashboard'" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0" style="display: none;">
            <!-- Welcome Banner -->
            <div class="bg-white rounded-xl p-5 border border-gray-200 flex justify-between items-center mb-4 relative overflow-hidden">
                <div class="z-10 max-w-xl">
                    <h2 class="text-2xl font-bold text-[#0f2a5b] mb-1">
                        @auth
                            Halo, {{ explode(' ', trim(Auth::user()->nama_lengkap))[0] ?? '' }}!
                        @else
                            Halo, Selamat Datang!
                        @endauth
                    </h2>
                    <p class="text-gray-600 mb-3 text-sm md:text-base">Bagaimana perasaan Anda hari ini? Kami siap membantu Anda menemukan ketenangan dan solusi.</p>
                    <button class="bg-[#0f2a5b] hover:bg-[#1a3a75] text-white text-sm font-medium py-2 px-5 rounded-lg transition-colors">
                        Mulai Konsultasi Baru
                    </button>
                </div>
                
                <!-- Illustration (Placeholder using CSS circles for simplicity matching the vibe) -->
                <div class="absolute right-0 top-0 bottom-0 w-1/3 flex items-center justify-center opacity-80 z-0">
                    <div class="relative w-64 h-64">
                        <div class="absolute inset-0 bg-blue-50 rounded-full mix-blend-multiply filter blur-xl animate-blob"></div>
                        <div class="absolute inset-0 bg-cyan-50 rounded-full mix-blend-multiply filter blur-xl animate-blob animation-delay-2000"></div>
                        <!-- We can just use an image or an SVG here, matching the vibe -->
                        <svg class="absolute inset-0 w-full h-full text-blue-200" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                            <path fill="currentColor" d="M45.7,-76.4C58.9,-69.3,69.1,-55.4,75.4,-40.5C81.7,-25.6,84.1,-9.8,80.7,4.7C77.4,19.2,68.2,32.3,57.7,43.3C47.2,54.2,35.3,62.9,21.5,69.6C7.8,76.3,-7.9,81,-22.4,78.2C-37,75.5,-50.4,65.3,-61.1,52.8C-71.8,40.4,-79.8,25.6,-83.1,9.9C-86.4,-5.8,-85,-22.3,-76.9,-35.1C-68.8,-47.9,-54,-56.9,-40.1,-63.9C-26.1,-70.9,-13.1,-75.8,1.6,-78.5C16.3,-81.1,32.6,-81.5,45.7,-76.4Z" transform="translate(100 100)" />
                        </svg>
                        <div class="absolute inset-0 flex items-center justify-center text-blue-800">
                             <svg class="w-24 h-24" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Stats -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                <!-- Stat 1 -->
                <div class="bg-white rounded-xl p-4 border border-gray-200 flex flex-col justify-center">
                    <div class="flex items-center mb-1">
                        <svg class="w-4 h-4 text-[#059669] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-xs font-medium text-gray-500">Total Konsultasi</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-[#0f2a5b]">{{ $sesiAktif }}</div>
                </div>
                <!-- Stat 2 -->
                <div class="bg-white rounded-xl p-4 border border-gray-200 flex flex-col justify-center">
                    <div class="flex items-center mb-1">
                        <svg class="w-4 h-4 text-[#059669] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs font-medium text-gray-500">Selesai</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-[#0f2a5b]">{{ $selesai }}</div>
                </div>
                <!-- Stat 3 -->
                <div class="bg-white rounded-xl p-4 border border-gray-200 flex flex-col justify-center">
                    <div class="flex items-center mb-1">
                        <svg class="w-4 h-4 text-[#059669] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        <span class="text-xs font-medium text-gray-500">Terjadwal</span>
                    </div>
                    <div class="text-3xl md:text-4xl font-bold text-[#0f2a5b]">{{ $terjadwal }}</div>
                </div>
            </div>

            <!-- Lower Section Split -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 pb-4">
                
                <!-- Rekomendasi Konselor (Takes up 2 columns) -->
                <div class="lg:col-span-2">
                    <div class="bg-white rounded-xl border border-gray-200 p-4 h-full">
                        <h3 class="text-lg font-bold text-[#0f2a5b] mb-4">Rekomendasi Konselor</h3>
                        <div class="max-h-[220px] overflow-y-auto pr-2 custom-scrollbar">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                                
                                @forelse($konselor as $k)
                            <!-- Konselor -->
                            <div @click="selectedCounselor = {
                                nama_lengkap: '{{ addslashes($k->nama_lengkap) }}',
                                level: '{{ $k->level == 'admin' ? 'Pakar/Konselor' : $k->level }}',
                                foto: '{{ $k->foto ? asset('foto_user/'.$k->foto) : 'https://ui-avatars.com/api/?name='.urlencode($k->nama_lengkap).'&background=random' }}',
                                email: '{{ $k->email }}',
                                no_telp: '{{ $k->no_telp }}'
                            }" class="border border-gray-200 rounded-lg p-3 flex items-center bg-gray-50 hover:bg-white hover:shadow-sm transition-all cursor-pointer">
                                <img src="{{ $k->foto ? asset('foto_user/'.$k->foto) : 'https://ui-avatars.com/api/?name='.urlencode($k->nama_lengkap).'&background=random' }}" 
                                     onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name={{ urlencode($k->nama_lengkap) }}&background=random';" 
                                     alt="{{ $k->nama_lengkap }}" 
                                     class="w-12 h-12 rounded-lg object-cover mr-3">
                                <div>
                                    <h4 class="font-bold text-gray-900 text-sm">{{ $k->nama_lengkap }}</h4>
                                    <p class="text-xs text-gray-500 mb-1 capitalize">{{ $k->level == 'admin' ? 'Pakar/Konselor' : $k->level }}</p>
                                    <div class="flex items-center">
                                        <svg class="w-3 h-3 text-emerald-500 mr-1" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                        <span class="text-xs font-bold text-emerald-600 mr-1">5.0</span>
                                        <span class="text-[10px] text-gray-400">(Auto)</span>
                                    </div>
                                </div>
                            </div>
                                @empty
                                <div class="col-span-1 md:col-span-2 text-center py-4 text-gray-500 text-sm">
                                    Belum ada konselor yang tersedia.
                                </div>
                                @endforelse
                                
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Jadwal Terdekat (Takes up 1 column) -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-xl border border-gray-200 p-4 flex flex-col h-full">
                        <div class="flex justify-between items-start mb-4">
                            <h3 class="text-lg font-bold text-[#0f2a5b] leading-tight">Jadwal<br>Terdekat</h3>
                            <a href="#" class="text-xs text-blue-600 hover:text-blue-800 font-medium leading-tight text-right">Lihat<br>Semua</a>
                        </div>
                        
                        <div class="space-y-3 flex-1">
                            @forelse($jadwal as $j)
                            <!-- Jadwal -->
                            <div class="border border-gray-200 rounded-lg p-3 relative bg-gray-50">
                                <div class="absolute top-3 right-3 text-gray-400 cursor-pointer hover:text-gray-600">
                                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10 6a2 2 0 110-4 2 2 0 010 4zM10 12a2 2 0 110-4 2 2 0 010 4zM10 18a2 2 0 110-4 2 2 0 010 4z"></path></svg>
                                </div>
                                <span class="inline-block px-2 py-0.5 {{ $loop->first ? 'bg-[#6ee7b7] text-[#065f46]' : 'bg-gray-200 text-gray-700' }} text-[10px] font-semibold rounded-full mb-2">{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</span>
                                <h4 class="font-bold text-gray-900 text-xs mb-1 truncate pr-5">{{ $j->judul }}</h4>
                                <p class="text-[10px] text-gray-500">Oleh {{ $j->username }}</p>
                            </div>
                            @empty
                            <p class="text-xs text-gray-500">Tidak ada jadwal terdekat.</p>
                            @endforelse
                        </div>
                        
                        <button class="w-full mt-3 border-2 border-[#0f2a5b] text-[#0f2a5b] hover:bg-[#0f2a5b] hover:text-white text-sm font-medium py-1.5 rounded-lg transition-colors">
                            Atur Jadwal
                        </button>
                    </div>
                </div>
                
            </div>
            </div> <!-- End Dashboard Tab -->

            <!-- Konsultasi Tab -->
            <div x-show="activeTab === 'konsultasi'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-2xl p-8 border border-gray-200">
                    <h2 class="text-2xl font-bold text-[#0f2a5b] mb-6">Daftar Konsultasi Anda</h2>
                    <div class="space-y-4">
                        @forelse($semuaKonsul as $k)
                        <div class="p-4 border border-gray-200 rounded-lg bg-gray-50 hover:bg-white transition-colors">
                            <h3 class="font-bold text-lg text-gray-900 mb-1">{{ $k->judul }}</h3>
                            <p class="text-sm text-gray-500 mb-3">Oleh: {{ $k->username }} | Tanggal: {{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</p>
                            <div class="text-gray-700 text-sm line-clamp-2">{!! strip_tags($k->isi_konsul) !!}</div>
                            <div class="mt-4">
                                <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 text-xs font-semibold rounded-full">Status: {{ $k->status == 'Y' ? 'Aktif' : 'Selesai' }}</span>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-10">
                            <p class="text-gray-500 text-lg">Belum ada data konsultasi.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(method_exists($semuaKonsul, 'links'))
                    <div class="mt-4">
                        {{ $semuaKonsul->appends(['tab' => 'konsultasi'])->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- Jadwal Tab -->
            <div x-show="activeTab === 'jadwal'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-2xl p-8 border border-gray-200">
                    <h2 class="text-2xl font-bold text-[#0f2a5b] mb-6">Jadwal Anda</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @forelse($semuaJadwal as $j)
                        <div class="border border-gray-200 rounded-xl p-5 bg-white shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-start mb-4">
                                <div class="w-12 h-12 bg-green-100 text-green-600 rounded-lg flex items-center justify-center font-bold text-xl">
                                    {{ \Carbon\Carbon::parse($j->tanggal)->format('d') }}
                                </div>
                                <span class="text-xs font-semibold text-gray-500 bg-gray-100 px-2 py-1 rounded">{{ \Carbon\Carbon::parse($j->tanggal)->format('M Y') }}</span>
                            </div>
                            <h4 class="font-bold text-gray-900 mb-1 line-clamp-1">{{ $j->judul }}</h4>
                            <p class="text-sm text-gray-500 mb-3"><svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg> {{ \Carbon\Carbon::parse($j->jam)->format('H:i') }} WIB</p>
                            <button class="w-full text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100 py-2 rounded-lg transition-colors">Lihat Detail</button>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-10">
                            <p class="text-gray-500 text-lg">Belum ada jadwal konsultasi.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(method_exists($semuaJadwal, 'links'))
                    <div class="mt-6">
                        {{ $semuaJadwal->appends(['tab' => 'jadwal'])->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- Artikel Tab -->
            <div x-show="activeTab === 'artikel'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-2xl p-8 border border-gray-200">
                    <h2 class="text-2xl font-bold text-[#0f2a5b] mb-6">Artikel & Berita Terbaru</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @forelse($semuaBerita as $berita)
                        <div class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition-shadow duration-300 border border-gray-100">
                            <div class="h-48 bg-gray-200 overflow-hidden relative">
                                <img src="{{ $berita->gambar ? asset('foto_berita/'.$berita->gambar) : 'https://picsum.photos/seed/'.$berita->id_berita.'/400/200' }}" 
                                     onerror="this.onerror=null; this.src='https://picsum.photos/seed/{{ $berita->id_berita }}/400/200';" 
                                     alt="{{ $berita->judul }}" 
                                     class="w-full h-full object-cover">
                                <div class="absolute top-2 right-2 bg-white bg-opacity-90 px-2 py-1 rounded text-xs font-bold text-blue-600">
                                    {{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}
                                </div>
                            </div>
                            <div class="p-6 flex flex-col justify-between h-[200px]">
                                <div>
                                    <h3 class="text-lg font-bold text-gray-900 line-clamp-2 mb-2">{{ $berita->judul }}</h3>
                                    <p class="text-sm text-gray-500 line-clamp-3">
                                        {{ strip_tags($berita->isi_berita) }}
                                    </p>
                                </div>
                                <div class="mt-4">
                                    <a href="{{ route('berita.show', $berita->judul_seo ?? '#') }}" class="text-blue-600 hover:text-blue-800 font-medium text-sm flex items-center">
                                        Baca selengkapnya 
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                                    </a>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full text-center py-10">
                            <p class="text-gray-500 text-lg">Belum ada artikel yang tersedia.</p>
                        </div>
                        @endforelse
                    </div>
                    @if(method_exists($semuaBerita, 'links'))
                    <div class="mt-6">
                        {{ $semuaBerita->appends(['tab' => 'artikel'])->links() }}
                    </div>
                    @endif
                </div>
            </div>

            <!-- Bantuan Tab -->
            <div x-show="activeTab === 'bantuan'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-2xl p-8 border border-gray-200">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-[#0f2a5b]">Pusat Bantuan e-Konseling</h2>
                            <p class="text-gray-500 text-sm">Informasi seputar Layanan e-Konseling Divisi Pemasyarakatan Kanwil Kemenkumham Jawa Barat</p>
                        </div>
                    </div>

                    <div class="space-y-4" x-data="{ selected: 1 }">
                        <!-- FAQ 1 -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <button @click="selected !== 1 ? selected = 1 : selected = null" class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center transition-colors">
                                <span class="font-bold text-[#0f2a5b]">Apa itu e-Konseling Pemasyarakatan Jabar?</span>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="selected === 1 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="selected === 1" x-collapse class="px-6 py-4 bg-white text-gray-600 text-sm leading-relaxed border-t border-gray-200">
                                Layanan e-Konseling adalah inovasi dari Divisi Pemasyarakatan (Ditjenpas) Kantor Wilayah Kementerian Hukum dan HAM Jawa Barat yang bertujuan memberikan layanan bimbingan psikologis, pengaduan, dan konsultasi secara daring bagi klien pemasyarakatan, keluarga warga binaan, maupun petugas pemasyarakatan.
                            </div>
                        </div>

                        <!-- FAQ 2 -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <button @click="selected !== 2 ? selected = 2 : selected = null" class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center transition-colors">
                                <span class="font-bold text-[#0f2a5b]">Bagaimana prosedur menjadwalkan konsultasi?</span>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="selected === 2 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="selected === 2" x-collapse style="display: none;" class="px-6 py-4 bg-white text-gray-600 text-sm leading-relaxed border-t border-gray-200">
                                Anda wajib mendaftar atau masuk (login) ke dalam aplikasi terlebih dahulu. Setelah itu, buka menu "Jadwal" dan klik tombol "Atur Jadwal Baru". Pilih konselor yang tersedia, isi keluhan atau permasalahan yang ingin didiskusikan, lalu pilih waktu pelaksanaan konsultasi.
                            </div>
                        </div>

                        <!-- FAQ 3 -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <button @click="selected !== 3 ? selected = 3 : selected = null" class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center transition-colors">
                                <span class="font-bold text-[#0f2a5b]">Apakah data dan identitas saya dirahasiakan?</span>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="selected === 3 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="selected === 3" x-collapse style="display: none;" class="px-6 py-4 bg-white text-gray-600 text-sm leading-relaxed border-t border-gray-200">
                                Ya. Kanwil Kemenkumham Jawa Barat menjamin kerahasiaan seluruh identitas, rekam jejak pengaduan, dan isi percakapan Anda dengan para psikolog atau konselor. Data hanya digunakan untuk keperluan layanan dan evaluasi internal sesuai dengan kode etik pemasyarakatan dan psikologi.
                            </div>
                        </div>

                        <!-- FAQ 4 -->
                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <button @click="selected !== 4 ? selected = 4 : selected = null" class="w-full px-6 py-4 text-left bg-gray-50 hover:bg-gray-100 flex justify-between items-center transition-colors">
                                <span class="font-bold text-[#0f2a5b]">Bagaimana jika saya butuh penanganan mendesak/darurat?</span>
                                <svg class="w-5 h-5 text-gray-500 transform transition-transform" :class="selected === 4 ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            </button>
                            <div x-show="selected === 4" x-collapse style="display: none;" class="px-6 py-4 bg-white text-gray-600 text-sm leading-relaxed border-t border-gray-200">
                                Layanan e-Konseling ini dirancang untuk penjadwalan dan komunikasi asinkron (tidak selalu standby 24 jam secara real-time). Jika terjadi keadaan darurat, mohon segera hubungi Call Center Pengaduan Kanwil Kemenkumham Jabar atau datangi Unit Pelaksana Teknis (Lapas/Rutan/Bapas) terdekat.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pengaturan Tab -->
            <div x-show="activeTab === 'pengaturan'" style="display: none;" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 transform translate-y-4" x-transition:enter-end="opacity-100 transform translate-y-0">
                <div class="bg-white rounded-2xl p-8 border border-gray-200">
                    <div class="flex items-center mb-8">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-2xl font-bold text-[#0f2a5b]">Pengaturan Profil Pengguna</h2>
                            <p class="text-gray-500 text-sm">Perbarui informasi identitas pribadi dan kontak Anda untuk keperluan layanan e-Konseling.</p>
                        </div>
                    </div>

                    @auth
                    <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
                        @csrf
                        @method('patch')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap & Gelar</label>
                                <input id="nama_lengkap" name="nama_lengkap" type="text" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('nama_lengkap', Auth::user()->nama_lengkap) }}" required autofocus />
                                @error('nama_lengkap')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Kedinasan / Aktif</label>
                                <input id="email" name="email" type="email" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('email', Auth::user()->email) }}" required />
                                @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp</label>
                                <input id="no_telp" name="no_telp" type="text" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('no_telp', Auth::user()->no_telp) }}" />
                                @error('no_telp')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="perangkat_daerah" class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja / Perangkat Daerah</label>
                                <input id="perangkat_daerah" name="perangkat_daerah" type="text" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('perangkat_daerah', Auth::user()->perangkat_daerah) }}" placeholder="Contoh: Lapas Kelas I Sukamiskin" />
                                @error('perangkat_daerah')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                                <input id="tempat_lahir" name="tempat_lahir" type="text" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('tempat_lahir', Auth::user()->tempat_lahir) }}" />
                                @error('tempat_lahir')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                                <input id="tanggal_lahir" name="tanggal_lahir" type="date" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors" value="{{ old('tanggal_lahir', Auth::user()->tanggal_lahir) }}" />
                                @error('tanggal_lahir')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                                <select id="jenis_kelamin" name="jenis_kelamin" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors">
                                    <option value="">-- Pilih --</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', Auth::user()->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', Auth::user()->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>

                            <div>
                                <label for="status_kawin" class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                                <select id="status_kawin" name="status_kawin" class="w-full rounded-lg border-gray-300 shadow-sm focus:border-[#0f2a5b] focus:ring-[#0f2a5b] transition-colors">
                                    <option value="">-- Pilih --</option>
                                    <option value="Belum Kawin" {{ old('status_kawin', Auth::user()->status_kawin) == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                    <option value="Kawin" {{ old('status_kawin', Auth::user()->status_kawin) == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                    <option value="Cerai Hidup" {{ old('status_kawin', Auth::user()->status_kawin) == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                    <option value="Cerai Mati" {{ old('status_kawin', Auth::user()->status_kawin) == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                                </select>
                                @error('status_kawin')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-4 pt-4 border-t border-gray-100 mt-6">
                            <button type="submit" class="bg-[#0f2a5b] hover:bg-[#1a3a75] text-white px-6 py-2.5 rounded-lg text-sm font-bold transition-colors shadow-md">
                                Simpan Perubahan
                            </button>

                            @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 3000)" class="text-sm text-green-600 font-bold flex items-center">
                                    <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                    Berhasil Disimpan.
                                </p>
                            @endif
                        </div>
                    </form>
                    @endauth
                </div>
            </div>

        </div>
    </main>

    <!-- Modal Profil Konselor -->
    <div x-show="selectedCounselor" style="display: none;" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 transition-opacity" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg mx-4 overflow-hidden transform transition-all" @click.away="selectedCounselor = null" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100">
            <!-- Modal Header -->
            <div class="relative h-32 bg-gradient-to-r from-[#0f2a5b] to-blue-800">
                <button @click="selectedCounselor = null" class="absolute top-4 right-4 text-white hover:text-gray-200 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <!-- Modal Body -->
            <div class="px-6 pb-6 relative">
                <!-- Avatar -->
                <div class="absolute -top-12 left-6 border-4 border-white rounded-xl bg-white shadow-md">
                    <img :src="selectedCounselor?.foto" onerror="this.onerror=null; this.src='https://ui-avatars.com/api/?name=Konselor&background=random';" alt="Profile" class="w-24 h-24 rounded-lg object-cover">
                </div>
                
                <!-- Action Button -->
                <div class="flex justify-end pt-4 pb-2">
                    <button class="bg-[#0f2a5b] hover:bg-[#1a3a75] text-white px-5 py-2 rounded-lg text-sm font-medium transition-colors shadow-sm flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        Jadwalkan
                    </button>
                </div>
                
                <!-- Info -->
                <div class="mt-2 mb-6">
                    <h3 class="text-2xl font-bold text-gray-900" x-text="selectedCounselor?.nama_lengkap"></h3>
                    <p class="text-blue-600 font-medium capitalize text-sm mb-3" x-text="selectedCounselor?.level"></p>
                    
                    <div class="flex items-center text-sm text-gray-600 mb-1">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                        <span x-text="selectedCounselor?.email || 'Tidak ada email'"></span>
                    </div>
                    <div class="flex items-center text-sm text-gray-600 mb-4">
                        <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                        <span x-text="selectedCounselor?.no_telp || 'Tidak ada telepon'"></span>
                    </div>
                    
                    <div class="border-t border-gray-100 pt-4">
                        <h4 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wider">Ulasan Pasien (Dummy)</h4>
                        
                        <!-- Review 1 -->
                        <div class="mb-4 pb-4 border-b border-gray-50">
                            <div class="flex items-center mb-1">
                                <div class="flex text-yellow-400 mr-2">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                                <span class="text-xs font-bold text-gray-700">Oleh Anonim (WBP)</span>
                            </div>
                            <p class="text-sm text-gray-600 italic">"Sangat membantu menenangkan pikiran saya selama menjalani pembinaan. Konselornya ramah dan tidak menghakimi."</p>
                        </div>
                        
                        <!-- Review 2 -->
                        <div>
                            <div class="flex items-center mb-1">
                                <div class="flex text-yellow-400 mr-2">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <svg class="w-3.5 h-3.5 text-gray-300" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                </div>
                                <span class="text-xs font-bold text-gray-700">Keluarga Binaan</span>
                            </div>
                            <p class="text-sm text-gray-600 italic">"Saya mendapat solusi dan dukungan moral yang bagus terkait kondisi keluarga saya yang sedang ada di dalam."</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
