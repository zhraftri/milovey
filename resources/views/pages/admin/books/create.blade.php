<x-layouts.admin>
    <div class="p-6 max-w-4xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-2 text-sm font-bold text-text-light hover:text-primary transition-colors mb-4">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z" clip-rule="evenodd" />
                </svg>
                Kembali ke Daftar Buku
            </a>
            <h1 class="text-3xl font-black text-text-dark">Tambah Buku Baru</h1>
            <p class="text-text-light">Lengkapi formulir di bawah untuk menambah koleksi buku.</p>
        </div>

        <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="bg-white p-8 rounded-[32px] border-2 border-border-custom shadow-sm grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Judul -->
                <div class="md:col-span-2">
                    <label for="judul" class="block text-sm font-black text-text-dark mb-2">Judul Buku</label>
                    <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold"
                        placeholder="Masukkan judul lengkap buku">
                    @error('judul') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Penulis -->
                <div>
                    <label for="penulis" class="block text-sm font-black text-text-dark mb-2">Penulis</label>
                    <input type="text" name="penulis" id="penulis" value="{{ old('penulis') }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold"
                        placeholder="Nama pengarang">
                    @error('penulis') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Penerbit -->
                <div>
                    <label for="penerbit" class="block text-sm font-black text-text-dark mb-2">Penerbit</label>
                    <input type="text" name="penerbit" id="penerbit" value="{{ old('penerbit') }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold"
                        placeholder="Nama perusahaan penerbit">
                    @error('penerbit') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Tahun Terbit -->
                <div>
                    <label for="tahun_terbit" class="block text-sm font-black text-text-dark mb-2">Tahun Terbit</label>
                    <input type="number" name="tahun_terbit" id="tahun_terbit" value="{{ old('tahun_terbit', date('Y')) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold">
                    @error('tahun_terbit') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Stok -->
                <div>
                    <label for="stok" class="block text-sm font-black text-text-dark mb-2">Jumlah Stok</label>
                    <input type="number" name="stok" id="stok" value="{{ old('stok', 0) }}" required
                        class="w-full px-5 py-4 bg-bg-soft border-2 border-border-custom rounded-2xl focus:border-primary focus:ring-0 transition-all placeholder:text-text-light/50 font-semibold">
                    @error('stok') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>

                <!-- Cover -->
                <div class="md:col-span-2">
                    <label for="cover" class="block text-sm font-black text-text-dark mb-2">Cover Buku</label>
                    <div class="relative group">
                        <input type="file" name="cover" id="cover" accept="image/*"
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        <div class="px-5 py-8 bg-bg-soft border-2 border-dashed border-border-custom rounded-2xl group-hover:border-primary transition-all text-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-text-light mx-auto mb-2 opacity-40" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-sm font-bold text-text-light">Klik atau drop file gambar di sini</p>
                            <p class="text-xs text-text-light opacity-50 mt-1">PNG, JPG up to 2MB</p>
                        </div>
                    </div>
                    @error('cover') <p class="text-error-custom text-xs mt-2 font-bold">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="flex justify-end gap-4">
                <button type="submit" class="px-10 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:bg-primary-light transition-all active:scale-95">
                    Simpan Buku
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin>
