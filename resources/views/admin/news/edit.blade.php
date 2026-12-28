<x-layouts.admin header="Edit Berita Kampus">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.news.update', $news->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2">
                <label for="title" class="font-label text-xs font-semibold text-on-surface">Judul Berita *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $news->title) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-2">
                <label for="excerpt" class="font-label text-xs font-semibold text-on-surface">Ringkasan (Excerpt) *</label>
                <textarea id="excerpt" name="excerpt" rows="3" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('excerpt', $news->excerpt) }}</textarea>
            </div>

            <div class="flex flex-col gap-2">
                <label for="content" class="font-label text-xs font-semibold text-on-surface">Isi Berita *</label>
                <textarea id="content" name="content" rows="6" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('content', $news->content) }}</textarea>
            </div>

            <div class="flex flex-col gap-2">
                <label for="image_url" class="font-label text-xs font-semibold text-on-surface">Tautan Gambar (URL) (Opsional)</label>
                <input type="url" id="image_url" name="image_url" value="{{ old('image_url', $news->image_url) }}" class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Perbarui Berita</x-button>
                <a href="{{ route('admin.news.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
