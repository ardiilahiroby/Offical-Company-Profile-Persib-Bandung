<?= $this->extend('layout/main') ?>
<?= $this->section('content') ?>

<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-md-9">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="<?= site_url('/') ?>" class="text-primary text-decoration-none">Beranda</a></li>
                    <li class="breadcrumb-item"><a href="<?= site_url('persib/media') ?>" class="text-primary text-decoration-none">Berita</a></li>
                    <li class="breadcrumb-item active text-white-50" aria-current="page">Detail</li>
                </ol>
            </nav>

            <h1 class="display-5 fw-bold text-uppercase text-white mb-3"><?= esc($berita['judul']) ?></h1>
            
            <div class="d-flex align-items-center mb-4 text-white-50 border-bottom border-secondary pb-3 small">
                <div class="me-4">
                    <i class="bi bi-calendar3 text-primary me-2"></i>
                    <span><?= date('d F Y', strtotime($berita['tanggal_posting'])) ?> WIB</span>
                </div>
                <div>
                    <i class="bi bi-person-fill text-primary me-2"></i>
                    <span>Admin Persib</span>
                </div>
            </div>

            <div class="mb-5">
                <img src="<?= base_url('uploads/berita/' . ($berita['gambar'] ?: 'default.jpg')) ?>" 
                     class="img-fluid w-100 shadow-lg border border-secondary p-1 bg-dark" 
                     style="object-fit: cover; max-height: 500px;">
            </div>

            <article class="text-white-50 lh-lg fs-5" style="text-align: justify;">
                <?= nl2br(esc($berita['isi_berita'])) ?>
            </article>

            <div class="mt-5 pt-4 border-top border-secondary">
                <a href="<?= site_url('persib/media') ?>" class="btn btn-outline-primary rounded-0 px-4 fw-bold">
                    <i class="bi bi-arrow-left me-2"></i> KEMBALI KE BERITA
                </a>
            </div>
        </div>
    </div>
</div>

<style>
    article { letter-spacing: 0.3px; }
    .breadcrumb-item + .breadcrumb-item::before { color: #6c757d; }
</style>

<?= $this->endSection() ?>