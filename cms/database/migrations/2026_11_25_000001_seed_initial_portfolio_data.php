<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        $projects = [
            [
                'slug' => 'laksita-kala',
                'title' => 'Laksita Kala — Aplikasi Pencatatan Tugas',
                'category' => 'Productivity / Web App',
                'year' => '2025',
                'featured' => true,
                'is_published' => true,
                'sort_order' => 1,
                'overview' => 'Laksita Kala adalah asisten akademik untuk membantu menata tugas dan kebutuhan akademik mahasiswa. Membantu merencanakan jadwal kelas, mengelola semua tugas, dan melihat progres belajar di satu tempat terpusat.',
                'problem' => '',
                'solution' => '',
                'my_role' => ['title' => '', 'contribution' => '', 'responsibilities' => []],
                'tech_stack' => ['Next.js', 'Tailwind CSS', 'Supabase', 'PostgreSQL'],
                'key_features' => [],
                'architecture' => ['summary' => '', 'flow' => []],
                'challenges' => [],
                'screenshots' => [
                    ['src' => 'laksita1.webp', 'caption' => ''],
                    ['src' => 'laksita2.webp', 'caption' => ''],
                    ['src' => 'laksita3.webp', 'caption' => ''],
                    ['src' => 'laksita4.webp', 'caption' => ''],
                    ['src' => 'laksita5.webp', 'caption' => ''],
                    ['src' => 'laksita6.webp', 'caption' => ''],
                ],
                'links' => ['live' => 'https://laksita-kala.vercel.app/', 'github' => ''],
            ],
            [
                'slug' => 'nyimpeni-arthoku',
                'title' => 'Nyimpeni Arthoku — Pencatat Pengeluaran',
                'category' => 'Finance Management',
                'year' => '2025',
                'featured' => false,
                'is_published' => true,
                'sort_order' => 2,
                'overview' => 'Aplikasi web untuk mencatat dan mengelola pengeluaran keuangan pribadi. Dibangun dengan Laravel dan React.js, menggunakan Supabase sebagai database.',
                'problem' => '',
                'solution' => '',
                'my_role' => ['title' => '', 'contribution' => '', 'responsibilities' => []],
                'tech_stack' => ['Laravel', 'React', 'Tailwind CSS', 'PostgreSQL'],
                'key_features' => [],
                'architecture' => ['summary' => '', 'flow' => []],
                'challenges' => [],
                'screenshots' => [
                    ['src' => 'nyimpeniartokucover.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku1.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku2.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku3.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku4.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku5.webp', 'caption' => ''],
                    ['src' => 'nyimpeniartoku6.webp', 'caption' => ''],
                ],
                'links' => ['live' => '', 'github' => 'https://github.com/maulzz/Nyimpeni-Arthoku'],
            ],
            [
                'slug' => 'sistem-voting-ketua-osis',
                'title' => 'Sistem Voting Pemilihan Ketua OSIS',
                'category' => 'Information System',
                'year' => '2024',
                'featured' => false,
                'is_published' => true,
                'sort_order' => 3,
                'overview' => 'Sebuah sistem pemungutan suara berbasis web untuk pemilihan ketua OSIS. Dibangun dengan Laravel dan Blade, menggunakan MySQL sebagai database.',
                'problem' => '',
                'solution' => '',
                'my_role' => ['title' => '', 'contribution' => '', 'responsibilities' => []],
                'tech_stack' => ['Laravel', 'Blade', 'Tailwind CSS', 'MySQL'],
                'key_features' => [],
                'architecture' => ['summary' => '', 'flow' => []],
                'challenges' => [],
                'screenshots' => [
                    ['src' => 'ketoscover.webp', 'caption' => ''],
                    ['src' => 'ketos1.webp', 'caption' => ''],
                    ['src' => 'ketos2.webp', 'caption' => ''],
                    ['src' => 'ketos3.webp', 'caption' => ''],
                    ['src' => 'ketos4.webp', 'caption' => ''],
                ],
                'links' => ['live' => '', 'github' => 'https://github.com/maulzz/pilketos'],
            ],
            [
                'slug' => 'website-ucapan-ulang-tahun',
                'title' => 'Website Ucapan Ulang Tahun',
                'category' => 'Interactive Web',
                'year' => '2024',
                'featured' => false,
                'is_published' => true,
                'sort_order' => 4,
                'overview' => 'Proyek belajar untuk membuat aplikasi web yang memungkinkan pengguna mengirimkan ucapan selamat ulang tahun. Dibangun dengan HTML, Tailwind CSS, dan JavaScript.',
                'problem' => '',
                'solution' => '',
                'my_role' => ['title' => '', 'contribution' => '', 'responsibilities' => []],
                'tech_stack' => ['HTML', 'Tailwind CSS', 'JavaScript'],
                'key_features' => [],
                'architecture' => ['summary' => '', 'flow' => []],
                'challenges' => [],
                'screenshots' => [
                    ['src' => 'ultahcover.webp', 'caption' => ''],
                    ['src' => 'ultah1.webp', 'caption' => ''],
                    ['src' => 'ultah2.webp', 'caption' => ''],
                    ['src' => 'ultah3.webp', 'caption' => ''],
                ],
                'links' => ['live' => '', 'github' => ''],
            ],
            [
                'slug' => 'website-perpustakaan',
                'title' => 'Website Perpustakaan',
                'category' => 'Library System',
                'year' => '2024',
                'featured' => false,
                'is_published' => true,
                'sort_order' => 5,
                'overview' => 'Proyek tugas pada saat SMK untuk membuat sebuah aplikasi web guna mengelola koleksi buku dan peminjaman. Dibangun dengan PHP dan Tailwind CSS, menggunakan MySQL sebagai database.',
                'problem' => '',
                'solution' => '',
                'my_role' => ['title' => '', 'contribution' => '', 'responsibilities' => []],
                'tech_stack' => ['PHP', 'MySQL', 'Tailwind CSS'],
                'key_features' => [],
                'architecture' => ['summary' => '', 'flow' => []],
                'challenges' => [],
                'screenshots' => [
                    ['src' => 'perpuscover.webp', 'caption' => ''],
                    ['src' => 'perpus1.webp', 'caption' => ''],
                    ['src' => 'perpus2.webp', 'caption' => ''],
                    ['src' => 'perpus3.webp', 'caption' => ''],
                    ['src' => 'perpus4.webp', 'caption' => ''],
                    ['src' => 'perpus5.webp', 'caption' => ''],
                    ['src' => 'perpus6.webp', 'caption' => ''],
                    ['src' => 'perpus7.webp', 'caption' => ''],
                ],
                'links' => ['live' => '', 'github' => 'https://github.com/maulzz/perpus'],
            ],
        ];

        foreach ($projects as $project) {
            DB::table('projects')->updateOrInsert(
                ['slug' => $project['slug']],
                [
                    'title' => $project['title'],
                    'category' => $project['category'],
                    'year' => $project['year'],
                    'featured' => $project['featured'],
                    'is_published' => $project['is_published'],
                    'sort_order' => $project['sort_order'],
                    'overview' => $project['overview'],
                    'problem' => $project['problem'],
                    'solution' => $project['solution'],
                    'my_role' => $this->encodeJson($project['my_role']),
                    'tech_stack' => $this->encodeJson($project['tech_stack']),
                    'key_features' => $this->encodeJson($project['key_features']),
                    'architecture' => $this->encodeJson($project['architecture']),
                    'challenges' => $this->encodeJson($project['challenges']),
                    'screenshots' => $this->encodeJson($project['screenshots']),
                    'links' => $this->encodeJson($project['links']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $skills = [
            [
                'code' => '01',
                'category' => 'Backend',
                'sort_order' => 1,
                'items' => [
                    ['name' => 'Laravel', 'iconKey' => 'laravel', 'iconUrl' => ''],
                    ['name' => 'PHP', 'iconKey' => 'php', 'iconUrl' => ''],
                ],
            ],
            [
                'code' => '02',
                'category' => 'Frontend',
                'sort_order' => 2,
                'items' => [
                    ['name' => 'React', 'iconKey' => 'react', 'iconUrl' => ''],
                    ['name' => 'Next.js', 'iconKey' => 'nextjs', 'iconUrl' => ''],
                    ['name' => 'Tailwind CSS', 'iconKey' => 'tailwindcss', 'iconUrl' => ''],
                ],
            ],
            [
                'code' => '03',
                'category' => 'Database',
                'sort_order' => 3,
                'items' => [
                    ['name' => 'MySQL', 'iconKey' => 'mysql', 'iconUrl' => ''],
                    ['name' => 'PostgreSQL', 'iconKey' => 'postgresql', 'iconUrl' => ''],
                    ['name' => 'Supabase', 'iconKey' => 'supabase', 'iconUrl' => ''],
                ],
            ],
            [
                'code' => '04',
                'category' => 'Mobile',
                'sort_order' => 4,
                'items' => [
                    ['name' => 'Flutter', 'iconKey' => 'flutter', 'iconUrl' => ''],
                    ['name' => 'Dart', 'iconKey' => 'dart', 'iconUrl' => ''],
                ],
            ],
            [
                'code' => '05',
                'category' => 'Infrastructure',
                'sort_order' => 5,
                'items' => [
                    ['name' => 'Docker', 'iconKey' => 'docker', 'iconUrl' => ''],
                    ['name' => 'Linux Server', 'iconKey' => 'linux', 'iconUrl' => ''],
                    ['name' => 'Nginx', 'iconKey' => 'nginx', 'iconUrl' => ''],
                ],
            ],
            [
                'code' => '06',
                'category' => 'Tools',
                'sort_order' => 6,
                'items' => [
                    ['name' => 'Git', 'iconKey' => 'git', 'iconUrl' => ''],
                    ['name' => 'GitHub', 'iconKey' => 'github', 'iconUrl' => ''],
                    ['name' => 'Postman', 'iconKey' => 'postman', 'iconUrl' => ''],
                ],
            ],
        ];

        foreach ($skills as $skill) {
            DB::table('skills')->updateOrInsert(
                ['code' => $skill['code']],
                [
                    'category' => $skill['category'],
                    'sort_order' => $skill['sort_order'],
                    'items' => $this->encodeJson($skill['items']),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }

        $experiences = [
            [
                'category' => 'experience',
                'year' => 'Now',
                'tag' => 'WORK',
                'title' => 'Team Lead & Mobile Developer',
                'institution' => 'Aksara Tidar',
                'desc' => 'Mengendalikan visi strategis dan operasional bisnis Aksara Tidar, sekaligus bertanggung jawab secara hands-on dalam siklus penuh pengembangan aplikasi mobile berkinerja tinggi menggunakan kerangka kerja Flutter.',
                'learnings' => ['Flutter', 'Manajemen', 'Leadership', 'Product Strategy'],
                'highlight' => true,
                'sort_order' => 1,
            ],
            [
                'category' => 'achievement',
                'year' => '2026',
                'tag' => 'AWARD',
                'title' => 'P2MW 2026 Awardee',
                'institution' => 'Aksara Tidar — Kemdikbudristek',
                'desc' => 'Berhasil meraih pendanaan nasional Program Pembinaan Mahasiswa Wirausaha (P2MW) 2026 dari Kemdikbudristek untuk pengembangan KuTanya, sebuah platform ed-tech yang menghubungkan siswa/mahasiswa dengan guru/dosen.',
                'learnings' => ['Manajemen', 'Leadership', 'Product Strategy', 'Marketing'],
                'highlight' => true,
                'sort_order' => 2,
            ],
            [
                'category' => 'achievement',
                'year' => '2025 - Sekarang',
                'tag' => 'INFRASTRUCTURE',
                'title' => 'Deployment Aplikasi ke Home Server',
                'institution' => 'Personal Infrastructure',
                'desc' => 'Merancang dan mengelola deployment aplikasi web serta layanan backend secara mandiri ke home server pribadi, mulai dari setup jaringan, routing domain, hingga menjaga stabilitas layanan agar dapat diakses secara publik.',
                'learnings' => ['Home Server', 'Deployment', 'Networking', 'Self-Hosting'],
                'highlight' => true,
                'sort_order' => 3,
            ],
            [
                'category' => 'achievement',
                'year' => '2025 - Sekarang',
                'tag' => 'DEVOPS',
                'title' => 'Manajemen Docker, Nginx & Linux Server',
                'institution' => 'Self-Managed Server',
                'desc' => 'Mengelola containerisasi aplikasi menggunakan Docker, mengonfigurasi Nginx sebagai reverse proxy dan terminasi SSL/HTTPS, serta melakukan administrasi sistem Linux server untuk kebutuhan production.',
                'learnings' => ['Docker', 'Nginx', 'Linux Server', 'Reverse Proxy'],
                'highlight' => false,
                'sort_order' => 4,
            ],
            [
                'category' => 'education',
                'year' => '2025 - Sekarang',
                'tag' => 'ACADEMIC',
                'title' => 'Mahasiswa Teknologi Informasi',
                'institution' => 'Universitas Tidar',
                'desc' => 'Aktif menulis esai tentang dokumentasi pemrograman melalui Medium. Berfokus pada perancangan arsitektur database, optimalisasi struktur algoritma, serta full-stack web & mobile development untuk membangun perangkat lunak yang kokoh dan scalable.',
                'learnings' => ['Struktur Algoritma', 'Basis Data', 'Web & Mobile Development', 'Paradigma Sistem'],
                'highlight' => false,
                'sort_order' => 5,
            ],
            [
                'category' => 'education',
                'year' => 'Lulusan 2025',
                'tag' => 'ACADEMIC',
                'title' => 'Siswa Rekayasa Perangkat Lunak',
                'institution' => 'SMKN 2 Magelang',
                'desc' => 'Membangun fondasi software engineering dari nol: struktur data, manajemen database, pengembangan aplikasi web & mobile, serta eksplorasi kreatif digital mencakup 3D modeling, animasi, dan 2D/3D game development.',
                'learnings' => ['Data Structures', 'Database Management', 'Web & Mobile App', '2D & 3D Game Dev', 'Software Engineering'],
                'highlight' => false,
                'sort_order' => 6,
            ],
            [
                'category' => 'experience',
                'year' => '2024 - 2025',
                'tag' => 'INTERNSHIP',
                'title' => 'Game Development Intern',
                'institution' => 'PT Teknoreka',
                'desc' => 'Terlibat penuh dalam siklus pengembangan game, mulai dari merancang aset 2D & 3D hingga penulisan logika permainan (scripting). Mengasah pemecahan masalah teknis dan manajemen waktu untuk mencapai target rilis profesional.',
                'learnings' => ['Unity', 'C#', '2D & 3D Game Dev', '2D & 3D Design', 'Manajemen Waktu'],
                'highlight' => false,
                'sort_order' => 7,
            ],
            [
                'category' => 'experience',
                'year' => '2023 - 2024',
                'tag' => 'INTERNSHIP',
                'title' => '3D Designer Intern',
                'institution' => 'Jivaloka Digital',
                'desc' => 'Memproduksi dan mengembangkan aset 3D berkualitas untuk berbagai proyek game. Terlibat langsung dalam ekosistem kerja tim, alur manajemen proyek, serta eksplorasi fondasi lingkungan permainan menggunakan Unreal Engine 5.',
                'learnings' => ['3D Assets', 'UE5 Basic', '3D Modeling', 'Kolaborasi Tim', 'Manajemen Proyek'],
                'highlight' => false,
                'sort_order' => 8,
            ],
        ];

        foreach ($experiences as $exp) {
            DB::table('experiences')->updateOrInsert(
                ['title' => $exp['title'], 'institution' => $exp['institution']],
                [
                    'category' => $exp['category'],
                    'year' => $exp['year'],
                    'tag' => $exp['tag'],
                    'desc' => $exp['desc'],
                    'learnings' => $this->encodeJson($exp['learnings']),
                    'highlight' => $exp['highlight'],
                    'sort_order' => $exp['sort_order'],
                    'created_at' => $now,
                    'updated_at' => $now,
                ]
            );
        }
    }

    public function down(): void
    {
        DB::table('projects')->whereIn('slug', [
            'laksita-kala',
            'nyimpeni-arthoku',
            'sistem-voting-ketua-osis',
            'website-ucapan-ulang-tahun',
            'website-perpustakaan',
        ])->delete();

        DB::table('skills')->whereIn('code', ['01', '02', '03', '04', '05', '06'])->delete();

        DB::table('experiences')->whereIn('title', [
            'Team Lead & Mobile Developer',
            'P2MW 2026 Awardee',
            'Deployment Aplikasi ke Home Server',
            'Manajemen Docker, Nginx & Linux Server',
            'Mahasiswa Teknologi Informasi',
            'Siswa Rekayasa Perangkat Lunak',
            'Game Development Intern',
            '3D Designer Intern',
        ])->delete();
    }

    private function encodeJson(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
};
