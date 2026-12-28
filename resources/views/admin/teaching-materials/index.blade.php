<x-layouts.admin header="Manajemen Perangkat Ajar">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="font-body text-sm text-on-surface-variant">Daftar seluruh perangkat ajar, modul, RPP, dan media pembelajaran.</p>
            <a href="{{ route('admin.teaching-materials.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Perangkat Ajar</span>
            </a>
        </div>

        <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse font-body text-sm">
                    <thead>
                        <tr class="bg-surface-container-low border-b border-outline-variant font-label text-xs text-on-surface-variant uppercase tracking-wider">
                            <th class="p-4">Judul</th>
                            <th class="p-4">Jenis</th>
                            <th class="p-4">Program Studi</th>
                            <th class="p-4">Penulis</th>
                            <th class="p-4">Unduhan</th>
                            <th class="p-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/60">
                        @forelse($teachingMaterials as $mat)
                            <tr>
                                <td class="p-4 font-semibold text-on-surface max-w-xs truncate">{{ $mat->title }}</td>
                                <td class="p-4"><x-badge variant="status">{{ $mat->materialType->name ?? '-' }}</x-badge></td>
                                <td class="p-4 text-on-surface-variant text-xs">{{ $mat->studyProgram->name ?? 'Umum' }}</td>
                                <td class="p-4 text-on-surface-variant text-xs">{{ $mat->author }}</td>
                                <td class="p-4 font-semibold text-primary">{{ number_format($mat->download_count) }}</td>
                                <td class="p-4 text-right space-x-2">
                                    <a href="{{ route('admin.teaching-materials.edit', $mat->id) }}" class="text-primary font-label text-xs font-semibold hover:underline">Edit</a>
                                    <form action="{{ route('admin.teaching-materials.destroy', $mat->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus perangkat ajar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-error font-label text-xs font-semibold hover:underline">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-on-surface-variant italic">Belum ada data perangkat ajar.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-outline-variant">
                {{ $teachingMaterials->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
