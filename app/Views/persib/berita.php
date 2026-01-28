<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<style>
    /* Hero Section dengan Background Gelap & Overlay */
    .news-hero {
        background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.9)), 
                    url('<?= base_url("assets/img/stadium-bg.jpg") ?>'); /* Ganti dengan bg stadion jika ada */
        background-size: cover;
        background-position: center;
        padding: 100px 0 60px;
        border-bottom: 3px solid var(--persib-bright);
    }

    /* Card Styling */
    .news-card {
        background-color: #121212;
        border: 1px solid #222;
        transition: all 0.3s ease;
        position: relative;
    }

    .news-card:hover {
        border-color: var(--persib-bright);
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.5);
    }

    /* Zoom Effect pada Gambar */
    .img-hover-zoom {
        overflow: hidden;
        height: 240px;
    }

    .img-hover-zoom img {
        transition: transform 0.5s ease;
        object-fit: cover;
        width: 100%;
        height: 100%;
    }

    .news-card:hover .img-hover-zoom img {
        transform: scale(1.1);
    }

    /* Judul Berita */
    .news-title {
        font-family: 'Montserrat', sans-serif;
        font-weight: 800;
        letter-spacing: -0.5px;
        line-height: 1.3;
        color: #fff;
    }

    .btn-read-more {
        border: 1px solid #444;
        color: #fff;
        font-family: 'Montserrat', sans-serif;
        font-size: 0.8rem;
        letter-spacing: 1px;
    }

    .btn-read-more:hover {
        background-color: var(--persib-bright);
        border-color: var(--persib-bright);
        color: #fff;
    }
</style>

<section class="news-hero text-center">
    <div class="container animate__animated animate__fadeIn">
        <span class="badge bg-primary px-3 py-2 mb-3 text-uppercase fw-bold" style="letter-spacing: 2px;">Persib Media</span>
        <h1 class="display-4 fw-black text-white text-uppercase mb-3" style="font-family: 'Montserrat'; font-weight: 900;">Berita Terbaru</h1>
        <p class="lead text-white-50 mx-auto" style="max-width: 600px;">Informasi terpercaya, akurat, dan mendalam seputar Pangeran Biru langsung dari lapangan.</p>
    </div>
</section>

<div class="container py-5">
    <div class="row g-4">
        <?php if (!empty($berita)): foreach ($berita as $b): ?>
        <div class="col-lg-4 col-md-6 animate__animated animate__fadeInUp">
            <div class="card news-card h-100 rounded-0 shadow-lg">
                <div class="img-hover-zoom position-relative">
                    <img src="<?= base_url('uploads/berita/' . ($b['gambar'] ?: 'default.jpg')) ?>" 
                         alt="<?= esc($b['judul']) ?>"
                         onerror="this.src='<?= base_url('assets/img/default-news.jpg') ?>'">
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-primary text-uppercase">Persib News</span>
                    </div>
                </div>

                <div class="card-body p-4 d-flex flex-column">
                    <div class="d-flex align-items-center mb-3 text-white-50 small fw-bold">
                        <i class="bi bi-calendar3 text-primary me-2"></i>
                        <?= date('d M Y', strtotime($b['tanggal_posting'])) ?>
                        <span class="mx-2">|</span>
                        <i class="bi bi-person text-primary me-1"></i> Admin
                    </div>
                    
                    <h5 class="news-title text-uppercase mb-3">
                        <?= esc($b['judul']) ?>
                    </h5>
                    
                    <p class="card-text text-muted small mb-4" style="line-height: 1.6;">
                        <?= substr(strip_tags($b['isi_berita']), 0, 110) ?>...
                    </p>
                    
                    <div class="mt-auto">
                        <a href="<?= site_url('persib/view_news/' . $b['id']) ?>" class="btn btn-read-more rounded-0 w-100 fw-bold py-2 transition">
                            BACA SELENGKAPNYA <i class="bi bi-chevron-right ms-2" style="font-size: 0.7rem;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; else: ?>
        <div class="col-12 py-5 text-center">
            <i class="bi bi-newspaper display-1 text-secondary mb-3"></i>
            <h3 class="text-white-50">Belum ada berita yang tersedia saat ini.</h3>
            <a href="<?= base_url('/') ?>" class="btn btn-primary mt-3">Kembali ke Beranda</a>
        </div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>