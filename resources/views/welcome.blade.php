<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - Damai Dian Saputra</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #2d3748;
            background-color: #f7fafc;
        }

        /* Pengaturan Dasar Full Frame */
        section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 100px 0;
            position: relative;
        }

        /* Navbar Glassmorphism */
        .navbar {
            background-color: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .nav-link {
            font-size: 0.9rem;
            letter-spacing: 0.05em;
            transition: color 0.2s ease;
        }
        .nav-link:hover {
            color: #0d6efd !important;
        }

        /* Section Colors & Styles */
        #home { background-color: #f8fafc; }
        
        #about { 
            background-color: #1e293b; 
            color: #f8fafc;
        }

        #portfolio { background-color: #0f172a; }
        
        /* Premium Card Design */
        .portfolio-card {
            border: none;
            background-color: #1e293b;
            border-radius: 16px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }
        .portfolio-card:hover { 
            transform: translateY(-8px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.3) !important;
        }
        
        .skill-card {
            background: #ffffff;
            border-radius: 16px;
            transition: all 0.3s ease;
            border: 1px solid #edf2f7;
        }
        .skill-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05) !important;
        }

        #skills, #contact { background-color: #f8fafc; }

        /* Tombol Aksi */
        .btn-submit {
            background-color: #0d6efd;
            color: white;
            border: none;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .btn-submit:hover { 
            background-color: #0b5ed7;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3);
        }

        /* Background Hero Overlay */
        .hero-custom-bg {
            background: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95)), 
                        url('/img/code.png') no-repeat; 
            background-size: cover;
            background-position: center;
            background-attachment: fixed; 
        }

        /* Tipografi Responsif */
        @media (max-width: 768px) {
            section { min-height: auto; padding: 70px 0; }
            .display-3 { font-size: 2.3rem; }
            .text-end { text-align: center !important; }
            .navbar-nav { text-align: center; padding: 10px 0; }
            .btn-login-nav { margin-top: 10px; width: 100%; }
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-extrabold text-dark tracking-tight" href="#home" style="font-weight: 800;">DAMAI.</a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <div class="navbar-nav mx-auto">
                    <a class="nav-link px-3 fw-bold text-secondary" href="#home">HOME</a>
                    <a class="nav-link px-3 fw-bold text-secondary" href="#about">ABOUT ME</a>
                    <a class="nav-link px-3 fw-bold text-secondary" href="#skills">SKILLS</a>
                    <a class="nav-link px-3 fw-bold text-secondary" href="#portfolio">PORTOFOLIO</a>
                    <a class="nav-link px-3 fw-bold text-secondary" href="#contact">CONTACT</a>
                </div>

                <div class="navbar-nav btn-login-nav">
                    <a class="btn btn-outline-primary px-4 fw-bold btn-sm rounded-pill" href="/login">LOGIN</a>
                </div>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-custom-bg text-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-7">
                    <span class="badge bg-primary px-3 py-2 rounded-pill mb-3 fw-semibold">Available for Projects</span>
                    <h1 class="display-3 fw-extrabold mb-3" style="font-weight: 800; letter-spacing: -0.02em;">{{ $title }}</h1>
                    <p class="lead text-white-50 fs-4 mb-4">{{ $description }}</p>
                    <div class="mb-4" style="width: 60px; height: 5px; background: #0d6efd; border-radius: 10px;"></div>
                    <a href="#portfolio" class="btn btn-primary px-4 py-2 fw-bold me-2 rounded-3">Lihat Karya</a>
                    <a href="#contact" class="btn btn-outline-light px-4 py-2 fw-bold rounded-3">Hubungi Saya</a>
                </div>
                <div class="col-md-5 mt-5 mt-md-0">
                    <div class="overflow-hidden shadow-2xl" style="border-radius: 24px; border: 4px solid rgba(255,255,255,0.1);">
                        @if($oldImage)
                            <img src="{{ asset('storage/' . $oldImage) }}" class="img-fluid w-100" style="height: 480px; object-fit: cover;">
                        @else
                            <img src="{{ asset('img/profilGunung.png') }}" class="img-fluid w-100" style="height: 480px; object-fit: cover;">
                        @endif                
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-5 mb-4 mb-md-0">
                    <div class="overflow-hidden shadow" style="border-radius: 20px; border: 4px solid rgba(255,255,255,0.05)">
                        @if($aboutOldImage)
                            <img src="{{ asset('storage/' . $aboutOldImage) }}" alt="{{ $aboutTitle }}" class="img-fluid w-100" style="height: 440px; object-fit: cover;">
                        @else
                            <img src="{{ asset('img/propil.jpg') }}" alt="Damai Dian Saputra" class="img-fluid w-100" style="height: 440px; object-fit: cover;">
                        @endif
                    </div>                
                </div>
                <div class="col-md-7 ps-md-5">
                    <span class="text-primary fw-bold text-uppercase tracking-wider fs-6">Get To Know Me</span>
                    <h2 class="display-5 fw-bold mb-4 mt-1 text-white">ABOUT ME</h2>
                    <h4 class="mb-3 text-white-50 fw-semibold">{{ $aboutTitle }}</h4>
                    <p class="text-secondary" style="line-height: 1.8; color: #94a3b8 !important;">{!! nl2br(e($aboutDescription)) !!}</p>
                </div>
            </div>
        </div>
    </section>

    <section id="skills">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase tracking-wider fs-6">Expertise</span>
                <h2 class="display-5 fw-bold text-dark mt-1">MY SKILLS</h2>
            </div>
            
            <div class="row g-4 justify-content-center text-center">
               @forelse($skills as $skill)
                    <div class="col-6 col-sm-4 col-md-3 col-lg-2">
                        <div class="p-4 skill-card shadow-sm">
                            @if($skill->icon)
                                <img src="{{ asset('storage/' . $skill->icon) }}" alt="{{ $skill->title }}" class="img-fluid mb-3" style="height: 55px; object-fit: contain;">
                            @else
                                <img src="https://placehold.co/60x60?text=Skill" alt="{{ $skill->title }}" class="img-fluid mb-3" style="height: 55px;">
                            @endif
                            <p class="fw-bold small mb-0 text-dark">{{ $skill->title }}</p>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center">
                        <p class="text-muted mb-0">Belum ada data skill yang ditambahkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="portfolio">
        <div class="container">
            <div class="d-flex justify-content-between align-items-end mb-5 flex-wrap">
                <div>
                    <span class="text-primary fw-bold text-uppercase tracking-wider fs-6">Recent Work</span>
                    <h2 class="display-5 fw-bold text-white mt-1 mb-0">PORTOFOLIO</h2>
                </div>
            </div>
            
            <div class="row g-4">
                @forelse(\App\Models\porto::latest()->get() as $porto)
                    <div class="col-md-6 col-lg-4">
                        <div class="portfolio-card shadow h-100">
                            @if($porto->image)
                                <img src="{{ asset('storage/' . $porto->image) }}" class="img-fluid w-100" style="height: 240px; object-fit: cover;" alt="{{ $porto->title }}">
                            @else
                                <img src="https://placehold.co/600x400?text=No+Image" class="img-fluid w-100" style="height: 240px; object-fit: cover;" alt="No Image">
                            @endif
                            
                            <div class="card-body p-4">
                                <h5 class="fw-bold text-white mb-2">{{ $porto->title }}</h5>
                                <p class="small mb-0 text-white-50" style="color: #94a3b8 !important;">{{ $porto->description }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <p class="text-muted">Belum ada project portofolio yang ditambahkan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-primary fw-bold text-uppercase tracking-wider fs-6">Connection</span>
                <h2 class="display-5 fw-bold text-dark mt-1">CONTACT ME</h2>
            </div>
            
            <div class="row g-0 shadow-lg rounded-4 overflow-hidden border">
                <div class="col-md-4 bg-white p-5 border-end d-flex flex-column justify-content-center">
                    <h5 class="fw-bold mb-4 text-dark">Info Kontak</h5>
                    <div class="mb-3">
                        <span class="text-muted small d-block">LOKASI</span>
                        <span class="fw-semibold">Salatiga, Jawa Tengah</span>
                    </div>
                    <div class="mb-3">
                        <span class="text-muted small d-block">EMAIL</span>
                        <span class="fw-semibold text-primary">damai.dian@student.uksw.edu</span>
                    </div>
                    <div>
                        <span class="text-muted small d-block">TELEPON</span>
                        <span class="fw-semibold">+62 812 3456 7890</span>
                    </div>
                </div>
                <div class="col-md-8 bg-white p-5">
                    <form>
                        <div class="mb-3">
                            <label class="form-label fw-semibold small text-secondary">Nama Lengkap</label>
                            <input type="text" class="form-control py-2 px-3 rounded-2" style="background-color: #f8fafc;">
                        </div>
                        <div class="mb-4">
                            <label class="form-label fw-semibold small text-secondary">Pesan</label>
                            <textarea class="form-control py-2 px-3 rounded-2" rows="4" style="background-color: #f8fafc;"></textarea>
                        </div>
                        <button class="btn btn-submit w-100 py-3 mt-2">KIRIM PESAN</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 border-top bg-white">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-0 text-muted small">
                        &copy; 2026 <strong>Damai Dian Saputra</strong>. All rights reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                    <p class="mb-0 text-muted small">
                        Built with <strong>Bootstrap 5</strong> & <strong>Laravel Livewire</strong>
                    </p>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>