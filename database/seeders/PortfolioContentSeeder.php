<?php

namespace Database\Seeders;

use App\Models\Experience;
use App\Models\Project;
use App\Settings\SiteSettings;
use Illuminate\Database\Seeder;

class PortfolioContentSeeder extends Seeder
{
    public function run(SiteSettings $settings): void
    {
        $this->seedSiteSettings($settings);
        $this->seedExperiences();
        $this->seedProjects();
    }

    private function seedSiteSettings(SiteSettings $settings): void
    {
        $settings->full_name = 'Güven Akıncı';
        $settings->headline = [
            'en' => 'Computer Engineering Senior & Software Engineer',
            'tr' => 'Bilgisayar Mühendisliği Son Sınıf Öğrencisi & Yazılım Mühendisi',
        ];
        $settings->hero_subtitle = [
            'en' => 'Senior Computer Engineering student (100% Scholarship) building production Laravel backends, AWS & Cloudflare cloud architectures, local LLM workflows, and high-performance C/C++ parallel systems.',
            'tr' => 'İSTÜN Bilgisayar Mühendisliği (%100 Burslu) son sınıf öğrencisi. Production düzeyinde Laravel backend sistemleri, AWS & Cloudflare bulut mimarileri, yerel LLM akışları ve yüksek performanslı C/C++ paralel sistemler geliştiriyorum.',
        ];
        $settings->about_bio = [
            'en' => "I am a senior Computer Engineering student at Istanbul Health and Technology University (İSTÜN, 100% Scholarship, 2023–2027) and a graduate of Eskişehir Fatih Science High School.\n\nDuring my Software Engineer internship at Macellan, I built a Laravel/MySQL helpdesk and ticket management backend featuring two-stage admin access control, normalized many-to-many pivot relationships, and automated ticket triage using a local LLM via Ollama.\n\nI also architected and deployed this platform (sretmi.com) end-to-end: a React/TypeScript frontend served via private AWS S3 and CloudFront, paired with a containerized FrankenPHP + Laravel/Filament API on a zero-inbound AWS EC2 instance exposed securely through Cloudflare Tunnel, complete with Turnstile bot protection, Gemini ATS tooling, automated S3 backups, and keyless GitHub Actions OIDC CI/CD.\n\nAlongside backend and cloud engineering, I build parallel and high-performance computing projects in C and C++ using OpenMP, MPI, POSIX Threads, and OpenCV. I hold C2 English proficiency (TEOL), completed Siber Vatan cybersecurity training, mentor health-tech student projects at IEEE İSTÜN, and use Arch-based Linux (CachyOS) daily.",
            'tr' => "İstanbul Sağlık ve Teknoloji Üniversitesi (İSTÜN) Bilgisayar Mühendisliği (%100 Burslu, 2023–2027) son sınıf öğrencisi ve Eskişehir Fatih Fen Lisesi mezunuyum.\n\nMacellan'daki Yazılım Mühendisi stajımda Laravel/PHP ve MySQL kullanarak iki aşamalı erişim kontrollü admin paneli, normalize çoktan-çoğa (many-to-many) pivot ilişkiler ve Ollama ile yerel çalışan LLM tabanlı otomatik talep sınıflandırma içeren destek (helpdesk) sistemi geliştirdim.\n\nAyrıca şu an incelediğiniz bu platformu (sretmi.com) uçtan uca tasarlayıp canlıya aldım: private AWS S3 + CloudFront üzerinden sunulan React/TypeScript arayüzü, tüm gelen portları kapalı AWS EC2 üzerinde Docker + FrankenPHP/Laravel/Filament API, Cloudflare Tunnel & Turnstile koruması, Gemini ATS stüdyosu, otomatik S3 yedeklemeleri ve anahtarsız GitHub Actions OIDC CI/CD hattı.\n\nBackend ve bulut mühendisliğinin yanında C/C++ ile OpenMP, MPI, Pthreads ve OpenCV tabanlı paralel programlama ve görüntü işleme sistemleri geliştiriyorum. C2 düzeyinde İngilizce sertifikasına sahibim, Siber Vatan siber güvenlik eğitimini tamamladım, IEEE İSTÜN'de teknik mentörlük yapıyor ve günlük geliştirme ortamı olarak Arch tabanlı Linux (CachyOS) kullanıyorum.",
        ];
        $settings->cv_summary = [
            'en' => 'Senior Computer Engineering student (100% Scholarship) with hands-on Laravel/PHP & MySQL backend experience (helpdesk system, two-stage admin access control, many-to-many schema design, Ollama local LLM triage) and C/C++ parallel computing projects (OpenMP, MPI, Pthreads, OpenCV). C2 proficient in English.',
            'tr' => 'İSTÜN Bilgisayar Mühendisliği (%100 Burslu) son sınıf öğrencisi. Laravel/PHP ve MySQL ile iki aşamalı erişim kontrollü destek sistemi, çoktan-çoğa ilişkisel veritabanı tasarımı, Ollama yerel LLM talep sınıflandırma deneyimi ve C/C++ paralel programlama (OpenMP, MPI, Pthreads, OpenCV) projeleri. C2 İngilizce.',
        ];
        $settings->skills = [
            'Backend: PHP, Laravel, Filament, FrankenPHP, RESTful API, MVC, OOP, Local LLM (Ollama), Gemini API',
            'Databases: MySQL, MongoDB, SQLite',
            'Languages: Python, C, C++, Java, JavaScript, TypeScript, SQL, PHP',
            'Frontend: React, TypeScript, Tailwind CSS, HTML5, CSS3, JavaScript',
            'Performance: OpenCV, OpenMP, MPI, Pthreads, MultiThreading',
            'Cloud & DevOps: AWS (EC2, S3, CloudFront, IAM/OIDC), Cloudflare (Tunnel, Turnstile, DNS), Docker, GitHub Actions',
            'Tools: Git & GitHub, Arch Linux (CachyOS)',
        ];
        $settings->seo_title = [
            'en' => 'Güven Akıncı (SRETMI) — Software Engineer',
            'tr' => 'Güven Akıncı (SRETMI) — Yazılım Mühendisi',
        ];
        $settings->seo_description = [
            'en' => 'Portfolio of Güven Akıncı — Laravel/MySQL backend engineering, C/C++ parallel computing (OpenMP, MPI, Pthreads, OpenCV), and cloud systems.',
            'tr' => 'Güven Akıncı portföyü — Laravel/MySQL backend geliştirme, C/C++ paralel programlama (OpenMP, MPI, Pthreads, OpenCV) ve bulut sistemleri.',
        ];
        $settings->email = 'guven.akinci@hotmail.com';
        $settings->location = 'Eyüpsultan, İstanbul';
        $settings->github_url = 'https://github.com/Sretmi';
        $settings->linkedin_url = 'https://www.linkedin.com/in/güven-akıncı/';
        $settings->save();
    }

