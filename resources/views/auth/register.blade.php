<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - e-Konseling Kanwil Kemenkumham Jabar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900 antialiased min-h-screen">
    
    <div class="flex min-h-screen w-full">
        <!-- Left Side: Branding / Hero (Fixed on Desktop) -->
        <div class="hidden lg:flex lg:w-1/3 xl:w-2/5 fixed h-full bg-[#0f2a5b] text-white flex-col justify-center px-12 xl:px-16 overflow-hidden">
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
            
            <div class="relative z-10 max-w-lg">
                <h1 class="text-3xl xl:text-4xl font-bold leading-tight mb-4">Mulai Perjalanan<br><span class="text-blue-300">Konseling Anda</span></h1>
                <p class="text-base text-blue-100 mb-8 leading-relaxed">Bergabunglah dengan layanan e-Konseling Pemasyarakatan untuk mendapatkan ruang aman bercerita dan konsultasi psikologis gratis secara daring.</p>
                
                <div class="flex items-center space-x-3 bg-white/10 p-4 rounded-xl border border-white/20 backdrop-blur-sm">
                    <svg class="w-10 h-10 text-emerald-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    <div>
                        <h4 class="font-bold text-white text-sm">Privasi Terjamin</h4>
                        <p class="text-xs text-blue-200">Data dan isi konsultasi Anda kami lindungi sepenuhnya.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Form (Scrollable on Desktop) -->
        <div class="w-full lg:w-2/3 xl:w-3/5 lg:ml-auto flex items-center justify-center p-6 sm:p-12 bg-white min-h-screen">
            <div class="w-full max-w-3xl">
                
                <div class="mb-8">
                    <h2 class="text-3xl font-bold text-gray-900 mb-2">Buat Akun Baru</h2>
                    <p class="text-gray-500">Lengkapi formulir di bawah ini dengan data diri Anda yang sebenarnya.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Akun Dasar -->
                        <div class="col-span-1 md:col-span-2 border-b border-gray-100 pb-2 mb-2">
                            <h3 class="text-lg font-bold text-[#0f2a5b]">Informasi Akun</h3>
                        </div>

                        <div>
                            <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                            <input id="nama_lengkap" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('nama_lengkap') border-red-500 @enderror">
                            @error('nama_lengkap') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username <span class="text-red-500">*</span></label>
                            <input id="username" type="text" name="username" value="{{ old('username') }}" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('username') border-red-500 @enderror">
                            @error('username') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('email') border-red-500 @enderror">
                            @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                        
                        <div>
                            <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">Nomor HP / WhatsApp <span class="text-red-500">*</span></label>
                            <input id="no_telp" type="text" name="no_telp" value="{{ old('no_telp') }}" required
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('no_telp') border-red-500 @enderror">
                            @error('no_telp') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password <span class="text-red-500">*</span></label>
                            <input id="password" type="password" name="password" required autocomplete="new-password"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('password') border-red-500 @enderror">
                            @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors @error('password_confirmation') border-red-500 @enderror">
                        </div>


                        <!-- Data Diri Opsional / Tambahan -->
                        <div class="col-span-1 md:col-span-2 border-b border-gray-100 pt-4 pb-2 mb-2 mt-4">
                            <h3 class="text-lg font-bold text-[#0f2a5b]">Data Pendukung (Opsional)</h3>
                            <p class="text-xs text-gray-500">Dapat dilengkapi nanti di menu Pengaturan.</p>
                        </div>

                        <div>
                            <label for="tempat_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                            <input id="tempat_lahir" type="text" name="tempat_lahir" value="{{ old('tempat_lahir') }}"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                        </div>

                        <div>
                            <label for="tanggal_lahir" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                            <input id="tanggal_lahir" type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                        </div>

                        <div>
                            <label for="jenis_kelamin" class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                            <select id="jenis_kelamin" name="jenis_kelamin" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                                <option value="">-- Pilih --</option>
                                <option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div>
                            <label for="status_kawin" class="block text-sm font-medium text-gray-700 mb-1">Status Perkawinan</label>
                            <select id="status_kawin" name="status_kawin" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                                <option value="">-- Pilih --</option>
                                <option value="Belum Kawin" {{ old('status_kawin') == 'Belum Kawin' ? 'selected' : '' }}>Belum Kawin</option>
                                <option value="Kawin" {{ old('status_kawin') == 'Kawin' ? 'selected' : '' }}>Kawin</option>
                                <option value="Cerai Hidup" {{ old('status_kawin') == 'Cerai Hidup' ? 'selected' : '' }}>Cerai Hidup</option>
                                <option value="Cerai Mati" {{ old('status_kawin') == 'Cerai Mati' ? 'selected' : '' }}>Cerai Mati</option>
                            </select>
                        </div>

                        <div>
                            <label for="agama" class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                            <select id="agama" name="agama" class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                                <option value="">-- Pilih --</option>
                                <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                            </select>
                        </div>

                        <div>
                            <label for="perangkat_daerah" class="block text-sm font-medium text-gray-700 mb-1">Unit Kerja / Perangkat Daerah</label>
                            <input id="perangkat_daerah" type="text" name="perangkat_daerah" value="{{ old('perangkat_daerah') }}" placeholder="Contoh: Lapas Kelas I"
                                   class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">
                        </div>

                        <div class="col-span-1 md:col-span-2">
                            <label for="alamat_lengkap" class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                            <textarea id="alamat_lengkap" name="alamat_lengkap" rows="2"
                                      class="w-full px-4 py-3 rounded-lg border border-gray-300 focus:ring-2 focus:ring-[#0f2a5b] focus:border-transparent bg-gray-50 focus:bg-white outline-none transition-colors">{{ old('alamat_lengkap') }}</textarea>
                        </div>

                    </div>

                    <div class="pt-6 border-t border-gray-100 flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600 order-2 sm:order-1">
                            Sudah punya akun? 
                            <a href="{{ route('login') }}" class="font-bold text-[#0f2a5b] hover:text-blue-700 transition-colors">Log In di sini</a>
                        </div>
                        
                        <button type="submit" class="w-full sm:w-auto order-1 sm:order-2 flex justify-center py-3.5 px-8 border border-transparent rounded-lg shadow-sm text-sm font-bold text-white bg-[#0f2a5b] hover:bg-[#1a3a75] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#0f2a5b] transition-colors">
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
                
            </div>
        </div>
    </div>

</body>
</html>
