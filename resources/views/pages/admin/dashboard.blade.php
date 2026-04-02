<x-layouts.app>
    <div class="p-6">
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-black text-text-dark">Dashboard Admin</h1>
                <p class="text-text-light text-sm italic">Selamat datang kembali, Admin!</p>
            </div>
            
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="px-5 py-2.5 bg-white text-error-custom border-2 border-border-custom font-bold rounded-xl hover:bg-error-custom hover:text-white transition-all shadow-sm">
                    Keluar
                </button>
            </form>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Pilihan Menu -->
            <a href="{{ route('books.index') }}" class="group bg-white p-6 rounded-[24px] border-2 border-border-custom shadow-sm hover:border-primary hover:shadow-lg hover:shadow-primary/10 transition-all cursor-pointer">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-primary/10 text-primary rounded-xl flex items-center justify-center group-hover:bg-primary group-hover:text-white transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                    </div>
                </div>
                <h3 class="font-black text-lg text-text-dark group-hover:text-primary transition-colors">Manajemen Buku</h3>
                <p class="text-xs text-text-light mt-1 font-semibold">Kelola koleksi buku & stok perpustakaan</p>
            </a>
            
            <div class="bg-white p-6 rounded-[24px] border-2 border-border-custom shadow-sm opacity-50 cursor-not-allowed">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-12 h-12 bg-bg-soft text-text-light rounded-xl flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                </div>
                <h3 class="font-black text-lg text-text-dark">Data Siswa</h3>
                <p class="text-xs text-text-light mt-1 font-semibold">Kelola akun & data diri siswa</p>
            </div>
        </div>
    </div>
</x-layouts.app>