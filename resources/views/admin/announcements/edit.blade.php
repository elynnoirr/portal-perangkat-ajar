<x-layouts.admin header="Edit Pengumuman Akademik">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.announcements.update', $announcement->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2">
                <label for="title" class="font-label text-xs font-semibold text-on-surface">Judul Pengumuman *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $announcement->title) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-2">
                <label for="content" class="font-label text-xs font-semibold text-on-surface">Isi Pengumuman *</label>
                <textarea id="content" name="content" rows="6" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('content', $announcement->content) }}</textarea>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="is_important" name="is_important" value="1" {{ old('is_important', $announcement->is_important) ? 'checked' : '' }} class="rounded border-outline-variant text-primary focus:ring-primary">
                <label for="is_important" class="font-label text-sm text-on-surface">Tandai sebagai Pengumuman Penting / Mendesak</label>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Perbarui Pengumuman</x-button>
                <a href="{{ route('admin.announcements.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
