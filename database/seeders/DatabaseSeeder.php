<?php

namespace Database\Seeders;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\News;
use App\Models\SiteSetting;
use App\Models\StudentProject;
use App\Models\StudyProgram;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@iicn.ac.id'],
            [
                'name' => 'Administrator IICN',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        $editor = User::updateOrCreate(
            ['email' => 'editor@iicn.ac.id'],
            [
                'name' => 'Editor Konten IICN',
                'role' => 'editor',
                'password' => Hash::make('password'),
            ]
        );

        SiteSetting::updateOrCreate(
            ['id' => 1],
            [
                'institution_name' => 'Institut Informatika Cerdas Nusantara',
                'short_name' => 'IICN',
                'tagline' => 'Mencetak Talenta Digital & Inovator Kota Cerdas',
                'hero_title' => 'Membangun Masa Depan Digital & Inovasi Kota Cerdas Nusantara',
                'hero_subtitle' => 'Institut Informatika Cerdas Nusantara (IICN) memadukan riset kecerdasan buatan, rekayasa perangkat lunak, dan teknologi kota cerdas melalui kurikulum berbasis proyek nyata.',
                'rector_name' => 'Prof. Dr. Ir. Bagus Pratama, M.Kom.',
                'rector_title' => 'Rektor Institut Informatika Cerdas Nusantara',
                'welcome_message' => 'Selamat datang di portal resmi Institut Informatika Cerdas Nusantara (IICN). Kami berkomitmen melahirkan lulusan informatika yang unggul secara teknis, adaptif terhadap perkembangan AI dan komputasi awan, serta memiliki integritas untuk membangun solusi teknologi bagi masyarakat.',
                'vision' => 'Menjadi institut informatika terdepan di Indonesia yang unggul dalam riset terapan, rekayasa perangkat lunak, dan inovasi teknologi kota cerdas pada tahun 2035.',
                'mission' => "1. Menyelenggarakan pendidikan tinggi informatika berbasis proyek industri dan riset terapan.\n2. Mengembangkan inovasi kecerdasan buatan, IoT, dan sistem informasi untuk mendukung transformasi kota cerdas.\n3. Mendorong kolaborasi aktif antara mahasiswa, dosen, industri teknologi, dan pemerintah daerah.",
                'address' => 'Jl. Teknologi Cerdas No. 14, Kawasan Inovasi Nusantara, Kalimantan Selatan 70123',
                'email' => 'humas@iicn.ac.id',
                'phone' => '(0511) 7788-9900',
            ]
        );

        $programs = collect([
            [
                'name' => 'S1 Informatika',
                'slug' => 's1-informatika',
                'degree_level' => 'S1',
                'accreditation' => 'Unggul',
                'description' => 'Program studi yang berfokus pada rekayasa perangkat lunak, algoritma, kecerdasan buatan, dan komputasi awan.',
                'career_prospects' => 'Software Engineer, AI Engineer, Cloud Architect, Full-Stack Developer.',
            ],
            [
                'name' => 'S1 Sistem Informasi Kota Cerdas',
                'slug' => 's1-sistem-informasi-kota-cerdas',
                'degree_level' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Mempelajari integrasi sistem informasi enterprise, tata kelola data publik, IoT perkotaan, dan analitik layanan kota cerdas.',
                'career_prospects' => 'Smart City Analyst, System Analyst, IT Governance Specialist, Product Manager.',
            ],
            [
                'name' => 'S1 Sains Data & Keamanan Siber',
                'slug' => 's1-sains-data-keamanan-siber',
                'degree_level' => 'S1',
                'accreditation' => 'Baik Sekali',
                'description' => 'Mendalami machine learning, analitik big data, forensik digital, dan arsitektur keamanan jaringan modern.',
                'career_prospects' => 'Data Scientist, Cybersecurity Analyst, Machine Learning Engineer, SOC Analyst.',
            ],
        ])->map(fn (array $data) => StudyProgram::updateOrCreate(['slug' => $data['slug']], $data));

        $facilities = [
            [
                'name' => 'Laboratorium Kecerdasan Buatan & Data',
                'slug' => 'lab-kecerdasan-buatan-dan-data',
                'category' => 'Laboratorium Riset',
                'capacity' => '40 Mahasiswa',
                'description' => 'Dilengkapi workstation GPU untuk pelatihan model deep learning, computer vision, dan pemrosesan big data.',
            ],
            [
                'name' => 'Laboratorium Jaringan & Cloud Computing',
                'slug' => 'lab-jaringan-dan-cloud-computing',
                'category' => 'Laboratorium Praktikum',
                'capacity' => '45 Mahasiswa',
                'description' => 'Fasilitas simulasi jaringan enterprise, perangkat IoT, server cluster lokal, dan laboratorium keamanan siber.',
            ],
            [
                'name' => 'Ruang Kolaborasi & Inkubator Startup',
                'slug' => 'ruang-kolaborasi-inkubator-startup',
                'category' => 'Ruang Inovasi',
                'capacity' => '60 Mahasiswa',
                'description' => 'Area co-working modern untuk diskusi tim proyek mahasiswa, mentoring produk digital, dan demo day karya.',
            ],
            [
                'name' => 'Perpustakaan Digital & Ruang Baca Terpadu',
                'slug' => 'perpustakaan-digital-dan-ruang-baca',
                'category' => 'Fasilitas Akademik',
                'capacity' => '120 Pengunjung',
                'description' => 'Menyediakan akses jurnal IEEE/ACM, repositori tugas akhir, serta bilik diskusi kedap suara.',
            ],
        ];
        foreach ($facilities as $item) {
            Facility::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $newsItems = [
            [
                'title' => 'Mahasiswa IICN Raih Juara 1 Kompetisi Inovasi Kota Cerdas Nasional 2026',
                'slug' => 'mahasiswa-iicn-raih-juara-1-kompetisi-inovasi-kota-cerdas-2026',
                'excerpt' => 'Tim mahasiswa Sistem Informasi Kota Cerdas berhasil mengembangkan platform pemantauan kualitas udara real-time berbasis IoT.',
                'content' => "Tim mahasiswa Institut Informatika Cerdas Nusantara (IICN) kembali menorehkan prestasi di tingkat nasional dengan meraih Juara 1 pada Kompetisi Inovasi Kota Cerdas 2026.\n\nProyek berjudul EcoPulse Smart Air memadukan sensor kualitas udara berbiaya rendah dengan dashboard analitik berbasis Laravel dan machine learning untuk memprediksi titik polusi perkotaan.",
                'published_at' => now()->subDays(2),
            ],
            [
                'title' => 'IICN Resmi Membuka Laboratorium Riset Kecerdasan Buatan Terpadu',
                'slug' => 'iicn-resmi-membuka-laboratorium-riset-ai-terpadu',
                'excerpt' => 'Fasilitas baru ini mendukung riset mahasiswa dan dosen dalam bidang Computer Vision serta Pemrosesan Bahasa Alami.',
                'content' => "Institut Informatika Cerdas Nusantara meresmikan Laboratorium Riset Kecerdasan Buatan Terpadu yang dilengkapi perangkat komputasi GPU generasi terbaru.\n\nLaboratorium ini terbuka bagi seluruh mahasiswa yang mengerjakan proyek portofolio, riset tugas akhir, maupun kolaborasi dengan mitra industri teknologi.",
                'published_at' => now()->subDays(5),
            ],
            [
                'title' => 'Workshop Arsitektur Cloud & Deployment Modern Bersama Praktisi Industri',
                'slug' => 'workshop-arsitektur-cloud-dan-deployment-modern',
                'excerpt' => 'Lebih dari 180 mahasiswa mengikuti kuliah umum tentang PostgreSQL, Serverless, dan CI/CD.',
                'content' => "Himpunan Mahasiswa Informatika IICN menyelenggarakan workshop intensif mengenai arsitektur aplikasi web modern, pengelolaan basis data PostgreSQL, dan praktik keamanan kredensial di lingkungan produksi.",
                'published_at' => now()->subDays(8),
            ],
            [
                'title' => 'Kolaborasi Magang Industri 2026 Dibuka untuk 15 Perusahaan Teknologi',
                'slug' => 'kolaborasi-magang-industri-2026-dibuka',
                'excerpt' => 'Program magang terstruktur memberi kesempatan mahasiswa menerapkan portofolio proyek langsung di dunia kerja.',
                'content' => "Pusat Karier dan Kerja Sama IICN menggandeng 15 mitra industri perangkat lunak dan analitik data untuk program magang semester genap dan ganjil tahun 2026.",
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Pameran Karya Digital & Portofolio Mahasiswa Semester Ganjil 2026',
                'slug' => 'pameran-karya-digital-portofolio-mahasiswa-2026',
                'excerpt' => 'Sebanyak 45 proyek aplikasi web, mobile, dan IoT karya mahasiswa dipamerkan secara terbuka.',
                'content' => "Pameran Karya Digital IICN menampilkan berbagai inovasi mahasiswa mulai dari sistem manajemen transportasi kampus hingga asisten belajar berbasis AI.",
                'published_at' => now()->subDays(16),
            ],
            [
                'title' => 'Penerimaan Mahasiswa Baru Jalur Prestasi Teknologi Informasi Tahun 2026/2027',
                'slug' => 'pmb-jalur-prestasi-teknologi-informasi-2026',
                'excerpt' => 'Calon mahasiswa dengan portofolio pemrograman atau prestasi olimpiade komputer berkesempatan meraih beasiswa penuh.',
                'content' => "Institut Informatika Cerdas Nusantara membuka pendaftaran mahasiswa baru jalur prestasi bagi siswa SMA/SMK sederajat yang memiliki minat kuat di bidang informatika dan rekayasa perangkat lunak.",
                'published_at' => now()->subDays(20),
            ],
        ];
        foreach ($newsItems as $item) {
            News::updateOrCreate(['slug' => $item['slug']], array_merge($item, [
                'is_published' => true,
                'user_id' => $editor->id,
            ]));
        }

        $announcements = [
            [
                'title' => 'Jadwal Pengisian Kartu Rencana Studi (KRS) Semester Genap 2026/2027',
                'slug' => 'jadwal-pengisian-krs-semester-genap-2026-2027',
                'content' => "Diberitahukan kepada seluruh mahasiswa aktif IICN bahwa pengisian KRS Semester Genap dilaksanakan mulai 12 Januari hingga 20 Januari 2027 melalui sistem informasi akademik.",
                'published_at' => now()->subDays(1),
            ],
            [
                'title' => 'Pengumpulan Portofolio Proyek Mahasiswa untuk Katalog Resmi Kampus',
                'slug' => 'pengumpulan-portofolio-proyek-mahasiswa-katalog-resmi',
                'content' => "Mahasiswa yang telah menyelesaikan proyek mata kuliah Web, Mobile, atau IoT diimbau mengunggah ringkasan proyek dan tautan repositori melalui editor program studi masing-masing.",
                'published_at' => now()->subDays(3),
            ],
            [
                'title' => 'Batas Akhir Pendaftaran Seminar Proposal Tugas Akhir Gelombang II',
                'slug' => 'batas-akhir-pendaftaran-seminar-proposal-gelombang-ii',
                'content' => "Pendaftaran seminar proposal Tugas Akhir Gelombang II ditutup pada tanggal 30 Desember 2026 pukul 16.00 WITA.",
                'published_at' => now()->subDays(6),
            ],
            [
                'title' => 'Pemeliharaan Terjadwal Server Laboratorium Cloud Kampus',
                'slug' => 'pemeliharaan-terjadwal-server-lab-cloud',
                'content' => "Akan dilakukan pembaruan sistem pada cluster server Lab Cloud pada hari Minggu pukul 00.00–04.00 WITA. Layanan portal utama tetap berjalan normal.",
                'published_at' => now()->subDays(10),
            ],
            [
                'title' => 'Informasi Beasiswa Riset Mahasiswa Bidang Smart City Tahun 2026',
                'slug' => 'informasi-beasiswa-riset-mahasiswa-smart-city-2026',
                'content' => "LPPM IICN membuka pendanaan hibah riset kecil bagi tim mahasiswa yang meneliti solusi digital untuk pelayanan publik dan transportasi cerdas.",
                'published_at' => now()->subDays(14),
            ],
        ];
        foreach ($announcements as $item) {
            Announcement::updateOrCreate(['slug' => $item['slug']], array_merge($item, [
                'is_published' => true,
                'user_id' => $admin->id,
            ]));
        }

        $tagModels = collect([
            'Laravel',
            'AI & Machine Learning',
            'IoT',
            'Mobile App',
            'UI/UX',
            'Cloud Computing',
            'Smart City',
            'Cybersecurity',
        ])->mapWithKeys(function (string $name) {
            $slug = \Illuminate\Support\Str::slug($name);
            $tag = Tag::updateOrCreate(['slug' => $slug], ['name' => $name, 'slug' => $slug]);

            return [$name => $tag];
        });

        $projects = [
            [
                'title' => 'EcoPulse: Pemantauan Kualitas Udara Kota Cerdas Berbasis IoT',
                'slug' => 'ecopulse-pemantauan-kualitas-udara-iot',
                'student_name' => 'Rizky Pratama & Aulia Rahma',
                'student_nim' => '2310114001',
                'study_program_id' => $programs[1]->id,
                'summary' => 'Sistem sensor kualitas udara real-time dengan dashboard analitik prediksi polusi perkotaan.',
                'description' => "EcoPulse mengintegrasikan mikrokontroler ESP32 dengan sensor PM2.5 dan CO2 yang mengirimkan data setiap 30 detik ke server Laravel.\n\nData divisualisasikan dalam peta interaktif dan dilengkapi peringatan dini ketika indeks kualitas udara melewati ambang batas sehat.",
                'demo_url' => 'https://ecopulse-demo.iicn.ac.id',
                'repo_url' => 'https://github.com/iicn-projects/ecopulse-iot',
                'year' => 2026,
                'is_featured' => true,
                'tags' => ['Laravel', 'IoT', 'Smart City'],
            ],
            [
                'title' => 'NusaSight: Deteksi Kerusakan Jalan Otomatis Menggunakan Computer Vision',
                'slug' => 'nusasight-deteksi-kerusakan-jalan-computer-vision',
                'student_name' => 'Dimas Saputra',
                'student_nim' => '2310114014',
                'study_program_id' => $programs[0]->id,
                'summary' => 'Model deep learning untuk mendeteksi lubang jalan dari kamera kendaraan patroli kota.',
                'description' => "NusaSight memanfaatkan arsitektur YOLO untuk mengklasifikasikan tingkat kerusakan jalan secara otomatis beserta koordinat GPS.\n\nHasil deteksi dikirim ke portal dinas pekerjaan umum agar perbaikan jalan dapat diprioritaskan secara cepat.",
                'demo_url' => 'https://nusasight-demo.iicn.ac.id',
                'repo_url' => 'https://github.com/iicn-projects/nusasight-ai',
                'year' => 2026,
                'is_featured' => true,
                'tags' => ['AI & Machine Learning', 'Smart City', 'Cloud Computing'],
            ],
            [
                'title' => 'KampusPay: Dompet Digital & Presensi QR Terintegrasi Mahasiswa',
                'slug' => 'kampuspay-dompet-digital-presensi-qr',
                'student_name' => 'Nadia Kusuma',
                'student_nim' => '2310114022',
                'study_program_id' => $programs[0]->id,
                'summary' => 'Aplikasi mobile lintas platform untuk pembayaran kantin nontunai dan presensi kuliah.',
                'description' => "KampusPay mempermudah transaksi harian di lingkungan kampus menggunakan QR dinamis serta mencatat kehadiran mahasiswa pada seminar dan praktikum laboratorium.",
                'demo_url' => 'https://kampuspay-demo.iicn.ac.id',
                'repo_url' => 'https://github.com/iicn-projects/kampuspay-mobile',
                'year' => 2026,
                'is_featured' => true,
                'tags' => ['Mobile App', 'UI/UX', 'Laravel'],
            ],
            [
                'title' => 'ShieldNet: Sistem Deteksi Intrusi Dini pada Jaringan Kampus',
                'slug' => 'shieldnet-sistem-deteksi-intrusi-jaringan',
                'student_name' => 'Fajar Nugroho',
                'student_nim' => '2310114035',
                'study_program_id' => $programs[2]->id,
                'summary' => 'Dashboard monitoring anomali lalu lintas jaringan dan notifikasi serangan siber otomatis.',
                'description' => "ShieldNet menganalisis log firewall dan paket jaringan secara berkala menggunakan teknik anomaly detection untuk mendeteksi percobaan brute-force maupun port scanning.",
                'demo_url' => null,
                'repo_url' => 'https://github.com/iicn-projects/shieldnet-soc',
                'year' => 2026,
                'is_featured' => false,
                'tags' => ['Cybersecurity', 'AI & Machine Learning'],
            ],
            [
                'title' => 'ParkirCerdas: Reservasi & Monitoring Slot Parkir Kampus Real-Time',
                'slug' => 'parkircerdas-monitoring-slot-parkir-kampus',
                'student_name' => 'Siti Aminah & Hendra Wijaya',
                'student_nim' => '2310114041',
                'study_program_id' => $programs[1]->id,
                'summary' => 'Aplikasi web dan sensor ultrasonik untuk melihat ketersediaan slot parkir secara langsung.',
                'description' => "Setiap area parkir dilengkapi sensor status yang terhubung ke API Laravel sehingga mahasiswa dapat mengecek sisa slot parkir sebelum memasuki area kampus.",
                'demo_url' => 'https://parkircerdas-demo.iicn.ac.id',
                'repo_url' => 'https://github.com/iicn-projects/parkir-cerdas',
                'year' => 2025,
                'is_featured' => false,
                'tags' => ['IoT', 'Laravel', 'Smart City'],
            ],
            [
                'title' => 'TanyaKampus AI: Asisten Akademik Berbasis Retrieval-Augmented Generation',
                'slug' => 'tanyakampus-ai-asisten-akademik-rag',
                'student_name' => 'Bima Prakoso',
                'student_nim' => '2310114050',
                'study_program_id' => $programs[2]->id,
                'summary' => 'Chatbot cerdas yang menjawab pertanyaan peraturan akademik dan panduan KRS mahasiswa.',
                'description' => "TanyaKampus AI mengindeks buku pedoman akademik IICN agar mahasiswa baru memperoleh jawaban yang akurat lengkap dengan rujukan pasal dokumen.",
                'demo_url' => 'https://tanyakampus-demo.iicn.ac.id',
                'repo_url' => 'https://github.com/iicn-projects/tanyakampus-rag',
                'year' => 2026,
                'is_featured' => false,
                'tags' => ['AI & Machine Learning', 'UI/UX', 'Cloud Computing'],
            ],
        ];

        foreach ($projects as $item) {
            $tagNames = $item['tags'];
            unset($item['tags']);

            $project = StudentProject::updateOrCreate(
                ['slug' => $item['slug']],
                array_merge($item, [
                    'is_published' => true,
                    'user_id' => $editor->id,
                ])
            );

            $tagIds = collect($tagNames)->map(fn (string $name) => $tagModels[$name]->id)->all();
            $project->tags()->sync($tagIds);
        }
    }
}
