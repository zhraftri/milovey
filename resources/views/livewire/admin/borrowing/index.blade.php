<div class="p-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div class="space-y-1">
            <h1 class="text-4xl font-black text-text-dark tracking-tight leading-none">Peminjaman Buku 📚</h1>
            <p class="text-text-light font-medium">Kelola sirkulasi buku dan pantau tenggat waktu pengembalian.</p>
        </div>
        
        <a href="{{ route('admin.borrowings.create') }}" 
           class="inline-flex items-center gap-2 px-6 py-4 bg-primary text-white font-black rounded-2xl shadow-lg shadow-primary/25 hover:bg-primary/90 hover:-translate-y-1 transition-all active:scale-95 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 4v16m8-8H4" />
            </svg>
            Tambah Peminjaman
        </a>
    </div>

    <!-- Filter & Search -->
    <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom mb-8 shadow-sm">
        <div class="flex flex-col lg:flex-row gap-4">
            <div class="flex-1 relative group">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-text-light/50 group-focus-within:text-primary transition-colors">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </div>
                <input wire:model.live="search" 
                       type="text" 
                       placeholder="Cari Nama Anggota atau Judul Buku..." 
                       class="w-full pl-12 pr-4 py-4 bg-bg-soft/50 border-2 border-transparent focus:border-primary focus:bg-white rounded-2xl outline-none font-bold text-text-dark placeholder:text-text-light/40 transition-all">
            </div>
            
            <div class="lg:w-64">
                <select wire:model.live="status" 
                        class="w-full px-4 py-4 bg-bg-soft/50 border-2 border-transparent focus:border-primary focus:bg-white rounded-2xl outline-none font-bold text-text-dark transition-all appearance-none cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="borrowed">Sedang Dipinjam</option>
                    <option value="returned">Sudah Dikembalikan</option>
                    <option value="overdue">Terlambat</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Alert Success/Error -->
    @if(session()->has('success'))
        <div class="mb-8 p-4 bg-success-custom/10 border-2 border-success-custom/20 text-success-custom rounded-2xl font-bold flex items-center gap-3 animate-fade-in-down">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            {{ session('success') }}
        </div>
    @endif

    <!-- Borrowing Table -->
    <div class="bg-white rounded-[40px] border-2 border-border-custom shadow-sm overflow-hidden border-separate">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-bg-soft/50">
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Informasi Anggota</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Buku</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Tenggat Waktu</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest text-center">Status</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-border-custom">
                    @forelse($borrowings as $borrowing)
                        <tr class="hover:bg-bg-soft/30 transition-colors group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-accent/10 text-accent rounded-xl flex items-center justify-center font-black text-lg">
                                        {{ $borrowing->user->initials() }}
                                    </div>
                                    <div>
                                        <div class="font-black text-text-dark group-hover:text-primary transition-colors">{{ $borrowing->user->name }}</div>
                                        <div class="text-xs font-bold text-text-light/60">NISN: {{ $borrowing->user->nisn ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="max-w-xs">
                                    <div class="font-black text-text-dark leading-tight">{{ $borrowing->book->judul }}</div>
                                    <div class="text-xs font-bold text-text-light/60 mt-1">{{ $borrowing->book->penulis }}</div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <div class="space-y-1">
                                    <div class="text-sm font-black text-text-dark">{{ \Carbon\Carbon::parse($borrowing->borrow_date)->translatedFormat('d M Y') }}</div>
                                    <div class="text-[10px] uppercase font-black text-text-light/40 tracking-wider">Hanya s/d {{ \Carbon\Carbon::parse($borrowing->due_date)->translatedFormat('d M Y') }}</div>
                                </div>
                            </td>
                            <td class="px-8 py-6 text-center">
                                @if($borrowing->status === 'returned')
                                    <span class="inline-flex px-4 py-2 bg-success-custom/10 text-success-custom text-xs font-black rounded-lg uppercase tracking-wider">Returned</span>
                                @elseif($borrowing->isOverdue())
                                    <span class="inline-flex px-4 py-2 bg-error-custom/10 text-error-custom text-xs font-black rounded-lg uppercase tracking-wider animate-pulse">Overdue</span>
                                @else
                                    <span class="inline-flex px-4 py-2 bg-info-custom/10 text-info-custom text-xs font-black rounded-lg uppercase tracking-wider">Borrowed</span>
                                @endif
                            </td>
                            <td class="px-8 py-6 text-right">
                                @if($borrowing->status === 'borrowed')
                                    <button wire:click="returnBook({{ $borrowing->id }})" 
                                            wire:confirm="Buku ini benar sudah dikembalikan?"
                                            class="inline-flex items-center gap-2 px-4 py-2 bg-white text-primary border-2 border-primary/20 hover:border-primary hover:bg-primary hover:text-white font-black rounded-xl text-sm transition-all shadow-sm">
                                        Kembalikan
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6" /></svg>
                                    </button>
                                @else
                                    <span class="text-xs font-black text-text-light/30 italic">No Action Needed</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-20 text-center">
                                <div class="flex flex-col items-center justify-center space-y-4">
                                    <div class="w-20 h-20 bg-bg-soft rounded-full flex items-center justify-center text-text-light/20">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                    <p class="font-bold text-text-light leading-relaxed">Belum ada data peminjaman yang ditemukan.<br><span class="text-sm font-normal opacity-60">Silakan tambahkan data baru atau ubah kriteria pencarian.</span></p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="p-8 bg-bg-soft/30 border-t-2 border-border-custom">
            {{ $borrowings->links() }}
        </div>
    </div>
</div>
