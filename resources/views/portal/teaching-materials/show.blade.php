<x-layouts.app title="{{ $material->title }} | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('teaching-materials.index') }}" class="font-label text-xs text-warm-gold hover:underline">&larr; Kembali ke Repositori</a>
                <span class="text-slate-500">/</span>
                <span class="font-label text-xs text-slate-300">{{ $material->materialType->name ?? 'Modul' }}</span>
            </div>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">{{ $material->title }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-sm font-label text-slate-300">
                <span class="px-3 py-1 rounded-full bg-warm-gold text-deep-navy font-bold">{{ $material->studyProgram->name ?? 'Umum' }}</span>
                <span>Penulis: {{ $material->author }}</span>
                <span>Semester: {{ $material->semester }}</span>
            </div>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16 grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Main Description -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-surface rounded-md border border-outline-variant p-8 shadow-sm space-y-6">
                <h2 class="font-headline font-bold text-2xl text-on-surface">Deskripsi Perangkat Ajar</h2>
                <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                    {{ $material->description }}
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 pt-6 border-t border-outline-variant/60 font-label">
                    <div>
                        <span class="text-xs text-on-surface-variant block">Format Berkas</span>
                        <span class="font-bold text-base text-on-surface">{{ $material->file_type }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-on-surface-variant block">Ukuran Berkas</span>
                        <span class="font-bold text-base text-on-surface">{{ $material->file_size }}</span>
                    </div>
                    <div>
                        <span class="text-xs text-on-surface-variant block">Total Unduhan</span>
                        <span class="font-bold text-base text-on-surface">{{ number_format($material->download_count, 0, ',', '.') }} kali</span>
                    </div>
                    <div>
                        <span class="text-xs text-on-surface-variant block">Tanggal Publikasi</span>
                        <span class="font-bold text-base text-on-surface">{{ optional($material->published_at)->format('d F Y') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Download Sidebar Box -->
        <div class="space-y-6">
            <div class="bg-surface-container-low rounded-md border border-outline-variant p-6 space-y-6 shadow-sm">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-md bg-primary text-on-primary flex items-center justify-center font-headline font-bold text-xl">
                        {{ $material->file_type }}
                    </div>
                    <div>
                        <h3 class="font-headline font-bold text-base text-on-surface">Unduh Perangkat Ajar</h3>
                        <p class="font-label text-xs text-on-surface-variant">Gratis &amp; Tanpa Login</p>
                    </div>
                </div>

                <a href="{{ route('teaching-materials.download', $material->slug) }}" class="inline-flex items-center justify-center gap-2 w-full py-3.5 px-6 bg-accent text-on-accent rounded-md font-label font-bold text-base shadow-sm hover:opacity-95 transition-opacity">
                    <span class="material-symbols-outlined" aria-hidden="true">download</span>
                    <span>Unduh Berkas Sekarang</span>
                </a>

                <p class="font-body text-xs text-on-surface-variant text-center leading-relaxed">
                    Dengan mengunduh, Anda setuju untuk menggunakan perangkat ajar ini untuk keperluan pendidikan dan pembelajaran yang sah.
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
