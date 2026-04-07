<x-layouts.admin>
    <div class="p-8">
        <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
            <div class="space-y-1">
                <h1 class="text-4xl font-black text-text-dark tracking-tight">Halo, Admin! 👋</h1>
                <p class="text-text-light font-medium">Selamat datang di pusat kendali SIPERPUS.</p>
            </div>
            
            <div class="flex items-center gap-3 bg-white p-2 rounded-2xl border-2 border-border-custom shadow-sm">
                <div class="px-4 py-2 bg-success-custom/10 text-success-custom rounded-xl text-xs font-black uppercase tracking-wider">System Online</div>
                <div class="w-2 h-2 rounded-full bg-success-custom animate-pulse mr-2"></div>
            </div>
        </div>
        
        <!-- Statistik Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <!-- Total Buku -->
            <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom shadow-sm hover:shadow-xl hover:shadow-primary/5 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 flex items-center gap-5">
                    <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-primary group-hover:text-white transition-all duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-text-light font-bold text-xs uppercase tracking-widest mb-1">Total Koleksi</p>
                        <h4 class="text-3xl font-black text-text-dark tabular-nums">{{ number_format($stats['totalBooks']) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Total Anggota -->
            <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom shadow-sm hover:shadow-xl hover:shadow-success-custom/5 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-success-custom/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 flex items-center gap-5">
                    <div class="w-14 h-14 bg-success-custom/10 text-success-custom rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-success-custom group-hover:text-white transition-all duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-text-light font-bold text-xs uppercase tracking-widest mb-1">Total Anggota</p>
                        <h4 class="text-3xl font-black text-text-dark tabular-nums">{{ number_format($stats['totalSiswa']) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Stok Tersedia -->
            <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom shadow-sm hover:shadow-xl hover:shadow-warning-custom/5 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-warning-custom/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 flex items-center gap-5">
                    <div class="w-14 h-14 bg-warning-custom/10 text-warning-custom rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-warning-custom group-hover:text-white transition-all duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-text-light font-bold text-xs uppercase tracking-widest mb-1">Stok Tersedia</p>
                        <h4 class="text-3xl font-black text-text-dark tabular-nums">{{ number_format($stats['totalStok']) }}</h4>
                    </div>
                </div>
            </div>

            <!-- Peminjaman Aktif -->
            <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom shadow-sm hover:shadow-xl hover:shadow-info-custom/5 transition-all group overflow-hidden relative">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-info-custom/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                <div class="relative z-10 flex items-center gap-5">
                    <div class="w-14 h-14 bg-info-custom/10 text-info-custom rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-info-custom group-hover:text-white transition-all duration-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-text-light font-bold text-xs uppercase tracking-widest mb-1">Peminjaman</p>
                        <h4 class="text-3xl font-black text-text-dark tabular-nums">{{ number_format($stats['peminjamanAktif']) }}</h4>
                    </div>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3 mb-6">
            <div class="w-1.5 h-8 bg-primary rounded-full"></div>
            <h2 class="text-2xl font-black text-text-dark leading-none">Pilihan Menu</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <a href="{{ route('books.index') }}" 
               class="group relative bg-white p-8 rounded-[40px] border-2 border-border-custom shadow-sm hover:border-primary hover:shadow-2xl hover:shadow-primary/20 transition-all duration-500 overflow-hidden">
                <!-- Decorative background -->
                <div class="absolute -right-10 -bottom-10 w-40 h-40 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-primary/10 text-primary rounded-3xl flex items-center justify-center mb-6 group-hover:bg-primary group-hover:text-white transition-all duration-500 group-hover:scale-110 group-hover:rotate-3">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                    <h3 class="font-black text-2xl text-text-dark group-hover:text-primary transition-colors">Manajemen Buku</h3>
                    <p class="text-text-light mt-3 font-semibold text-sm leading-relaxed">Kelola seluruh koleksi buku, cek ketersediaan stok, dan perbarui data katalog perpustakaan.</p>
                    
                    <div class="mt-8 flex items-center gap-2 text-primary font-black text-sm group-hover:translate-x-2 transition-transform">
                        Explore <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M14 5l7 7m0 0l-7 7m7-7H3" /></svg>
                    </div>
                </div>
            </a>
            
            <div class="group relative bg-white p-8 rounded-[40px] border-2 border-border-custom shadow-sm opacity-50 cursor-not-allowed grayscale-[0.5]">
                <div class="w-16 h-16 bg-bg-soft text-text-light rounded-3xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <h3 class="font-black text-2xl text-text-dark">Data Siswa</h3>
                <p class="text-text-light mt-3 font-semibold text-sm leading-relaxed">Kelola akun pengguna, pantau aktivitas siswa, dan verifikasi pendaftaran anggota baru.</p>
                <div class="mt-8 text-xs font-black text-text-light/50 uppercase tracking-widest">Coming Soon</div>
            </div>

            <div class="group relative bg-white p-8 rounded-[40px] border-2 border-border-custom shadow-sm opacity-50 cursor-not-allowed grayscale-[0.5]">
                <div class="w-16 h-16 bg-bg-soft text-text-light rounded-3xl flex items-center justify-center mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <h3 class="font-black text-2xl text-text-dark">Peminjaman</h3>
                <p class="text-text-light mt-3 font-semibold text-sm leading-relaxed">Pantau alur keluar-masuk buku, verifikasi pengembalian, dan kelola denda keterlambatan.</p>
                <div class="mt-8 text-xs font-black text-text-light/50 uppercase tracking-widest">Coming Soon</div>
            </div>
        </div>
    </div>
</x-layouts.admin>