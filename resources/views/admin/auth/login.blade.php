<x-layouts.admin-auth title="Masuk Panel Admin | Portal UPB">
    <div class="bg-surface rounded-md border border-outline-variant p-8 shadow-md space-y-6">
        <div class="flex flex-col items-center text-center gap-2">
            <div class="w-12 h-12 rounded-md bg-warm-gold text-deep-navy font-headline font-bold text-2xl flex items-center justify-center shadow-sm">
                U
            </div>
            <h1 class="font-headline font-bold text-2xl text-on-surface">Panel Administrator</h1>
            <p class="font-body text-sm text-on-surface-variant">Masuk untuk mengelola konten dan repositori perangkat ajar.</p>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-md bg-error-container text-on-error-container font-label text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf
            <div class="flex flex-col gap-1.5">
                <label for="email" class="font-label text-xs font-semibold text-on-surface">Email Administrator</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="font-label text-xs font-semibold text-on-surface">Kata Sandi</label>
                <input type="password" id="password" name="password" required class="px-4 py-2.5 rounded-md bg-surface border border-outline-variant font-body text-sm text-on-surface focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="flex items-center justify-between text-xs font-label">
                <label class="flex items-center gap-2 text-on-surface-variant cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-outline-variant text-primary focus:ring-primary">
                    Ingat Saya
                </label>
            </div>

            <x-button variant="primary" type="submit" class="w-full justify-center py-3">
                Masuk ke Panel Admin
            </x-button>
        </form>

        <div class="pt-4 border-t border-outline-variant/60 text-center">
            <a href="{{ route('home') }}" class="font-label text-xs text-accent-text hover:underline">&larr; Kembali ke Beranda Portal Publik</a>
        </div>
    </div>
</x-layouts.admin-auth>
