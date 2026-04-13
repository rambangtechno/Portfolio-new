<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $profile['nama'] ?> | Personal Portfolio</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-color: #0d6efd;
            --dark-color: #1a1a1a;
            --light-bg: #fdfdfd;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--light-bg);
            color: #333;
            scroll-behavior: smooth;
        }

        /* Navbar Modern */
        .navbar {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.8);
            border-bottom: 1px solid rgba(0,0,0,0.05);
        }

        /* Hero Section Custom */
        .hero {
            padding: 160px 0 100px 0;
            background: radial-gradient(circle at top right, #e9ecef, transparent);
        }

        .hero h1 {
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--dark-color);
        }

        /* Project Card Modern */
        .project-card {
            border: none;
            border-radius: 16px;
            transition: all 0.3s ease;
            background: #fff;
            height: 100%;
        }

        .project-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
        }

        .card-title {
            font-weight: 700;
            color: var(--dark-color);
        }

        .btn-primary {
            border-radius: 8px;
            padding: 10px 24px;
            font-weight: 600;
        }

        .badge-tech {
            background: #eef2f7;
            color: #555;
            font-size: 0.75rem;
            padding: 5px 12px;
            border-radius: 20px;
            margin-right: 5px;
        }

        footer {
            background: #fff;
            padding: 50px 0;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg fixed-top shadow-none">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="#">AL.</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link mx-2" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link mx-2" href="#projects">Project</a></li>
                    <li class="nav-item"><a class="btn btn-outline-dark ms-lg-3" href="/login"><i class="bi bi-person-fill"></i> Admin</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-7 animate__animated animate__fadeInLeft">
                    <span class="badge bg-primary-subtle text-primary mb-3 px-3 py-2">Available for work</span>
                    <h1 class="display-3 mb-3">Hi, Saya <span class="text-primary"><?= $profile['nama'] ?></span></h1>
                    <p class="lead text-secondary mb-4 w-75">
                        <?= $profile['bio'] ?>
                    </p>
                    <div class="d-flex gap-3">
                        <a href="#projects" class="btn btn-primary shadow-sm">Lihat Proyek</a>
                        <a href="#" class="btn btn-link text-dark text-decoration-none fw-semibold">Contact Me <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-5 d-none d-lg-block animate__animated animate__fadeInRight">
                    <img src="https://illustrations.popsy.co/amber/web-development.svg" class="img-fluid" alt="Illustration">
                </div>
            </div>
        </div>
    </section>

    <section id="projects" class="py-5 bg-white">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="fw-bold mb-2">Featured Projects</h2>
                <p class="text-muted">Kumpulan karya terbaik yang telah saya selesaikan.</p>
            </div>

            <div class="row g-4">
                <?php foreach($projects as $p): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card project-card shadow-sm border-0 p-3">
                        <div class="card-body p-2">
                            <div class="mb-3">
                                <span class="badge-tech">Web Development</span>
                                <span class="badge-tech">CI4</span>
                            </div>
                            <h4 class="card-title mb-3"><?= $p['judul'] ?></h4>
                            <p class="card-text text-secondary mb-4" style="font-size: 0.95rem; line-height: 1.6;">
                                <?= $p['deskripsi'] ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <?php if($p['link_github']): ?>
                                    <a href="<?= $p['link_github'] ?>" class="text-dark fw-bold text-decoration-none">
                                        View on GitHub <i class="bi bi-github ms-1"></i>
                                    </a>
                                <?php endif; ?>
                                <i class="bi bi-arrow-up-right-circle text-primary fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="border-top">
        <div class="container text-center">
            <h3 class="fw-bold mb-4 text-primary">AL.</h3>
            <div class="d-flex justify-content-center gap-4 mb-4">
                <a href="#" class="text-secondary fs-4"><i class="bi bi-instagram"></i></a>
                <a href="#" class="text-secondary fs-4"><i class="bi bi-linkedin"></i></a>
                <a href="#" class="text-secondary fs-4"><i class="bi bi-github"></i></a>
            </div>
            <p class="text-muted small">&copy; <?= date('Y') ?> <?= $profile['nama'] ?>. Crafted with <i class="bi bi-heart-fill text-danger"></i> using CodeIgniter 4.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>