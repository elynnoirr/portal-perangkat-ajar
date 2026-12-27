<x-layouts.app title="Beranda | Portal Universitas Pendidikan Banua">
    <!-- Hero Section -->
    <section class="relative bg-deep-navy text-white overflow-hidden py-16 md:py-24">
        <div class="absolute inset-0 opacity-10 bg-[radial-gradient(#D97706_1px,transparent_1px)] [background-size:16px_16px]"></div>
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-7 flex flex-col gap-6">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold w-fit">
                    <span class="w-2 h-2 rounded-full bg-accent animate-pulse"></span>
                    Akreditasi Institusi Unggul BAN-PT
                </div>
                
                <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold text-white tracking-tight text-balance">
                    Mencetak Pendidik Unggul &amp; Inovatif Berbasis Teknologi
                </h1>
                
                <p class="font-body text-body-lg text-slate-300 max-w-2xl leading-relaxed">
                    Selamat datang di portal resmi Universitas Pendidikan Banua. Temukan informasi akademik lengkap serta akses ribuan repositori perangkat ajar terbuka untuk guru dan dosen.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <x-button variant="accent" href="{{ route('teaching-materials.index') }}" icon="search">
                        Cari Perangkat Ajar
                    </x-button>
                    <x-button variant="secondary" href="{{ route('study-programs.index') }}">
                        Jelajahi Program Studi
                    </x-button>
                </div>

                <!-- Quick Stats -->
                <div class="grid grid-cols-3 gap-6 pt-8 border-t border-slate-800">
                    <div>
                        <p class="font-display text-2xl md:text-3xl font-bold text-warm-gold">6+</p>
                        <p class="font-label text-xs text-slate-400">Program Studi</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl md:text-3xl font-bold text-warm-gold">4.200+</p>
                        <p class="font-label text-xs text-slate-400">Perangkat Ajar</p>
                    </div>
                    <div>
                        <p class="font-display text-2xl md:text-3xl font-bold text-warm-gold">15.000+</p>
                        <p class="font-label text-xs text-slate-400">Total Unduhan</p>
                    </div>
                </div>
            </div>

            <!-- Hero Card / Rector Welcome Highlight -->
            <div class="lg:col-span-5">
                <div class="bg-surface rounded-md border border-outline-variant p-6 md:p-8 text-on-surface shadow-lg relative">
                    <div class="absolute -top-4 -right-4 bg-warm-gold text-deep-navy px-4 py-1.5 rounded-full font-label text-xs font-bold shadow-md">
                        Sambutan Rektor
                    </div>
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-16 h-16 rounded-full bg-slate-200 overflow-hidden shrink-0 border-2 border-warm-gold">
                            <img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=200&q=80" alt="Rektor UPB" class="w-full h-full object-cover">
                        </div>
                        <div>
                            <h3 class="font-headline font-bold text-lg text-on-surface">Prof. Dr. Hj. Nurul Hikmah, M.Pd.</h3>
                            <p class="font-label text-xs text-on-surface-variant">Rektor Universitas Pendidikan Banua</p>
                        </div>
                    </div>
                    <blockquote class="font-body text-body-md text-on-surface-variant italic mb-6 leading-relaxed">
                        &ldquo;Kami berkomitmen menghadirkan pendidikan keguruan terdepan yang adaptif terhadap transformasi digital, serta menyediakan repositori terbuka untuk memajukan kualitas pendidikan nasional.&rdquo;
                    </blockquote>
                    <x-button variant="primary" href="{{ route('profile') }}" class="w-full justify-center">
                        Baca Profil Selengkapnya
                    </x-button>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Studi Unggulan -->
    <section class="py-16 md:py-20 bg-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16">
            <x-section-heading 
                title="Program Studi Unggulan" 
                subtitle="Pilihan program studi strata sarjana dan magister kependidikan dengan akreditasi terbaik."
                actionHref="{{ route('study-programs.index') }}"
                actionText="Lihat Semua Program Studi"
            />

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($studyPrograms as $prog)
                    <x-card variant="interactive" href="{{ route('study-programs.show', $prog->slug) }}">
                        <header class="flex items-start justify-between">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold">
                                {{ $prog->level }} • Akreditasi {{ $prog->accreditation }}
                            </span>
                        </header>
                        <h3 class="font-headline text-title-lg font-bold text-on-surface pt-2">
                            {{ $prog->name }}
                        </h3>
                        <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                            {{ $prog->description }}
                        </p>
                        <div class="pt-4 border-t border-outline-variant/60 flex items-center justify-between text-xs font-label text-on-surface-variant">
                            <span>{{ $prog->duration }}</span>
                            <span class="text-accent-text font-semibold flex items-center gap-1">Detail Program &rarr;</span>
                        </div>
                    </x-card>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Sorotan Perangkat Ajar Terbaru -->
    <section class="py-16 md:py-20 bg-surface">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16">
            <x-section-heading 
                title="Repositori Perangkat Ajar Terbaru" 
                subtitle="Modul ajar, RPP, dan media pembelajaran siap unduh untuk referensi guru dan dosen."
                actionHref="{{ route('teaching-materials.index') }}"
                actionText="Jelajahi Repositori Lengkap"
            />

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                @foreach($teachingMaterials as $mat)
                    <article class="bg-surface rounded-md border border-outline-variant shadow-sm p-6 flex flex-col justify-between gap-4 hover:border-primary transition-all">
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between">
                                <x-badge variant="status">{{ $mat->materialType->name ?? 'Modul' }}</x-badge>
                                <span class="font-label text-xs text-on-surface-variant">Unduhan: {{ number_format($mat->download_count, 0, ',', '.') }}</span>
                            </div>
                            <h3 class="font-headline text-title-lg font-bold text-on-surface hover:text-accent transition-colors">
                                <a href="{{ route('teaching-materials.show', $mat->slug) }}">{{ $mat->title }}</a>
                            </h3>
                            <p class="font-label text-xs text-accent-text font-semibold">{{ $mat->studyProgram->name ?? 'Umum' }}</p>
                            <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                                {{ $mat->description }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-outline-variant/60 flex items-center justify-between">
                            <span class="font-label text-xs text-on-surface-variant">Oleh: {{ $mat->author }}</span>
                            <a href="{{ route('teaching-materials.download', $mat->slug) }}" class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-sm hover:opacity-90 transition-opacity">
                                <span class="material-symbols-outlined text-sm" aria-hidden="true">download</span>
                                <span>Unduh</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Berita & Pengumuman -->
    <section class="py-16 md:py-20 bg-surface-container-low">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 grid grid-cols-1 lg:grid-cols-3 gap-10">
            <!-- Berita Terbaru -->
            <div class="lg:col-span-2 flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline text-headline-lg font-bold text-on-surface">Berita &amp; Artikel Kampus</h2>
                    <a href="{{ route('news.index') }}" class="font-label text-sm font-semibold text-accent-text hover:underline">Semua Berita &rarr;</a>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($news as $item)
                        <article class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden flex flex-col">
                            <div class="h-48 overflow-hidden bg-slate-100">
                                <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                            </div>
                            <div class="p-6 flex flex-col gap-3 flex-grow justify-between">
                                <div class="flex flex-col gap-2">
                                    <span class="font-label text-xs text-on-surface-variant">{{ optional($item->published_at)->format('d F Y') }}</span>
                                    <h3 class="font-headline text-title-lg font-bold text-on-surface leading-snug">
                                        <a href="{{ route('news.show', $item->slug) }}" class="hover:text-accent transition-colors">{{ $item->title }}</a>
                                    </h3>
                                    <p class="font-body text-body-md text-on-surface-variant line-clamp-2">
                                        {{ $item->excerpt }}
                                    </p>
                                </div>
                                <a href="{{ route('news.show', $item->slug) }}" class="font-label text-sm font-semibold text-primary pt-2">Baca Selengkapnya &rarr;</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>

            <!-- Pengumuman Penting -->
            <div class="flex flex-col gap-6">
                <div class="flex items-center justify-between">
                    <h2 class="font-headline text-headline-lg font-bold text-on-surface">Pengumuman</h2>
                    <a href="{{ route('announcements.index') }}" class="font-label text-sm font-semibold text-accent-text hover:underline">Semua &rarr;</a>
                </div>

                <div class="bg-surface rounded-md border border-outline-variant shadow-sm p-6 flex flex-col gap-6">
                    @foreach($announcements as $ann)
                        <div class="flex flex-col gap-2 pb-6 border-b border-outline-variant/60 last:border-b-0 last:pb-0">
                            <div class="flex items-center justify-between">
                                @if($ann->is_important)
                                    <x-badge variant="warning">Penting</x-badge>
                                @else
                                    <x-badge variant="status">Informasi</x-badge>
                                @endif
                                <span class="font-label text-xs text-on-surface-variant">{{ optional($ann->published_at)->format('d F Y') }}</span>
                            </div>
                            <h4 class="font-headline font-semibold text-base text-on-surface leading-snug">
                                {{ $ann->title }}
                            </h4>
                            <p class="font-body text-sm text-on-surface-variant line-clamp-2">
                                {{ $ann->content }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
