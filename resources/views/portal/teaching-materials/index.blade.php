<x-layouts.app title="Repositori Perangkat Ajar | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4 text-center items-center">
            <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold">Modul, RPP & Media Ajar</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">Repositori Perangkat Ajar Terbuka</h1>
            <p class="font-body text-body-lg text-slate-300 max-w-2xl">Cari dan unduh ribuan bahan pembelajaran siap pakai secara gratis tanpa perlu login.</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-12">
        <!-- Search & Filter Bar -->
        <form method="GET" action="{{ route('teaching-materials.index') }}" class="bg-surface rounded-md border border-outline-variant p-6 shadow-sm mb-10 grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <div class="md:col-span-4 relative flex items-center">
                <span class="absolute left-3 text-slate-400 material-symbols-outlined pointer-events-none select-none">search</span>
                <input 
                    type="text" 
                    name="q" 
                    value="{{ $search ?? '' }}" 
                    placeholder="Cari judul atau penulis..." 
                    class="w-full pl-11 pr-4 py-3 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
                >
            </div>

            <div class="md:col-span-3">
                <select 
                    name="study_program_id" 
                    class="w-full px-4 py-3 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
                >
                    <option value="">Semua Program Studi</option>
                    @foreach($study_programs as $prog)
                        <option value="{{ $prog->id }}" {{ (string)($selectedProgramId ?? '') === (string)$prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select 
                    name="type_id" 
                    class="w-full px-4 py-3 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
                >
                    <option value="">Semua Jenis</option>
                    @foreach($types as $t)
                        <option value="{{ $t->id }}" {{ (string)($selectedTypeId ?? '') === (string)$t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="md:col-span-2">
                <select 
                    name="sort" 
                    class="w-full px-4 py-3 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary"
                >
                    <option value="latest" {{ ($sort ?? '') === 'latest' ? 'selected' : '' }}>Terbaru</option>
                    <option value="popular" {{ ($sort ?? '') === 'popular' ? 'selected' : '' }}>Unduhan Terbanyak</option>
                </select>
            </div>

            <div class="md:col-span-1 flex gap-2">
                <x-button variant="primary" type="submit" class="w-full justify-center py-3">
                    Cari
                </x-button>
            </div>
        </form>

        @if($search || $selectedTypeId || $selectedProgramId)
            <div class="mb-6 flex items-center justify-between">
                <p class="font-label text-sm text-on-surface-variant">Menampilkan hasil pencarian perangkat ajar.</p>
                <a href="{{ route('teaching-materials.index') }}" class="font-label text-sm text-accent-text font-semibold hover:underline">Reset Filter</a>
            </div>
        @endif

        <!-- Results Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-12">
            @forelse($materials as $mat)
                <div class="bg-surface rounded-md border border-outline-variant shadow-sm p-6 flex flex-col justify-between gap-4 hover:border-primary transition-all">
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
                </div>
            @empty
                <div class="col-span-full py-16 text-center bg-surface rounded-md border border-outline-variant">
                    <span class="material-symbols-outlined text-4xl text-slate-400 mb-2">folder_off</span>
                    <h3 class="font-headline font-bold text-lg text-on-surface">Perangkat ajar tidak ditemukan</h3>
                    <p class="font-body text-sm text-on-surface-variant mt-1">Coba gunakan kata kunci atau pilihan filter program studi/jenis yang lain.</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        <div>
            {{ $materials->links() }}
        </div>
    </div>
</x-layouts.app>
