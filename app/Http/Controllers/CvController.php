<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CvController extends Controller
{
    /**
     * Display the CV / Resume page.
     */
    public function index()
    {
        $cvData = [
            'profile' => [
                'name' => 'ADITYA PRATAMA',
                'roles' => [
                    'Informatics Engineering Student',
                    'Web Developer',
                    'UI/UX Enthusiast',
                ],
                'bio_short' => 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Riau dan memiliki pengalaman mengembangkan berbagai website dan aplikasi berbasis web.',
                'bio_full' => 'Mahasiswa Teknik Informatika Universitas Muhammadiyah Riau yang memiliki minat pada pengembangan website, aplikasi berbasis web, UI/UX Design, dan teknologi informasi. Terbiasa mengembangkan berbagai proyek website untuk kebutuhan personal, akademik, organisasi, dan kegiatan/event. Memiliki pengalaman menggunakan HTML, CSS, JavaScript, PHP, Laravel, MySQL, Bootstrap, serta berbagai tools pendukung pengembangan website. Memahami proses pengembangan aplikasi mulai dari perancangan antarmuka, implementasi fitur, pengelolaan database, hingga testing dan troubleshooting. Selain kemampuan teknis, aktif dalam kegiatan Silat dan Pramuka yang membantu mengembangkan kemampuan disiplin, kepemimpinan, komunikasi, kerja sama tim, tanggung jawab, dan manajemen kegiatan.',
            ],

            'experience' => [
                [
                    'role' => 'WEB DEVELOPER / FREELANCE',
                    'period' => '2025 – Sekarang',
                    'company' => null, // Freelance / Independen
                    'points' => [
                        'Mengembangkan berbagai website untuk kebutuhan personal, organisasi, akademik, dan kegiatan/event.',
                        'Membuat website menggunakan PHP Native, Laravel, HTML, CSS, JavaScript, dan Bootstrap.',
                        'Mengimplementasikan database MySQL.',
                        'Mengembangkan fitur CRUD, authentication, dashboard, form, dan pengelolaan data.',
                        'Membuat website responsive.',
                        'Melakukan troubleshooting, maintenance, dan perbaikan bug.',
                        'Menyesuaikan desain dan fitur berdasarkan kebutuhan pengguna.',
                    ],
                ],
            ],

            'projects' => [
                [
                    'id' => 'PROJECT 01',
                    'title' => 'Portfolio Website — Aditya Pratama',
                    'description' => 'Website personal untuk menampilkan profil, kemampuan, pengalaman, project, dan informasi kontak.',
                    'technology' => ['HTML', 'CSS', 'JavaScript', 'Laravel/PHP', 'Responsive Web Design'],
                    'view_url' => route('home'),
                    'github_url' => null,
                ],
                [
                    'id' => 'PROJECT 02',
                    'title' => 'Sistem Absensi Pramuka',
                    'description' => 'Sistem berbasis web untuk mendukung pengelolaan data dan absensi kegiatan Pramuka.',
                    'technology' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Database'],
                    'view_url' => null,
                    'github_url' => null,
                ],
                [
                    'id' => 'PROJECT 03',
                    'title' => 'Website Kegiatan & Event Pramuka',
                    'description' => 'Website pendukung kegiatan/event Pramuka untuk menyampaikan informasi kegiatan, jadwal, dokumentasi, dan informasi peserta.',
                    'technology' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'MySQL', 'Bootstrap'],
                    'view_url' => null,
                    'github_url' => null,
                ],
                [
                    'id' => 'PROJECT 04',
                    'title' => 'Website Organisasi / Informasi',
                    'description' => 'Website informasi untuk kebutuhan organisasi dan kegiatan dengan tampilan responsive.',
                    'technology' => ['HTML', 'CSS', 'JavaScript', 'PHP', 'Responsive Design'],
                    'view_url' => null,
                    'github_url' => null,
                ],
            ],

            'organization' => [
                [
                    'name' => 'HIMPUNAN SENI SILAT INDONESIA (HIMSSI)',
                    'year' => '2017',
                    'points' => [
                        'Aktif mengikuti kegiatan latihan dan pengembangan kemampuan bela diri.',
                        'Berpartisipasi dalam kegiatan dan agenda organisasi.',
                        'Mengembangkan kedisiplinan dan tanggung jawab.',
                        'Membangun kemampuan kerja sama dan mental kompetitif.',
                        'Mengikuti kegiatan yang mendukung karakter dan sportivitas.',
                    ],
                ],
                [
                    'name' => 'PRAMUKA SMP 7 TAMBANG',
                    'year' => '2020 – Sekarang',
                    'points' => [
                        'Aktif dalam berbagai kegiatan kepramukaan.',
                        'Terlibat dalam persiapan dan pelaksanaan kegiatan Pramuka.',
                        'Membantu koordinasi kegiatan dan kebutuhan teknis event.',
                        'Terlibat dalam administrasi dan publikasi.',
                        'Membantu pengelolaan kegiatan.',
                        'Mengembangkan kemampuan kepemimpinan, komunikasi, kerja sama, kedisiplinan, dan manajemen kegiatan.',
                    ],
                ],
            ],

            'committees' => [
                [
                    'title' => 'Panitia Kegiatan Pramuka & Event',
                    'period' => '2020 – Sekarang',
                    'points' => [
                        'Terlibat dalam perencanaan dan pelaksanaan kegiatan Pramuka.',
                        'Membantu penyusunan kebutuhan administrasi kegiatan.',
                        'Membantu persiapan publikasi dan informasi kegiatan.',
                        'Membantu koordinasi antaranggota dan divisi.',
                        'Terlibat dalam persiapan teknis kegiatan dan kebutuhan peserta.',
                        'Mendukung pelaksanaan kegiatan agar berjalan sesuai jadwal.',
                    ],
                ],
                [
                    'title' => 'Pengembangan Website untuk Kegiatan/Event',
                    'period' => '2020 – Sekarang',
                    'points' => [
                        'Membuat website sebagai media informasi kegiatan.',
                        'Mengembangkan halaman informasi, dokumentasi, dan agenda.',
                        'Membantu digitalisasi penyampaian informasi event.',
                        'Mengembangkan sistem pendukung kegiatan berbasis web.',
                    ],
                ],
            ],

            'education' => [
                [
                    'institution' => 'Universitas Muhammadiyah Riau',
                    'period' => '2025 – Sekarang',
                    'degree' => 'S1 Teknik Informatika',
                    'courses' => [
                        'Pemrograman',
                        'Web Development',
                        'Basis Data',
                        'Algoritma dan Struktur Data',
                        'Rekayasa Perangkat Lunak',
                        'Arsitektur Komputer',
                        'Sistem Informasi',
                        'UI/UX Design',
                    ],
                ],
                [
                    'institution' => 'SMA NEGERI 2 TAMBANG',
                    'period' => '2024',
                    'degree' => 'Jurusan IPA',
                    'courses' => [],
                ],
            ],

            'skills' => [
                'FRONTEND DEVELOPMENT' => [
                    'HTML5', 'CSS3', 'JavaScript', 'Bootstrap', 'Responsive Web Design'
                ],
                'BACKEND DEVELOPMENT' => [
                    'PHP', 'Laravel', 'PHP Native', 'REST API Dasar'
                ],
                'DATABASE' => [
                    'MySQL', 'phpMyAdmin', 'Database Design Dasar'
                ],
                'TOOLS & TECHNOLOGIES' => [
                    'Git', 'GitHub', 'Visual Studio Code', 'Laragon', 'XAMPP', 'Figma', 'Canva', 'Cisco Packet Tracer'
                ],
                'UI/UX DESIGN' => [
                    'UI Design', 'UX Design Dasar', 'Wireframing', 'Responsive Interface', 'Figma', 'Canva'
                ],
                'OTHER' => [
                    'Basic Networking', 'Computer Networking', 'Troubleshooting', 'Website Deployment', 'Basic SEO'
                ],
                'SOFT SKILLS' => [
                    'Problem Solving', 'Communication', 'Public Speaking', 'Teamwork', 'Leadership', 'Project Management', 'Time Management', 'Adaptability', 'Responsibility', 'Discipline'
                ],
            ],

            'certifications' => [
                [
                    'title' => 'Web Development Certification',
                    'issuer' => 'Penyelenggara Sertifikasi',
                    'year' => '2024',
                    'status' => 'Placeholder (Dapat disesuaikan)',
                ],
                [
                    'title' => 'Pelatihan UI/UX Design & Frontend',
                    'issuer' => 'Penyelenggara Pelatihan',
                    'year' => '2024',
                    'status' => 'Placeholder (Dapat disesuaikan)',
                ],
            ],

            'achievements' => [
                [
                    'title' => 'Prestasi & Penghargaan',
                    'issuer' => 'Penyelenggara Event',
                    'year' => '2024',
                    'description' => 'Placeholder data prestasi. Bagian ini dapat dengan mudah diisi atau disembunyikan jika belum ada data.',
                ],
            ],

            'contact' => [
                'name' => 'ADITYA PRATAMA',
                'role' => 'Web Developer & Informatics Engineering Student',
                'email' => '250401048@student.umri.ac.id',
                'whatsapp' => '088279093586',
                'whatsapp_url' => 'https://wa.me/6288279093586',
                'instagram' => '@aditboboy_117',
                'instagram_url' => 'https://www.instagram.com/aditboboy_117?stkn=MXJ3ZWVrM3B3eGlpbw%3D%3D&utm_source=qr',
                'linkedin' => 'https://www.linkedin.com/in/aditya-pratama-29028b429?utm_source=share_via&utm_content=profile&utm_medium=member_ios',
                'github' => '250401048-glitch',
                'github_url' => 'https://github.com/250401048-glitch',
                'portfolio' => route('home'),
            ],
        ];

        return view('cv', compact('cvData'));
    }
}
