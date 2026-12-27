<x-layouts.app title="Program Studi | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4 text-center items-center">
            <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold">Pendidikan Berkualitas</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">Program Studi Universitas Pendidikan Banua</h1>
            <p class="font-body text-body-lg text-slate-300 max-w-2xl">Pilihan program studi strata sarjana dan magister dengan kurikulum merdeka dan akreditasi terbaik.</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($studyPrograms as $prog)
                <x-card variant="interactive" href="{{ route('study-programs.show', $prog->slug) }}">
                    <header class="flex items-start justify-between">
                        <span class="inline-flex items-center px-3 py-1 rounded-full bg-primary-container text-on-primary-container font-label text-xs font-semibold">
                            {{ $prog->level }} • Akreditasi {{ $prog->accreditation }}
                        </span>
                        <span class="font-label text-xs text-on-surface-variant font-medium">{{ $prog->teaching_materials_count }} Perangkat Ajar</span>
                    </header>
                    <h3 class="font-headline text-title-lg font-bold text-on-surface pt-2">
                        {{ $prog->name }}
                    </h3>
                    <p class="font-body text-body-md text-on-surface-variant line-clamp-3">
                        {{ $prog->description }}
                    </p>
                    <div class="pt-4 border-t border-outline-variant/60 flex items-center justify-between text-xs font-label text-on-surface-variant">
                        <span>{{ $prog->duration }}</span>
                        <span class="text-accent-text font-semibold flex items-center gap-1">Lihat Kurikulum &rarr;</span>
                    </div>
                </x-card>
            @endforeach
        </div>
    </div>
</x-layouts.app>
