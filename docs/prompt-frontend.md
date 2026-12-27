Baca AGENTS.md, docs/PRD.md, design/DESIGN.md, dan semua berkas di design/screens/. Bangun halaman publik portal sebagai view Blade di proyek Laravel ini, mengikuti desain persis.

Kerjakan bertahap dan berhenti setelah tiap tahap untuk saya periksa:

Tahap 1: layout dasar resources/views/layouts/app.blade.php (navbar menempel, footer) dan komponen Blade untuk tombol, kartu, label status, serta judul bagian. Pindahkan warna dan font dari design/DESIGN.md ke konfigurasi Tailwind (tema).

Tahap 2: halaman Beranda dengan data contoh sementara (array di controller atau seeder).

Tahap 3: halaman Program Studi, Perangkat Ajar (daftar, filter, detail, tombol Unduh), Berita, Pengumuman, Fasilitas, dan Profil.

Aturan: Tailwind utility class, Alpine.js untuk menu mobile dan dropdown, rapi pada 360 px dan 1366 px, teks Bahasa Indonesia, kontras WCAG AA, tidak ada CSS inline. Setelah tiap tahap jalankan php artisan route:list dan jelaskan cara membukanya di browser.



