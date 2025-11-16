<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Nexora')</title>

    <!-- Bootstrap 5.3 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        :root{
            --nx-primary:#1E90FF; /* Nexora Blue */
            --nx-text:#212529;
            --nx-muted:#6c757d;
            --nx-bg:#F8F9FA;
            --bs-primary:#1E90FF;
            --bs-primary-rgb:30,144,255;
        }
        html,body{font-family:'Poppins',system-ui,-apple-system,Segoe UI,Roboto,Arial,sans-serif;background:var(--nx-bg);color:var(--nx-text)}
        .nx-navbar{box-shadow:0 2px 12px rgba(0,0,0,.06);background:#fff}
        .navbar .nav-link{font-weight:500}
        .navbar .nav-link.active,.navbar .nav-link:hover{color:var(--nx-primary)!important}
        .nx-hero{background:linear-gradient(180deg, rgba(30,144,255,.10), #ffffff);padding:80px 0}
        .btn-primary{background-color:var(--nx-primary);border-color:var(--nx-primary)}
        .btn-primary:hover{background-color:#1877D8;border-color:#1877D8}
        .nx-footer{border-top:1px solid rgba(0,0,0,.06);background:#fff;color:var(--nx-muted)}
        .nx-logo{height:26px;width:26px;object-fit:contain}
    </style>
</head>
<body>

 <div id="pf-app">
           <nav class="navbar navbar-expand-lg bg-dark sticky-top pf-navbar">
    <div class="container">
        <a class="navbar-brand pf-brand d-inline-flex align-items-center gap-2" href="#home">
            <img src="{{ asset('images/nexora-logo.png') }}" alt="Nexora Logo" class="pf-logo">
            <span>Nexora</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#pfNav" aria-controls="pfNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse justify-content-end" id="pfNav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->is('/') ? 'active' : '' }}" href="/">HOME</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('galeri') ? 'active' : '' }}" href="/galeri">GALERI</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('informasi') ? 'active' : '' }}" href="/informasi">INFORMASI TERKINI</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->is('tentang') ? 'active' : '' }}" href="/tentang">TENTANG</a></li>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Gaya kustom untuk navbar sesuai gambar */
    .pf-navbar {
        background-color: #212529 !important; /* Warna gelap seperti pada gambar */
        padding: 1rem 0;
        transition: all 0.3s ease;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .pf-logo {
        height: 30px;
        width: auto;
        /* Logo tetap berwarna asli (biru) - tidak diubah */
    }
    
    .pf-brand span {
        color: #0d6efd !important; /* Teks Nexora tetap berwarna biru */
        font-size: 1.5rem;
        font-weight: 600;
        letter-spacing: 1px;
    }
    
    .nav-link {
        color: rgba(255,255,255,0.85) !important; /* Teks putih dengan sedikit transparansi */
        margin: 0 0.5rem;
        padding: 0.5rem 0 !important;
        font-weight: 500;
        letter-spacing: 0.5px;
        transition: all 0.3s ease;
        position: relative;
    }
    
    .nav-link:hover {
        color: #ffffff !important; /* Menjadi putih penuh saat hover */
    }
    
    .nav-link.active {
        color: #ffffff !important; /* Link aktif berwarna putih */
    }
    
    /* Efek garis bawah untuk link aktif */
    .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 100%;
        height: 2px;
        background-color: #ffffff;
        border-radius: 1px;
    }
    
    /* Efek hover untuk link non-aktif */
    .nav-link:not(.active)::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #ffffff;
        border-radius: 1px;
        transition: width 0.3s ease;
    }
    
    .nav-link:not(.active):hover::after {
        width: 100%;
    }
    
    /* Gaya untuk toggler pada mobile */
    .navbar-toggler {
        border: none;
        padding: 0.25rem 0.5rem;
    }
    
    .navbar-toggler:focus {
        box-shadow: none;
    }
    
    .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.85%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    
    /* Efek saat scroll */
    .pf-navbar.scrolled {
        background-color: rgba(33, 37, 41, 0.95) !important;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        padding: 0.75rem 0;
    }
    
    /* Efek hover pada brand */
    .pf-brand:hover .pf-logo {
        transform: scale(1.1);
        transition: transform 0.3s ease;
    }
    
    .pf-brand:hover span {
        color: #0b5ed7 !important; /* Biru lebih gelap saat hover */
        transition: color 0.3s ease;
    }
</style>

<script>
    // Menambahkan efek saat scroll
    window.addEventListener('scroll', function() {
        const navbar = document.querySelector('.pf-navbar');
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    });
</script>

    
<main>
    @yield('content')
</main>

<footer class="nx-footer py-3 mt-5">
    <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
        <small>© 2025 Nexora. All Rights Reserved.</small>
        <small class="text-muted">Built with Bootstrap 5.3</small>
    </div>
</footer>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@stack('scripts')
</body>
</html>
