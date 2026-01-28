<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official Hub Persib Bandung - Jadwal, Berita, dan Informasi Klub">
    <title><?= $title ?? 'OFFICIAL PERSIB WEBSITE' ?></title>
    
    <link rel="shortcut icon" href="<?= base_url('assets/img/logo-persib.png') ?>" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;700;800;900&family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        :root { 
            --persib-blue: #001e5f; 
            --persib-dark-blue: #0a1340; 
            --persib-bright: #0d6efd; 
        }

        /* Smooth Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #000000ff; }
        ::-webkit-scrollbar-thumb { background: var(--persib-blue); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--persib-bright); }

        body { 
            background: #000000; 
            color: #fff; 
            font-family: 'Inter', sans-serif; 
            min-height: 100vh; 
            display: flex; 
            flex-direction: column; 
            overflow-x: hidden;
        }

        /* --- NAVBAR MODERN --- */
        .navbar { 
            background-color: rgba(0, 0, 0, 0.9) !important; 
            backdrop-filter: blur(10px);
            padding: 12px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1); 
            transition: all 0.4s ease;
            z-index: 1050;
        }

        .navbar.scrolled {
            padding: 8px 0;
            background-color: #000 !important;
            box-shadow: 0 5px 20px rgba(0,0,0,0.8);
        }
        
        .nav-link { 
            color: rgba(255,255,255,0.8) !important; 
            text-transform: uppercase; 
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 0.75rem; 
            margin: 0 10px; 
            letter-spacing: 1px;
            position: relative;
            transition: 0.3s ease;
        }
        
        /* Garis Biru untuk Nav Utama */
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 50%;
            transform: translateX(-50%);
            background-color: var(--persib-bright);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after, 
        .nav-link.active::after { 
            width: 100%; 
        }

        .nav-link:hover, 
        .nav-link.active { 
            color: #fff !important; 
        }

        /* --- DROPDOWN STYLE (Seperti Menu Utama) --- */
        @media (min-width: 992px) {
            .nav-item.dropdown:hover .dropdown-menu {
                display: block;
                margin-top: 0;
                opacity: 1;
                visibility: visible;
                transform: translateY(0);
            }
            .dropdown-menu {
                display: block;
                opacity: 0;
                visibility: hidden;
                transform: translateY(10px);
                transition: all 0.3s ease;
            }
        }

        .dropdown-menu { 
            background: rgba(0, 0, 0, 0.95); 
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.1); 
            border-radius: 4px; 
            padding: 15px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        
        .dropdown-item { 
            color: rgba(255,255,255,0.7) !important; 
            text-transform: uppercase; 
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
            font-size: 0.75rem; /* Sama dengan menu utama */
            padding: 10px 25px; 
            letter-spacing: 1px;
            position: relative;
            background: transparent !important;
            transition: 0.3s;
        }
        
        /* Garis Biru Indikator di dalam Dropdown */
        .dropdown-item::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 5px;
            left: 25px;
            background-color: var(--persib-bright);
            transition: width 0.3s ease;
        }

        .dropdown-item:hover,
        .dropdown-item.active { 
            color: #fff !important; 
            transform: translateX(5px);
        }

        .dropdown-item:hover::after,
        .dropdown-item.active::after { 
            width: 25px; 
        }

        .navbar-toggler { border: none; padding: 0; }
        .navbar-toggler:focus { box-shadow: none; }
        main {
            flex: 1;
            padding-bottom: 60px; /* Jarak agar bagian Mitra tidak menempel ke footer */
        }
        /* --- FOOTER MARQUEE --- */
       .persib-footer-marquee {
            background-color: var(--persib-blue); 
            padding: 15px 0; /* Lebih ramping */
            overflow: hidden;
            display: flex;
            align-items: center;
            margin-top: auto;
            border-top: 3px solid var(--persib-bright);
        }

        .marquee-content {
            display: flex;
            animation: scroll-marquee 40s linear infinite;
        }

        .marquee-text {
            color: #ffffff;
            font-family: 'Montserrat', sans-serif;
            font-size: clamp(1.5rem, 4vw, 2.5rem); /* Ukuran teks lebih proporsional */
            font-weight: 900;
            text-transform: uppercase;
            padding-right: 50px;
            letter-spacing: 1px;
            line-height: 1;
            white-space: nowrap;
            opacity: 0.9;
        }

        @keyframes scroll-marquee {
            0% { transform: translate3d(0, 0, 0); }
            100% { transform: translate3d(-50%, 0, 0); }
        }

        @media (max-width: 991px) {
            .navbar-collapse { background: #000000ff; padding: 20px; border-radius: 10px; margin-top: 15px; }
            .nav-link { margin: 10px 0; justify-content: space-between; }
        }
    </style>
</head>
<body>

    <?php $uri = uri_string(); ?>

    <nav class="navbar navbar-expand-lg sticky-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= base_url('/') ?>">
                <img src="<?= base_url('assets/img/logo-persib.png') ?>" width="42" alt="Logo">
                <div class="ms-2 d-none d-sm-block lh-1">
                    <span class="text-white fw-bold d-block" style="font-family: 'Montserrat'; font-weight: 900; font-size: 1.1rem;">PERSIB</span>
                    <small class="text-primary fw-bold" style="font-size: 9px; letter-spacing: 2px;">OFFICIAL HUB</small>
                </div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <i class="bi bi-list text-white fs-1"></i>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link <?= ($uri == '' || $uri == '/') ? 'active' : '' ?>" href="<?= base_url('/') ?>">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($uri, 'berita') !== false) ? 'active' : '' ?>" href="<?= base_url('persib/berita') ?>">Berita</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($uri, 'jadwal') !== false) ? 'active' : '' ?>" href="<?= base_url('persib/jadwal') ?>">Jadwal</a>
                    </li>
                    
                    <?php 
                        $is_tentang_active = (strpos($uri, 'sejarah') !== false || strpos($uri, 'mitra') !== false || strpos($uri, 'klasemen') !== false);
                    ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $is_tentang_active ? 'active' : '' ?>" 
                        href="<?= base_url('persib/sejarah') ?>" 
                        id="klubDropdown" 
                        role="button" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                            Tentang Klub
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item <?= (strpos($uri, 'sejarah') !== false) ? 'active' : '' ?>" 
                                   href="<?= base_url('persib/sejarah') ?>">Sejarah</a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= (strpos($uri, 'mitra') !== false) ? 'active' : '' ?>" 
                                   href="<?= base_url('persib/mitra') ?>">Mitra</a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= (strpos($uri, 'klasemen') !== false) ? 'active' : '' ?>" 
                                   href="<?= base_url('persib/klasemen') ?>">Klasemen</a>
                            </li>
                        </ul>
                    </li>
                    <?php 
                        // Mengambil segment dan parameter kategori untuk deteksi status 'active'
                        $uri_kategori = service('request')->getVar('kategori');
                        $is_galeri_active = (strpos($uri, 'galeri') !== false);
                    ?>

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle <?= $is_galeri_active ? 'active' : '' ?>" 
                        href="<?= base_url('persib/galeri') ?>" 
                        id="galeriDropdown"  
                        role="button" 
                        data-bs-toggle="dropdown" 
                        aria-expanded="false">
                            Galeri
                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <a class="dropdown-item <?= ($uri_kategori == 'Tim') ? 'active' : '' ?>" 
                                href="<?= base_url('persib/galeri?kategori=Tim') ?>">Tim</a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= ($uri_kategori == 'Mitra') ? 'active' : '' ?>" 
                                href="<?= base_url('persib/galeri?kategori=Mitra') ?>">Mitra</a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= ($uri_kategori == 'Berita') ? 'active' : '' ?>" 
                                href="<?= base_url('persib/galeri?kategori=Berita') ?>">Berita</a>
                            </li>
                            <li>
                                <a class="dropdown-item <?= ($uri_kategori == 'Background') ? 'active' : '' ?>" 
                                href="<?= base_url('persib/galeri?kategori=Background') ?>">Background</a>
                            </li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= (strpos($uri, 'kontak') !== false) ? 'active' : '' ?>" href="<?= base_url('persib/kontak') ?>">Kontak</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main>
        <?= $this->renderSection('content') ?>
    </main>

    <footer class="persib-footer-marquee">
        <div class="marquee-content">
            <span class="marquee-text">PERSIB BANDUNG • MAUNG BANDUNG • PANGERAN BIRU • </span>
            <span class="marquee-text">PERSIB BANDUNG • MAUNG BANDUNG • PANGERAN BIRU • </span>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const nav = document.getElementById('mainNav');
            if (window.scrollY > 50) { nav.classList.add('scrolled'); } 
            else { nav.classList.remove('scrolled'); }
        });

        // Global Error Image Handler
        document.querySelectorAll('img').forEach(img => {
            img.onerror = function() {
                if(!this.src.includes('default')) {
                    this.src = '<?= base_url("assets/img/logo-persib.png") ?>';
                }
            };
        });
    </script>
</body>
</html>