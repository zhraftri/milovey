<x-layouts.admin>
    <div class="p-6 max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-text-light hover:text-primary transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Buku
            </a>
            <h1 class="text-3xl font-black text-text-dark">Edit Buku</h1>
            <p class="text-text-light">Perbarui informasi buku "{{ $book->judul }}".</p>
        </div>

        <form action="{{ route('books.update', $book) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')
            
            <div class="bg-white p-8 rounded-[32px] border-2 border-border-custom shadow-sm grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul -->
                <div class="md:col-span-2">
                    <label for="judul" class="block text-sm font-black text-text-dark mb-2">Judul Buku</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul', $book->judul) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold">
                    @error('judul') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Penulis -->
                <div>
                    <label for="penulis" class="block text-sm font-black text-text-dark mb-2">Penulis</label>
                    <input type="text" name="penulis" id="penulis" value="{{ old('penulis', $book->penulis) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold">
                    @error('penulis') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Penerbit -->
                <div>
                    <label for="penerbit" class="block text-sm font-black text-text-dark mb-2">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit', $book->penerbit) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold">
                    @error('penerbit') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Tahun Terbit -->
                <div>
                    <label for="tahun_terbit" class="block text-sm font-black text-text-dark mb-2">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all font-semibold">
                    @error('tahun_terbit') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-black text-text-dark mb-2">Jumlah Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', $book->stok) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all font-semibold">
                    @error('stok') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Cover -->
                <div class="md:col-span-2">
                    <label for="cover" class="block text-sm font-black text-text-dark mb-2">Cover Buku (Kosongkan jika tidak diubah)</label>
                    
                    <div class="flex items-center gap-6 p-6 bg-bg-soft rounded-2xl border-2 border-border-custom">
                        <div class="w-20 h-28 bg-white rounded-lg border border-border-custom overflow-hidden flex-shrink-0">
                            @if($book->cover)
                                <img src="{{ asset('storage/' . $book->cover) }}" alt="{{ $book->judul }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-text-light opacity-20">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                        <div class="flex-1 relative group">
                            <input type="file" name="cover" id="cover" accept="image/*"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="px-5 py-6 bg-white border-2 border-dashed border-border-custom rounded-xl group-hover:border-primary transition-all text-center">
                                <p class="text-sm font-bold text-text-light">Pilih file baru...</p>
                            </div>
                        </div>
                    </div>
                    @error('cover') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <button type="submit" class="px-10 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-light transition-all active:scale-95">
                    Update Buku
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
