<x-layouts.admin header="Tambah Fasilitas Kampus">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.facilities.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="flex flex-col gap-2">
                <label for="name" class="font-label text-xs font-semibold text-on-surface">Nama Fasilitas *</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-2">
                <label for="description" class="font-label text-xs font-semibold text-on-surface">Deskripsi Fasilitas *</label>
                <textarea id="description" name="description" rows="5" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('description') }}</textarea>
            </div>

            <div class="flex flex-col gap-2">
                <label for="image_url" class="font-label text-xs font-semibold text-on-surface">Tautan Gambar (URL) (Opsional)</label>
                <input type="text" id="image_url" name="image_url" value="{{ old('image_url', '/images/fasilitas/fasilitas-default.svg') }}" class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Simpan Fasilitas</x-button>
                <a href="{{ route('admin.facilities.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
