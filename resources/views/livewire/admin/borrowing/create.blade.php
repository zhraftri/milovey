<div class="p-8 pb-20">
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center gap-4 mb-10">
            <a href="{{ route('admin.borrowings') }}" 
               class="w-12 h-12 bg-white text-text-dark border-2 border-border-custom rounded-xl flex items-center justify-center hover:bg-bg-soft transition-all shadow-sm active:scale-95">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" /></svg>
            </a>
            <div class="space-y-1">
                <h1 class="text-3xl font-black text-text-dark tracking-tight leading-none">Tambah Peminjaman Baru</h1>
                <p class="text-text-light font-bold text-sm tracking-wide uppercase opacity-50">Sirkulasi Perpustakaan</p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-start">
            <!-- Form Section -->
            <div class="md:col-span-2 space-y-8">
                <form wire:submit="store" class="bg-white p-10 rounded-[40px] border-2 border-border-custom shadow-sm space-y-8 relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-64 h-64 bg-primary/5 rounded-full pointer-events-none"></div>

                    <!-- Pilih Anggota -->
                    <div class="space-y-4 relative">
                        <label class="text-sm font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-primary rounded-full"></span>
                            Anggota (Siswa)
                        </label>
                        <div class="relative group" x-data="{ open: false }">
                            <input wire:model.live="studentSearch" 
                                   @focus="open = true"
                                   @click.away="open = false"
                                   type="text" 
                                   placeholder="Ketik nama untuk mencari..." 
                                   class="w-full px-6 py-4 bg-bg-soft/50 border-2 border-transparent focus:border-primary focus:bg-white rounded-2xl outline-none font-bold text-text-dark placeholder:text-text-light/30 transition-all">
                            
                            @if($studentSearch && $students->count() > 0)
                                <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-border-custom rounded-2xl shadow-xl overflow-hidden animate-fade-in">
                                    @foreach($students as $student)
                                        <button type="button" 
                                                wire:click="selectStudent({{ $student->id }})"
                                                @click="open = false"
                                                class="w-full text-left px-6 py-4 hover:bg-primary hover:text-white transition-colors group">
                                            <div class="font-black group-hover:text-white">{{ $student->name }}</div>
                                            <div class="text-xs font-bold text-text-light/60 group-hover:text-white/80">NISN: {{ $student->nisn ?? '-' }}</div>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @error('user_id') <span class="text-error-custom text-xs font-black">{{ $message }}</span> @enderror
                    </div>

                    <!-- Pilih Buku -->
                    <div class="space-y-4 relative">
                        <label class="text-sm font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-accent rounded-full"></span>
                            Buku
                        </label>
                        <div class="relative group" x-data="{ open: false }">
                            <input wire:model.live="bookSearch" 
                                   @focus="open = true"
                                   @click.away="open = false"
                                   type="text" 
                                   placeholder="Ketik judul buku untuk mencari..." 
                                   class="w-full px-6 py-4 bg-bg-soft/50 border-2 border-transparent focus:border-accent focus:bg-white rounded-2xl outline-none font-bold text-text-dark placeholder:text-text-light/30 transition-all">
                            
                            @if($bookSearch && $books->count() > 0)
                                <div x-show="open" class="absolute z-50 w-full mt-2 bg-white border-2 border-border-custom rounded-2xl shadow-xl overflow-hidden animate-fade-in">
                                    @foreach($books as $book)
                                        <button type="button" 
                                                wire:click="selectBook({{ $book->id }})"
                                                @click="open = false"
                                                class="w-full text-left px-6 py-4 hover:bg-accent hover:text-white transition-colors group">
                                            <div class="font-black group-hover:text-white leading-tight">{{ $book->judul }}</div>
                                            <div class="text-xs font-bold text-text-light/60 group-hover:text-white/80 mt-1">Stok Tersedia: {{ $book->stok }} • {{ $book->penulis }}</div>
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                        @error('book_id') <span class="text-error-custom text-xs font-black">{{ $message }}</span> @enderror
                    </div>

                    <!-- Durasi Peminjaman -->
                    <div class="space-y-4 relative">
                        <label class="text-sm font-black text-text-dark uppercase tracking-widest flex items-center gap-2">
                            <span class="w-1.5 h-4 bg-warning-custom rounded-full"></span>
                            Durasi (Hari)
                        </label>
                        <div class="flex items-center gap-4">
                            <div class="flex-1 relative group">
                                <input wire:model="duration" 
                                       type="number" 
                                       min="1" max="30"
                                       class="w-full px-6 py-4 bg-bg-soft/50 border-2 border-transparent focus:border-warning-custom focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all">
                                <div class="absolute inset-y-0 right-6 flex items-center text-text-light/40 font-black text-xs uppercase tracking-widest pointer-events-none">Hari</div>
                            </div>
                            <div class="text-xs font-bold text-text-light leading-snug w-32">
                                Standar peminjaman adalah 7 hari.
                            </div>
                        </div>
                        @error('duration') <span class="text-error-custom text-xs font-black">{{ $message }}</span> @enderror
                    </div>

                    <button type="submit" 
                            class="w-full py-5 bg-text-dark text-white font-black text-lg rounded-[24px] shadow-xl shadow-text-dark/10 hover:bg-black hover:-translate-y-1 transition-all active:scale-95 flex items-center justify-center gap-3 group">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                        </svg>
                        Konfirmasi Peminjaman
                    </button>
                </form>
            </div>

            <!-- Side Info Section -->
            <div class="space-y-6">
                <div class="bg-primary/10 border-2 border-primary/20 p-8 rounded-[40px] space-y-4 shadow-sm">
                    <div class="w-12 h-12 bg-primary text-white rounded-2xl flex items-center justify-center shadow-lg shadow-primary/20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-black text-text-dark leading-tight">Instruksi Penting</h3>
                    <ul class="space-y-3">
                        <li class="flex items-start gap-2 text-sm font-bold text-text-dark/70 leading-relaxed">
                            <span class="mt-1 w-1.5 h-1.5 bg-primary rounded-full shrink-0"></span>
                            Pastikan NISN siswa telah diverifikasi.
                        </li>
                        <li class="flex items-start gap-2 text-sm font-bold text-text-dark/70 leading-relaxed">
                            <span class="mt-1 w-1.5 h-1.5 bg-primary rounded-full shrink-0"></span>
                            Cek kondisi buku sebelum diberikan ke siswa.
                        </li>
                        <li class="flex items-start gap-2 text-sm font-bold text-text-dark/70 leading-relaxed">
                            <span class="mt-1 w-1.5 h-1.5 bg-primary rounded-full shrink-0"></span>
                            Buku yang out-of-stock tidak akan muncul di kolom pencarian.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    @if(session()->has('error'))
        <div class="fixed bottom-10 right-10 p-6 bg-error-custom text-white rounded-[24px] shadow-2xl flex items-center gap-4 animate-bounce-short z-50">
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <div>
                <p class="font-black text-sm uppercase tracking-widest leading-none">Terjadi Kesalahan</p>
                <p class="font-bold mt-1">{{ session('error') }}</p>
            </div>
        </div>
    @endif
</div>