    private function seedExperiences(): void
    {
        Experience::updateOrCreate(
            [
                'type' => 'work',
                'organization' => 'Macellan',
            ],
            [
                'location' => 'İstanbul',
                'start_date' => '2026-06-01',
                'end_date' => '2026-09-01',
                'sort_order' => 1,
                'is_published' => true,
                'role' => [
                    'en' => 'Software Engineer Intern',
                    'tr' => 'Yazılım Mühendisi Stajyeri',
                ],
                'description' => [
                    'en' => "- Built the backend of a support and ticket management (helpdesk) system with PHP (Laravel) and MySQL, and implemented the admin panel UI in HTML, CSS, and JavaScript.\n- Implemented two-stage access control protecting admin panel routes with an additional password verification layer after login.\n- Designed normalized many-to-many relationships via pivot tables so users can submit multiple tickets and tickets can be assigned to multiple support agents.\n- Normalized the database schema and optimized queries to reduce response times.\n- Integrated a local LLM running on Ollama to automatically classify incoming tickets by category and priority.\n- Collaborated in a branch-based Git/GitHub workflow with team code reviews.",
                    'tr' => "- Destek ve ticket yönetimi (helpdesk) sisteminin backend'ini PHP (Laravel) ve MySQL ile geliştirdi; admin paneli arayüzünü HTML, CSS ve JavaScript ile yazdı.\n- Yönetici girişinden sonra admin paneline erişimi ayrı bir ikinci parola doğrulamasıyla koruyan iki aşamalı erişim kontrolü geliştirdi.\n- Bir kullanıcının birden fazla talebi olabilmesi ve bir talebe birden fazla destek sorumlusu atanabilmesi için pivot tablo ile çoktan-çoğa (many-to-many) ilişki tasarladı.\n- Veritabanını normalize ederek sorgu sürelerini iyileştirdi.\n- Ollama ile yerel çalışan bir LLM kullanarak talepleri otomatik olarak kategori ve önceliğe atadı.\n- Git/GitHub'da branch tabanlı iş akışıyla çalıştı; yazdığı kod ekip içinde code review sürecinden geçti.",
                ],
            ]
        );

        Experience::updateOrCreate(
            [
                'type' => 'work',
                'organization' => 'Migros A.Ş. & Şok Marketler',
            ],
            [
                'location' => 'İstanbul & Eskişehir',
                'start_date' => '2023-01-01',
                'end_date' => '2024-12-01',
                'sort_order' => 2,
                'is_published' => true,
                'role' => [
                    'en' => 'Sales & Customer Relations Advisor (Part-Time)',
                    'tr' => 'Satış ve Müşteri İletişimi Danışmanı (Yarı Zamanlı)',
                ],
                'description' => [
                    'en' => '- Handled customer communication, operational troubleshooting, inventory management, and team coordination.',
                    'tr' => '- Müşteri iletişimi, operasyonel sorun çözümü, stok yönetimi ve ekip koordinasyonunda görev aldı.',
                ],
            ]
        );

        Experience::updateOrCreate(
            [
                'type' => 'education',
                'organization' => 'İstanbul Sağlık ve Teknoloji Üniversitesi (İSTÜN)',
            ],
            [
                'location' => 'İstanbul',
                'start_date' => '2023-09-01',
                'end_date' => '2027-06-01',
                'sort_order' => 1,
                'is_published' => true,
                'role' => [
                    'en' => 'B.Sc. in Computer Engineering (100% Scholarship)',
                    'tr' => 'Bilgisayar Mühendisliği (%100 Burslu)',
                ],
                'description' => [
                    'en' => "- English Proficiency: C2 Proficient (TEOL Language School Certified)\n- Siber Vatan Cybersecurity Training (11/2025 – 12/2025): Hands-on training in network protocols, vulnerability analysis, Linux system security, and penetration testing fundamentals.\n- IEEE İSTÜN: Technical mentorship on student health-technology projects.\n- İSTÜN Theater Club: Stage and team coordination.",
                    'tr' => "- İngilizce: C2 Yetkin / Proficient (TEOL Dil Okulu Sertifikalı)\n- Siber Vatan Siber Güvenlik Eğitimi (11/2025 – 12/2025): Ağ protokolleri, zafiyet analizi, Linux sistem güvenliği ve sızma testi temelleri üzerine uygulamalı eğitim.\n- IEEE İSTÜN: Sağlık teknolojisi öğrenci projelerinde teknik mentörlük.\n- İSTÜN Tiyatro Kulübü: Sahne ve ekip koordinasyonu.",
                ],
            ]
        );

        Experience::updateOrCreate(
            [
                'type' => 'education',
                'organization' => 'Eskişehir Fatih Fen Lisesi',
            ],
            [
                'location' => 'Eskişehir',
                'start_date' => '2018-09-01',
                'end_date' => '2022-06-01',
                'sort_order' => 2,
                'is_published' => true,
                'role' => [
                    'en' => 'Science High School Diploma (High Honors)',
                    'tr' => 'Fen Lisesi — Üstün Başarı Belgesi ile Mezuniyet',
                ],
                'description' => [
                    'en' => 'Graduated with Certificate of High Achievement (Üstün Başarı Belgesi).',
                    'tr' => 'Üstün Başarı Belgesi ile mezuniyet.',
                ],
            ]
        );
    }

