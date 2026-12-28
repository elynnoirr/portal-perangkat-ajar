<x-layouts.admin header="Edit Profil Situs">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm">
        <form action="{{ route('admin.site-profiles.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-2">
                <label for="site_title" class="font-label text-xs font-semibold text-on-surface">Nama Situs / Judul Portal</label>
                <input type="text" id="site_title" name="site_title" value="Universitas Pendidikan Banua" class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-2">
                <label for="welcome_text" class="font-label text-xs font-semibold text-on-surface">Sambutan Rektor</label>
                <textarea id="welcome_text" name="welcome_text" rows="5" class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:ring-2 focus:ring-primary">Kami berkomitmen menghadirkan pendidikan keguruan terdepan yang adaptif terhadap transformasi digital.</textarea>
            </div>

            <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
                <x-button variant="primary" type="submit">Simpan Perubahan</x-button>
                <a href="{{ route('admin.site-profiles.index') }}" class="font-label text-sm text-on-surface-variant hover:underline">Batal</a>
            </div>
        </form>
    </div>
</x-layouts.admin>
