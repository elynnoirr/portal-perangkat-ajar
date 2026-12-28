<x-layouts.admin header="Profil & Informasi Situs">
    <div class="max-w-2xl bg-surface rounded-md border border-outline-variant p-8 shadow-sm space-y-6">
        <h3 class="font-headline font-bold text-lg text-on-surface">Informasi Pengaturan Situs</h3>
        <p class="font-body text-sm text-on-surface-variant leading-relaxed">
            Halaman pengaturan profil situs (seperti Visi, Misi, Sambutan Rektor, dan Informasi Kontak) dikelola secara terpusat melalui konfigurasi sistem portal Universitas Pendidikan Banua.
        </p>
        <div class="flex items-center gap-4 pt-4 border-t border-outline-variant">
            <x-button variant="primary" href="{{ route('admin.site-profiles.edit') }}">
                Edit Profil Situs
            </x-button>
        </div>
    </div>
</x-layouts.admin>
