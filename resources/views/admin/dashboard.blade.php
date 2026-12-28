<x-layouts.admin header="Dashboard Administrator">
    <div class="space-y-8">
        <!-- Stats Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-surface rounded-md border border-outline-variant p-6 shadow-sm flex flex-col gap-2">
                <span class="font-label text-xs text-on-surface-variant font-semibold">Total Perangkat Ajar</span>
                <span class="font-display text-3xl font-bold text-primary">{{ number_format($stats['teaching_materials_count']) }}</span>
            </div>
            <div class="bg-surface rounded-md border border-outline-variant p-6 shadow-sm flex flex-col gap-2">
                <span class="font-label text-xs text-on-surface-variant font-semibold">Total Unduhan Berkas</span>
                <span class="font-display text-3xl font-bold text-warm-gold">{{ number_format($stats['total_downloads']) }}</span>
            </div>
            <div class="bg-surface rounded-md border border-outline-variant p-6 shadow-sm flex flex-col gap-2">
                <span class="font-label text-xs text-on-surface-variant font-semibold">Program Studi</span>
                <span class="font-display text-3xl font-bold text-primary">{{ number_format($stats['study_programs_count']) }}</span>
            </div>
            <div class="bg-surface rounded-md border border-outline-variant p-6 shadow-sm flex flex-col gap-2">
                <span class="font-label text-xs text-on-surface-variant font-semibold">Berita &amp; Pengumuman</span>
                <span class="font-display text-3xl font-bold text-primary">{{ number_format($stats['news_count'] + $stats['announcements_count']) }}</span>
            </div>
        </div>

        <!-- Recent Teaching Materials -->
        <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden">
            <div class="p-6 border-b border-outline-variant flex items-center justify-between">
                <h2 class="font-headline font-bold text-lg text-on-surface">Perangkat Ajar Terbaru Diunggah</h2>
                <a href="{{ route('admin.teaching-materials.index') }}" class="font-label text-sm text-accent-text font-semibold hover:underline">Kelola Semua &rarr;</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse font-body text-sm">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant font-label text-xs text-on-surface-variant uppercase tracking-wider">
                            <th class="p-4">Judul</th>
                            <th class="p-4">Jenis</th>
                            <th class="p-4">Program Studi</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Unduhan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @forelse($recent_materials as $mat)
                            <tr>
                                <td class="p-4 font-semibold text-on-surface">{{ $mat->title }}</td>
                                <td class="p-4"><x-badge variant="status">{{ $mat->materialType->name ?? '-' }}</x-badge></td>
                                <td class="p-4 text-on-surface-variant">{{ $mat->studyProgram->name ?? 'Umum' }}</td>
                                <td class="p-4 text-on-surface-variant">{{ $mat->author }}</td>
                                <td class="p-4 font-semibold text-primary">{{ number_format($mat->download_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-on-surface-variant italic">Belum ada data perangkat ajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.admin>
