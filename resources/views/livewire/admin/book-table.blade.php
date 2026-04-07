<div class="bg-white rounded-2xl border-2 border-border-custom shadow-sm overflow-hidden">
    <!-- Header dengan Search Bar -->
    <div class="p-6 border-b-2 border-border-custom flex flex-col md:flex-row md:items-center justify-between gap-4 bg-bg-soft/30">
        <div class="relative w-full md:max-w-md group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-primary group-focus-within:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input 
                wire:model.live.debounce.300ms="search"
                type="text" 
                spellcheck="false"
                autocomplete="off"
                class="block w-full pl-12 pr-4 py-3 bg-white border-2 border-border-custom rounded-xl text-sm font-bold text-text-dark placeholder-text-light/60 focus:border-primary focus:ring-4 focus:ring-primary/10 outline-hidden transition-all shadow-sm"
                placeholder="Cari judul, penulis, atau penerbit..."
            >
            @if($search)
                <button 
                    wire:click="$set('search', '')" 
                    class="absolute inset-y-0 right-0 pr-4 flex items-center text-text-light hover:text-error-custom transition-colors"
                >
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                </button>
            @endif
        </div>
        <div class="text-xs font-bold text-text-light uppercase tracking-widest bg-white px-4 py-2 rounded-lg border border-border-custom px-4 shadow-sm">
            Total: <span class="text-primary">{{ $books->total() }}</span> Buku
        </div>
    </div>

    <!-- Tabel -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-bg-soft border-b-2 border-border-custom">
                <tr>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-text-light">Cover</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-text-light">Informasi Buku</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-text-light">Penerbit & Tahun</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-text-light">Stok</th>
                    <th class="px-6 py-4 text-xs font-black uppercase tracking-wider text-text-light text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border-custom">
                @forelse($books as $book)
                    <tr wire:key="{{ $book->id }}" class="hover:bg-bg-soft/50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="w-12 h-16 bg-bg-soft rounded-lg overflow-hidden border border-border-custom flex items-center justify-center shadow-sm">
                                @if($book->cover)
                                    <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}" class="w-full h-full object-cover">
                                @else
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-text-light opacity-20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                @endif
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-text-dark">{{ $book->judul }}</div>
                            <div class="text-sm text-text-light">{{ $book->penulis }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="text-sm font-semibold text-text-dark">{{ $book->penerbit }}</div>
                            <div class="text-xs text-text-light">{{ $book->tahun_terbit }}</div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold {{ $book->stok > 5 ? 'bg-primary/10 text-primary' : 'bg-error-custom/10 text-error-custom' }}">
                                {{ $book->stok }} eks
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('books.edit', $book) }}" class="p-2 bg-accent/10 text-accent rounded-lg hover:bg-accent hover:text-white transition-all shadow-sm">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                        <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                    </svg>
                                </a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 bg-error-custom/10 text-error-custom rounded-lg hover:bg-error-custom hover:text-white transition-all shadow-sm">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-20 text-center">
                            <div class="flex flex-col items-center gap-2 opacity-50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-text-light" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 9.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p class="text-text-light font-bold">Buku tidak ditemukan.</p>
                                <button wire:click="$set('search', '')" class="text-primary text-sm hover:underline">Hapus pencarian</button>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($books->hasPages())
        <div class="px-6 py-4 bg-bg-soft border-t border-border-custom">
            {{ $books->links() }}
        </div>
    @endif
</div>
