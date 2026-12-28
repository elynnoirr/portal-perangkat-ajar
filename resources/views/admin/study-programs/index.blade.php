<x-layouts.admin header="Manajemen Program Studi">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="font-body text-sm text-on-surface-variant">Kelola daftar program studi kependidikan.</p>
            <a href="{{ route('admin.study-programs.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Program Studi</span>
            </a>
        </div>

        <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse font-body text-sm">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant font-label text-xs text-on-surface-variant uppercase tracking-wider">
                        <th class="p-4">Nama Program Studi</th>
                        <th class="p-4">Jenjang</th>
                        <th class="p-4">Akreditasi</th>
                        <th class="p-4">Durasi</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/60">
                    @forelse($studyPrograms as $prog)
                        <tr>
                            <td class="p-4 font-semibold text-on-surface">{{ $prog->name }}</td>
                            <td class="p-4"><x-badge variant="status">{{ $prog->level }}</x-badge></td>
                            <td class="p-4 font-semibold text-primary">{{ $prog->accreditation }}</td>
                            <td class="p-4 text-on-surface-variant">{{ $prog->duration }}</td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.study-programs.edit', $prog->id) }}" class="text-primary font-label text-xs font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.study-programs.destroy', $prog->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus program studi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error font-label text-xs font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-8 text-center text-on-surface-variant italic">Belum ada data program studi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.admin>
