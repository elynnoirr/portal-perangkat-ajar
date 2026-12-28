<x-layouts.admin header="Edit Program Studi">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.study-programs.update', $studyProgram->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2">
                <label for="name" class="font-label text-xs font-semibold text-on-surface">Nama Program Studi *</label>
                <input type="text" id="name" name="name" value="{{ old('name', $studyProgram->name) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="level" class="font-label text-xs font-semibold text-on-surface">Jenjang *</label>
                    <input type="text" id="level" name="level" value="{{ old('level', $studyProgram->level) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="accreditation" class="font-label text-xs font-semibold text-on-surface">Akreditasi *</label>
                    <input type="text" id="accreditation" name="accreditation" value="{{ old('accreditation', $studyProgram->accreditation) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>
                <div class="flex flex-col gap-2">
                    <label for="duration" class="font-label text-xs font-semibold text-on-surface">Durasi *</label>
                    <input type="text" id="duration" name="duration" value="{{ old('duration', $studyProgram->duration) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="description" class="font-label text-xs font-semibold text-on-surface">Deskripsi Program Studi *</label>
                <textarea id="description" name="description" rows="4" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('description', $studyProgram->description) }}</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Perbarui Program Studi</x-button>
                <a href="{{ route('admin.study-programs.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
