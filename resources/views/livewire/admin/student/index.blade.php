<div class="p-8 pb-20">
    <div class="flex flex-col md:flex-row md:items-center justify-between mb-10 gap-4">
        <div class="space-y-2">
            <h1 class="text-4xl font-black text-text-dark tracking-tight leading-none italic">Data Siswa 👨‍🎓</h1>
            <p class="text-text-light font-bold text-sm tracking-wide uppercase opacity-60">Pusat Manajemen Anggota Perpustakaan</p>
        </div>
        
        <a href="{{ route('admin.students.create') }}" 
           class="inline-flex items-center gap-2.5 px-6 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/25 hover:bg-primary/90 hover:-translate-y-1 transition-all active:scale-95 group">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover:rotate-90 transition-transform duration-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
            </svg>
            Tambah Siswa Baru
        </a>
    </div>

    <!-- Search Section -->
    <div class="bg-white p-6 rounded-[32px] border-2 border-border-custom mb-8 shadow-sm">
        <div class="relative group">
            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none text-text-light/50 group-focus-within:text-primary transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
            <input wire:model.live="search" 
                   type="text" 
                   placeholder="Cari berdasarkan Nama, NISN, atau Jurusan..." 
                   class="w-full pl-14 pr-6 py-5 bg-bg-soft/40 border-2 border-transparent focus:border-primary focus:bg-white rounded-2xl outline-none font-bold text-text-dark placeholder:text-text-light/30 transition-all">
        </div>
    </div>

    <!-- Alerts -->
    @if(session()->has('success'))
        <div class="mb-8 p-6 bg-success-custom/10 border-2 border-success-custom/20 text-success-custom rounded-[24px] font-black flex items-center gap-4 animate-fade-in-down shadow-sm">
            <div class="w-10 h-10 bg-success-custom rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-success-custom/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" /></svg>
            </div>
            <div>
                <p class="uppercase text-[10px] tracking-widest opacity-60 leading-none mb-1">Success Information</p>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session()->has('error'))
        <div class="mb-8 p-6 bg-error-custom/10 border-2 border-error-custom/20 text-error-custom rounded-[24px] font-black flex items-center gap-4 animate-fade-in-down shadow-sm">
            <div class="w-10 h-10 bg-error-custom rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-error-custom/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
            </div>
            <div>
                <p class="uppercase text-[10px] tracking-widest opacity-60 leading-none mb-1">Error Information</p>
                <p>{{ session('error') }}</p>
            </div>
        </div>
    @endif

    <!-- Students Table -->
    <div class="bg-white rounded-[40px] border-2 border-border-custom shadow-sm overflow-hidden border-separate">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-bg-soft/40 border-b-2 border-border-custom">
                        <th class="px-8 py-6 text-[10px] font-black text-text-light/50 uppercase tracking-[0.2em] w-1/3">Profil Siswa</th>
                        <th class="px-8 py-6 text-[10px] font-black text-text-light/50 uppercase tracking-[0.2em]">Jurusan</th>
                        <th class="px-8 py-6 text-[10px] font-black text-text-light/50 uppercase tracking-[0.2em]">Alamat</th>
                        <th class="px-8 py-6 text-[10px] font-black text-text-light/50 uppercase tracking-[0.2em] text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y-2 divide-border-custom">
                    @forelse($students as $student)
                        <tr class="hover:bg-bg-soft/20 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-5">
                                    <div class="w-14 h-14 bg-primary/10 text-primary rounded-2xl flex items-center justify-center font-black text-xl shadow-inner group-hover:bg-primary group-hover:text-white transition-all duration-300">
                                        {{ $student->initials() }}
                                    </div>
                                    <div class="space-y-0.5">
                                        <div class="text-lg font-black text-text-dark leading-tight group-hover:text-primary transition-colors">{{ $student->name }}</div>
                                        <div class="text-xs font-bold text-text-light/60 flex items-center gap-1.5">
                                            <span class="px-2 py-0.5 bg-bg-soft border border-border-custom rounded-md text-[10px]">NISN</span>
                                            {{ $student->nisn ?? '-' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <span class="inline-flex px-4 py-2 bg-accent/10 text-accent text-xs font-black rounded-xl uppercase tracking-wider border border-accent/20">
                                    {{ $student->jurusan ?? 'Belum Diatur' }}
                                </span>
                            </td>
                            <td class="px-8 py-6">
                                <p class="text-sm font-bold text-text-light/70 line-clamp-2 max-w-xs leading-relaxed italic">
                                    {{ $student->alamat ?? 'Tdk ada alamat.' }}
                                </p>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <button wire:click="deleteStudent({{ $student->id }})" 
                                            wire:confirm="Yakin ingin menghapus data {{ $student->name }}?"
                                            class="w-12 h-12 bg-white text-error-custom border-2 border-border-custom rounded-xl flex items-center justify-center hover:bg-error-custom hover:text-white hover:border-error-custom transition-all shadow-sm active:scale-90 group/btn">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 group-hover/btn:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-24 text-center">
                                <div class="flex flex-col items-center justify-center space-y-6">
                                    <div class="w-24 h-24 bg-bg-soft rounded-full flex items-center justify-center text-text-light/20 relative">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" /></svg>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="font-black text-xl text-text-dark tracking-tight leading-none italic">Database Kosong</p>
                                        <p class="text-text-light font-bold text-sm">Belum ada siswa yang terdaftar dalam sistem.</p>
                                    </div>
                                    <a href="{{ route('admin.students.create') }}" class="px-8 py-4 bg-primary text-white font-black rounded-2xl shadow-xl shadow-primary/20 hover:scale-105 transition-transform">Daftarkan Siswa Sekarang</a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($students->hasPages())
            <div class="p-8 bg-bg-soft/30 border-t-2 border-border-custom">
                {{ $students->links() }}
            </div>
        @endif
    </div>
</div>
