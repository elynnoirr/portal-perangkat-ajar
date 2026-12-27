<x-layouts.app title="Berita & Artikel Kampus | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4 text-center items-center">
            <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold">Informasi & Kegiatan</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">Berita &amp; Artikel Terbaru</h1>
            <p class="font-body text-body-lg text-slate-300 max-w-2xl">Ikuti perkembangan terbaru, kegiatan akademik, dan prestasi civitas akademika Universitas Pendidikan Banua.</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
            @foreach($news as $item)
                <article class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden flex flex-col justify-between">
                    <div>
                        <div class="h-52 overflow-hidden bg-slate-100">
                            <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                        </div>
                        <div class="p-6 flex flex-col gap-3">
                            <span class="font-label text-xs text-on-surface-variant">{{ optional($item->published_at)->format('d F Y') }}</span>
                            <h3 class="font-headline text-title-lg font-bold text-on-surface leading-snug">
                                <a href="{{ route('news.show', $item->slug) }}" class="hover:text-accent transition-colors">{{ $item->title }}</a>
                            </h3>
                            <p class="font-body text-body-md text-on-surface-variant line-clamp-3">
                                {{ $item->excerpt }}
                            </p>
                        </div>
                    </div>
                    <div class="p-6 pt-0">
                        <a href="{{ route('news.show', $item->slug) }}" class="font-label text-sm font-semibold text-accent-text hover:underline flex items-center gap-1">Baca Selengkapnya &rarr;</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div>
            {{ $news->links() }}
        </div>
    </div>
</x-layouts.app>
