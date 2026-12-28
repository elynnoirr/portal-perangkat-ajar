<x-layouts.admin header="Edit Perangkat Ajar">
    <div class="max-w-3xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.teaching-materials.update', $teachingMaterial->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="material_type_id" class="font-label text-xs font-semibold text-on-surface">Jenis Perangkat Ajar *</label>
                    <select id="material_type_id" name="material_type_id" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                        @foreach(\App\Models\MaterialType::all() as $type)
                            <option value="{{ $type->id }}" {{ old('material_type_id', $teachingMaterial->material_type_id) == $type->id ? 'selected' : '' }}>{{ $type->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex flex-col gap-2">
                    <label for="study_program_id" class="font-label text-xs font-semibold text-on-surface">Program Studi (Opsional)</label>
                    <select id="study_program_id" name="study_program_id" class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                        <option value="">Umum / Semua Prodi</option>
                        @foreach(\App\Models\StudyProgram::all() as $prog)
                            <option value="{{ $prog->id }}" {{ old('study_program_id', $teachingMaterial->study_program_id) == $prog->id ? 'selected' : '' }}>{{ $prog->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="title" class="font-label text-xs font-semibold text-on-surface">Judul Perangkat Ajar *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $teachingMaterial->title) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-2">
                <label for="description" class="font-label text-xs font-semibold text-on-surface">Deskripsi *</label>
                <textarea id="description" name="description" rows="4" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">{{ old('description', $teachingMaterial->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="author" class="font-label text-xs font-semibold text-on-surface">Penulis / Dosen *</label>
                    <input type="text" id="author" name="author" value="{{ old('author', $teachingMaterial->author) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="semester" class="font-label text-xs font-semibold text-on-surface">Semester *</label>
                    <input type="text" id="semester" name="semester" value="{{ old('semester', $teachingMaterial->semester) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>
            </div>

            <div class="flex flex-col gap-2">
                <label for="file_url" class="font-label text-xs font-semibold text-on-surface">Tautan Berkas (URL / Path) *</label>
                <input type="text" id="file_url" name="file_url" value="{{ old('file_url', $teachingMaterial->file_url) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="flex flex-col gap-2">
                    <label for="file_type" class="font-label text-xs font-semibold text-on-surface">Format Berkas *</label>
                    <input type="text" id="file_type" name="file_type" value="{{ old('file_type', $teachingMaterial->file_type) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="file_size" class="font-label text-xs font-semibold text-on-surface">Ukuran Berkas *</label>
                    <input type="text" id="file_size" name="file_size" value="{{ old('file_size', $teachingMaterial->file_size) }}" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                </div>

                <div class="flex flex-col gap-2">
                    <label for="status" class="font-label text-xs font-semibold text-on-surface">Status Publikasi *</label>
                    <select id="status" name="status" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
                        <option value="published" {{ old('status', $teachingMaterial->status) == 'published' ? 'selected' : '' }}>Terbit (Published)</option>
                        <option value="draft" {{ old('status', $teachingMaterial->status) == 'draft' ? 'selected' : '' }}>Draf</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">
                    Perbarui Perangkat Ajar
                </x-button>
                <a href="{{ route('admin.teaching-materials.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
