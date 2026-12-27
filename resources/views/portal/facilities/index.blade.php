<x-layouts.app title="Fasilitas Kampus | Portal Universitas Pendidikan Banua">
    <div class="bg-deep-navy text-white py-16">
        <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 flex flex-col gap-4 text-center items-center">
            <span class="px-3 py-1 rounded-full bg-accent-container text-on-accent-container font-label text-xs font-semibold">Sarana & Prasarana</span>
            <h1 class="font-display text-display-lg-mobile md:text-display-lg font-bold">Fasilitas Kampus Unggulan</h1>
            <p class="font-body text-body-lg text-slate-300 max-w-2xl">Mendukung kegiatan akademik, riset, dan pengembangan keterampilan mahasiswa dengan infrastruktur modern.</p>
        </div>
    </div>

    <div class="max-w-[1240px] mx-auto px-4 sm:px-6 lg:px-16 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($facilities as $fac)
                <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden flex flex-col">
                    <div class="h-64 overflow-hidden bg-slate-100">
                        <img src="{{ $fac->image_url }}" alt="Ilustrasi fasilitas {{ $fac->name }} di Universitas Pendidikan Banua" class="w-full h-full object-cover hover:scale-105 transition-transform duration-300">
                    </div>
                    <div class="p-8 flex flex-col gap-3">
                        <h3 class="font-headline font-bold text-2xl text-on-surface">{{ $fac['name'] }}</h3>
                        <p class="font-body text-body-md text-on-surface-variant leading-relaxed">
                            {{ $fac['description'] }}
                        </p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</x-layouts.app>
