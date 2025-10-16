<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MeraukeBisa!</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body { padding-top: 80px; } /* Menambah sedikit padding karena header lebih besar */

        .footer-professional {
            /* Menggunakan gradien yang sama persis dengan header */
            background: linear-gradient(90deg, #1A2980 0%, #26D0CE 100%);
        }
        .footer-link {
            color: #f8f9fa;
            text-decoration: none;
            transition: color 0.2s;
        }
        .footer-link:hover {
            color: #a3d5ff;
        }

        /* GAYA BARU UNTUK HEADER PROFESIONAL */
        .navbar-professional {
            /* Latar belakang gradien biru tua */
            background: linear-gradient(90deg, #1A2980 0%, #26D0CE 100%);
            
            /* Efek bayangan di bawah navbar */
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            
            padding-top: 0.8rem;
            padding-bottom: 0.8rem;
        }

        .navbar-professional .navbar-brand {
            font-weight: 900;
            font-size: 1.7rem;
        }

        .navbar-professional .nav-link {
            font-size: 1.3rem;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
        }

        .navbar-professional .nav-link:not(.btn):hover {
            color: #ffffffff;
            transform: translateY(-2px);
        }

        .navbar-professional .btn-outline-light {
            border-radius: 20px;
            transition: all 0.3s ease;
        }

        .navbar-professional .btn-outline-light:hover {
            background-color: #ffffff;
            color: #ff0000ff;
        }

        /* === KODE LOGO YANG DIPINDAHKAN KE TEMPAT YANG BENAR === */
        .logo-img {
            height: 40px; /* Atur tinggi logo sesuai selera */
            width: auto;  /* Lebar akan menyesuaikan secara otomatis */
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-professional fixed-top">
    <div class="container">
       <a class="navbar-brand d-flex align-items-center" href="/">
            <img src="<?= base_url('assets/img/logo-2.jpg') ?>" alt="MeraukeBisa Logo" class="logo-img me-2">
            <span>MeraukeBisa!</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="/">Home</a>
                </li>
                <?php if (session()->get('logged_in')) : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/logout">Logout</a>
                    </li>
                <?php else : ?>
                    <li class="nav-item">
                        <a class="nav-link" href="/login">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light btn-sm px-3" href="/register">Daftar</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<main class="container my-5">
    <?= $this->renderSection('content') ?>
</main>

<footer class="footer-professional text-white pt-5 pb-4 mt-5">
    <div class="container text-center text-md-start">
        <div class="row">

            <div class="col-md-4 col-lg-4 col-xl-4 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">MeraukeBisa!</h5>
                <p>
                    Sebuah platform digital yang didedikasikan untuk mempromosikan pesona pariwisata, kuliner, dan budaya dari ujung timur Indonesia, Merauke.
                </p>
            </div>
            
            <div class="col-md-2 col-lg-2 col-xl-2 mx-auto mt-3">
                 <h5 class="text-uppercase mb-4 fw-bold">Link</h5>
                 <p><a href="/" class="footer-link">Home</a></p>
                 <p><a href="/dashboard" class="footer-link">Dashboard</a></p>
                 <p><a href="/login" class="footer-link">Login</a></p>
            </div>

            <div class="col-md-4 col-lg-3 col-xl-3 mx-auto mt-3">
                <h5 class="text-uppercase mb-4 fw-bold">Kontak</h5>
                <p><i class="fas fa-home me-3"></i> Jl. Mandala 3 Spadem Merauke-Papua, Indonesia</p>
                <p><i class="fas fa-envelope me-3"></i> info@meraukebisa.com</p>
                <p><i class="fas fa-phone me-3"></i> +62 812 3456 7890</p>
            </div>

        </div>

        <hr class="mb-4">

        <div class="row align-items-center">
            <div class="col-md-7 col-lg-8">
                <p>&copy; 2025 MeraukeBisa. All rights reserved.</p>
            </div>
            <div class="col-md-5 col-lg-4">
                <div class="text-center text-md-end">
                    <a href="#" class="footer-link me-4"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="footer-link me-4"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="footer-link me-4"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init({
        duration: 1000,
        once: true,
    });
</script>

</body>
</html>
