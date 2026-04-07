<div class="px-6 py-12 max-w-7xl mx-auto min-h-screen bg-bg-soft">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-12 gap-8">
        <div class="space-y-2">
            <h1 class="text-4xl capitalize font-black text-text-dark tracking-tight leading-none">Apa kabar, {{ $user->name }}? 👋</h1>
            <div class="flex items-center gap-3 text-text-light/60 font-bold">
                <span class="flex items-center gap-1.5 px-3 py-1 bg-white border border-border-custom rounded-lg shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    NISN: {{ $user->nisn ?? 'Belum Diatur' }}
                </span>
                <span class="w-1 h-1 bg-text-light/30 rounded-full"></span>
                <span>Selamat membaca hari ini!</span>
            </div>
        </div>
        
        <form action="/logout" method="POST" class="shrink-0">
            @csrf
            <button type="submit" class="inline-flex items-center gap-2.5 px-6 py-4 bg-white text-error-custom border-2 border-border-custom font-black rounded-2xl hover:bg-error-custom hover:text-white hover:border-error-custom transition-all shadow-sm active:scale-95 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" /></svg>
                Keluar Sesi
            </button>
        </form>
    </div>

    <!-- Active Borrowings -->
    <div class="mb-16">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-2 h-8 bg-primary rounded-full shadow-lg shadow-primary/20"></div>
            <h2 class="text-2xl font-black text-text-dark tracking-tight">Sedang Dipinjam</h2>
        </div>

        @if($activeBorrowings->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($activeBorrowings as $borrowing)
                    <div class="group relative bg-white border-2 border-border-custom p-8 rounded-[40px] shadow-sm hover:shadow-2xl hover:shadow-primary/5 hover:border-primary/30 transition-all duration-500 overflow-hidden">
                        <div class="absolute -right-12 -top-12 w-48 h-48 bg-primary/5 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                        
                        <div class="relative z-10 flex flex-col h-full">
                            <div class="flex items-start justify-between mb-8">
                                <span class="px-4 py-2 bg-primary/10 text-primary text-[10px] font-black uppercase tracking-widest rounded-xl">Aktif</span>
                                <div class="text-right">
                                    <p class="text-[10px] font-black text-text-light/50 uppercase tracking-widest mb-0.5">Tenggat</p>
                                    <p class="text-sm font-black text-text-dark">{{ \Carbon\Carbon::parse($borrowing->due_date)->translatedFormat('d M Y') }}</p>
                                </div>
                            </div>

                            <h3 class="text-2xl font-black text-text-dark leading-tight group-hover:text-primary transition-colors mb-2">{{ $borrowing->book->judul }}</h3>
                            <p class="text-sm font-bold text-text-light leading-relaxed mb-8 italic">{{ $borrowing->book->penulis }}</p>
                            
                            <div class="mt-auto pt-6 border-t font-black border-border-custom flex items-center justify-between">
                                <span class="{{ $borrowing->isOverdue() ? 'text-error-custom' : 'text-text-light' }} text-xs">
                                    {{ $borrowing->isOverdue() ? '⚠️ Terlambat!' : '📚 Harap Jaga Buku Ini' }}
                                </span>
                                <div class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white border-2 border-dashed border-border-custom p-16 rounded-[40px] flex flex-col items-center justify-center text-center">
                <div class="w-16 h-16 bg-bg-soft rounded-2xl flex items-center justify-center text-text-light/30 mb-6">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <h4 class="text-xl font-bold text-text-dark mb-1">Kamu belum meminjam buku</h4>
                <p class="text-text-light text-sm">Ayo pilih buku favoritmu dan mulai membaca!</p>
            </div>
        @endif
    </div>

    <!-- History -->
    <div>
        <div class="flex items-center gap-3 mb-8">
            <div class="w-2 h-8 bg-accent rounded-full shadow-lg shadow-accent/20"></div>
            <h2 class="text-2xl font-black text-text-dark tracking-tight text-accent">Riwayat Peminjaman</h2>
        </div>

        <div class="bg-white border-2 border-border-custom rounded-[40px] shadow-sm overflow-hidden border-separate">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-bg-soft/50 border-b-2 border-border-custom">
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Judul Buku</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Tanggal Pinjam</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest">Selesai Pada</th>
                        <th class="px-8 py-6 text-xs font-black text-text-light/50 uppercase tracking-widest text-right">Denda</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-border-custom">
                    @forelse($historyBorrowings as $history)
                        <tr class="hover:bg-bg-soft/30 transition-colors">
                            <td class="px-8 py-6">
                                <div class="font-black text-text-dark truncate max-w-sm">{{ $history->book->judul }}</div>
                                <div class="text-[10px] text-text-light font-bold mt-1 uppercase">{{ $history->book->penulis }}</div>
                            </td>
                            <td class="px-8 py-6 text-sm font-bold text-text-light">
                                {{ \Carbon\Carbon::parse($history->borrow_date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-8 py-6 text-sm font-bold text-text-light">
                                {{ \Carbon\Carbon::parse($history->return_date)->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-8 py-6 text-right">
                                @if($history->fine > 0)
                                    <span class="text-sm font-black text-error-custom italic">Rp {{ number_format($history->fine) }}</span>
                                @else
                                    <span class="text-sm font-black text-success-custom">Selesai Tepat Waktu</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-20 text-center text-text-light italic font-bold">Belum ada riwayat aktivitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
