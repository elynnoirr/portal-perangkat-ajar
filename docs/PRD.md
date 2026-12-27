\# PRD - Portal Universitas Pendidikan Banua

Project No. 10 | Modul khusus: Perangkat Ajar

\## 1. Ringkasan

Portal web resmi universitas pendidikan untuk menyampaikan informasi kepada calon mahasiswa, mahasiswa, dosen, dan guru, dilengkapi panel admin untuk mengelola konten. Pembeda utama adalah repositori perangkat ajar yang dapat dicari, difilter, dan diunduh.

\## 2. Tujuan

1\. Menyajikan profil dan informasi institusi dengan jelas dan mudah dinavigasi.

2\. Menyediakan perangkat ajar yang mudah ditemukan dan diunduh.

3\. Memudahkan admin memperbarui konten tanpa mengubah kode.

4\. Dapat dibuka online tanpa login dan responsif pada lebar 360 px dan 1366 px.

\## 3. Pengguna

\- Calon mahasiswa: mencari program studi, fasilitas, dan pengumuman.

\- Mahasiswa: mencari dan mengunduh perangkat ajar sesuai program studinya.

\- Dosen dan guru: melihat dan mengunduh referensi modul, RPP, dan media ajar.

\- Admin: mengelola seluruh konten.

\## 4. Fitur publik

| Halaman | Isi |

| --- | --- |

| Beranda | Hero dengan tombol aksi, sambutan rektor, berita terbaru, pengumuman, ringkasan program studi, sorotan perangkat ajar terbaru, footer |

| Profil | Visi dan misi, sambutan |

| Program Studi | Daftar program studi dan halaman detail |

| Fasilitas | Galeri fasilitas dengan deskripsi |

| Berita | Daftar berita dengan paginasi dan halaman detail |

| Pengumuman | Daftar pengumuman, penanda pengumuman penting |

| Perangkat Ajar | Daftar perangkat ajar dengan pencarian, filter program studi dan jenis, halaman detail, dan tombol Unduh |

| Unduhan | Unduh berkas tanpa login, jumlah unduhan tercatat |

\## 5. Fitur admin

\- Login dan logout admin.

\- Dashboard ringkasan jumlah data.

\- CRUD: berita, pengumuman, program studi, fasilitas, jenis perangkat, perangkat ajar, profil situs (hero, sambutan, visi, misi).

\- Validasi input dan pesan keberhasilan atau kesalahan yang jelas.

\## 6. Hak akses

| Peran | Hak akses |

| --- | --- |

| Pengunjung | Melihat seluruh halaman publik, mencari, memfilter, dan mengunduh perangkat ajar |

| Admin | Semua hak pengunjung, ditambah login, dashboard, dan CRUD semua data |

\## 7. Data

| Tabel | Kolom utama |

| --- | --- |

| users | id, name, email, password, role |

| site\_profiles | id, key, value (hero\_title, hero\_subtitle, welcome\_text, vision, mission) |

| news | id, title, slug, excerpt, content, image\_url, published\_at |

| announcements | id, title, content, is\_important, published\_at |

| study\_programs | id, name, level, accreditation, duration, description |

| facilities | id, name, description, image\_url |

| material\_types | id, name, slug |

| teaching\_materials | id, material\_type\_id, study\_program\_id (boleh kosong), title, slug, description, author, semester, file\_url, file\_type, file\_size, download\_count, status, published\_at |

\## 8. Persyaratan non-fungsional

\- Responsif pada 360 px dan 1366 px; kontras warna minimal WCAG AA.

\- Seluruh teks dalam Bahasa Indonesia.

\- Stack: Laravel 13, Blade, Tailwind CSS, Alpine.js, MySQL lokal, PostgreSQL Supabase, Vercel.

\- Tidak ada .env, API key, atau password di repository.

\## 9. Kriteria selesai

\- \[ ] Semua halaman publik pada bagian 4 dapat dibuka dan sesuai desain Stitch.

\- \[ ] Pencarian, filter, dan unduhan pada Perangkat Ajar berfungsi.

\- \[ ] Admin dapat login dan melakukan CRUD pada semua data di bagian 7.

\- \[ ] Tampilan rapi pada 360 px dan 1366 px.

\- \[ ] Aplikasi berjalan lokal dengan MySQL dan online dengan Supabase di Vercel.

\- \[ ] Repository GitHub berisi docs/PRD.md, docs/prompt-\*.md, design/, dan tangkapan layar.

\## 10. Di luar cakupan

Pendaftaran pengguna publik, pembayaran, unggah berkas langsung ke server (berkas disimpan sebagai tautan), dan aplikasi mobile.



