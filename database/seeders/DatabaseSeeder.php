<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\StudyProgram;
use App\Models\MaterialType;
use App\Models\TeachingMaterial;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Facility;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1 Admin
        $adminPassword = env('ADMIN_PASSWORD', 'admin12345');
        User::updateOrCreate(
            ['email' => 'admin@upb.ac.id'],
            [
                'name' => 'Administrator UPB',
                'password' => bcrypt($adminPassword),
                'role' => 'admin',
            ]
        );

        // 6 Program Studi
        $progsData = [
            ['name' => 'Pendidikan Teknologi Informasi', 'level' => 'S1', 'accreditation' => 'Unggul', 'duration' => '4 Tahun (8 Semester)', 'description' => 'Mempersiapkan pendidik dan pengembang media ajar digital yang profesional dan menguasai teknologi pembelajaran modern.'],
            ['name' => 'Pendidikan Matematika', 'level' => 'S1', 'accreditation' => 'A', 'duration' => '4 Tahun (8 Semester)', 'description' => 'Menghasilkan pendidik matematika yang kreatif, analitis, serta mampu menerapkan metode pembelajaran berbasis literasi numerasi.'],
            ['name' => 'Pendidikan Bahasa Inggris', 'level' => 'S1', 'accreditation' => 'A', 'duration' => '4 Tahun (8 Semester)', 'description' => 'Mengembangkan kompetensi pedagogik bahasa Inggris global dengan penguasaan metode pengajaran interaktif dan digital.'],
            ['name' => 'Pendidikan Guru Sekolah Dasar (PGSD)', 'level' => 'S1', 'accreditation' => 'Unggul', 'duration' => '4 Tahun (8 Semester)', 'description' => 'Membentuk guru sekolah dasar yang holistik, berkarakter, dan mahir merancang modul ajar tematik kreatif.'],
            ['name' => 'Pendidikan Biologi', 'level' => 'S1', 'accreditation' => 'B', 'duration' => '4 Tahun (8 Semester)', 'description' => 'Fokus pada riset sains kependidikan dan praktikum laboratorium biologi modern untuk tingkat menengah.'],
            ['name' => 'Magister Administrasi Pendidikan', 'level' => 'S2', 'accreditation' => 'A', 'duration' => '2 Tahun (4 Semester)', 'description' => 'Mencetak pemimpin institusi pendidikan, pengawas, dan pengambil kebijakan pendidikan yang visioner.'],
        ];

        $studyPrograms = [];
        foreach ($progsData as $p) {
            $studyPrograms[] = StudyProgram::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name']),
                'level' => $p['level'],
                'accreditation' => $p['accreditation'],
                'duration' => $p['duration'],
                'description' => $p['description'],
            ]);
        }

        // 5 Jenis Perangkat Ajar
        $typesData = ['Modul Ajar', 'RPP', 'Media Ajar', 'Panduan Praktikum', 'Silabus & Kurikulum'];
        $materialTypes = [];
        foreach ($typesData as $t) {
            $materialTypes[] = MaterialType::create([
                'name' => $t,
                'slug' => Str::slug($t),
            ]);
        }

        // 8 Fasilitas
        $facilitiesData = [
            ['name' => 'Laboratorium Microteaching & Smart Class', 'description' => 'Ruang simulasi mengajar berstandar modern dilengkapi kamera pelacak dan perangkat perekam interaktif.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Perpustakaan Pusat & Digital Repository', 'description' => 'Koleksi puluhan ribu buku cetak, jurnal internasional bereputasi, serta bilik riset digital yang nyaman.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Pusat Laboratorium Komputer & AI', 'description' => 'Dilengkapi perangkat PC spesifikasi tinggi untuk praktikum pemrograman dan desain media pembelajaran.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Auditorium Utama Banua', 'description' => 'Gedung pertemuan berkapasitas 1.500 orang untuk seminar nasional, wisuda, dan pentas seni mahasiswa.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Laboratorium Sains Terpadu', 'description' => 'Fasilitas praktikum fisika, kimia, dan biologi lengkap dengan alat peraga eksperimen mutakhir.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Gedung Student Center & Inkubator Bisnis', 'description' => 'Pusat kegiatan kemahasiswaan, unit kegiatan mahasiswa, dan inkubasi wirausaha muda pendidikan.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Klinik Kesehatan Kampus', 'description' => 'Layanan kesehatan dan pertolongan pertama bagi seluruh civitas akademika UPB.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
            ['name' => 'Lapangan Olahraga & Gymnasium', 'description' => 'Sarana olahraga indoor dan outdoor untuk kebugaran mahasiswa dan dosen.', 'image_url' => '/images/fasilitas/fasilitas-default.svg'],
        ];

        foreach ($facilitiesData as $f) {
            Facility::create([
                'name' => $f['name'],
                'description' => $f['description'],
                'image_url' => $f['image_url'],
            ]);
        }

        // 10 Berita
        $newsTitles = [
            'Universitas Pendidikan Banua Resmi Raih Akreditasi Institusi Unggul dari BAN-PT',
            'Peluncuran Repositori Perangkat Ajar Terbuka untuk Guru se-Indonesia',
            'Seminar Nasional: Transformasi Pembelajaran Berbasis AI di Sekolah',
            'Mahasiswa Pendidikan TIK Raih Juara 1 Kompetisi Media Pembelajaran Nasional',
            'Kuliah Umum Menteri Pendidikan: Tantangan Guru di Era Society 5.0',
            'UPB Jalin Kerja Sama Internasional dengan Universitas Pendidikan Malaysia',
            'Pekan Ilmiah Mahasiswa dan Expo Kreativitas Pendidik 2026',
            'Fakultas Keguruan Gelar Pelatihan Penyusunan Modul Ajar Kurikulum Merdeka',
            'Dies Natalis ke-16 UPB Hadirkan Ribuan Alumni dari Berbagai Provinsi',
            'Penerapan Green Campus: UPB Resmikan Taman Riset Herbal dan Konservasi',
        ];

        foreach ($newsTitles as $index => $title) {
            News::create([
                'title' => $title,
                'slug' => Str::slug($title),
                'excerpt' => 'Ringkasan informatif mengenai ' . strtolower($title) . ' yang diselenggarakan oleh Universitas Pendidikan Banua.',
                'content' => 'Universitas Pendidikan Banua terus berkomitmen memberikan kontribusi terbaik dalam dunia pendidikan tinggi di Indonesia melalui berbagai program unggulan dan inovasi berkelanjutan. Kegiatan ini merupakan wujud nyata pelaksanaan tridharma perguruan tinggi demi mencetak generasi pendidik profesional yang adaptif terhadap perkembangan teknologi pembelajaran modern.',
                'image_url' => 'https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80',
                'published_at' => now()->subDays($index),
            ]);
        }

        // 5 Pengumuman
        $announcementsData = [
            ['title' => 'Jadwal Pendaftaran Mahasiswa Baru (PMMB) Gelombang 1 Tahun Akademik 2027/2028', 'content' => 'Pendaftaran mahasiswa baru jalur prestasi dan reguler Gelombang 1 resmi dibuka mulai 2 Januari hingga 31 Maret 2027.', 'is_important' => true],
            ['title' => 'Pengumuman Libur Natal 2026 dan Tahun Baru 2027', 'content' => 'Layanan administrasi kampus dan perkuliahan diliburkan mulai tanggal 28 Desember 2026 dan aktif kembali pada tanggal 4 Januari 2027.', 'is_important' => false],
            ['title' => 'Batas Akhir Unggah Nilai Semester Gasal 2026/2027 bagi Dosen', 'content' => 'Seluruh dosen pengampu mata kuliah diminta untuk menyelesaikan pengisian dan validasi nilai pada SIAKAD paling lambat 10 Januari 2027.', 'is_important' => true],
            ['title' => 'Pelaksanaan Wisuda Sarjana dan Magister Periode I Tahun 2027', 'content' => 'Gladi bersih wisuda akan dilaksanakan di Auditorium Utama Banua pada hari Jumat, 15 Januari 2027.', 'is_important' => false],
            ['title' => 'Pemeliharaan Berkala Sistem Portal Akademik dan SIAKAD', 'content' => 'Akses SIAKAD dan e-learning akan ditutup sementara pada hari Sabtu pukul 22.00 hingga 04.00 WIB untuk pemeliharaan server.', 'is_important' => true],
        ];

        foreach ($announcementsData as $index => $ann) {
            Announcement::create([
                'title' => $ann['title'],
                'content' => $ann['content'],
                'is_important' => $ann['is_important'],
                'published_at' => now()->subDays($index),
            ]);
        }

        // 20 Perangkat Ajar
        for ($i = 1; $i <= 20; $i++) {
            $type = $materialTypes[array_rand($materialTypes)];
            $prog = $studyPrograms[array_rand($studyPrograms)];
            $title = $type->name . ' ' . $prog->name . ' Topik ' . $i;

            TeachingMaterial::create([
                'material_type_id' => $type->id,
                'study_program_id' => $prog->id,
                'title' => $title,
                'slug' => Str::slug($title . '-' . $i),
                'description' => 'Perangkat ajar komprehensif untuk mendukung proses belajar mengajar pada mata kuliah ' . $prog->name . ', lengkap dengan lembar kerja dan instrumen penilaian.',
                'author' => 'Tim Dosen ' . $prog->name,
                'semester' => 'Gasal 2026/2027',
                'file_url' => '/materi/contoh-modul.pdf',
                'file_type' => 'PDF',
                'file_size' => rand(2, 12) . '.' . rand(1, 9) . ' MB',
                'download_count' => rand(150, 2500),
                'status' => 'published',
                'published_at' => now()->subDays(rand(1, 30)),
            ]);
        }
    }
}
