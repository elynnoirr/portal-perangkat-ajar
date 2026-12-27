# AGENTS.md - Portal Universitas Pendidikan Banua
## Gambaran proyek
Portal institusi perguruan tinggi (Project No. 10, Universitas pendidikan) dengan fitur publik, panel admin CRUD, dan modul khusus Repositori Perangkat Ajar dengan unduhan. Sumber kebenaran: docs/PRD.md (kebutuhan) dan design/ (desain dari Google Stitch).
## Stack wajib
Laravel 13 (PHP 8.3 atau lebih baru), Blade, Tailwind CSS, Alpine.js, MySQL untuk pengembangan lokal, PostgreSQL di Supabase dan Vercel untuk versi online.
## Aturan kerja agen
1. Baca docs/PRD.md dan design/DESIGN.md sebelum menulis kode.
2. Ikuti desain di folder design/ (warna, font, jarak, radius, komponen). Jangan membuat desain baru.
3. Gunakan layout dan komponen Blade (resources/views/layouts, resources/views/components). Jangan menulis ulang HTML yang berulang.
4. Gunakan utility class Tailwind. Alpine.js hanya untuk interaksi kecil (menu mobile, dropdown, modal, tab).
5. Tampilan harus rapi pada lebar 360 px dan 1366 px (mobile-first).
6. Seluruh teks antarmuka memakai Bahasa Indonesia.
7. Aksesibilitas: kontras minimal WCAG AA, label pada setiap input, alt pada gambar, elemen HTML semantik.
8. Jangan menulis rahasia (.env, API key, password) ke berkas yang di-commit. Pakai .env dan .env.example.
9. Validasi input di server (Form Request) dan lindungi semua route admin dengan middleware auth.
10. Setelah setiap perubahan, jalankan php artisan route:list, lalu jelaskan apa yang berubah dan cara mengujinya.
11. Kerjakan bertahap. Satu fitur per commit dengan pesan commit yang jelas.
## Struktur folder
docs/ (PRD.md, prompt-desain.md, prompt-frontend.md, screenshots/)
design/ (DESIGN.md, screens/)
app/, resources/views/, database/migrations/, database/seeders/, routes/
