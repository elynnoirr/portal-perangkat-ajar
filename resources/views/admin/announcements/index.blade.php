<x-layouts.admin header="Manajemen Pengumuman Akademik">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="font-body text-sm text-on-surface-variant">Kelola daftar pengumuman akademik kampus.</p>
            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Pengumuman</span>
            </a>
        </div>

        <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse font-body text-sm">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant font-label text-xs text-on-surface-variant uppercase tracking-wider">
                        <th class="p-4">Judul Pengumuman</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Tanggal</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/60">
                    @forelse($announcements as $ann)
                        <tr>
                            <td class="p-4 font-semibold text-on-surface max-w-md truncate">{{ $ann->title }}</td>
                            <td class="p-4">
                                @if($ann->is_important)
                                    <x-badge variant="warning">Penting</x-badge>
                                @else
                                    <x-badge variant="status">Umum</x-badge>
                                @endif
                            </td>
                            <td class="p-4 text-on-surface-variant text-xs">{{ optional($ann->published_at)->format('d F Y') }}</td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.announcements.edit', $ann->id) }}" class="text-primary font-label text-xs font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.announcements.destroy', $ann->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus pengumuman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error font-label text-xs font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="p-8 text-center text-on-surface-variant italic">Belum ada pengumuman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-outline-variant">
                {{ $announcements->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
