<x-layouts.app title="{{ $item->title }} | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4">
            <div class="flex items-center gap-3">
                <a href="{{ route('news.index') }}" class="font-label text-xs text-warm-gold hover:underline">&larr; Kembali ke Berita</a>
                <span class="text-slate-500">/</span>
                <span class="font-label text-xs text-slate-300">{{ optional($item->published_at)->format('d F Y') }}</span>
            </div>
            <h1 class="font-display text-display-lg-mobile md:text-headline-lg font-bold max-w-4xl text-balance">{{ $item->title }}</h1>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16 grid grid-cols-1 lg:grid-cols-3 gap-10">
        <!-- Content -->
        <div class="lg:col-span-2 space-y-8">
            <div class="bg-surface rounded-md border border-outline-variant overflow-hidden shadow-sm">
                <div class="h-80 w-full overflow-hidden bg-slate-100">
                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="w-full h-full object-cover">
                </div>
                <div class="p-8 space-y-6 font-body text-body-md text-on-surface-variant leading-relaxed">
                    <p class="font-headline font-semibold text-lg text-on-surface">{{ $item->excerpt }}</p>
                    <p>{{ $item->content }}</p>
                </div>
            </div>
        </div>

        <!-- Sidebar Recent News -->
        <div class="space-y-6">
            <div class="bg-surface-container-low rounded-md border border-outline-variant p-6 space-y-6 shadow-sm">
                <h3 class="font-headline font-bold text-lg text-on-surface">Berita Terkait</h3>
                <div class="space-y-4">
                    @foreach($recent_news as $rec)
                        <div class="flex flex-col gap-1 pb-4 border-b border-outline-variant/60 last:border-b-0 last:pb-0">
                            <span class="font-label text-xs text-on-surface-variant">{{ optional($rec->published_at)->format('d F Y') }}</span>
                            <h4 class="font-headline font-semibold text-sm text-on-surface hover:text-accent">
                                <a href="{{ route('news.show', $rec->slug) }}">{{ $rec->title }}</a>
                            </h4>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
