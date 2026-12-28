<x-layouts.admin header="Edit Jenis Perangkat Ajar">
    <div class="max-w-xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.material-types.update', $materialType->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2">
                <label for="name" class="font-label text-xs font-semibold text-on-surface">Nama Jenis Perangkat Ajar *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $materialType->name) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Perbarui Jenis</x-button>
                <a href="{{ route('admin.material-types.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
