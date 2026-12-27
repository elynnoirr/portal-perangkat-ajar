<x-layouts.app title="Pengumuman Akademik | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4 text-center items-center">
            <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold">Informasi Resmi</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">Pengumuman Akademik</h1>
            <p class="font-body text-body-lg text-slate-300 max-w-2xl">Informasi penting seputar perkuliahan, kalender akademik, dan penerimaan mahasiswa baru.</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16">
        <div class="space-y-6 max-w-4xl mx-auto mb-12">
            @foreach($announcements as $ann)
                <div class="bg-surface rounded-md border border-outline-variant p-8 shadow-sm flex flex-col gap-4">
                    <div class="flex items-center justify-between">
                        @if($ann->is_important)
                            <x-badge variant="warning">Penting / Mendesak</x-badge>
                        @else
                            <x-badge variant="status">Pengumuman Umum</x-badge>
                        @endif
                        <span class="font-label text-xs text-on-surface-variant">{{ optional($ann->published_at)->format('d F Y') }}</span>
                    </div>
                    <h3 class="font-headline font-bold text-xl text-on-surface">
                        {{ $ann->title }}
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                        {{ $ann->content }}
                    </p>
                </div>
            @endforeach
        </div>

        <div class="max-w-4xl mx-auto">
            {{ $announcements->links() }}
        </div>
    </div>
</x-layouts.app>
