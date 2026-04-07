<div class="p-8 pb-32">
    <div class="max-w-5xl mx-auto">
        <!-- Breadcrumbs & Header -->
        <div class="flex items-center gap-4 mb-10">
            <a href="{{ route('admin.students') }}" 
               class="w-12 h-12 bg-white text-text-dark border-2 border-border-custom rounded-xl flex items-center justify-center hover:bg-bg-soft transition-all shadow-sm active:scale-95 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-text-dark tracking-tight leading-none italic">Daftarkan Siswa Baru</h1>
                <p class="text-[10px] font-black text-text-light/50 uppercase tracking-[0.2em]">Sistem Manajemen Anggota SIPERPUS</p>
            </div>
        </div>

        <form wire:submit="store" class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
            <!-- Main Form Card -->
            <div class="lg:col-span-2 bg-white p-10 rounded-[40px] border-2 border-border-custom shadow-sm space-y-10 relative overflow-hidden">
                <div class="absolute -right-24 -top-24 w-72 h-72 bg-primary/5 rounded-full pointer-events-none"></div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Nama Lengkap -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-primary rounded-full"></span>
                            Nama Lengkap
                        </label>
                        <input wire:model="name" type="text" placeholder="Contoh: Ahmad Fauzan" 
                               class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-primary focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all">
                        @error('name') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <!-- Email -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-accent rounded-full"></span>
                            Email Aktif
                        </label>
                        <input wire:model="email" type="email" placeholder="ahmad@fauzan.com" 
                               class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-accent focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all">
                        @error('email') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <!-- Username -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-warning-custom rounded-full"></span>
                            Username Unik
                        </label>
                        <input wire:model="username" type="text" placeholder="ahmad_fauzan" 
                               class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-warning-custom focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all">
                        @error('username') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                    </div>

                    <!-- NISN -->
                    <div class="space-y-3">
                        <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-info-custom rounded-full"></span>
                            Nomor Identitas (L/P + 9 Digit)
                        </label>
                        <input wire:model="nisn" type="text" placeholder="Contoh: P123456789" 
                               class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-info-custom focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all uppercase">
                        @error('nisn') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                        <p class="text-[9px] font-bold text-text-light/50 px-2 italic">Gunakan P untuk Perempuan atau L untuk Laki-laki.</p>
                    </div>
                </div>

                <!-- Jurusan -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-text-dark rounded-full"></span>
                        Jurusan / Kompetensi Keahlian
                    </label>
                    <input wire:model="jurusan" type="text" placeholder="Contoh: Rekayasa Perangkat Lunak" 
                           class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-text-dark focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all">
                    @error('jurusan') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                </div>

                <!-- Alamat -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-text-light/30 rounded-full"></span>
                        Alamat Lengkap
                    </label>
                    <textarea wire:model="alamat" rows="3" placeholder="Jl. Merdeka No. 123, Kelurahan..."
                              class="w-full px-6 py-4 bg-bg-soft/40 border-2 border-transparent focus:border-text-light/50 focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all resize-none"></textarea>
                    @error('alamat') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic">{{ $message }}</p> @enderror
                </div>

                <!-- Password -->
                <div class="space-y-3">
                    <label class="text-[10px] font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                        <span class="w-1.5 h-4 bg-error-custom rounded-full"></span>
                        Password Login
                    </label>
                    <div class="relative group">
                        <input wire:model="password" type="password" placeholder="Min. 6 Karakter" 
                               class="w-full px-6 py-10 bg-bg-soft/40 border-2 border-transparent focus:border-error-custom focus:bg-white rounded-3xl outline-none font-black text-3xl text-text-dark placeholder:text-text-light/20 placeholder:text-sm text-center transition-all tracking-widest">
                    </div>
                    @error('password') <p class="text-[10px] font-black text-error-custom uppercase tracking-wide px-2 italic text-center">{{ $message }}</p> @enderror
                    <p class="text-[9px] text-center font-black text-text-light uppercase tracking-widest opacity-40 italic">Pastikan password dicatat dengan benar untuk diberikan ke siswa.</p>
                </div>

                <div class="pt-6">
                    <button type="submit" 
                            class="w-full py-6 bg-primary text-white font-black text-xl rounded-[32px] shadow-2xl shadow-primary/30 hover:bg-primary/90 hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3 group">
                        Daftarkan Siswa Sekarang
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 5l7 7-7 7M5 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Side Info Cards -->
            <div class="space-y-6">
                <!-- Info Card 1 -->
                <div class="bg-primary/10 border-2 border-primary/20 p-8 rounded-[40px] space-y-4 shadow-sm relative overflow-hidden group hover:scale-[1.02] transition-transform duration-500">
                    <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-primary/20 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-1.428A14.59 14.59 0 014.242 16.294M7 3a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-black text-text-dark leading-tight">Keamanan Data</h3>
                    <p class="text-xs font-bold text-text-dark/70 leading-relaxed italic">
                        Username dan NISN bersifat unik dan tidak dapat diubah setelah didaftarkan. Pastikan data sudah valid sesuai buku induk siswa.
                    </p>
                </div>

                <!-- Info Card 2 -->
                <div class="bg-accent/10 border-2 border-accent/20 p-8 rounded-[40px] space-y-4 shadow-sm relative overflow-hidden group hover:scale-[1.02] transition-transform duration-500">
                    <div class="absolute -right-8 -bottom-8 w-24 h-24 bg-accent/20 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                    <div class="w-12 h-12 bg-accent text-white rounded-2xl flex items-center justify-center shadow-lg shadow-accent/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-black text-text-dark leading-tight">Proses Cepat</h3>
                    <p class="text-xs font-bold text-text-dark/70 leading-relaxed italic">
                        Siswa yang baru didaftarkan akan langsung memiliki akses ke sistem SIPERPUS menggunakan Username dan Password yang Anda tentukan.
                    </p>
                </div>
            </div>
        </form>
    </div>
</div>
