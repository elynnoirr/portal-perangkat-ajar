<!DOCTYPE html>
<html lang="id" class="h-full bg-surface-container-low">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Panel Admin | Universitas Pendidikan Banua' }}</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-full flex flex-col font-body text-on-surface antialiased">

    <div x-data="{ sidebarOpen: false }" class="min-h-screen flex">
        <!-- Sidebar Desktop & Mobile -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed inset-y-0 left-0 z-50 w-64 bg-deep-navy text-white flex flex-col transition-transform duration-200 ease-in-out md:translate-x-0 md:static md:inset-auto">
            <!-- Brand -->
            <div class="h-20 px-6 flex items-center gap-3 border-b border-slate-800">
                <div class="w-10 h-10 rounded-md bg-warm-gold text-deep-navy font-headline font-bold text-xl flex items-center justify-center">
                    U
                </div>
                <div class="flex flex-col">
                    <span class="font-headline font-bold text-base leading-tight text-white">Panel Admin UPB</span>
                    <span class="font-label text-xs text-slate-400">Manajemen Portal</span>
                </div>
            </div>

            <!-- Nav Links -->
            <nav class="flex-grow px-4 py-6 space-y-1 font-label text-sm overflow-y-auto">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">dashboard</span>
                    Dashboard
                </a>
                <a href="{{ route('admin.teaching-materials.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.teaching-materials.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">folder</span>
                    Perangkat Ajar
                </a>
                <a href="{{ route('admin.material-types.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.material-types.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">category</span>
                    Jenis Perangkat
                </a>
                <a href="{{ route('admin.study-programs.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.study-programs.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">school</span>
                    Program Studi
                </a>
                <a href="{{ route('admin.news.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.news.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">newspaper</span>
                    Berita
                </a>
                <a href="{{ route('admin.announcements.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.announcements.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">campaign</span>
                    Pengumuman
                </a>
                <a href="{{ route('admin.facilities.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.facilities.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">apartment</span>
                    Fasilitas
                </a>
                <a href="{{ route('admin.site-profiles.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-md transition-colors {{ request()->routeIs('admin.site-profiles.*') ? 'bg-white/10 text-warm-gold font-semibold' : 'text-slate-300 hover:bg-white/5 hover:text-white' }}">
                    <span class="material-symbols-outlined">settings</span>
                    Profil Situs
                </a>
            </nav>

            <!-- Bottom Back to Public -->
            <div class="p-4 border-t border-slate-800">
                <a href="{{ route('home') }}" target="_blank" class="flex items-center justify-center gap-2 w-full px-4 py-2 rounded-md bg-white/10 text-slate-200 hover:bg-white/20 font-label text-xs font-semibold transition-colors">
                    <span class="material-symbols-outlined text-sm">open_in_new</span>
                    Lihat Portal Publik
                </a>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-grow flex flex-col min-w-0">
            <!-- Top Header -->
            <header class="h-20 bg-surface border-b border-outline-variant px-6 flex items-center justify-between sticky top-0 z-40">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="md:hidden p-2 rounded-md text-on-surface hover:bg-surface-container">
                        <span class="material-symbols-outlined">menu</span>
                    </button>
                    <h1 class="font-headline font-bold text-lg md:text-xl text-on-surface">
                        {{ $header ?? 'Dashboard Administrator' }}
                    </h1>
                </div>

                <div class="flex items-center gap-4">
                    <span class="font-label text-sm font-semibold text-on-surface-variant hidden sm:inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                    <form action="{{ route('admin.logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 px-3 py-2 rounded-md bg-surface-container text-on-surface hover:bg-surface-container-high font-label text-sm font-semibold transition-colors">
                            <span class="material-symbols-outlined text-sm">logout</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <!-- Flash Messages -->
            <div class="max-w-7xl w-full mx-auto px-6 pt-6">
                @if(session('success'))
                    <div class="p-4 rounded-md bg-success-container text-on-success-container font-label text-sm flex items-center justify-between shadow-sm">
                        <span>{{ session('success') }}</span>
                        <button type="button" onclick="this.parentElement.remove()" class="material-symbols-outlined text-sm">close</button>
                    </div>
                @endif
                @if($errors->any())
                    <div class="p-4 rounded-md bg-error-container text-on-error-container font-label text-sm shadow-sm space-y-1">
                        <p class="font-semibold">Terjadi kesalahan validasi:</p>
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <!-- Page Body -->
            <main class="flex-grow px-6 py-8">
                {{ $slot }}
            </main>
        </div>
    </div>

</body>
</html>
