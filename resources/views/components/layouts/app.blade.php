<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Portal Universitas Pendidikan Banua' }}</title>
    
    <!-- Google Material Symbols Outlined Icons -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col font-body bg-surface text-on-surface antialiased selection:bg-accent/20">

    <!-- Header Navbar Sticky -->
    <header 
        x-data="{ mobileMenuOpen: false }"
        class="sticky top-0 z-50 bg-deep-navy/95 backdrop-blur-md text-on-primary border-b border-slate-800 shadow-md transition-colors"
    >
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 h-20 flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-3 group focus:outline-none focus:ring-2 focus:ring-warm-gold rounded-md p-1">
                <div class="w-10 h-10 rounded-md bg-warm-gold text-deep-navy font-headline font-bold text-xl flex items-center justify-center shadow-sm group-hover:scale-105 transition-transform">
                    U
                </div>
                <div class="flex flex-col">
                    <span class="font-headline font-bold text-lg leading-tight text-white tracking-tight">Universitas Pendidikan Banua</span>
                    <span class="font-label text-xs text-slate-300">Unggul, Inovatif & Berkarakter</span>
                </div>
            </a>

            <!-- Desktop Nav Links -->
            <nav class="hidden md:flex items-center gap-1 lg:gap-2">
                <a href="{{ route('home') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('home') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Beranda
                </a>
                <a href="{{ route('profile') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('profile') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Profil
                </a>
                <a href="{{ route('study-programs.index') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('study-programs.*') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Program Studi
                </a>
                <a href="{{ route('teaching-materials.index') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('teaching-materials.*') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Perangkat Ajar
                </a>
                <a href="{{ route('news.index') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('news.*') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Berita
                </a>
                <a href="{{ route('announcements.index') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('announcements.*') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Pengumuman
                </a>
                <a href="{{ route('facilities.index') }}" class="px-3 py-2 rounded-md font-label text-sm font-medium transition-colors hover:bg-white/10 {{ request()->routeIs('facilities.*') ? 'text-warm-gold font-semibold' : 'text-slate-200' }}">
                    Fasilitas
                </a>
            </nav>

            <!-- Admin Button & Mobile Toggle -->
            <div class="flex items-center gap-3">
                <a href="/admin/login" class="hidden sm:inline-flex items-center justify-center px-4 py-2 rounded-md bg-warm-gold text-deep-navy font-label text-sm font-semibold hover:bg-amber-500 transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-white">
                    Panel Admin
                </a>

                <button 
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    type="button"
                    class="md:hidden p-2 rounded-md text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-warm-gold"
                    aria-label="Buka Menu Navigasi"
                >
                    <span class="material-symbols-outlined text-2xl" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Nav -->
        <div 
            x-show="mobileMenuOpen" 
            x-transition:enter="transition ease-out duration-150"
            x-transition:enter-start="opacity-0 -translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-100"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="md:hidden bg-deep-navy border-b border-slate-800 px-4 pt-2 pb-6 space-y-1"
        >
            <a href="{{ route('home') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('home') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Beranda
            </a>
            <a href="{{ route('profile') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('profile') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Profil
            </a>
            <a href="{{ route('study-programs.index') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('study-programs.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Program Studi
            </a>
            <a href="{{ route('teaching-materials.index') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('teaching-materials.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Perangkat Ajar
            </a>
            <a href="{{ route('news.index') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('news.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Berita
            </a>
            <a href="{{ route('announcements.index') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('announcements.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Pengumuman
            </a>
            <a href="{{ route('facilities.index') }}" class="block px-3 py-2.5 rounded-md font-label text-base transition-colors {{ request()->routeIs('facilities.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-200 hover:bg-white/5' }}">
                Fasilitas
            </a>
            <div class="pt-2">
                <a href="/admin/login" class="block w-full text-center px-4 py-3 rounded-md bg-warm-gold text-deep-navy font-label font-semibold shadow-sm">
                    Panel Admin
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content Container -->
    <main class="flex-grow">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-deep-navy text-slate-300 pt-16 pb-12 border-t border-slate-800">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 grid grid-cols-1 md:grid-cols-4 gap-10">
            <!-- Brand Column -->
            <div class="md:col-span-2 flex flex-col gap-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-md bg-warm-gold text-deep-navy font-headline font-bold text-xl flex items-center justify-center shadow-sm">
                        U
                    </div>
                    <span class="font-headline font-bold text-xl text-white tracking-tight">Universitas Pendidikan Banua</span>
                </div>
                <p class="font-body text-slate-400 text-sm max-w-md leading-relaxed">
                    Perguruan tinggi unggulan yang berdedikasi mencetak tenaga pendidik profesional, inovatif, dan berdaya saing global melalui pembelajaran berbasis teknologi.
                </p>
                <p class="font-label text-xs text-slate-400 pt-2">
                    Jl. Pendidikan No. 100, Kota Banua, Indonesia<br>
                    Email: info@upb.ac.id | Telp: (0511) 7654321
                </p>
            </div>

            <!-- Quick Links -->
            <div class="flex flex-col gap-3">
                <h3 class="font-headline font-semibold text-white text-base">Navigasi Penting</h3>
                <ul class="space-y-2 text-sm font-label">
                    <li><a href="{{ route('profile') }}" class="hover:text-warm-gold transition-colors">Profil Kampus</a></li>
                    <li><a href="{{ route('study-programs.index') }}" class="hover:text-warm-gold transition-colors">Program Studi</a></li>
                    <li><a href="{{ route('teaching-materials.index') }}" class="hover:text-warm-gold transition-colors">Repositori Perangkat Ajar</a></li>
                    <li><a href="{{ route('facilities.index') }}" class="hover:text-warm-gold transition-colors">Fasilitas Kampus</a></li>
                </ul>
            </div>

            <!-- Information Links -->
            <div class="flex flex-col gap-3">
                <h3 class="font-headline font-semibold text-white text-base">Informasi</h3>
                <ul class="space-y-2 text-sm font-label">
                    <li><a href="{{ route('news.index') }}" class="hover:text-warm-gold transition-colors">Berita Terkini</a></li>
                    <li><a href="{{ route('announcements.index') }}" class="hover:text-warm-gold transition-colors">Pengumuman Akademik</a></li>
                    <li><a href="/admin/login" class="hover:text-warm-gold transition-colors">Portal Admin</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 mt-12 pt-6 border-t border-slate-800/60 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs font-label text-slate-400">
            <p>&copy; {{ date('Y') }} Universitas Pendidikan Banua. Hak Cipta Dilindungi.</p>
            <p>Portal Perangkat Ajar Publik</p>
        </div>
    </footer>

</body>
</html>