    private function seedProjects(): void
    {
        $projects = [
            [
                'slug' => 'parallel-image-processing-pipeline',
                'title' => [
                    'en' => 'Parallel Image Processing Pipeline',
                    'tr' => 'Paralel Görüntü İşleme Hattı',
                ],
                'summary' => [
                    'en' => 'High-resolution C++ image filtering and feature extraction pipeline achieving a 3.8x speedup over serial execution via OpenMP multithreading and cache locality optimization.',
                    'tr' => 'Yüksek çözünürlüklü görüntü akışlarında filtreleme ve öznitelik çıkarımı yapan, OpenMP multithreading ve cache locality optimizasyonuyla seri çalışmaya göre 3.8 kat hızlanma sağlayan C++ hattı.',
                ],
                'content' => [
                    'en' => "## Overview\n\nA C++ parallel image processing pipeline built with OpenCV and OpenMP for high-resolution image streams.\n\n## Key Engineering Highlights\n\n- Parallelized pixel-level filtering and feature extraction stages across CPU cores using OpenMP directives.\n- Improved memory access patterns and cache locality to reduce memory bandwidth bottlenecks.\n- Achieved a 3.8x speedup compared to the single-threaded baseline implementation (benchmark conditions documented in the repository README).",
                    'tr' => "## Genel Bakış\n\nYüksek çözünürlüklü görüntü akışları üzerinde filtreleme ve öznitelik çıkarımı gerçekleştiren, C++, OpenCV ve OpenMP tabanlı paralel görüntü işleme hattı.\n\n## Mühendislik Detayları\n\n- Piksel düzeyinde filtreleme ve öznitelik çıkarımı aşamaları OpenMP ile çok çekirdekli işlemciler üzerinde paralelleştirildi.\n- Bellek erişim düzeni ve önbellek yerelliği (cache locality) optimize edilerek bellek darboğazları azaltıldı.\n- Seri (tek iş parçacıklı) çalışmaya kıyasla 3.8 kat hızlanma elde edildi (test koşulları GitHub README dosyasında belgelenmiştir).",
                ],
                'tech_stack' => ['C++', 'OpenCV', 'OpenMP', 'Multithreading', 'Cache Optimization'],
                'repo_url' => 'https://github.com/Sretmi/parallel_image_processing_pipeline',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'web-tabanli-ogrenci-yonetim-sistemi-lms',
                'title' => [
                    'en' => 'Web-Based Student & Library Management System (LMS)',
                    'tr' => 'Web Tabanlı Öğrenci ve Kütüphane Yönetim Sistemi (LMS)',
                ],
                'summary' => [
                    'en' => 'Object-oriented Library and Student Learning Management System backed by a normalized relational MySQL database architecture.',
                    'tr' => 'OOP prensipleri ve normalize edilmiş ilişkisel MySQL veritabanı mimarisiyle geliştirilen web tabanlı kütüphane ve öğrenim yönetim uygulaması.',
                ],
                'content' => [
                    'en' => "## Overview\n\nA web-based Learning and Library Management System (LMS) designed around clean Object-Oriented Programming (OOP) principles and a normalized MySQL schema.\n\n## Key Engineering Highlights\n\n- Structured domain entities, enrollment/borrowing workflows, and user management using modular OOP design.\n- Modeled normalized relational MySQL tables with foreign key constraints and indexed queries to preserve data integrity.",
                    'tr' => "## Genel Bakış\n\nNesne Yönelimli Programlama (OOP) prensipleri ve normalize edilmiş ilişkisel MySQL veritabanı mimarisi üzerine inşa edilen web tabanlı öğrenci ve kütüphane yönetim sistemi.\n\n## Mühendislik Detayları\n\n- Öğrenci, ders/kütüphane varlıkları ve kullanıcı akışları modüler OOP yapısıyla tasarlandı.\n- Veri bütünlüğünü korumak için yabancı anahtar kısıtları ve normalize edilmiş ilişkisel MySQL tabloları kurgulandı.",
                ],
                'tech_stack' => ['Python', 'MySQL', 'OOP', 'Relational DB', 'Web'],
                'repo_url' => 'https://github.com/Sretmi/web_tabanli_ogrenci_yonetim_sistemi-LMS',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'mpi-histogram-calculation',
                'title' => [
                    'en' => 'MPI Parallel Histogram Calculation',
                    'tr' => 'MPI Paralel Histogram Hesaplama ve Analitiği',
                ],
                'summary' => [
                    'en' => 'Distributed-memory parallel histogram computation in C/C++ with MPI focused on large-dataset partitioning, collective reduction, and load balancing.',
                    'tr' => 'Dağıtık bellek mimarisinde büyük veri kümelerinin paralel işlenmesi, kolektif indirgeme ve iş yükü dengeleme (load balancing) odaklı C/C++ ve MPI uygulaması.',
                ],
                'content' => [
                    'en' => "## Overview\n\nA high-performance computing implementation in C/C++ and MPI that distributes large dataset chunks across worker ranks to compute global histograms.\n\n## Key Engineering Highlights\n\n- Partitioned input datasets evenly across MPI processes with balanced workload distribution.\n- Aggregated local bin counts via collective MPI reduction operations while minimizing inter-process communication overhead.",
                    'tr' => "## Genel Bakış\n\nBüyük veri kümelerini MPI süreçleri arasında dağıtarak paralel histogram hesaplaması gerçekleştiren yüksek performanslı hesaplama uygulaması.\n\n## Mühendislik Detayları\n\n- Veri kümeleri MPI süreçlerine dengeli iş yükü (load balancing) dağılımı ile bölündü.\n- Süreçler arası iletişim maliyetini en aza indirgeyerek yerel histogram sonuçları kolektif MPI indirgeme (reduction) işlemleriyle birleştirildi.",
                ],
                'tech_stack' => ['C', 'C++', 'MPI', 'Distributed Memory', 'HPC'],
                'repo_url' => 'https://github.com/Sretmi/MPI_histogram_calculation',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'openmp-matrix-vector-multiplication',
                'title' => [
                    'en' => 'OpenMP Matrix-Vector Multiplication',
                    'tr' => 'OpenMP Paralel Matris-Vektör Çarpımı',
                ],
                'summary' => [
                    'en' => 'Shared-memory parallel matrix-vector multiplication benchmark evaluating OpenMP thread scheduling strategies, scaling, and speedup.',
                    'tr' => 'Paylaşımlı bellek mimarisinde OpenMP iş parçacığı zamanlama (scheduling) stratejilerini, ölçeklenebilirliği ve hızlanma oranlarını inceleyen paralel matris-vektör çarpımı projesi.',
                ],
                'content' => [
                    'en' => "## Overview\n\nAn OpenMP shared-memory parallel implementation of matrix-vector multiplication in C/C++ designed to measure multi-core scaling behavior.\n\n## Key Engineering Highlights\n\n- Compared loop scheduling strategies and thread counts across large matrix dimensions.\n- Focused on avoiding false sharing and maximizing contiguous memory access efficiency.",
                    'tr' => "## Genel Bakış\n\nÇok çekirdekli paylaşımlı bellek sistemlerinde ölçeklenebilirliği ölçmek amacıyla C/C++ ve OpenMP ile geliştirilen paralel matris-vektör çarpımı uygulaması.\n\n## Mühendislik Detayları\n\n- Farklı döngü zamanlama (scheduling) politikaları ve iş parçacığı sayıları büyük matris boyutlarında karşılaştırıldı.\n- False sharing etkisinden kaçınılarak ardışık bellek erişim verimliliği hedeflendi.",
                ],
                'tech_stack' => ['C', 'C++', 'OpenMP', 'Shared Memory', 'HPC'],
                'repo_url' => 'https://github.com/Sretmi/openMP_matrix_vector_multiplication',
                'is_featured' => false,
                'sort_order' => 4,
            ],
            [
                'slug' => 'pthreads-barrier-synchronization-analysis',
                'title' => [
                    'en' => 'Pthreads Barrier Synchronization Analysis',
                    'tr' => 'Pthreads Bariyer Senkronizasyonu Analizi',
                ],
                'summary' => [
                    'en' => 'Performance and contention analysis of POSIX Threads (Pthreads) barrier synchronization mechanisms across varying thread counts and workloads.',
                    'tr' => 'Farklı iş parçacığı sayıları ve iş yükleri altında POSIX Threads (Pthreads) bariyer senkronizasyonu gecikmesi ve çekişme (contention) analizi.',
                ],
                'content' => [
                    'en' => "## Overview\n\nA systems programming study analyzing POSIX Threads (Pthreads) barrier synchronization overhead under concurrent workloads.\n\n## Key Engineering Highlights\n\n- Benchmarked synchronization latency and thread contention across increasing worker counts.\n- Evaluated how barrier frequency impacts overall parallel efficiency in shared-memory C programs.",
                    'tr' => "## Genel Bakış\n\nEşzamanlı iş yükleri altında POSIX Threads (Pthreads) bariyer senkronizasyonu ek yükünü ve davranışını inceleyen sistem programlama çalışması.\n\n## Mühendislik Detayları\n\n- Artan iş parçacığı sayılarında senkronizasyon gecikmesi ve kaynak çekişmesi (contention) ölçümlendi.\n- Bariyer sıklığının paylaşımlı bellekli C programlarındaki paralel verimliliğe etkisi analiz edildi.",
                ],
                'tech_stack' => ['C', 'Pthreads', 'POSIX Threads', 'Concurrency', 'Benchmarking'],
                'repo_url' => 'https://github.com/Sretmi/pthreads_barrier_synchronization_analysis',
                'is_featured' => false,
                'sort_order' => 5,
            ],
        ];

        foreach ($projects as $item) {
            Project::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title' => $item['title'],
                    'summary' => $item['summary'],
                    'content' => $item['content'],
                    'tech_stack' => $item['tech_stack'],
                    'repo_url' => $item['repo_url'],
                    'is_featured' => $item['is_featured'],
                    'sort_order' => $item['sort_order'],
                    'is_published' => true,
                ]
            );
        }
    }
}
