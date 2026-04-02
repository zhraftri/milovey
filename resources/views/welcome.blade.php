<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIPERPUS - Sistem Informasi Perpustakaan</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-bg-soft font-sans text-text-dark antialiased" x-data="{ loginModal: false }">
    <!-- Navigation -->
    <nav class="flex items-center justify-between px-8 py-6 max-w-7xl mx-auto">
        <div class="flex items-center gap-2">
            <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center text-white shadow-lg shadow-primary/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <div>
                <h1 class="font-black text-xl tracking-tight leading-none text-text-dark">SIPERPUS</h1>
                <p class="text-[10px] uppercase tracking-widest text-text-light font-bold">Library System</p>
            </div>
        </div>
        
        <div class="hidden md:flex items-center gap-8">
            <a href="#about" class="text-sm font-semibold text-text-light hover:text-primary transition-colors">About</a>
            <a href="#features" class="text-sm font-semibold text-text-light hover:text-primary transition-colors">Features</a>
            <a href="#contact" class="text-sm font-semibold text-text-light hover:text-primary transition-colors">Contact</a>
        </div>

        <div class="flex items-center gap-4">
            <button @click="loginModal = true" class="px-6 py-2.5 bg-primary text-white font-bold rounded-xl shadow-lg shadow-primary/20 hover:bg-primary-light transition-all active:scale-95">
                Login
            </button>
            <a href="/register" class="hidden sm:block px-6 py-2.5 bg-white text-text-dark border-2 border-border-custom font-bold rounded-xl hover:bg-bg-soft transition-all">
                Register
            </a>
        </div>
    </nav>

    <!-- Hero Content -->
    <main class="max-w-7xl mx-auto px-8 py-20 lg:py-32 flex flex-col items-center text-center">
        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent/10 text-accent font-bold text-xs mb-8 animate-bounce">
            <span class="relative flex h-2 w-2">
                <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-accent opacity-75"></span>
                <span class="relative inline-flex rounded-full h-2 w-2 bg-accent"></span>
            </span>
            New Books Available!
        </div>
        
        <h2 class="text-5xl lg:text-7xl font-black text-text-dark leading-[1.1] mb-8 bg-clip-text">
            Jelajahi Dunia Lewat <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-accent">Halaman Buku Terpercaya.</span>
        </h2>
        
        <p class="text-lg text-text-light max-w-2xl mb-12 leading-relaxed">
            SIPERPUS hadir untuk memberikan kemudahan bagi Siswa dan Guru dalam mengakses koleksi pustaka sekolah secara digital dan modern.
        </p>

        <div class="flex flex-wrap items-center justify-center gap-4">
            <button @click="loginModal = true" class="px-8 py-4 bg-primary text-white text-lg font-black rounded-2xl shadow-xl shadow-primary/30 hover:scale-105 transition-transform">
                Mulai Pinjam Buku
            </button>
            <a href="#features" class="px-8 py-4 bg-white text-text-dark text-lg font-black rounded-2xl border-2 border-border-custom hover:bg-bg-soft transition-colors">
                Pelajari Fitur
            </a>
        </div>

        <div class="mt-20 grid grid-cols-2 md:grid-cols-4 gap-8 opacity-50 grayscale hover:grayscale-0 transition-all duration-700">
            <!-- Placeholders for partners or book covers -->
            <div class="px-8 py-4 bg-white rounded-xl border-2 border-border-custom flex items-center justify-center italic font-bold text-text-light italic">Literasi</div>
            <div class="px-8 py-4 bg-white rounded-xl border-2 border-border-custom flex items-center justify-center italic font-bold text-text-light italic">E-Book</div>
            <div class="px-8 py-4 bg-white rounded-xl border-2 border-border-custom flex items-center justify-center italic font-bold text-text-light italic">Pustaka</div>
            <div class="px-8 py-4 bg-white rounded-xl border-2 border-border-custom flex items-center justify-center italic font-bold text-text-light italic">EduSync</div>
        </div>
    </main>

    <!-- Login Modal -->
    <div 
        x-show="loginModal" 
        class="fixed inset-0 z-50 overflow-y-auto" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        style="display: none;"
    >
        <div class="flex items-center justify-center min-h-screen p-4">
            <!-- Overlay -->
            <div @click="loginModal = false" class="fixed inset-0 bg-black/40 backdrop-blur-sm"></div>

            <!-- Modal Content -->
            <div 
                x-show="loginModal" 
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="scale-95 opacity-0 translate-y-8"
                x-transition:enter-end="scale-100 opacity-100 translate-y-0"
                class="relative bg-white w-full max-w-lg rounded-[32px] shadow-2xl p-8 md:p-12"
            >
                <button @click="loginModal = false" class="absolute top-6 right-6 p-2 rounded-full hover:bg-bg-soft text-text-light transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <div class="text-center mb-10">
                    <h3 class="text-3xl font-black text-text-dark mb-3">Pilih Mode Login</h3>
                    <p class="text-text-light">Silakan pilih akses yang sesuai dengan profil Anda.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Option Siswa -->
                    <a href="/login-siswa" class="group relative p-6 bg-primary/5 rounded-[24px] border-2 border-primary/20 hover:border-primary hover:bg-primary transition-all text-center">
                        <div class="w-16 h-16 bg-primary rounded-2xl mx-auto flex items-center justify-center text-white mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                            </svg>
                        </div>
                        <h4 class="font-black text-primary group-hover:text-white transition-colors">Sebagai Siswa</h4>
                    </a>

                    <!-- Option Admin -->
                    <a href="/login-admin" class="group relative p-6 bg-accent/5 rounded-[24px] border-2 border-accent/20 hover:border-accent hover:bg-accent transition-all text-center">
                        <div class="w-16 h-16 bg-accent rounded-2xl mx-auto flex items-center justify-center text-white mb-4 group-hover:scale-110 transition-transform">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <h4 class="font-black text-accent group-hover:text-white transition-colors">Sebagai Admin</h4>
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>