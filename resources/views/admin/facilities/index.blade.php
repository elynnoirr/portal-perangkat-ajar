<x-layouts.admin header="Manajemen Fasilitas Kampus">
    <div class="space-y-6">
        <div class="flex items-center justify-between">
            <p class="font-body text-sm text-on-surface-variant">Kelola daftar fasilitas dan sarana prasarana kampus.</p>
            <a href="{{ route('admin.facilities.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-sm font-semibold shadow-sm hover:opacity-90 transition-opacity">
                <span class="material-symbols-outlined text-sm">add</span>
                <span>Tambah Fasilitas</span>
            </a>
        </div>

        <div class="bg-surface rounded-md border border-outline-variant shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse font-body text-sm">
                <thead>
                    <tr class="bg-surface-container-low border-b border-outline-variant font-label text-xs text-on-surface-variant uppercase tracking-wider">
                        <th class="p-4">Nama Fasilitas</th>
                        <th class="p-4">Deskripsi Singkat</th>
                        <th class="p-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/60">
                    @forelse($facilities as $fac)
                        <tr>
                            <td class="p-4 font-semibold text-on-surface">{{ $fac->name }}</td>
                            <td class="p-4 text-on-surface-variant max-w-md truncate">{{ $fac->description }}</td>
                            <td class="p-4 text-right space-x-2">
                                <a href="{{ route('admin.facilities.edit', $fac->id) }}" class="text-primary font-label text-xs font-semibold hover:underline">Edit</a>
                                <form action="{{ route('admin.facilities.destroy', $fac->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Yakin ingin menghapus fasilitas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-error font-label text-xs font-semibold hover:underline">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="p-8 text-center text-on-surface-variant italic">Belum ada data fasilitas.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-4 border-t border-outline-variant">
                {{ $facilities->links() }}
            </div>
        </div>
    </div>
</x-layouts.admin>
