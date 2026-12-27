<x-layouts.app title="{{ $program->name }} | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('study-programs.index') }}" class="font-label text-xs text-warm-gold hover:underline">&larr; Kembali ke Program Studi</a>
                <span class="text-slate-500">/</span>
                <span class="font-label text-xs text-slate-300">{{ $program->level }}</span>
            </div>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">{{ $program->name }}</h1>
            <div class="flex flex-wrap items-center gap-4 text-sm font-label text-slate-300">
                <span class="px-3 py-1 rounded-full bg-warm-gold text-deep-navy font-bold">Akreditasi {{ $program->accreditation }}</span>
                <span>Durasi: {{ $program->duration }}</span>
            </div>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16 grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Detail Info -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-surface rounded-md border border-outline-variant p-8 shadow-sm space-y-6">
                <h2 class="font-headline font-bold text-2xl text-on-surface">Tentang Program Studi</h2>
                <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                    {{ $program->description }}
                </p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-4 border-t border-outline-variant/60">
                    <div>
                        <h4 class="font-label font-semibold text-sm text-on-surface mb-1">Profil Lulusan</h4>
                        <p class="font-body text-sm text-on-surface-variant">Pendidik profesional, pengembang kurikulum, instruktur digital, dan peneliti pendidikan.</p>
                    </div>
                    <div>
                        <h4 class="font-label font-semibold text-sm text-on-surface mb-1">Gelar Akademik</h4>
                        <p class="font-body text-sm text-on-surface-variant">Sarjana Pendidikan (S.Pd.) atau Magister Pendidikan (M.Pd.)</p>
                    </div>
                </div>
            </div>

            <!-- Perangkat Ajar Terkait Prodi Ini -->
            <div class="space-y-6">
                <h3 class="font-headline font-bold text-xl text-on-surface">Perangkat Ajar Terkait Program Studi Ini</h3>
                @if($materials->count() > 0)
                    <div class="grid grid-cols-1 gap-4">
                        @foreach($materials as $mat)
                            <div class="bg-surface rounded-md border border-outline-variant p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                                <div class="flex flex-col gap-1">
                                    <x-badge variant="status" class="w-fit">{{ $mat->materialType->name ?? 'Modul' }}</x-badge>
                                    <h4 class="font-headline font-bold text-base text-on-surface hover:text-accent">
                                        <a href="{{ route('teaching-materials.show', $mat->slug) }}">{{ $mat->title }}</a>
                                    </h4>
                                    <p class="font-label text-xs text-on-surface-variant">Oleh: {{ $mat->author }} | Semester {{ $mat->semester }}</p>
                                </div>
                                <a href="{{ route('teaching-materials.download', $mat->slug) }}" class="shrink-0 inline-flex items-center justify-center gap-2 px-4 py-2 bg-primary text-on-primary rounded-md font-label text-sm hover:opacity-90 transition-opacity">
                                    <span class="material-symbols-outlined text-sm" aria-hidden="true">download</span>
                                    <span>Unduh ({{ $mat->file_size }})</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="font-body text-sm text-on-surface-variant italic">Belum ada perangkat ajar khusus yang diunggah untuk program studi ini.</p>
                @endif
            </div>
        </div>

        <!-- Sidebar CTA -->
        <div class="space-y-6">
            <div class="bg-surface-container-low rounded-md border border-outline-variant p-6 space-y-4">
                <h3 class="font-headline font-bold text-lg text-on-surface">Tertarik Bergabung?</h3>
                <p class="font-body text-sm text-on-surface-variant">Daftarkan diri Anda sekarang melalui Penerimaan Mahasiswa Baru Universitas Pendidikan Banua.</p>
                <x-button variant="accent" href="{{ route('announcements.index') }}" class="w-full justify-center">
                    Info Pendaftaran
                </x-button>
            </div>

            <div class="bg-surface rounded-md border border-outline-variant p-6 space-y-4">
                <h3 class="font-headline font-bold text-lg text-on-surface">Butuh Bantuan?</h3>
                <p class="font-body text-sm text-on-surface-variant">Hubungi layanan admisi dan informasi akademik melalui email info@upb.ac.id atau telepon (0511) 7654321.</p>
            </div>
        </div>
    </div>
</x-layouts.app>
