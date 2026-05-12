<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Damai Dian Saputra</title>
    
    <link

      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css"

      rel="stylesheet" />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        /* Pengaturan Dasar Full Frame */
        section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 80px 0;
            overflow: hidden;
        }

        /* Navbar Custom */
        .navbar {
            background-color: rgba(233, 233, 233, 0.95);
            backdrop-filter: blur(10px);
        }

        /* Section Colors & Styles */
        #home { background-color: #e9e9e9; }
        
        #about { 
            background-color: #2C3E50; 
            color: #ffffff;
        }

        #portfolio { background-color: #2D3436; }
        
        .portfolio-card {
            border: none;
            border-radius: 0;
            transition: 0.3s;
        }
        .portfolio-card:hover { transform: translateY(-10px); }
        
        .img-placeholder {
            background-color: #d1d1d1;
            aspect-ratio: 16/9;
            width: 100%;
        }

        #skills, #contact { background-color: #e9e9e9; }

        .btn-submit {
            background-color: #00ff9d;
            border: none;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-submit:hover { background-color: #00e08a; }

        /* Tipografi Responsif */
        @media (max-width: 768px) {
            section { min-height: auto; padding: 60px 0; }
            .display-3 { font-size: 2.5rem; }
            .text-end { text-align: center !important; }
        }

        .hero-custom-bg {

        background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), 
                    url('/img/code.png') no-repeat; 
        background-size: cover;
        background-position: center;
        background-attachment: fixed; 
     }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm">
        <div class="container justify-content-center">
            <div class="navbar-nav">
                <a class="nav-link px-3 fw-bold text-dark" href="#home">HOME</a>
                <a class="nav-link px-3 fw-bold text-dark" href="#about">ABOUT ME</a>
                <a class="nav-link px-3 fw-bold text-dark" href="#skills">SKILLS</a>
                <a class="nav-link px-3 fw-bold text-dark" href="#portfolio">PORTOFOLIO</a>
                <a class="nav-link px-3 fw-bold text-dark" href="#contact">CONTACT</a>
            </div>
        </div>
    </nav>

    <section id="home" class="min-vh-100 d-flex align-items-center position-relative overflow-hidden hero-custom-bg">
    <div class="container position-relative" style="z-index: 2;">
        <div class="row align-items-center">
            <div class="col-md-7 text-white">
                <h1 class="display-3 fw-bold">Halo, Saya Damai Dian Saputra</h1>
                <p class="lead">Fullstack Developer yang berfokus pada pembangunan sistem backend yang kuat.</p>
                <div class="mt-4" style="width: 100px; height: 5px; background: #00ff9d;"></div>
            </div>
            <div class="col-md-5 mt-5 mt-md-0">
                <div class="overflow-hidden shadow-lg" style="border-radius: 20px;">
                    <img src="{{ asset('img/profilGunung.png') }}" class="img-fluid w-100" style="height: 700px; object-fit: cover; object-position: 50% 20%;">
                </div>
            </div>
        </div>
    </div>
</section>

    <section id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-4 mb-4">
                    <h2 class="display-5 fw-bold mb-4">ABOUT ME</h2>
                    <div class="overflow-hidden shadow-sm" style="border-radius: 12px;">
                            <img 
                                src="{{ asset('img/propil.jpg') }}" 
                                alt="Damai Dian Saputra" 
                                class="img-fluid w-100" 
                                style="height: 450px; object-fit: cover; object-position: center;"
                            >
                        </div>                </div>
                <div class="col-md-7 ps-md-5 mt-4 mt-md-5">
                    
                    <h4 class="mb-3">Damai Dian Saputra</h4>
                    <p>
                        Saya adalah seorang Fullstack Developer yang memiliki antusiasme tinggi dalam membangun aplikasi berbasis web. Sebagai mahasiswa Teknik Informatika di UKSW, saya terus mengasah kemampuan teknis saya untuk menghadirkan solusi digital yang inovatif.
                    </p>

                    <p>
                        Fokus utama saya adalah menggunakan Laravel untuk menciptakan solusi yang efisien, aman, dan mudah dikembangkan. Selama perjalanan saya di dunia pemrograman, saya telah belajar bahwa kode bukan hanya soal membuat aplikasi berfungsi, tapi soal bagaimana kode tersebut bisa membantu orang lain menyelesaikan masalah mereka.
                    </p>

                    <p>
                        Saya sangat menyukai tantangan dalam merancang arsitektur database dan mengoptimalkan performa aplikasi. Keahlian ini saya terapkan dalam berbagai proyek, termasuk pengembangan aplikasi mobile seperti DairySmart dan sistem informasi berbasis web.
                    </p>

                    <p>
                        Di luar coding, saya adalah seorang yang selalu ingin tahu tentang teknologi baru dan senang berbagi pengetahuan di komunitas. Saya percaya bahwa kolaborasi dan pembelajaran berkelanjutan adalah kunci untuk berkembang di industri teknologi yang dinamis ini.
                    </p>
                </div>
            </div>
        </div>
    </section>


        <!-- SECTION SKILLS -->
        <section id="skills" class="min-vh-100 d-flex align-items-center position-relative overflow-hidden hero-custom-bg">

        <div class="container position-relative" style="z-index: 2;">
            <h2 class="display-5 fw-bold mb-5 text-white">SKILLS</h2>
            
            <!-- Box Putih Utama -->
            <div class="bg-white p-5 shadow-sm rounded-3">
                <div class="row g-4 justify-content-center text-center">
                    
                    <!-- Baris Atas (Backend & DB) -->
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/php/php-original.svg" alt="PHP" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">PHP</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/laravel/laravel-original.svg" alt="Laravel" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">Laravel</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/mysql/mysql-original.svg" alt="MySQL" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">MySQL</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/python/python-original.svg" alt="Python" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">Python</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/kotlin/kotlin-original.svg" alt="Kotlin" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">Kotlin</p>
                        </div>
                    </div>

                    <!-- Baris Bawah (Frontend & Tools) -->
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/html5/html5-original.svg" alt="HTML5" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">HTML5</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/css3/css3-original.svg" alt="CSS3" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">CSS3</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/javascript/javascript-original.svg" alt="JS" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">JavaScript</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/c/c-original.svg" alt="C" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">C Language</p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2">
                        <div class="p-3">
                            <img src="https://raw.githubusercontent.com/devicons/devicon/master/icons/linux/linux-original.svg" alt="Linux" class="img-fluid mb-2" style="height: 60px;">
                            <p class="fw-bold small">Linux</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <section id="portfolio">
        <div class="container">
            <h2 class="display-5 fw-bold text-end mb-5 text-white">PORTOFOLIO</h2>
            <div class="row g-4">
                <div class="col-md-4 col-sm-6">
                    <div class="portfolio-card shadow h-100">
                        <img src="{{ asset('img/web_gereja.png') }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;" alt="Web Gereja">
                        <div class="card-body bg-secondary text-white p-4">
                            <h5 class="fw-bold">Web Gereja - PHP</h5>
                            <p class="small">Sistem informasi manajemen gereja berbasis Laravel dan MySQL.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="portfolio-card shadow h-100">
                        <img src="{{ asset('img/dairy-farm.png') }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;" alt="DairySmart App">
                        <div class="card-body bg-secondary text-white p-4">
                            <h5 class="fw-bold">DairySmart App - Flutter</h5>
                            <p class="small">Merancang aplikasi monitoring peternakan sapi perah menggunakan Flutter.</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 col-sm-6">
                    <div class="portfolio-card shadow h-100">
                    <img src="{{ asset('img/ai.png') }}" class="img-fluid w-100" style="height: 220px; object-fit: cover;" alt="Web Gereja">                        <div class="card-body bg-secondary text-white p-4">
                            <h5 class="fw-bold">AI Project</h5>
                            <p class="small">Implementasi Deep Learning untuk klasifikasi data gambar.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

 <section id="contact" class="min-vh-100 d-flex align-items-center position-relative overflow-hidden hero-custom-bg">

        <div class="container position-relative" style="z-index: 2;">
            <h2 class="display-5 fw-bold text-end mb-5 text-white">CONTACT ME</h2>
            <div class="row g-0 shadow-lg">
                <div class="col-md-4 bg-white p-5 border-end">
                    <h5>Info Kontak</h5>
                    <p class="mt-4"><strong>Lokasi:</strong><br>Salatiga, Jawa Tengah</p>
                    <p><strong>Email:</strong><br>damai.dian@student.uksw.edu</p>
                    <p><strong>Telepon:</strong><br>+62 812 3456 7890</p>
                </div>
                <div class="col-md-8 bg-white p-5">
                    <form>
                        <div class="mb-3">
                            <label class="form-label small">Nama Lengkap</label>
                            <input type="text" class="form-control rounded-0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Pesan</label>
                            <textarea class="form-control rounded-0" rows="4"></textarea>
                        </div>
                        <button class="btn btn-submit w-100 py-3 mt-3">KIRIM PESAN</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER SECTION -->
    <footer class="py-4 border-top" style="background-color: #e9e9e9;">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted small">
                        &copy; 2026 <strong>Damai Dian Saputra</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="mb-0 text-muted small">
                        Built with <strong>Bootstrap 5</strong> & <strong>Laravel</strong>
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>