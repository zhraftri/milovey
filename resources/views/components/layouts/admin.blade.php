<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Dashboard - SIPERPUS' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>
<body class="bg-bg-soft font-sans text-text-dark antialiased" x-data="{ sidebarOpen: false }">
    <!-- Mobile Sidebar Overlay -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false" 
         class="fixed inset-0 bg-text-dark/50 backdrop-blur-sm z-40 lg:hidden"></div>

    <!-- Sidebar -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'" 
           class="fixed inset-y-0 left-0 w-72 bg-white border-r-2 border-border-custom z-50 transition-transform duration-300 ease-in-out flex flex-col">
        
        <!-- Logo Section -->
        <div class="p-8">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-primary rounded-xl flex items-center justify-center shadow-lg shadow-primary/20 rotate-3 group-hover:rotate-0 transition-transform">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                </div>
                <span class="text-2xl font-black tracking-tighter text-text-dark">SIPER<span class="text-primary">PUS</span></span>
            </a>
        </div>

        <!-- Navigation Links -->
        <nav class="flex-1 px-4 space-y-2 overflow-y-auto">
            <x-nav-link href="{{ route('dashboard.admin') }}" :active="request()->routeIs('dashboard.admin')" icon="m19 21-7-5-7 5V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2z">
                Dashboard
            </x-nav-link>

            <x-nav-link href="{{ route('books.index') }}" :active="request()->is('books*')" icon="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                Manajemen Buku
            </x-nav-link>

            <x-nav-link href="{{ route('admin.borrowings') }}" :active="request()->is('admin/borrowings*')" icon="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                Peminjaman
            </x-nav-link>

            <div class="pt-4 pb-2 px-4 text-xs font-black text-text-light/50 uppercase tracking-widest">Sistem</div>

            <x-nav-link href="{{ route('admin.students') }}" :active="request()->is('admin/students*')" icon="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                Data Siswa
            </x-nav-link>
        </nav>

        <!-- User Logout -->
        <div class="p-6 border-t-2 border-border-custom bg-bg-soft/50">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-10 h-10 bg-accent rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-accent/20">
                    A
                </div>
                <div>
                    <p class="text-xs font-black text-text-dark">Administrator</p>
                    <p class="text-[10px] text-text-light">admin@siperpus.com</p>
                </div>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-white text-error-custom border-2 border-border-custom font-black rounded-xl hover:bg-error-custom hover:text-white hover:border-error-custom transition-all shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:ml-72 min-h-screen flex flex-col">
        <!-- Top Header (Mobile) -->
        <header class="lg:hidden h-16 bg-white border-b-2 border-border-custom px-4 flex items-center justify-between sticky top-0 z-30">
            <span class="text-xl font-black text-text-dark tracking-tighter">SIPER<span class="text-primary">PUS</span></span>
            <button @click="sidebarOpen = true" class="p-2 bg-bg-soft text-text-dark rounded-lg border border-border-custom underline font-black">
                Menu
            </button>
        </header>

        <div class="flex-1">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
